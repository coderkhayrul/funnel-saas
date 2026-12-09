@extends('layouts.dashboard')

@section('title', 'Orders Management')
@section('page-title', 'অর্ডার ম্যানেজমেন্ট ও কুরিয়ার বুকিং')

@section('content')
    @php
        $tabs = [
            'all' => 'All',
            \App\Models\Order::STATUS_PENDING => 'Pending',
            \App\Models\Order::STATUS_CONFIRMED => 'Confirmed',
            \App\Models\Order::STATUS_READY_TO_SHIP => 'Ready to Ship',
            \App\Models\Order::STATUS_SHIPPED => 'Shipped',
            \App\Models\Order::STATUS_DELIVERED => 'Delivered',
            \App\Models\Order::STATUS_RETURNED => 'Returned',
            \App\Models\Order::STATUS_CANCELLED => 'Cancelled',
        ];
    @endphp

    <div x-data="{
        selectedIds: [],
        allIds: @js($orders->pluck('id')->values()->all()),
        toggleAll(checked) {
            this.selectedIds = checked ? [...this.allIds] : [];
        },
        openPrintSelected() {
            if (this.selectedIds.length === 0) {
                return;
            }
            const url = @js(route('dashboard.orders.print-invoices')) + '?ids=' + this.selectedIds.join(',');
            window.open(url, '_blank');
        }
    }">
        {{-- Status Filter Tabs --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tabs as $key => $label)
                        <a href="{{ route('dashboard.orders.index', array_filter(['status' => $key, 'search' => $search])) }}"
                           class="btn btn-sm d-inline-flex align-items-center gap-2 {{ $activeStatus === $key ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
                            <span>{{ $label }}</span>
                            <span class="badge {{ $activeStatus === $key ? 'bg-white text-primary' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $counts[$key] ?? 0 }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Search & Bulk Action Toolbar --}}
        <div class="row g-3 align-items-center mb-4">
            <div class="col-12 col-xl-4">
                <form method="GET" action="{{ route('dashboard.orders.index') }}" class="d-flex gap-2">
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="ইনভয়েস, ফোন বা ক্রেতার নাম খুঁজুন...">
                    </div>
                    <button type="submit" class="btn btn-outline-secondary">Search</button>
                </form>
            </div>

            <div class="col-12 col-xl-8 d-flex flex-wrap justify-content-xl-end align-items-center gap-2">
                <form method="POST" action="{{ route('dashboard.orders.bulk-status') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <template x-for="id in selectedIds" :key="'st-' + id">
                        <input type="hidden" name="order_ids[]" :value="id">
                    </template>
                    <select name="order_status" class="form-select form-select-sm" :disabled="selectedIds.length === 0" required>
                        <option value="">Bulk Status...</option>
                        @foreach($tabs as $key => $label)
                            @if($key !== 'all')
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endif
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap" :disabled="selectedIds.length === 0">
                        Apply (<span x-text="selectedIds.length"></span>)
                    </button>
                </form>

                <form method="POST" action="{{ route('dashboard.orders.bulk-courier') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <template x-for="id in selectedIds" :key="'cr-' + id">
                        <input type="hidden" name="order_ids[]" :value="id">
                    </template>
                    <select name="courier" class="form-select form-select-sm" :disabled="selectedIds.length === 0">
                        <option value="steadfast" @selected($defaultCourier === 'steadfast')>Steadfast</option>
                        <option value="pathao" @selected($defaultCourier === 'pathao')>Pathao</option>
                        <option value="redx" @selected($defaultCourier === 'redx')>RedX</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-success text-nowrap d-inline-flex align-items-center gap-1" :disabled="selectedIds.length === 0">
                        <i class="bi bi-truck"></i>
                        <span>Send to Courier</span>
                    </button>
                </form>

                <button type="button"
                        @click="openPrintSelected()"
                        :disabled="selectedIds.length === 0"
                        class="btn btn-sm btn-dark d-inline-flex align-items-center gap-1 text-nowrap">
                    <i class="bi bi-printer-fill"></i>
                    <span>Print Selected Invoices</span>
                </button>
            </div>
        </div>

        {{-- Orders Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th style="width: 36px;">
                                            <input type="checkbox" class="form-check-input" @change="toggleAll($event.target.checked)">
                                        </th>
                                        <th>Invoice</th>
                                        <th>Customer</th>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Fraud Shield / Score</th>
                                        <th>Courier &amp; Consignment</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @forelse($orders as $order)
                                        @php
                                            $scoreInfo = $fraudScores[$order->id] ?? ['delivery_success_rate' => 100, 'risk_level' => 'low'];
                                            $successRate = $scoreInfo['delivery_success_rate'];
                                            $risk = $scoreInfo['risk_level'];
                                            $riskBadge = match($risk) {
                                                'high' => 'bg-danger-subtle text-danger',
                                                'medium' => 'bg-warning-subtle text-warning',
                                                default => 'bg-success-subtle text-success',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input" value="{{ $order->id }}" x-model.number="selectedIds">
                                            </td>
                                            <td>
                                                <div class="fw-bold text-primary">{{ $order->invoice_no }}</div>
                                                <div class="text-muted">{{ $order->created_at?->format('d M, h:i A') }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $order->customer_name }}</div>
                                                <div>{{ $order->customer_phone }}</div>
                                                <div class="text-muted text-truncate" style="max-width: 180px;">{{ $order->customer_address }}</div>
                                            </td>
                                            <td>
                                                @foreach(($order->items ?? []) as $item)
                                                    <div class="fw-medium">{{ $item['name'] ?? 'Item' }} &times; {{ $item['qty'] ?? 1 }}</div>
                                                    @if(!empty($item['variant']))
                                                        <div class="text-muted">{{ $item['variant'] }}</div>
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                <div class="fw-bold">&#2547;{{ number_format((float) $order->total_amount, 2) }}</div>
                                                <div class="text-muted">Ship: &#2547;{{ number_format((float) $order->delivery_charge, 0) }}</div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1">
                                                    <span class="badge {{ $riskBadge }}">
                                                        {{ number_format((float) $successRate, 0) }}% Delivery
                                                    </span>
                                                    <form method="POST" action="{{ route('dashboard.orders.fraud-refresh', $order) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-link btn-sm p-0 text-secondary" title="Refresh Score">
                                                            <i class="bi bi-arrow-clockwise"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                                <div class="text-muted">{{ ucfirst($risk) }} Risk</div>
                                            </td>
                                            <td>
                                                @if($order->consignment_id)
                                                    <div class="d-flex flex-column gap-1">
                                                        <span class="badge bg-info-subtle text-info align-self-start">
                                                            <i class="bi bi-truck me-1"></i>{{ strtoupper((string) $order->courier_name) }}
                                                        </span>
                                                        <code class="small">{{ $order->consignment_id }}</code>
                                                    </div>
                                                @else
                                                    <form method="POST" action="{{ route('dashboard.orders.courier', $order) }}" class="d-inline-flex align-items-center gap-1">
                                                        @csrf
                                                        <input type="hidden" name="courier" value="{{ $defaultCourier }}">
                                                        <button type="submit" class="btn btn-sm btn-outline-success text-nowrap d-inline-flex align-items-center gap-1">
                                                            <i class="bi bi-send-fill"></i>
                                                            <span>Send to Courier</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('dashboard.orders.update-status', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                        @foreach($tabs as $key => $label)
                                                            @if($key !== 'all')
                                                                <option value="{{ $key }}" @selected($order->order_status === $key)>{{ $label }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('dashboard.orders.print-invoices', ['ids' => $order->id]) }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="btn btn-sm btn-outline-dark"
                                                   title="Print Invoice">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-secondary py-5">
                                                এই ক্যাটাগরিতে কোনো অর্ডার পাওয়া যায়নি।
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($orders->hasPages())
                        <div class="card-footer bg-white py-3 d-flex justify-content-end">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
