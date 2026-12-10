<?php

namespace App\Policies;

use App\Models\FunnelPage;
use App\Models\User;
use App\Policies\Concerns\ChecksTenantAuthorization;

class FunnelPagePolicy
{
    use ChecksTenantAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_products');
    }

    public function view(User $user, FunnelPage $funnelPage): bool
    {
        return $this->canAccessTenantModel($user, $funnelPage, 'manage_products');
    }

    public function create(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_products');
    }

    public function update(User $user, FunnelPage $funnelPage): bool
    {
        return $this->canAccessTenantModel($user, $funnelPage, 'manage_products');
    }

    public function delete(User $user, FunnelPage $funnelPage): bool
    {
        return $this->canAccessTenantModel($user, $funnelPage, 'manage_products');
    }
}
