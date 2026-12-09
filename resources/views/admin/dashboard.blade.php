@extends('layouts.admin')

@section('title', 'Super Admin Dashboard')
@section('page-title', 'Platform Overview')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small fw-medium">Active Stores / Merchants</span>
                        <span class="badge bg-primary-subtle text-primary p-2"><i class="bi bi-shop fs-5"></i></span>
                    </div>
                    <div class="h3 fw-bold mb-1">{{ $activeStores }} / {{ $totalStores }}</div>
                    <div class="small text-secondary">{{ $totalMerchants }} registered merchant users</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small fw-medium">Total Platform GMV</span>
                        <span class="badge bg-success-subtle text-success p-2"><i class="bi bi-currency-exchange fs-5"></i></span>
                    </div>
                    <div class="h3 fw-bold mb-1">&#2547;{{ number_format($totalGmv, 2) }}</div>
                    <div class="small text-secondary">{{ number_format($totalOrders) }} total orders</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small fw-medium">SaaS Order Fee Revenue</span>
                        <span class="badge bg-info-subtle text-info p-2"><i class="bi bi-cash-stack fs-5"></i></span>
                    </div>
                    <div class="h3 fw-bold mb-1">&#2547;{{ number_format($saasFeeRevenue, 2) }}</div>
                    <div class="small text-secondary">{{ $pendingTopupsCount }} pending top-up(s)</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small fw-medium">Failed Queue Jobs</span>
                        <span class="badge {{ $failedJobsCount > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }} p-2">
                            <i class="bi bi-exclamation-octagon fs-5"></i>
                        </span>
                    </div>
                    <div class="h3 fw-bold mb-1">{{ $failedJobsCount }}</div>
                    <div class="small text-secondary">Redis queue monitor</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Wallet Balance Stores Alert --}}
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Low-Wallet Stores Alert</h2>
                    <a href="{{ route('admin.tenants.index') }}" class="small text-decoration-none">Manage Tenants</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Store</th>
                                    <th>Owner</th>
                                    <th>Wallet Balance</th>
                                    <th>Per-Order Fee</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowWalletStores as $store)
                                    <tr>
                                        <td class="fw-semibold">{{ $store->store_name }} <code class="ms-1">{{ $store->subdomain }}</code></td>
                                        <td>{{ $store->user?->email }}</td>
                                        <td class="fw-bold text-danger">&#2547;{{ number_format((float) $store->wallet_balance, 2) }}</td>
                                        <td>&#2547;{{ number_format((float) $store->per_order_fee, 2) }}</td>
                                        <td>
                                            <span class="badge {{ $store->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                {{ $store->is_active ? 'Active' : 'Suspended' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-3">No low-wallet stores right now.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Signups & Platform Orders --}}
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Recent Merchant Signups</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Store</th>
                                    <th>Subdomain</th>
                                    <th>Balance</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentSignups as $signup)
                                    <tr>
                                        <td class="fw-semibold">{{ $signup->store_name }}</td>
                                        <td><code>{{ $signup->subdomain }}</code></td>
                                        <td>&#2547;{{ number_format((float) $signup->wallet_balance, 2) }}</td>
                                        <td>{{ $signup->created_at?->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-3">No merchants yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Recent Platform Orders</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Store</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="fw-semibold">{{ $order->invoice_no }}</td>
                                        <td>{{ $order->tenant?->store_name }}</td>
                                        <td>&#2547;{{ number_format((float) $order->total_amount, 2) }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($order->order_status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-3">No platform orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
