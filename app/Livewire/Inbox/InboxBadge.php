<?php

namespace App\Livewire\Inbox;

use App\Models\Client;
use App\Models\Conversation;
use Livewire\Attributes\On;
use Livewire\Component;

class InboxBadge extends Component
{
    // Needed so {tenant} in the On attribute resolves correctly
    public function getTenantProperty(): int
    {
        return auth()->user()->tenant_id ?? 0;
    }

    #[On('echo-private:inbox.{tenant},MessageReceived')]
    public function onMessageReceived(): void
    {
        // Re-render automatically — Livewire handles it
    }

    #[On('conversation-read')]
    public function onConversationRead(): void
    {
        // Re-render to update badge count after marking as read
    }

    public function render()
    {
        $user  = auth()->user();
        $query = Conversation::where('unread_count', '>', 0);

        if ($user->isSuperAdmin()) {
            // sees all tenants
        } elseif ($user->isAdmin()) {
            $clientIds = Client::where('tenant_id', $user->tenant_id)->pluck('id');
            $query->whereIn('client_id', $clientIds);
        } else {
            $clientIds = $user->clients()->pluck('clients.id');
            $query->whereIn('client_id', $clientIds);
        }

        return view('livewire.inbox.inbox-badge', [
            'count' => $query->count(),
        ]);
    }
}
