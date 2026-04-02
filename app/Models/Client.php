<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'phone_number_id', 'wa_access_token',
        'google_calendar_id', 'portal_token', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'portal_token' => 'string',
    ];

    protected static function booted(): void
    {
        static::creating(function (Client $client) {
            $client->portal_token ??= (string) Str::uuid();
        });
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

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
