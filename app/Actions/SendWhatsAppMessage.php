<?php

namespace App\Actions;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Http;

class SendWhatsAppMessage
{
    public function execute(Conversation $conversation, string $body): Message
    {
        $client = $conversation->client;

        $messageId = \App\Services\WhatsAppService::sendMessage(
            $conversation->contact->phone,
            $body,
            null,
            $client->phone_number_id,
            $client->wa_access_token
        );

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'direction' => 'outbound',
            'body' => $body,
            'wa_message_id' => $messageId,
            'type' => 'text',
        ]);

        $conversation->update(['last_message_at' => now(), 'last_message_body' => $body]);

        return $message;
    }
}
