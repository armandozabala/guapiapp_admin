<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Branch extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id', 'name', 'address', 'phone', 'active', 'is_main',
        'portal_token', 'booking_advance_minutes',
        'phone_number_id', 'wa_access_token',
    ];

    protected $casts = [
        'active'          => 'boolean',
        'is_main'         => 'boolean',
        'wa_access_token' => 'encrypted',
    ];

    protected static function booted(): void
    {
        static::creating(function (Branch $branch) {
            $branch->portal_token ??= (string) Str::uuid();
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function staffMembers(): HasMany
    {
        return $this->hasMany(StaffMember::class)->orderBy('name');
    }

    public function activeStaffMembers(): HasMany
    {
        return $this->hasMany(StaffMember::class)->where('active', true)->orderBy('name');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('name');
    }

    public function activeServices(): HasMany
    {
        return $this->hasMany(Service::class)->where('active', true)->orderBy('name');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ClientSchedule::class)->orderBy('day_of_week');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function agendaBlocks(): HasMany
    {
        return $this->hasMany(AgendaBlock::class);
    }
}
