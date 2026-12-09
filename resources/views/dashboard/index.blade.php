@extends('layouts.dashboard')

@section('title', 'Dashboard Overview')
@section('page-title', 'ড্যাশবোর্ড ওভারভিউ')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-secondary small fw-medium">Wallet Balance</span>
                        <span class="badge bg-success-subtle text-success p-2">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </span>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-1">&#2547;{{ number_format($walletBalance, 2) }}</div>
                        <div class="small text-secondary">Per order fee: &#2547;{{ number_format((float) $tenant->per_order_fee, 2) }}</div>
                    </div>
                    <a href="{{ route('dashboard.wallet.index') }}" class="btn btn-sm btn-outline-success align-self-start d-flex align-items-center gap-1">
                        <i class="bi bi-plus-circle"></i>
                        <span>Recharge Wallet</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-secondary small fw-medium">Today's Orders</span>
                        <span class="badge bg-primary-subtle text-primary p-2">
                            <i class="bi bi-bag-check-fill fs-5"></i>
                        </span>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-1">{{ $todaysOrders }}</div>
                        <div class="small text-secondary">Confirmed &amp; pending today</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-secondary small fw-medium">Total Revenue</span>
                        <span class="badge bg-info-subtle text-info p-2">
                            <i class="bi bi-currency-exchange fs-5"></i>
                        </span>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-1">&#2547;{{ number_format($totalRevenue, 2) }}</div>
                        <div class="small text-secondary">Excluding cancelled &amp; returned</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-secondary small fw-medium">Active Funnels</span>
                        <span class="badge bg-warning-subtle text-warning p-2">
                            <i class="bi bi-layout-text-window-reverse fs-5"></i>
                        </span>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-1">{{ $activeFunnels }}</div>
                        <div class="small text-secondary">Published landing pages</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 1-Click Copy Store Link Card --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm"
                 x-data="{
                     storeUrl: @js($storeUrl),
                     copied: false,
                     copyLink() {
                         if (navigator.clipboard && navigator.clipboard.writeText) {
                             navigator.clipboard.writeText(this.storeUrl).then(() => {
                                 this.copied = true;
                                 setTimeout(() => this.copied = false, 2000);
                             });
                         } else {
                             const input = this.$refs.urlInput;
                             input.select();
                             document.execCommand('copy');
                             this.copied = true;
                             setTimeout(() => this.copied = false, 2000);
                         }
                     }
                 }">
                <div class="card-body p-4">
                    <div class="row align-items-center g-3">
                        <div class="col-12 col-lg-5">
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge bg-primary-subtle text-primary p-3 rounded-3">
                                    <i class="bi bi-shop fs-4"></i>
                                </span>
                                <div>
                                    <h2 class="h5 fw-bold mb-1">আপনার স্টোর লিংক শেয়ার করুন</h2>
                                    <p class="text-secondary small mb-0">ফেসবুক বা টিকটক বিজ্ঞাপনে সরাসরি এই লিংক ব্যবহার করুন।</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-7">
                            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                                <input x-ref="urlInput"
                                       type="text"
                                       class="form-control bg-light"
                                       :value="storeUrl"
                                       readonly
                                       aria-label="Store URL">
                                <button type="button"
                                        @click="copyLink()"
                                        class="btn btn-primary d-flex align-items-center justify-content-center gap-2 flex-shrink-0">
                                    <i class="bi" :class="copied ? 'bi-check2-all' : 'bi-clipboard'"></i>
                                    <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                                </button>
                                <a href="{{ $storeUrl }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-1 flex-shrink-0">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>Open</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Recent Orders</h2>
                    <span class="badge bg-secondary-subtle text-secondary">{{ $recentOrders->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="fw-semibold">{{ $order->invoice_no }}</td>
                                        <td>
                                            <div>{{ $order->customer_name }}</div>
                                            <div class="text-muted">{{ $order->customer_phone }}</div>
                                        </td>
                                        <td class="fw-semibold">&#2547;{{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($order->order_status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            এখনো কোনো অর্ডার আসেনি।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Recent Wallet Transactions</h2>
                    <a href="{{ route('dashboard.wallet.index') }}" class="small text-decoration-none fw-medium">View all</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($recentTransactions as $tx)
                                    @php
                                        $isDebit = in_array($tx->type, [\App\Models\WalletTransaction::TYPE_DEBIT, \App\Models\WalletTransaction::TYPE_ORDER_FEE], true);
                                    @endphp
                                    <tr>
                                        <td><span class="badge {{ $isDebit ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">{{ strtoupper($tx->type) }}</span></td>
                                        <td>{{ $tx->description }}</td>
                                        <td class="fw-semibold {{ $isDebit ? 'text-danger' : 'text-success' }}">
                                            {{ $isDebit ? '-' : '+' }}&#2547;{{ number_format((float) $tx->amount, 2) }}
                                        </td>
                                        <td>&#2547;{{ number_format((float) $tx->balance_after, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">
                                            কোনো ট্রানজেকশন পাওয়া যায়নি।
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
@endsection
