<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageTemplate extends Model
{
    protected $fillable = ['client_id', 'title', 'body', 'category', 'sort_order'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public static function categories(): array
    {
        return [
            'bienvenida'  => 'Bienvenida',
            'servicios'   => 'Servicios',
            'agenda'      => 'Agenda',
            'seguimiento' => 'Seguimiento',
            'general'     => 'General',
        ];
    }
}
