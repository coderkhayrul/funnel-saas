<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use App\Policies\Concerns\ChecksTenantAuthorization;

class OrderPolicy
{
    use ChecksTenantAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_orders');
    }

    public function view(User $user, Order $order): bool
    {
        return $this->canAccessTenantModel($user, $order, 'manage_orders');
    }

    public function create(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_orders');
    }

    public function update(User $user, Order $order): bool
    {
        return $this->canAccessTenantModel($user, $order, 'manage_orders');
    }

    public function delete(User $user, Order $order): bool
    {
        return $this->canAccessTenantModel($user, $order, 'manage_orders');
    }
}
