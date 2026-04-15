<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'branch_id', 'service_category_id',
        'name', 'duration_minutes', 'price', 'active',
    ];

    protected $casts = [
        'active'           => 'boolean',
        'duration_minutes' => 'integer',
        'price'            => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function staffMembers(): BelongsToMany
    {
        return $this->belongsToMany(StaffMember::class);
    }

    public function getDurationLabelAttribute(): string
    {
        if ($this->duration_minutes < 60) {
            return $this->duration_minutes . ' min';
        }
        $hours = intdiv($this->duration_minutes, 60);
        $mins  = $this->duration_minutes % 60;
        return $mins > 0 ? "{$hours}h {$mins}min" : "{$hours}h";
    }
}
