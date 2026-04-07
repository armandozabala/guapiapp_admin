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

    #[On('echo-private:conversation.{conversationId},MessageReceived')]
    public function onNewMessage(): void
    {
        // Re-renderiza para mostrar el nuevo mensaje
    }

    public function render()
    {
        $conversation = Conversation::with([
            'contact',
            'client',
            'messages' => fn($q) => $q->orderBy('created_at'),
        ])->findOrFail($this->conversationId);

        return view('livewire.inbox.conversation-slide', [
            'conversation' => $conversation,
        ]);
    }
}
