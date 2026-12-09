@extends('layouts.dashboard')

@section('title', 'Wallet & Billing')
@section('page-title', 'প্রিপেইড ওয়ালেট ও বিলিং')

@section('content')
    @if($errors->any())
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="fw-semibold mb-1">রিচার্জ ফর্মে কিছু ত্রুটি পাওয়া গেছে:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Balance Header Card --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success-subtle text-success rounded-3 p-3">
                            <i class="bi bi-wallet2 fs-2"></i>
                        </div>
                        <div>
                            <div class="text-secondary small fw-medium">Current Prepaid Balance</div>
                            <div class="display-6 fw-bold mb-1">&#2547;{{ number_format((float) $tenant->wallet_balance, 2) }}</div>
                            <div class="small text-secondary">
                                প্রতি অর্ডার ফি: <span class="fw-semibold text-dark">&#2547;{{ number_format((float) $tenant->per_order_fee, 2) }}</span>
                                @if((float) $tenant->wallet_balance < (float) $tenant->per_order_fee)
                                    <span class="badge bg-danger ms-2">Low Balance — Recharge Needed</span>
                                @else
                                    <span class="badge bg-success-subtle text-success ms-2">Active</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <button type="button"
                            class="btn btn-primary btn-lg d-flex align-items-center justify-content-center gap-2"
                            data-bs-toggle="modal"
                            data-bs-target="#rechargeWalletModal">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Recharge Wallet</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm bg-dark text-white h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-center gap-2">
                    <div class="small text-white-50">Estimated Remaining Orders</div>
                    @php
                        $fee = (float) $tenant->per_order_fee;
                        $remainingOrders = $fee > 0 ? (int) floor((float) $tenant->wallet_balance / $fee) : 0;
                    @endphp
                    <div class="h2 fw-bold mb-0">{{ number_format($remainingOrders) }} অর্ডার</div>
                    <div class="small text-white-50">ব্যালেন্স শেষ হলে স্টোরফ্রন্ট সাময়িকভাবে পজ হয়ে যাবে।</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pending / Recent Top-Up Requests --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Recent Recharge Requests</h2>
                    <span class="badge bg-secondary-subtle text-secondary">{{ $topupRequests->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Date</th>
                                    <th>Gateway</th>
                                    <th>Amount</th>
                                    <th>TrxID / Reference</th>
                                    <th>Sender</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($topupRequests as $req)
                                    @php
                                        $badgeClass = match($req->status) {
                                            \App\Models\WalletTopupRequest::STATUS_APPROVED => 'bg-success-subtle text-success',
                                            \App\Models\WalletTopupRequest::STATUS_REJECTED => 'bg-danger-subtle text-danger',
                                            default => 'bg-warning-subtle text-warning',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $req->created_at?->format('d M Y, h:i A') }}</td>
                                        <td class="fw-medium">{{ strtoupper(str_replace('_', ' ', $req->gateway)) }}</td>
                                        <td class="fw-bold">&#2547;{{ number_format((float) $req->amount, 2) }}</td>
                                        <td><code>{{ $req->trx_id ?: '—' }}</code></td>
                                        <td>{{ $req->sender_number ?: '—' }}</td>
                                        <td>
                                            <span class="badge {{ $badgeClass }}">{{ ucfirst($req->status) }}</span>
                                            @if($req->gateway === \App\Models\WalletTopupRequest::GATEWAY_UDDOKTAPAY && $req->status === \App\Models\WalletTopupRequest::STATUS_PENDING)
                                                <a href="{{ route('dashboard.wallet.uddoktapay.sandbox', $req) }}" class="btn btn-xs btn-link p-0 ms-2 small">Resume</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-4">
                                            এখনো কোনো রিচার্জ রিকোয়েস্ট জমা দেওয়া হয়নি।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Paginated Wallet Transactions Ledger --}}
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Wallet Transaction Ledger</h2>
                    <span class="small text-secondary">Total: {{ $transactions->total() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance After</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($transactions as $tx)
                                    @php
                                        $isDebit = in_array($tx->type, [\App\Models\WalletTransaction::TYPE_DEBIT, \App\Models\WalletTransaction::TYPE_ORDER_FEE], true);
                                    @endphp
                                    <tr>
                                        <td>{{ $tx->created_at?->format('d M Y, h:i A') }}</td>
                                        <td>
                                            <span class="badge {{ $isDebit ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                                {{ strtoupper($tx->type) }}
                                            </span>
                                        </td>
                                        <td>{{ $tx->description }}</td>
                                        <td class="fw-semibold {{ $isDebit ? 'text-danger' : 'text-success' }}">
                                            {{ $isDebit ? '-' : '+' }}&#2547;{{ number_format((float) $tx->amount, 2) }}
                                        </td>
                                        <td class="fw-bold">&#2547;{{ number_format((float) $tx->balance_after, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">
                                            কোনো ওয়ালেট লেনদেন নেই।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($transactions->hasPages())
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recharge Wallet Bootstrap 5 Modal --}}
    <div class="modal fade" id="rechargeWalletModal" tabindex="-1" aria-labelledby="rechargeWalletModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="rechargeWalletModalLabel">
                        <i class="bi bi-wallet2 text-primary me-2"></i>ওয়ালেট রিচার্জ করুন
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-3" id="rechargeTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-medium" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual-pane" type="button" role="tab" aria-controls="manual-pane" aria-selected="true">
                                Manual bKash / Nagad
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-medium" id="uddoktapay-tab" data-bs-toggle="tab" data-bs-target="#uddoktapay-pane" type="button" role="tab" aria-controls="uddoktapay-pane" aria-selected="false">
                                UddoktaPay (Sandbox)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="rechargeTabsContent">
                        {{-- Tab 1: Manual bKash/Nagad TrxID --}}
                        <div class="tab-pane fade show active" id="manual-pane" role="tabpanel" aria-labelledby="manual-tab" tabindex="0">
                            <div class="alert alert-info small mb-3">
                                <div class="fw-semibold mb-1">Send Money নির্দেশনা:</div>
                                <div>bKash / Nagad Personal: <strong>01700-000000</strong> নম্বরে Send Money করে নিচের ফর্মে TrxID দিন।</div>
                            </div>

                            <form method="POST" action="{{ route('dashboard.wallet.manual') }}" class="d-flex flex-column gap-3">
                                @csrf

                                <div>
                                    <label for="manualGateway" class="form-label fw-medium">পেমেন্ট মাধ্যম</label>
                                    <select id="manualGateway" name="gateway" class="form-select" required>
                                        <option value="bkash_manual" @selected(old('gateway') === 'bkash_manual')>bKash (Send Money)</option>
                                        <option value="nagad_manual" @selected(old('gateway') === 'nagad_manual')>Nagad (Send Money)</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="manualAmount" class="form-label fw-medium">টাকার পরিমাণ (&#2547;)</label>
                                    <input id="manualAmount" type="number" step="0.01" min="10" name="amount" value="{{ old('amount', 500) }}" class="form-control" required>
                                </div>

                                <div>
                                    <label for="senderNumber" class="form-label fw-medium">প্রেরকের মোবাইল নম্বর</label>
                                    <input id="senderNumber" type="tel" name="sender_number" value="{{ old('sender_number') }}" class="form-control" placeholder="017XXXXXXXX" required>
                                </div>

                                <div>
                                    <label for="trxId" class="form-label fw-medium">Transaction ID (TrxID)</label>
                                    <input id="trxId" type="text" name="trx_id" value="{{ old('trx_id') }}" class="form-control text-uppercase" placeholder="যেমন: BKA8X92LM1" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-send-check"></i>
                                    <span>রিচার্জ রিকোয়েস্ট জমা দিন</span>
                                </button>
                            </form>
                        </div>

                        {{-- Tab 2: UddoktaPay Sandbox --}}
                        <div class="tab-pane fade" id="uddoktapay-pane" role="tabpanel" aria-labelledby="uddoktapay-tab" tabindex="0"
                             x-data="{ instantAmount: 500 }">
                            <div class="alert alert-success small mb-3">
                                ইনস্ট্যান্ট পেমেন্ট ভেরিফিকেশনের মাধ্যমে সাথে সাথেই ওয়ালেট ব্যালেন্স আপডেট হবে।
                            </div>

                            <form method="POST" action="{{ route('dashboard.wallet.uddoktapay') }}" class="d-flex flex-column gap-3">
                                @csrf

                                <div>
                                    <label for="uddoktapayAmount" class="form-label fw-medium">রিচার্জের পরিমাণ (&#2547;)</label>
                                    <input id="uddoktapayAmount" type="number" step="0.01" min="10" name="amount" x-model="instantAmount" class="form-control" required>
                                </div>

                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="instantAmount = 100">&#2547;100</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="instantAmount = 500">&#2547;500</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="instantAmount = 1000">&#2547;1,000</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="instantAmount = 2000">&#2547;2,000</button>
                                </div>

                                <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    <span>Pay Instantly via UddoktaPay</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
