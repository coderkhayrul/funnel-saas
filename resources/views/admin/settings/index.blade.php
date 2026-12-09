@extends('layouts.admin')

@section('title', 'Global Fraud Shield & Settings')
@section('page-title', 'Platform Settings & Fraud Blacklist')

@section('content')
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.settings.update', [], false) }}" class="d-flex flex-column gap-3">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-medium">Default Signup Bonus (&#2547;)</label>
                                <input type="number" step="0.01" name="default_signup_bonus" value="{{ old('default_signup_bonus', $settings['default_signup_bonus']) }}" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-medium">Default Per-Order Fee (&#2547;)</label>
                                <input type="number" step="0.01" name="default_per_order_fee" value="{{ old('default_per_order_fee', $settings['default_per_order_fee']) }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-medium">Central bKash Send Money Number</label>
                                <input type="text" name="bkash_send_money_number" value="{{ old('bkash_send_money_number', $settings['bkash_send_money_number']) }}" class="form-control">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-medium">Central Nagad Send Money Number</label>
                                <input type="text" name="nagad_send_money_number" value="{{ old('nagad_send_money_number', $settings['nagad_send_money_number']) }}" class="form-control">
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-medium">Central Fraud Shield API Key (Encrypted)</label>
                            <input type="password" name="central_fraud_api_key" value="{{ old('central_fraud_api_key', $settings['central_fraud_api_key']) }}" class="form-control">
                        </div>

                        <div>
                            <label class="form-label fw-medium">Global Fraud Phone Blacklist (One per line or comma-separated)</label>
                            <textarea name="blacklisted_phones" rows="5" class="form-control" placeholder="01700000000">{{ old('blacklisted_phones', $settings['blacklisted_phones']) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock-fill"></i>
                                <span>Save Platform Settings</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
