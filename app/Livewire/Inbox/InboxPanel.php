<?php

namespace App\Livewire\Inbox;

use App\Models\Client;
use App\Models\Conversation;
use Livewire\Attributes\On;
use Livewire\Component;

class InboxPanel extends Component
{
    public ?int $activeConversationId = null;
    public string $filter = 'all';

    public function openConversation(int $conversationId): void
    {
        $conversation = Conversation::findOrFail($conversationId);
        $this->authorize('access-client', $conversation->client);
        $conversation->markAsRead();
        $this->activeConversationId = $conversationId;
    }

    public function closeConversation(): void
    {
        $this->activeConversationId = null;
    }

    #[On('echo:inbox,MessageReceived')]
    public function onMessageReceived(): void
    {
        // Re-render automático al recibir mensaje vía Reverb
    }

    #[On('close-conversation')]
    public function onCloseConversation(): void
    {
        $this->activeConversationId = null;
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->activeConversationId = null;
    }

    public function render()
    {
        $user = auth()->user();

        $clientIds = $user->isAdmin()
            ? Client::where('active', true)->pluck('id')
            : $user->clients()->where('active', true)->pluck('clients.id');

        $clients = Client::whereIn('id', $clientIds)
            ->with(['conversations' => function ($q) {
                $q->with(['contact', 'messages' => fn($q) => $q->latest()->limit(1)]);

                match ($this->filter) {
                    'unread' => $q->where('unread_count', '>', 0),
                    'resolved' => $q->where('status', 'resolved'),
                    default => $q->where('status', 'open'),
                };

                $q->orderByDesc('last_message_at');
            }])
            ->orderBy('name')
            ->get()
            ->filter(fn($client) => $client->conversations->isNotEmpty());

        return view('livewire.inbox.inbox-panel', [
            'clients' => $clients,
        ]);
    }
}
