@extends('layouts.dashboard')

@section('title', 'Integrations Settings')
@section('page-title', 'ইন্টিগ্রেশন ও API সেটিংস')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white pt-3 pb-0">
                    <ul class="nav nav-tabs card-header-tabs" id="integrationsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold {{ $activeTab === 'couriers' ? 'active' : '' }}"
                                    id="couriers-tab" data-bs-toggle="tab" data-bs-target="#couriers-pane" type="button" role="tab">
                                <i class="bi bi-truck me-1"></i> Couriers
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold {{ $activeTab === 'tracking' ? 'active' : '' }}"
                                    id="tracking-tab" data-bs-toggle="tab" data-bs-target="#tracking-pane" type="button" role="tab">
                                <i class="bi bi-bullseye me-1"></i> Server-Side Tracking
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold {{ $activeTab === 'sms' ? 'active' : '' }}"
                                    id="sms-tab" data-bs-toggle="tab" data-bs-target="#sms-pane" type="button" role="tab">
                                <i class="bi bi-chat-dots-fill me-1"></i> SMS &amp; WhatsApp Alerts
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <div class="tab-content" id="integrationsTabContent">
                        {{-- Tab 1: Couriers --}}
                        <div class="tab-pane fade {{ $activeTab === 'couriers' ? 'show active' : '' }}" id="couriers-pane" role="tabpanel">
                            <form method="POST" action="{{ route('dashboard.integrations.couriers') }}" class="d-flex flex-column gap-4">
                                @csrf
                                @method('PUT')

                                <div class="alert alert-info d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-0">
                                    <div>
                                        <div class="fw-bold">Sandbox / Mock Courier Mode</div>
                                        <div class="small">লাইভ API কী ছাড়াই লোকাল টেস্টিং ও পার্সেল বুকিং সিমুলেট করতে Sandbox Mode চালু রাখুন।</div>
                                    </div>
                                    <div class="form-check form-switch fs-5 mb-0">
                                        <input type="hidden" name="sandbox_mode" value="0">
                                        <input class="form-check-input" type="checkbox" id="sandboxModeSwitch" name="sandbox_mode" value="1" @checked((bool) ($courier['sandbox_mode'] ?? true))>
                                        <label class="form-check-label small fw-semibold" for="sandboxModeSwitch">Sandbox Enabled</label>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label for="default_courier" class="form-label fw-medium">ডিফল্ট কুরিয়ার পার্টনার</label>
                                        <select id="default_courier" name="default_courier" class="form-select">
                                            <option value="steadfast" @selected(($courier['default_courier'] ?? 'steadfast') === 'steadfast')>Steadfast Courier</option>
                                            <option value="pathao" @selected(($courier['default_courier'] ?? '') === 'pathao')>Pathao Courier</option>
                                            <option value="redx" @selected(($courier['default_courier'] ?? '') === 'redx')>RedX Courier</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-4">
                                    {{-- Steadfast --}}
                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-3">
                                            <div class="fw-bold d-flex align-items-center gap-2">
                                                <i class="bi bi-box-seam text-success"></i>
                                                <span>Steadfast Courier</span>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">API Key</label>
                                                <input type="text" name="steadfast_api_key" value="{{ old('steadfast_api_key', $courier['steadfast']['api_key'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Secret Key</label>
                                                <input type="password" name="steadfast_secret_key" value="{{ old('steadfast_secret_key', $courier['steadfast']['secret_key'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Pathao --}}
                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-2">
                                            <div class="fw-bold d-flex align-items-center gap-2 mb-1">
                                                <i class="bi bi-bicycle text-danger"></i>
                                                <span>Pathao Courier</span>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Client ID</label>
                                                <input type="text" name="pathao_client_id" value="{{ old('pathao_client_id', $courier['pathao']['client_id'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Client Secret</label>
                                                <input type="password" name="pathao_client_secret" value="{{ old('pathao_client_secret', $courier['pathao']['client_secret'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label small fw-medium">Username</label>
                                                    <input type="text" name="pathao_username" value="{{ old('pathao_username', $courier['pathao']['username'] ?? '') }}" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-medium">Store ID</label>
                                                    <input type="text" name="pathao_store_id" value="{{ old('pathao_store_id', $courier['pathao']['store_id'] ?? '') }}" class="form-control form-control-sm">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Password</label>
                                                <input type="password" name="pathao_password" value="{{ old('pathao_password', $courier['pathao']['password'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- RedX --}}
                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-3">
                                            <div class="fw-bold d-flex align-items-center gap-2">
                                                <i class="bi bi-truck text-primary"></i>
                                                <span>RedX Courier</span>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">API Access Token</label>
                                                <textarea rows="4" name="redx_access_token" class="form-control form-control-sm">{{ old('redx_access_token', $courier['redx']['access_token'] ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        <span>Save Courier Credentials</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Tab 2: Server-Side Tracking --}}
                        <div class="tab-pane fade {{ $activeTab === 'tracking' ? 'show active' : '' }}" id="tracking-pane" role="tabpanel">
                            <form method="POST" action="{{ route('dashboard.integrations.tracking') }}" class="d-flex flex-column gap-4">
                                @csrf
                                @method('PUT')

                                <div class="row g-4">
                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-2">
                                            <div class="fw-bold text-primary mb-1"><i class="bi bi-meta me-1"></i>Meta Pixel &amp; CAPI</div>
                                            <div>
                                                <label class="form-label small fw-medium">Meta Pixel ID</label>
                                                <input type="text" name="meta_pixel_id" value="{{ old('meta_pixel_id', $tracking['meta_pixel_id'] ?? '') }}" class="form-control form-control-sm" placeholder="e.g. 123456789012345">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Conversions API Access Token</label>
                                                <textarea rows="3" name="meta_capi_token" class="form-control form-control-sm">{{ old('meta_capi_token', $tracking['meta_capi_token'] ?? '') }}</textarea>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Test Event Code (Optional)</label>
                                                <input type="text" name="meta_test_event_code" value="{{ old('meta_test_event_code', $tracking['meta_test_event_code'] ?? '') }}" class="form-control form-control-sm" placeholder="TEST12345">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-2">
                                            <div class="fw-bold text-dark mb-1"><i class="bi bi-tiktok me-1"></i>TikTok Events API</div>
                                            <div>
                                                <label class="form-label small fw-medium">TikTok Pixel ID</label>
                                                <input type="text" name="tiktok_pixel_id" value="{{ old('tiktok_pixel_id', $tracking['tiktok_pixel_id'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Events API Access Token</label>
                                                <textarea rows="3" name="tiktok_access_token" class="form-control form-control-sm">{{ old('tiktok_access_token', $tracking['tiktok_access_token'] ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-4">
                                        <div class="border rounded-3 p-3 h-100 bg-light d-flex flex-column gap-2">
                                            <div class="fw-bold text-warning-emphasis mb-1"><i class="bi bi-google me-1"></i>Google Analytics 4 (GA4)</div>
                                            <div>
                                                <label class="form-label small fw-medium">Measurement ID</label>
                                                <input type="text" name="ga4_measurement_id" value="{{ old('ga4_measurement_id', $tracking['ga4_measurement_id'] ?? '') }}" class="form-control form-control-sm" placeholder="G-XXXXXXXXXX">
                                            </div>
                                            <div>
                                                <label class="form-label small fw-medium">Measurement Protocol API Secret</label>
                                                <input type="password" name="ga4_api_secret" value="{{ old('ga4_api_secret', $tracking['ga4_api_secret'] ?? '') }}" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>Save Tracking Config</span>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Tab 3: SMS & WhatsApp Alerts --}}
                        <div class="tab-pane fade {{ $activeTab === 'sms' ? 'show active' : '' }}" id="sms-pane" role="tabpanel">
                            <form method="POST" action="{{ route('dashboard.integrations.sms') }}" class="d-flex flex-column gap-4">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label for="sms_provider" class="form-label fw-medium">SMS Gateway Provider</label>
                                        <select id="sms_provider" name="provider" class="form-select">
                                            <option value="sandbox" @selected(($sms['provider'] ?? 'sandbox') === 'sandbox')>Log / Sandbox Mode</option>
                                            <option value="bulksmsbd" @selected(($sms['provider'] ?? '') === 'bulksmsbd')>BulkSMSBD</option>
                                            <option value="greenweb" @selected(($sms['provider'] ?? '') === 'greenweb')>GreenWeb BD</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label for="sms_api_key" class="form-label fw-medium">API Key / Token</label>
                                        <input id="sms_api_key" type="password" name="api_key" value="{{ old('api_key', $sms['api_key'] ?? '') }}" class="form-control">
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label for="sms_sender_id" class="form-label fw-medium">Sender ID</label>
                                        <input id="sms_sender_id" type="text" name="sender_id" value="{{ old('sender_id', $sms['sender_id'] ?? '') }}" class="form-control" placeholder="88096176...">
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between bg-light">
                                            <div>
                                                <div class="fw-semibold">Auto Order Confirmation SMS</div>
                                                <div class="small text-secondary">অর্ডার কনফার্ম হলেই কাস্টমারকে অটোমেটিক SMS পাঠান</div>
                                            </div>
                                            <div class="form-check form-switch fs-5 mb-0">
                                                <input type="hidden" name="auto_confirm_sms" value="0">
                                                <input class="form-check-input" type="checkbox" name="auto_confirm_sms" value="1" @checked((bool) ($sms['auto_confirm_sms'] ?? true))>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between bg-light">
                                            <div>
                                                <div class="fw-semibold">Auto WhatsApp Order Alert</div>
                                                <div class="small text-secondary">অর্ডার তৈরি হলেই WhatsApp কনফার্মেশন নোটিফিকেশন লগ/কিউ করুন</div>
                                            </div>
                                            <div class="form-check form-switch fs-5 mb-0">
                                                <input type="hidden" name="auto_confirm_whatsapp" value="0">
                                                <input class="form-check-input" type="checkbox" name="auto_confirm_whatsapp" value="1" @checked((bool) ($sms['auto_confirm_whatsapp'] ?? false))>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>Save Notification Settings</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
