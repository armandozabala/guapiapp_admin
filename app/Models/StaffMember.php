<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class StaffMember extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'branch_id', 'name', 'color', 'phone', 'avatar_path', 'bio', 'active', 'portal_token'];

    protected static function booted(): void
    {
        static::creating(function (self $staff) {
            $staff->portal_token ??= (string) Str::uuid();
        });
    }

    protected $casts = [
        'active' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function agendaBlocks(): HasMany
    {
        return $this->hasMany(AgendaBlock::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(StaffSchedule::class)->orderBy('day_of_week');
    }
}
