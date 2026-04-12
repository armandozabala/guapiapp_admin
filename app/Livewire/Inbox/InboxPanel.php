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
        $this->dispatch('conversation-read');
    }

    public function closeConversation(): void
    {
        $this->activeConversationId = null;
    }

    #[On('echo-private:inbox.{tenant},MessageReceived')]
    public function onMessageReceived(): void
    {
        // Re-render automático al recibir mensaje vía Reverb
    }

    public function getTenantProperty(): int
    {
        return auth()->user()->tenant_id ?? 0;
    }

    #[On('close-conversation')]
    public function onCloseConversation(): void
    {
        $this->activeConversationId = null;
    }

    public function deleteConversation(int $conversationId): void
    {
        $conversation = Conversation::findOrFail($conversationId);
        $this->authorize('access-client', $conversation->client);

        if ($this->activeConversationId === $conversationId) {
            $this->activeConversationId = null;
        }

        $conversation->messages()->delete();
        $conversation->delete();

        $this->dispatch('toast', message: 'Conversación eliminada', type: 'success');
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->activeConversationId = null;
    }

    public function render()
    {
        $user = auth()->user();

        $clientIds = $user->isSuperAdmin()
            ? Client::where('active', true)->pluck('id')
            : ($user->isAdmin()
                ? Client::where('tenant_id', $user->tenant_id)->where('active', true)->pluck('id')
                : $user->clients()->where('active', true)->pluck('clients.id'));

        $clients = Client::whereIn('id', $clientIds)
            ->with(['conversations' => function ($q) {
                $q->with(['contact']);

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
