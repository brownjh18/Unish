<?php

namespace App\Traits;

use App\Scopes\TenantScope;

trait HasTenantScope
{
    protected static function bootHasTenantScope(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (!empty($model->getAttribute('is_global'))) {
                return;
            }
            if (empty($model->getAttribute('tenant_id'))) {
                $tenantId = app()->bound('currentTenantId') ? app('currentTenantId') : (auth()->check() ? auth()->user()->tenant_id : null);
                if ($tenantId) {
                    $model->setAttribute('tenant_id', $tenantId);
                }
            }
        });
    }
}
