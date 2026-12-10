<?php

namespace App\Domains\Tenant\Services;

use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StaffManagementService
{
    /**
     * List all staff members assigned to the tenant.
     *
     * @return Collection<int, TenantStaff>
     */
    public function listStaff(Tenant $tenant): Collection
    {
        return TenantStaff::query()
            ->with('user')
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->get();
    }

    /**
     * Invite or attach a user as a store staff member with granular permissions.
     *
     * @param  array<string, mixed>  $data
     */
    public function inviteStaff(Tenant $tenant, array $data): TenantStaff
    {
        return DB::transaction(function () use ($tenant, $data): TenantStaff {
            $email = strtolower(trim((string) $data['email']));

            $user = User::query()->where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => trim((string) $data['name']),
                    'email' => $email,
                    'phone' => ! empty($data['phone']) ? trim((string) $data['phone']) : null,
                    'password' => $data['password'],
                ]);
            }

            if ((int) $user->id === (int) $tenant->user_id) {
                throw new InvalidArgumentException('Store owner already has full permissions.');
            }

            $permissions = array_values(array_intersect(
                array_keys(TenantStaff::AVAILABLE_PERMISSIONS),
                $data['permissions'] ?? []
            ));

            $staff = TenantStaff::withoutGlobalScope('tenant')
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $user->id)
                ->first() ?? new TenantStaff();

            $staff->forceFill([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'role' => $data['role'] ?? TenantStaff::ROLE_MODERATOR,
                'permissions' => $permissions,
            ])->save();

            return $staff;
        });
    }

    /**
     * Update an existing staff member's role and permissions.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStaff(TenantStaff $staff, array $data): TenantStaff
    {
        $permissions = array_values(array_intersect(
            array_keys(TenantStaff::AVAILABLE_PERMISSIONS),
            $data['permissions'] ?? []
        ));

        $staff->update([
            'role' => $data['role'] ?? $staff->role,
            'permissions' => $permissions,
        ]);

        return $staff->fresh(['user']);
    }

    public function removeStaff(TenantStaff $staff): void
    {
        DB::transaction(fn () => $staff->delete());
    }
}
