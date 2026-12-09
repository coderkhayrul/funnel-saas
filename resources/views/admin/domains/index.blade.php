@extends('layouts.admin')

@section('title', 'Custom Domains Queue')
@section('page-title', 'Custom Domains Verification Queue')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Merchant Custom Domains</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Store</th>
                                    <th>Subdomain</th>
                                    <th>Custom Domain</th>
                                    <th>Status</th>
                                    <th class="text-end">DNS Verification</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tenants as $tenant)
                                    <tr>
                                        <td class="fw-semibold">{{ $tenant->store_name }}</td>
                                        <td><code>{{ $tenant->subdomain }}.{{ config('app.central_domain') }}</code></td>
                                        <td><code class="text-primary">{{ $tenant->custom_domain }}</code></td>
                                        <td>
                                            @if($tenant->custom_domain_status === 'active')
                                                <span class="badge bg-success-subtle text-success">Active</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">Pending DNS</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                @if($tenant->custom_domain_status !== 'active')
                                                    <form method="POST" action="{{ route('admin.domains.verify', $tenant, false) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary">Verify DNS &amp; Activate</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.domains.verify', $tenant, false) }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="force" value="1">
                                                        <button type="submit" class="btn btn-sm btn-outline-success">Force Activate</button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.domains.deactivate', $tenant, false) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Deactivate</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No custom domain requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
