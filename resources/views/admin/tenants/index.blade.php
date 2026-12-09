@extends('layouts.admin')

@section('title', 'Merchants & Stores')
@section('page-title', 'Merchants & Stores Manager')

@section('content')
    <div x-data="{
        feeAction: '',
        feeStoreName: '',
        feeValue: 1.00,
        walletAction: '',
        walletStoreName: '',
        openFeeModal(action, name, fee) {
            this.feeAction = action;
            this.feeStoreName = name;
            this.feeValue = fee;
        },
        openWalletModal(action, name) {
            this.walletAction = action;
            this.walletStoreName = name;
        }
    }">
        <div class="row g-3 align-items-center mb-4">
            <div class="col-12 col-md-7">
                <form method="GET" action="{{ route('admin.tenants.index') }}" class="d-flex flex-wrap gap-2">
                    <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" style="max-width: 280px;" placeholder="Search store, subdomain, email...">
                    <select name="status" class="form-select form-select-sm" style="max-width: 150px;">
                        <option value="">All Statuses</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="suspended" @selected($status === 'suspended')>Suspended</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </form>
            </div>
            <div class="col-12 col-md-5 text-md-end small text-secondary">
                Total Stores: <strong>{{ $tenants->total() }}</strong>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Store &amp; Subdomain</th>
                                        <th>Owner</th>
                                        <th>Stats</th>
                                        <th>Wallet / Fee</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tenants as $tenant)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $tenant->store_name }}</div>
                                                <div><code>{{ $tenant->subdomain }}.{{ config('app.central_domain') }}</code></div>
                                                @if($tenant->custom_domain)
                                                    <div class="text-info small">{{ $tenant->custom_domain }} ({{ $tenant->custom_domain_status ?? 'active' }})</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $tenant->user?->name }}</div>
                                                <div class="text-secondary">{{ $tenant->user?->email }}</div>
                                                <div class="text-muted">{{ $tenant->user?->phone }}</div>
                                            </td>
                                            <td>
                                                <div>Orders: <strong>{{ $tenant->orders_count }}</strong></div>
                                                <div>Products: {{ $tenant->products_count }} | Funnels: {{ $tenant->funnel_pages_count }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-success">&#2547;{{ number_format((float) $tenant->wallet_balance, 2) }}</div>
                                                <div class="text-secondary">Fee: &#2547;{{ number_format((float) $tenant->per_order_fee, 2) }}/order</div>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.tenants.toggle', $tenant, false) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $tenant->is_active ? 'btn-success-subtle text-success border-success-subtle' : 'btn-danger-subtle text-danger border-danger-subtle' }} border">
                                                        {{ $tenant->is_active ? 'Active' : 'Suspended' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-secondary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#feeModal"
                                                            @click="openFeeModal(@js(route('admin.tenants.fee', $tenant, false)), @js($tenant->store_name), @js((float) $tenant->per_order_fee))">
                                                        Fee
                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#walletAdjustModal"
                                                            @click="openWalletModal(@js(route('admin.tenants.wallet', $tenant, false)), @js($tenant->store_name))">
                                                        Wallet
                                                    </button>

                                                    <form method="POST" action="{{ route('admin.tenants.impersonate', $tenant, false) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1">
                                                            <i class="bi bi-box-arrow-in-right"></i>
                                                            <span>Login as Merchant</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-secondary py-4">No stores found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($tenants->hasPages())
                        <div class="card-footer bg-white py-3 d-flex justify-content-end">
                            {{ $tenants->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Custom Per-Order Fee Modal --}}
        <div class="modal fade" id="feeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h2 class="modal-title h6 fw-bold">Update Order Fee — <span x-text="feeStoreName"></span></h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" :action="feeAction">
                        @csrf
                        <div class="modal-body">
                            <label class="form-label small fw-medium">Per-Order Fee (&#2547;)</label>
                            <input type="number" step="0.01" min="0" name="per_order_fee" x-model="feeValue" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Fee</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Manual Wallet Credit/Debit Modal --}}
        <div class="modal fade" id="walletAdjustModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h2 class="modal-title h6 fw-bold">Adjust Wallet — <span x-text="walletStoreName"></span></h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" :action="walletAction">
                        @csrf
                        <div class="modal-body d-flex flex-column gap-3">
                            <div>
                                <label class="form-label small fw-medium">Action Type</label>
                                <select name="direction" class="form-select" required>
                                    <option value="credit">Credit (+ Add Balance)</option>
                                    <option value="debit">Debit (- Deduct Balance)</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label small fw-medium">Amount (&#2547;)</label>
                                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label small fw-medium">Audit Reason</label>
                                <input type="text" name="description" class="form-control" placeholder="Manual adjustment reason" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Apply Adjustment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
