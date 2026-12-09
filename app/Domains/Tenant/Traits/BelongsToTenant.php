<?php

namespace App\Domains\Tenant\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    /**
     * Boot the BelongsToTenant trait to scope queries and auto-assign tenant_id.
     */
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            if (app()->bound('current_tenant')) {
                $tenant = app('current_tenant');

                if ($tenant instanceof Tenant) {
                    $builder->where($builder->qualifyColumn('tenant_id'), $tenant->getKey());
                }
            }
        });

        static::creating(function (Model $model): void {
            if (empty($model->getAttribute('tenant_id')) && app()->bound('current_tenant')) {
                $tenant = app('current_tenant');

                if ($tenant instanceof Tenant) {
                    $model->setAttribute('tenant_id', $tenant->getKey());
                }
            }
        });
    }

    /**
     * Get the tenant that owns this model.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
