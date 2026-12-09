@extends('layouts.dashboard')

@section('title', 'Net Profit & ROAS Analytics')
@section('page-title', 'নিট প্রফিট ও ROAS অ্যানালিটিক্স')

@section('content')
    {{-- Date Range Filter Bar --}}
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12 col-lg-6 d-flex flex-wrap gap-2">
            @foreach(['today' => 'Today', '7days' => 'Last 7 Days', 'month' => 'This Month'] as $key => $label)
                <a href="{{ route('dashboard.analytics.index', ['range' => $key]) }}"
                   class="btn btn-sm {{ $range === $key ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="col-12 col-lg-6">
            <form method="GET" action="{{ route('dashboard.analytics.index') }}" class="d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                <input type="hidden" name="range" value="custom">
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" style="max-width: 150px;" required>
                <span class="small text-secondary">to</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" style="max-width: 150px;" required>
                <button type="submit" class="btn btn-sm btn-dark">Filter</button>
            </form>
        </div>
    </div>

    {{-- KPI Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Gross Revenue ({{ $totalOrders }} Orders)</div>
                    <div class="h3 fw-bold text-primary mb-1">&#2547;{{ number_format($grossRevenue, 2) }}</div>
                    <div class="small text-secondary">Excluding cancelled &amp; returned</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Product COGS + Delivery + Loss</div>
                    <div class="h3 fw-bold text-dark mb-1">&#2547;{{ number_format($cogs + $deliveryCharges + $returnLoss, 2) }}</div>
                    <div class="small text-secondary">
                        COGS: &#2547;{{ number_format($cogs, 0) }} | Ship: &#2547;{{ number_format($deliveryCharges, 0) }} | Loss: &#2547;{{ number_format($returnLoss, 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">Total Ad Spend (BDT)</div>
                    <div class="h3 fw-bold text-warning-emphasis mb-1">&#2547;{{ number_format($adSpendBdt, 2) }}</div>
                    <div class="small text-secondary">ROAS: <strong class="text-dark">{{ number_format($roas, 2) }}x</strong></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm {{ $netProfit >= 0 ? 'bg-success text-white' : 'bg-danger text-white' }}">
                <div class="card-body">
                    <div class="small opacity-75 fw-medium mb-1">True Net Profit</div>
                    <div class="h3 fw-bold mb-1">&#2547;{{ number_format($netProfit, 2) }}</div>
                    <div class="small opacity-75">Revenue &minus; COGS &minus; Delivery &minus; Return &minus; Ads</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Log Daily Ad Spend Form --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100"
                 x-data="{
                     usd: 20,
                     rate: 120,
                     get bdt() { return (Number(this.usd || 0) * Number(this.rate || 0)).toFixed(2); }
                 }">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-megaphone-fill text-primary me-2"></i>দৈনিক অ্যাড খরচ যোগ করুন</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dashboard.analytics.ad-spend.store') }}" class="d-flex flex-column gap-3">
                        @csrf

                        <div>
                            <label class="form-label small fw-medium">তারিখ</label>
                            <input type="date" name="spend_date" value="{{ old('spend_date', now()->toDateString()) }}" class="form-control form-control-sm" required>
                        </div>

                        <div>
                            <label class="form-label small fw-medium">অ্যাড প্ল্যাটফর্ম</label>
                            <select name="platform" class="form-select form-select-sm" required>
                                <option value="meta">Meta (Facebook / Instagram)</option>
                                <option value="tiktok">TikTok Ads</option>
                                <option value="google">Google / YouTube Ads</option>
                            </select>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-medium">খরচ ($ USD)</label>
                                <input type="number" step="0.01" min="0.01" name="usd_amount" x-model.number="usd" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-medium">ডলার রেট (&#2547;)</label>
                                <input type="number" step="0.01" min="1" name="exchange_rate" x-model.number="rate" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="alert alert-light border py-2 px-3 small mb-0 d-flex justify-content-between align-items-center">
                            <span>মোট টাকা (BDT):</span>
                            <strong class="text-primary fs-6" x-text="'৳' + Number(bdt).toLocaleString()"></strong>
                        </div>

                        <div>
                            <label class="form-label small fw-medium">নোট (ঐচ্ছিক)</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="ক্যাম্পেইনের নাম...">
                        </div>

                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>Save Ad Spend</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Daily Profit Breakdown Table --}}
        <div class="col-12 col-lg-8 d-flex flex-column gap-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Daily Profit Breakdown</h2>
                    <span class="small text-secondary">{{ $startDate }} — {{ $endDate }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                    <th>COGS + Ship</th>
                                    <th>Ad Spend</th>
                                    <th>Net Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyBreakdown as $row)
                                    <tr>
                                        <td class="fw-semibold">{{ $row['date'] }}</td>
                                        <td>{{ $row['orders_count'] }}</td>
                                        <td>&#2547;{{ number_format($row['revenue'], 0) }}</td>
                                        <td>&#2547;{{ number_format($row['cogs'] + $row['delivery'] + $row['return_loss'], 0) }}</td>
                                        <td class="text-warning-emphasis">&#2547;{{ number_format($row['ad_spend'], 0) }}</td>
                                        <td class="fw-bold {{ $row['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                            &#2547;{{ number_format($row['net_profit'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-4">এই সময়সীমায় কোনো ডেটা নেই।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Logged Ad Spend History</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Platform</th>
                                    <th>USD</th>
                                    <th>Rate</th>
                                    <th>BDT</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($adSpends as $spend)
                                    <tr>
                                        <td>{{ $spend->spend_date?->format('d M Y') }}</td>
                                        <td><span class="badge bg-secondary-subtle text-secondary">{{ strtoupper($spend->platform) }}</span></td>
                                        <td>${{ number_format((float) $spend->usd_amount, 2) }}</td>
                                        <td>&#2547;{{ number_format((float) $spend->exchange_rate, 2) }}</td>
                                        <td class="fw-bold">&#2547;{{ number_format((float) $spend->bdt_amount, 2) }}</td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('dashboard.analytics.ad-spend.destroy', $spend) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-3">কোনো বিজ্ঞাপন খরচ যোগ করা হয়নি।</td>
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
