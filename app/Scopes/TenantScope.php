<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (function_exists('tenancy') && tenancy()->initialized) {
            return;
        }

        $tenantId = app()->bound('currentTenantId') ? app('currentTenantId') : (auth()->check() ? auth()->user()->tenant_id : null);
        if (! $tenantId) {
            return;
        }

        $uses = class_uses_recursive($model);
        if (! in_array(BelongsToTenant::class, $uses) && ! in_array(\App\Traits\HasTenantScope::class, $uses)) {
            return;
        }

        $builder->where($model->qualifyColumn('tenant_id'), $tenantId);
    }
}
