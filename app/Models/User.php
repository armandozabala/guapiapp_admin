<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'role_id', 'active',
        'tenant_id', 'avatar_path', 'email_verified_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'active'            => 'boolean',
        ];
    }

    // ── Relationships ──────────────────────────────────────────────────────────

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** The assigned Role model (null for superadmin). */
    public function assignedRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /** Per-user permission overrides. */
    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class);
    }

    /** Business/branch scope assignments. */
    public function scopeAssignments(): HasMany
    {
        return $this->hasMany(UserScopeAssignment::class);
    }

    /**
     * Legacy relationship kept for backward compatibility.
     * New code should use scopeAssignments() instead.
     */
    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    // ── Role checks ────────────────────────────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        if ($this->isSuperAdmin()) return true;
        // Check via RBAC role assignment first, then fall back to legacy role column
        if ($this->role_id !== null) {
            return $this->assignedRole?->slug === 'admin';
        }
        return $this->role === 'admin';
    }

    /** @deprecated Use hasPermission() instead */
    public function isAgent(): bool
    {
        return $this->assignedRole?->slug === 'recepcionista';
    }

    // ── Permission check ───────────────────────────────────────────────────────

    /**
     * Check if the user has a permission.
     * Priority: superadmin (always true) > per-user override > role default.
     */
    public function hasPermission(string $key): bool
    {
        if ($this->isSuperAdmin()) return true;

        $overrides = $this->relationLoaded('permissionOverrides')
            ? $this->permissionOverrides
            : $this->permissionOverrides()->get();

        $override = $overrides->firstWhere('permission_key', $key);
        if ($override !== null) return $override->granted;

        return in_array($key, $this->assignedRole?->default_permissions ?? []);
    }

    // ── Scope helpers ──────────────────────────────────────────────────────────

    /**
     * Returns the IDs of Client models this user can access.
     * - Superadmin → all active clients
     * - Admin with no assignments → all tenant clients (backward compat)
     * - Otherwise → from scope assignments (direct + via branches)
     */
    public function getScopedClientIds(): Collection
    {
        if ($this->isSuperAdmin()) {
            return Client::where('active', true)->pluck('id');
        }

        $assignments = $this->relationLoaded('scopeAssignments')
            ? $this->scopeAssignments
            : $this->scopeAssignments()->get();

        if ($this->isAdmin() && $assignments->isEmpty()) {
            return Client::where('tenant_id', $this->tenant_id)
                ->where('active', true)
                ->pluck('id');
        }

        $clientIds = collect();

        $directClientIds = $assignments->whereNotNull('client_id')->pluck('client_id');
        $clientIds = $clientIds->merge($directClientIds);

        $branchIds = $assignments->whereNotNull('branch_id')->pluck('branch_id');
        if ($branchIds->isNotEmpty()) {
            $branchClientIds = Branch::whereIn('id', $branchIds)->pluck('client_id');
            $clientIds = $clientIds->merge($branchClientIds);
        }

        return $clientIds->unique()->values();
    }

    /**
     * Returns the IDs of Branch models this user can access.
     * - Superadmin → all branches
     * - Admin with no assignments → all branches of tenant clients
     * - Otherwise → from scope assignments
     */
    public function getScopedBranchIds(): Collection
    {
        if ($this->isSuperAdmin()) {
            return Branch::pluck('id');
        }

        $assignments = $this->relationLoaded('scopeAssignments')
            ? $this->scopeAssignments
            : $this->scopeAssignments()->get();

        if ($this->isAdmin() && $assignments->isEmpty()) {
            $clientIds = Client::where('tenant_id', $this->tenant_id)
                ->where('active', true)->pluck('id');
            return Branch::whereIn('client_id', $clientIds)->pluck('id');
        }

        $directBranchIds = $assignments->whereNotNull('branch_id')->pluck('branch_id');

        $directClientIds = $assignments->whereNotNull('client_id')->pluck('client_id');
        $clientBranchIds = $directClientIds->isNotEmpty()
            ? Branch::whereIn('client_id', $directClientIds)->pluck('id')
            : collect();

        return $directBranchIds->merge($clientBranchIds)->unique()->values();
    }

    /**
     * Superadmin is always considered verified.
     */
    public function hasVerifiedEmail(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->email_verified_at !== null;
    }
}
