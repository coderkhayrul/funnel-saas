@extends('layouts.storefront')

@section('title', 'অর্ডার কনফার্মেশন — ' . $order->invoice_no)

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="card-header bg-success text-white py-4 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle p-3 mb-2">
                                <i class="bi bi-check-lg fs-2"></i>
                            </div>
                            <h1 class="h3 fw-bold mb-1">ধন্যবাদ! আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে</h1>
                            <p class="mb-0 opacity-75">ইনভয়েস নম্বর: <strong class="text-white">{{ $order->invoice_no }}</strong></p>
                        </div>

                        <div class="card-body p-4 p-lg-5 d-flex flex-column gap-4">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="border rounded-3 p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">ক্রেতার তথ্য</div>
                                        <div class="fw-bold">{{ $order->customer_name }}</div>
                                        <div class="small">{{ $order->customer_phone }}</div>
                                        <div class="small text-secondary mt-1">{{ $order->customer_address }}</div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="border rounded-3 p-3 bg-light h-100">
                                        <div class="small text-secondary mb-1">অর্ডার সামারি</div>
                                        <div class="d-flex justify-content-between small">
                                            <span>সাবটোটাল:</span>
                                            <span>&#2547;{{ number_format((float) $order->subtotal, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span>ডেলিভারি চার্জ:</span>
                                            <span>&#2547;{{ number_format((float) $order->delivery_charge, 2) }}</span>
                                        </div>
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between fw-bold fs-5 text-success">
                                            <span>মোট প্রদেয়:</span>
                                            <span>&#2547;{{ number_format((float) $order->total_amount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if(!empty($order->items))
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0 small">
                                        <thead class="table-light">
                                            <tr>
                                                <th>পণ্য / প্যাকেজ</th>
                                                <th class="text-center">পরিমাণ</th>
                                                <th class="text-end">মূল্য</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->items as $item)
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold">{{ $item['name'] ?? '' }}</div>
                                                        @if(!empty($item['bundle_label']))
                                                            <div class="text-secondary">{{ $item['bundle_label'] }}</div>
                                                        @endif
                                                        @if(!empty($item['variant']))
                                                            <div class="text-primary">Variant: {{ $item['variant'] }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ $item['qty'] ?? 1 }}</td>
                                                    <td class="text-end fw-semibold">&#2547;{{ number_format((float) ($item['selling_price'] ?? 0), 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 pt-2 border-top">
                                <span class="small text-secondary">
                                    <i class="bi bi-telephone-outbound text-primary me-1"></i>
                                    শীঘ্রই আমাদের প্রতিনিধি আপনার সাথে যোগাযোগ করবেন।
                                </span>
                                <a href="{{ url('/') }}" class="btn btn-outline-primary">
                                    স্টোরে ফিরে যান
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @php
        $trackingEventId = session('tracking_event_id');
    @endphp
    @if($trackingEventId)
        <script>
            (function () {
                const eventId = @js($trackingEventId);
                const total = @js((float) $order->total_amount);
                const invoice = @js($order->invoice_no);

                if (typeof window.fbq === 'function') {
                    window.fbq('track', 'Purchase', { value: total, currency: 'BDT', order_id: invoice }, { eventID: eventId });
                }
                if (window.ttq && typeof window.ttq.track === 'function') {
                    window.ttq.track('CompletePayment', { value: total, currency: 'BDT', order_id: invoice }, { event_id: eventId });
                }
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'purchase', { transaction_id: invoice, value: total, currency: 'BDT' });
                }
            })();
        </script>
    @endif
@endpush
