<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Invoices — {{ $tenant->store_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
            .a4-page-break {
                page-break-after: always;
                break-after: page;
            }
            .thermal-break {
                page-break-after: always;
                break-after: page;
            }
        }
    </style>
</head>
<body class="bg-light text-dark" x-data="{ layout: 'a4' }">
    {{-- Print Toolbar --}}
    <div class="no-print bg-dark text-white py-3 border-bottom sticky-top shadow-sm">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6 d-flex align-items-center gap-2">
                    <a href="{{ route('dashboard.orders.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left me-1"></i>Back to Orders
                    </a>
                    <span class="fw-semibold">{{ $orders->count() }} Invoice(s) Ready</span>
                </div>
                <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn" :class="layout === 'a4' ? 'btn-primary' : 'btn-outline-light'" @click="layout = 'a4'">
                            A4 Sheet (3 per page)
                        </button>
                        <button type="button" class="btn" :class="layout === 'thermal' ? 'btn-primary' : 'btn-outline-light'" @click="layout = 'thermal'">
                            80mm Thermal POS
                        </button>
                    </div>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                        <i class="bi bi-printer-fill"></i>
                        <span>Print Now</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        @if($orders->isEmpty())
            <div class="row justify-content-center">
                <div class="col-12 col-md-6">
                    <div class="alert alert-warning text-center">প্রিন্ট করার জন্য কোনো অর্ডার নির্বাচন করা হয়নি।</div>
                </div>
            </div>
        @else
            {{-- A4 3-Per-Page Layout --}}
            <div x-show="layout === 'a4'">
                @foreach($orders as $idx => $order)
                    <div class="row mb-3 {{ ($idx + 1) % 3 === 0 && ! $loop->last ? 'a4-page-break' : '' }}">
                        <div class="col-12">
                            <div class="card border border-dark-subtle shadow-none bg-white">
                                <div class="card-body p-3">
                                    <div class="row g-2 align-items-start border-bottom pb-2 mb-2">
                                        <div class="col-6">
                                            <div class="fw-bold fs-6">{{ $tenant->store_name }}</div>
                                            <div class="small text-secondary">{{ $tenant->subdomain }}.{{ config('app.central_domain') }}</div>
                                        </div>
                                        <div class="col-6 text-end">
                                            <div class="fw-bold text-primary">INVOICE: {{ $order->invoice_no }}</div>
                                            <div class="small text-secondary">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                                        </div>
                                    </div>

                                    <div class="row g-3 align-items-center small">
                                        <div class="col-12 col-md-5">
                                            <div class="fw-semibold text-secondary">Customer Details:</div>
                                            <div class="fw-bold">{{ $order->customer_name }}</div>
                                            <div>Phone: {{ $order->customer_phone }}</div>
                                            <div>Address: {{ $order->customer_address }}</div>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <div class="fw-semibold text-secondary">Order Items:</div>
                                            @foreach(($order->items ?? []) as $item)
                                                <div>
                                                    <span class="fw-semibold">{{ $item['name'] ?? 'Product' }}</span>
                                                    &times; {{ $item['qty'] ?? 1 }}
                                                    @if(!empty($item['variant']))
                                                        <span class="text-secondary">({{ $item['variant'] }})</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                            <div class="text-secondary mt-1">
                                                Subtotal: &#2547;{{ number_format((float) $order->subtotal, 2) }} |
                                                Delivery: &#2547;{{ number_format((float) $order->delivery_charge, 2) }}
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 text-md-end">
                                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-dark' }} mb-1">
                                                {{ $order->payment_status === 'paid' ? 'PAID' : 'COD PAYABLE' }}
                                            </span>
                                            <div class="h4 fw-bold mb-0">&#2547;{{ number_format((float) $order->total_amount, 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- 80mm Thermal POS Layout --}}
            <div x-show="layout === 'thermal'" x-cloak>
                @foreach($orders as $order)
                    <div class="row justify-content-center mb-4 {{ ! $loop->last ? 'thermal-break' : '' }}">
                        <div class="col-12 col-sm-6 col-md-4">
                            <div class="card border border-dark bg-white shadow-none">
                                <div class="card-body p-3 small">
                                    <div class="text-center border-bottom pb-2 mb-2">
                                        <div class="fw-bold fs-6">{{ $tenant->store_name }}</div>
                                        <div class="text-secondary">{{ $order->invoice_no }}</div>
                                        <div class="text-secondary">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                                    </div>

                                    <div class="border-bottom pb-2 mb-2">
                                        <div class="fw-bold">{{ $order->customer_name }}</div>
                                        <div>{{ $order->customer_phone }}</div>
                                        <div>{{ $order->customer_address }}</div>
                                    </div>

                                    <div class="border-bottom pb-2 mb-2">
                                        @foreach(($order->items ?? []) as $item)
                                            <div class="d-flex justify-content-between">
                                                <span>{{ $item['name'] ?? 'Item' }} &times;{{ $item['qty'] ?? 1 }}</span>
                                                <span>&#2547;{{ number_format((float) ($item['selling_price'] ?? 0), 0) }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span>Delivery:</span>
                                        <span>&#2547;{{ number_format((float) $order->delivery_charge, 0) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold fs-6 mt-1">
                                        <span>{{ $order->payment_status === 'paid' ? 'PAID:' : 'COD PAYABLE:' }}</span>
                                        <span>&#2547;{{ number_format((float) $order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
