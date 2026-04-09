<?php

namespace App\Livewire\Inbox;

use App\Actions\SendWhatsAppMessage;
use App\Events\MessageReceived;
use App\Models\Conversation;
use Livewire\Attributes\On;
use Livewire\Component;

class ConversationSlide extends Component
{
    public int $conversationId;
    public string $messageText = '';
    public int $messageLimit = 50;

    public function mount(int $conversationId): void
    {
        $conversation = Conversation::findOrFail($conversationId);
        $this->authorize('access-client', $conversation->client);
        $this->conversationId = $conversationId;
    }

    public function sendMessage(SendWhatsAppMessage $action): void
    {
        $this->validate(['messageText' => 'required|string|max:4096']);

        $conversation = Conversation::findOrFail($this->conversationId);
        $this->authorize('access-client', $conversation->client);

        try {
            $message = $action->execute($conversation, $this->messageText);
            broadcast(new MessageReceived($message));
            $this->messageText = '';
            $this->dispatch('message-sent');
        } catch (\Illuminate\Http\Client\RequestException $e) {
            $this->addError('messageText', 'Error al enviar: token de WhatsApp inválido o expirado.');
        } catch (\Throwable $e) {
            $this->addError('messageText', 'Error al enviar el mensaje. Intenta de nuevo.');
        }
    }

    public function resolveConversation(): void
    {
        $conversation = Conversation::findOrFail($this->conversationId);
        $this->authorize('access-client', $conversation->client);
        $conversation->update(['status' => 'resolved']);
        $this->dispatch('close-conversation');
    }

    public function loadMore(): void
    {
        $this->messageLimit += 50;
    }

    #[On('echo-private:conversation.{conversationId},MessageReceived')]
    public function onNewMessage(): void
    {
        $this->dispatch('scroll-to-bottom');
    }

    public function render()
    {
        $conversation = Conversation::with(['contact', 'client'])
            ->findOrFail($this->conversationId);

        $totalMessages = $conversation->messages()->count();

        $messages = $conversation->messages()
            ->orderByDesc('created_at')
            ->limit($this->messageLimit)
            ->get()
            ->reverse()
            ->values();

        return view('livewire.inbox.conversation-slide', [
            'conversation' => $conversation,
            'messages'     => $messages,
            'hasMore'      => $totalMessages > $this->messageLimit,
        ]);
    }
}
