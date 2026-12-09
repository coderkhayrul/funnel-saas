@extends('layouts.admin')

@section('title', 'Funnel Templates CMS')
@section('page-title', 'Central Funnel Templates CMS')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">15 Bangla Templates Registry</h2>
                    <span class="badge bg-primary-subtle text-primary">{{ $templates->count() }} Templates</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name &amp; Slug</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($templates as $tpl)
                                    <tr>
                                        <td>{{ $tpl->id }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $tpl->name }}</div>
                                            <code>{{ $tpl->slug }}</code>
                                        </td>
                                        <td>{{ $tpl->category }}</td>
                                        <td>
                                            <span class="badge {{ $tpl->is_digital ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $tpl->is_digital ? 'Digital' : 'Physical' }}
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.templates.toggle', $tpl, false) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $tpl->is_active ? 'btn-success-subtle text-success border-success-subtle' : 'btn-danger-subtle text-danger border-danger-subtle' }} border">
                                                    {{ $tpl->is_active ? 'Active' : 'Disabled' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.templates.edit', $tpl) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil-square me-1"></i>Edit JSON
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
