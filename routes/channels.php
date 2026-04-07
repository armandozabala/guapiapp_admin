<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Solo usuarios del mismo tenant pueden escuchar la bandeja de entrada
Broadcast::channel('inbox.{tenantId}', function ($user, $tenantId) {
    return (int) $user->tenant_id === (int) $tenantId || $user->isSuperAdmin();
});

// Solo usuarios con acceso a esa conversación
Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    $conversation = \App\Models\Conversation::find($conversationId);
    if (! $conversation) return false;
    if ($user->isSuperAdmin()) return true;
    return (int) $user->tenant_id === (int) optional($conversation->client)->tenant_id;
});
