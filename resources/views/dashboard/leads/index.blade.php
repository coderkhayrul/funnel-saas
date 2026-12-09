@extends('layouts.dashboard')

@section('title', 'Incomplete Leads Recovery')
@section('page-title', 'ইনকমপ্লিট লিড রিকভারি')

@section('content')
    @php
        $tabs = [
            'abandoned' => 'Abandoned',
            'called' => 'Called',
            'converted' => 'Converted',
        ];
    @endphp

    <div x-data="{
        convertAction: '',
        leadName: '',
        leadPhone: '',
        leadAddress: '',
        leadZone: 'inside_dhaka',
        openConvertModal(action, name, phone, address, zone) {
            this.convertAction = action;
            this.leadName = name || '';
            this.leadPhone = phone || '';
            this.leadAddress = address || '';
            this.leadZone = zone || 'inside_dhaka';
        }
    }">
        {{-- Status Tabs & Search --}}
        <div class="row g-3 align-items-center mb-4">
            <div class="col-12 col-lg-6">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($tabs as $key => $label)
                        <a href="{{ route('dashboard.leads.index', array_filter(['status' => $key, 'search' => $search])) }}"
                           class="btn btn-sm d-inline-flex align-items-center gap-2 {{ $activeStatus === $key ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
                            <span>{{ $label }}</span>
                            <span class="badge {{ $activeStatus === $key ? 'bg-white text-primary' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $counts[$key] ?? 0 }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <form method="GET" action="{{ route('dashboard.leads.index') }}" class="d-flex gap-2 justify-content-lg-end">
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                    <div class="input-group" style="max-width: 340px;">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="নাম বা মোবাইল নম্বর খুঁজুন...">
                    </div>
                    <button type="submit" class="btn btn-outline-secondary">Search</button>
                </form>
            </div>
        </div>

        {{-- Leads Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Address</th>
                                        <th>Cart Info</th>
                                        <th>Captured</th>
                                        <th class="text-end">Recovery Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @forelse($leads as $lead)
                                        @php
                                            $cart = $lead->cart_snapshot ?? [];
                                            $waDigits = str_starts_with($lead->customer_phone, '88') ? $lead->customer_phone : '88' . $lead->customer_phone;
                                            $productTitle = $lead->funnelPage?->product?->name ?? ($lead->funnelPage?->title ?? 'আমাদের পণ্য');
                                            $waMessage = urlencode("আসসালামু আলাইকুম {$lead->customer_name}, আপনি আমাদের পেজে \"{$productTitle}\" অর্ডার করার চেষ্টা করেছিলেন। অর্ডারটি কনফার্ম করতে সাহায্য করতে পারি?");
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $lead->customer_name ?: 'Unknown Visitor' }}</div>
                                                <div class="text-primary fw-medium">{{ $lead->customer_phone }}</div>
                                            </td>
                                            <td>
                                                <div class="text-secondary text-truncate" style="max-width: 220px;">
                                                    {{ $lead->customer_address ?: 'ঠিকানা দেওয়া হয়নি' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if(!empty($cart['bundle']['label']))
                                                    <div class="fw-medium">{{ $cart['bundle']['label'] }}</div>
                                                @else
                                                    <div class="fw-medium">{{ $productTitle }}</div>
                                                @endif
                                                @if(!empty($cart['total']))
                                                    <div class="text-success fw-semibold">&#2547;{{ number_format((float) $cart['total'], 0) }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>{{ $lead->created_at?->diffForHumans() }}</div>
                                                <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($lead->status) }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-1">
                                                    <a href="tel:{{ $lead->customer_phone }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" title="Call Customer">
                                                        <i class="bi bi-telephone-fill"></i>
                                                        <span>Call</span>
                                                    </a>

                                                    <a href="https://wa.me/{{ $waDigits }}?text={{ $waMessage }}"
                                                       target="_blank"
                                                       rel="noopener"
                                                       class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1"
                                                       title="WhatsApp Follow-up">
                                                        <i class="bi bi-whatsapp"></i>
                                                        <span>WhatsApp</span>
                                                    </a>

                                                    @if($lead->status !== \App\Models\IncompleteLead::STATUS_CALLED && $lead->status !== \App\Models\IncompleteLead::STATUS_CONVERTED)
                                                        <form method="POST" action="{{ route('dashboard.leads.called', $lead) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Mark as Called">
                                                                <i class="bi bi-check2"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if($lead->status !== \App\Models\IncompleteLead::STATUS_CONVERTED)
                                                        <button type="button"
                                                                class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#convertLeadModal"
                                                                @click="openConvertModal(
                                                                    @js(route('dashboard.leads.convert', $lead)),
                                                                    @js($lead->customer_name ?? ''),
                                                                    @js($lead->customer_phone),
                                                                    @js($lead->customer_address ?? ''),
                                                                    @js($cart['delivery_zone'] ?? 'inside_dhaka')
                                                                )">
                                                            <i class="bi bi-bag-plus-fill"></i>
                                                            <span>Convert to Order</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-secondary py-5">
                                                এই ট্যাবে কোনো লিড পাওয়া যায়নি।
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($leads->hasPages())
                        <div class="card-footer bg-white py-3 d-flex justify-content-end">
                            {{ $leads->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Convert Lead to Order Modal --}}
        <div class="modal fade" id="convertLeadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h2 class="modal-title h6 fw-bold">
                            <i class="bi bi-bag-check-fill text-primary me-2"></i>Convert Lead to Confirmed Order
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" :action="convertAction">
                        @csrf
                        <div class="modal-body d-flex flex-column gap-3">
                            <div>
                                <label class="form-label fw-medium">Customer Name</label>
                                <input type="text" name="customer_name" x-model="leadName" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label fw-medium">Mobile Number</label>
                                <input type="tel" name="customer_phone" x-model="leadPhone" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label fw-medium">Delivery Address</label>
                                <textarea name="customer_address" x-model="leadAddress" rows="2" class="form-control" required></textarea>
                            </div>
                            <div>
                                <label class="form-label fw-medium">Delivery Zone</label>
                                <select name="delivery_zone" x-model="leadZone" class="form-select">
                                    <option value="inside_dhaka">Inside Dhaka</option>
                                    <option value="outside_dhaka">Outside Dhaka</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Create Order</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
