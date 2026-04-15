<?php
namespace App\Models;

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
    public static function forTenant(int $tenantId): \Illuminate\Database\Eloquent\Collection
    {
        return static::where(function ($q) use ($tenantId) {
            $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId);
        })->orderByDesc('is_system')->orderBy('name')->get();
    }
}
