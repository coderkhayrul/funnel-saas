@extends('layouts.dashboard')

@section('title', 'Staff & RBAC Management')
@section('page-title', 'টিম ও স্টাফ পারমিশন (RBAC)')

@section('content')
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12 col-md-8">
            <p class="text-secondary small mb-0">
                আপনার স্টোর পরিচালনার জন্য ম্যানেজার বা অর্ডার মডারেটর যুক্ত করুন এবং নির্দিষ্ট সেকশনের পারমিশন দিন।
            </p>
        </div>
        <div class="col-12 col-md-4 d-flex justify-content-md-end">
            <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#inviteStaffModal">
                <i class="bi bi-person-plus-fill"></i>
                <span>Invite / Add Staff</span>
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h2 class="h6 fw-bold mb-0">Store Team Members</h2>
                    <span class="badge bg-primary-subtle text-primary">{{ $staffMembers->count() }} Staff</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Staff Member</th>
                                    <th>Role &amp; Permissions</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staffMembers as $member)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $member->user?->name }}</div>
                                            <div class="text-secondary">{{ $member->user?->email }}</div>
                                            @if($member->user?->phone)
                                                <div class="text-muted">{{ $member->user?->phone }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('dashboard.staff.update', $member) }}" class="d-flex flex-column gap-2">
                                                @csrf
                                                @method('PUT')
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <select name="role" class="form-select form-select-sm" style="max-width: 150px;">
                                                        <option value="manager" @selected($member->role === 'manager')>Manager</option>
                                                        <option value="moderator" @selected($member->role === 'moderator')>Order Moderator</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">Save Permissions</button>
                                                </div>

                                                <div class="d-flex flex-wrap gap-3">
                                                    @foreach($availablePermissions as $permKey => $permLabel)
                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input"
                                                                   type="checkbox"
                                                                   name="permissions[]"
                                                                   value="{{ $permKey }}"
                                                                   id="perm_{{ $member->id }}_{{ $permKey }}"
                                                                   @checked(in_array($permKey, $member->permissions ?? [], true))>
                                                            <label class="form-check-label" for="perm_{{ $member->id }}_{{ $permKey }}">
                                                                {{ $permLabel }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('dashboard.staff.destroy', $member) }}" onsubmit="return confirm('আপনি কি এই স্টাফ মেম্বারকে সরাতে চান?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary py-5">
                                            এখনো কোনো স্টাফ মেম্বার যুক্ত করা হয়নি।
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Invite Staff Modal --}}
    <div class="modal fade" id="inviteStaffModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h2 class="modal-title h6 fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>নতুন স্টাফ মেম্বার যুক্ত করুন</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('dashboard.staff.store') }}">
                    @csrf
                    <div class="modal-body d-flex flex-column gap-3">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-medium">নাম <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-medium">রোল</label>
                                <select name="role" class="form-select form-select-sm" required>
                                    <option value="moderator">Order Moderator</option>
                                    <option value="manager">Manager</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-medium">ইমেইল <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-medium">মোবাইল নম্বর</label>
                                <input type="tel" name="phone" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-medium">পাসওয়ার্ড (নতুন ইউজারের জন্য) <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="8" required>
                        </div>

                        <div>
                            <div class="form-label small fw-medium mb-2">পারমিশনসমূহ নির্বাচন করুন:</div>
                            <div class="d-flex flex-column gap-2">
                                @foreach($availablePermissions as $permKey => $permLabel)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permKey }}" id="invite_perm_{{ $permKey }}" @checked(in_array($permKey, ['manage_orders', 'manage_leads'], true))>
                                        <label class="form-check-label small" for="invite_perm_{{ $permKey }}">{{ $permLabel }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Staff Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
