<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AgendaBlock extends Model
{
    protected $fillable = ['starts_at', 'ends_at', 'all_day', 'reason'];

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
