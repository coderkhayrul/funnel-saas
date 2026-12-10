<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use App\Policies\Concerns\ChecksTenantAuthorization;

class ProductPolicy
{
    use ChecksTenantAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_products');
    }

    public function view(User $user, Product $product): bool
    {
        return $this->canAccessTenantModel($user, $product, 'manage_products');
    }

    public function create(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_products');
    }

    public function update(User $user, Product $product): bool
    {
        return $this->canAccessTenantModel($user, $product, 'manage_products');
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->canAccessTenantModel($user, $product, 'manage_products');
    }
}
