<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffSchedule extends Model
{
    protected $fillable = [
        'staff_member_id', 'day_of_week', 'opens_at', 'closes_at', 'active',
    ];

    protected $casts = [
        'active'      => 'boolean',
        'day_of_week' => 'integer',
    ];

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }
}
