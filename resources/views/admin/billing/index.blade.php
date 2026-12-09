@extends('layouts.admin')

@section('title', 'Billing & Ledger')
@section('page-title', 'Wallet Top-Up Approvals & Global Ledger')

@section('content')
    <div class="row mb-3">
        <div class="col-12 d-flex flex-wrap gap-2">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                <a href="{{ route('admin.billing.index', ['status' => $key]) }}"
                   class="btn btn-sm {{ $activeStatus === $key ? 'btn-primary' : 'btn-outline-secondary bg-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Wallet Top-Up Requests</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Store</th>
                                    <th>Gateway</th>
                                    <th>Amount</th>
                                    <th>TrxID &amp; Sender</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topups as $req)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $req->tenant?->store_name }}</div>
                                            <div class="text-muted">{{ $req->tenant?->user?->email }}</div>
                                        </td>
                                        <td>{{ strtoupper(str_replace('_', ' ', $req->gateway)) }}</td>
                                        <td class="fw-bold">&#2547;{{ number_format((float) $req->amount, 2) }}</td>
                                        <td>
                                            <code>{{ $req->trx_id ?: '—' }}</code>
                                            <div class="text-muted">{{ $req->sender_number ?: '—' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $req->status === 'approved' ? 'bg-success-subtle text-success' : ($req->status === 'rejected' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                                {{ ucfirst($req->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if($req->status === 'pending')
                                                <div class="d-inline-flex gap-1">
                                                    <form method="POST" action="{{ route('admin.billing.approve', $req->id, false) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.billing.reject', $req->id, false) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-secondary small">{{ $req->admin_note }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No top-up requests found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($topups->hasPages())
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">{{ $topups->links() }}</div>
                @endif
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Platform-Wide Wallet Transactions Audit Log</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Store</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Balance After</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledger as $tx)
                                    <tr>
                                        <td>{{ $tx->created_at?->format('d M Y, h:i A') }}</td>
                                        <td class="fw-semibold">{{ $tx->tenant?->store_name }}</td>
                                        <td><span class="badge bg-secondary-subtle text-secondary">{{ strtoupper($tx->type) }}</span></td>
                                        <td>{{ $tx->description }}</td>
                                        <td class="fw-semibold">&#2547;{{ number_format((float) $tx->amount, 2) }}</td>
                                        <td class="fw-bold">&#2547;{{ number_format((float) $tx->balance_after, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No transactions recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($ledger->hasPages())
                    <div class="card-footer bg-white py-3 d-flex justify-content-end">{{ $ledger->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
