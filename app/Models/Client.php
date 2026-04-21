<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'logo_path', 'description', 'address',
        'phone_number_id', 'wa_access_token',
        'google_calendar_id', 'portal_token', 'active', 'color', 'tenant_id', 'booking_email',
        'booking_advance_minutes',
    ];

    protected $casts = [
        'active'       => 'boolean',
        'portal_token' => 'string',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function (Client $client) {
            $client->portal_token ??= (string) Str::uuid();
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function activeServices(): HasMany
    {
        return $this->hasMany(Service::class)->where('active', true);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClientSchedule::class)->orderBy('day_of_week');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) {
            return null;
        }

        if (\Storage::disk('uploads')->exists($this->logo_path)) {
            return asset('uploads/' . $this->logo_path);
        }

        return asset('storage/' . $this->logo_path);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function staffMembers(): HasMany
    {
        return $this->hasMany(StaffMember::class)->orderBy('name');
    }

    public function activeStaffMembers(): HasMany
    {
        return $this->hasMany(StaffMember::class)->where('active', true)->orderBy('name');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class)->orderBy('is_main', 'desc')->orderBy('name');
    }

    public function serviceCategories(): HasMany
    {
        return $this->hasMany(ServiceCategory::class)->orderBy('order');
    }

    public function activeBranches(): HasMany
    {
        return $this->hasMany(Branch::class)->where('active', true)->orderBy('is_main', 'desc')->orderBy('name');
    }

    public function mainBranch(): HasOne
    {
        return $this->hasOne(Branch::class)->where('is_main', true);
    }

    /**
     * Retorna los emails donde enviar notificaciones de admin.
     * Siempre incluye los emails de los admins activos del tenant.
     * Si booking_email está configurado y es distinto, lo agrega también.
     */
    public function adminNotificationEmails(): array
    {
        // withoutGlobalScopes para funcionar en contextos sin usuario autenticado (portal público)
        $emails = User::withoutGlobalScopes()
            ->where('tenant_id', $this->tenant_id)
            ->where('role', 'admin')
            ->where('active', true)
            ->pluck('email')
            ->toArray();

        if ($this->booking_email && !in_array($this->booking_email, $emails)) {
            $emails[] = $this->booking_email;
        }

        return array_values(array_filter($emails));
    }
}
