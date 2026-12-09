@extends('layouts.dashboard')

@section('title', 'UddoktaPay Sandbox Checkout')
@section('page-title', 'UddoktaPay Sandbox Checkout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white py-3 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-credit-card-2-front text-success"></i>
                        <span>UddoktaPay Sandbox</span>
                    </span>
                    <span class="badge bg-warning text-dark">Sandbox Mode</span>
                </div>
                <div class="card-body p-4 d-flex flex-column gap-3">
                    <div class="bg-light border rounded p-3 d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Store:</span>
                            <span class="fw-semibold">{{ $tenant->store_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Reference:</span>
                            <code>{{ $topupRequest->trx_id }}</code>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Amount:</span>
                            <span class="fw-bold text-success fs-5">&#2547;{{ number_format((float) $topupRequest->amount, 2) }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('dashboard.wallet.uddoktapay.callback', $topupRequest) }}">
                        @csrf
                        <input type="hidden" name="status" value="COMPLETED">
                        <input type="hidden" name="transaction_id" value="{{ $topupRequest->trx_id }}">
                        <input type="hidden" name="sender_number" value="{{ auth()->user()?->phone ?? '01700000000' }}">

                        <button type="submit" class="btn btn-success btn-lg w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Complete Sandbox Payment</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('dashboard.wallet.uddoktapay.callback', $topupRequest) }}">
                        @csrf
                        <input type="hidden" name="status" value="CANCELLED">
                        <button type="submit" class="btn btn-outline-danger w-100">
                            Cancel Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
