<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppProvisionRequest extends Model
{
    protected $table = 'whatsapp_provision_requests';

    protected $fillable = [
        'client_id', 'tenant_id', 'requested_by',
        'requested_phone', 'status', 'superadmin_notes', 'completed_at',
    ];

    protected $casts = ['completed_at' => 'datetime'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'    => 'Pendiente',
            'processing' => 'En proceso',
            'completed'  => 'Completado',
            'rejected'   => 'Rechazado',
            default      => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending'    => 'yellow',
            'processing' => 'blue',
            'completed'  => 'green',
            'rejected'   => 'red',
            default      => 'gray',
        };
    }
}
