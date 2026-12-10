<?php

namespace App\Policies;

use App\Models\IncompleteLead;
use App\Models\User;
use App\Policies\Concerns\ChecksTenantAuthorization;

class IncompleteLeadPolicy
{
    use ChecksTenantAuthorization;

    public function viewAny(User $user): bool
    {
        return $this->canAccessTenantPermission($user, 'manage_leads');
    }

    public function view(User $user, IncompleteLead $incompleteLead): bool
    {
        return $this->canAccessTenantModel($user, $incompleteLead, 'manage_leads');
    }

    public function update(User $user, IncompleteLead $incompleteLead): bool
    {
        return $this->canAccessTenantModel($user, $incompleteLead, 'manage_leads');
    }
}
