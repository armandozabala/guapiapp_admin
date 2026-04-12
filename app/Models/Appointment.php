<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'branch_id', 'contact_id', 'service_id', 'staff_member_id',
        'title', 'scheduled_at', 'ends_at',
        'status', 'attendance', 'notes', 'google_event_id',
        'reminder_sent_at', 'reminder_2h_sent_at',
        'confirmation_token', 'confirmed_by', 'confirmed_at',
    ];

    protected $casts = [
        'scheduled_at'     => 'datetime',
        'ends_at'          => 'datetime',
        'reminder_sent_at'    => 'datetime',
        'reminder_2h_sent_at' => 'datetime',
        'confirmed_at'        => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if ($appointment->status === 'pending' && !$appointment->confirmation_token) {
                $appointment->confirmation_token = (string) Str::uuid();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isConfirmed(): bool  { return $this->status === 'confirmed'; }
    public function isCancelled(): bool  { return $this->status === 'cancelled'; }
    public function isAttended(): bool   { return $this->attendance === 'attended'; }
    public function isNoShow(): bool     { return $this->attendance === 'no_show'; }

    public function payments(): HasMany
    {
        return $this->hasMany(AppointmentPayment::class);
    }

    public function getPaymentStatusAttribute(): string
    {
        $payments = $this->relationLoaded('payments') ? $this->payments : $this->payments()->get();
        if ($payments->where('type', 'final')->isNotEmpty()) {
            return 'paid';
        }
        if ($payments->where('type', 'abono')->isNotEmpty()) {
            return 'partial';
        }
        return 'unpaid';
    }
}
