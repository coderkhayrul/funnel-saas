<?php

namespace App\Policies\Concerns;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait ChecksTenantAuthorization
{
    /**
     * Determine whether the authenticated user owns the current tenant or holds the required staff permission.
     */
    protected function canAccessTenantPermission(User $user, string $permission): bool
    {
        if (! app()->bound('current_tenant')) {
            return false;
        }

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return $user->hasTenantPermission($tenant, $permission);
    }

    /**
     * Verify tenant ownership on a concrete tenant-scoped model instance plus staff permission.
     */
    protected function canAccessTenantModel(User $user, Model $model, string $permission): bool
    {
        if (! $this->canAccessTenantPermission($user, $permission)) {
            return false;
        }

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return (int) $model->getAttribute('tenant_id') === (int) $tenant->getKey();
    }
}
