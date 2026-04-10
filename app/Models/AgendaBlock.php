<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgendaBlock extends Model
{
    protected $fillable = ['client_id', 'branch_id', 'staff_member_id', 'starts_at', 'ends_at', 'all_day', 'reason'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
        'all_day'   => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('ends_at', '>', now());
    }

    public function scopeOverlapping($query, Carbon $start, Carbon $end)
    {
        return $query->where('starts_at', '<', $end)
                     ->where('ends_at', '>', $start);
    }
}
