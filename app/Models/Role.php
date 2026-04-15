<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['tenant_id', 'name', 'slug', 'is_system', 'default_permissions'];

    protected $casts = [
        'is_system'           => 'boolean',
        'default_permissions' => 'array',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Returns system roles plus the tenant's own custom roles.
     */
    public static function forTenant(?int $tenantId): Collection
    {
        $query = static::whereNull('tenant_id');

        if ($tenantId !== null) {
            $query->orWhere('tenant_id', $tenantId);
        }

        return $query->orderByDesc('is_system')->orderBy('name')->get();
    }
}
