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

        $response = Http::withToken($client->wa_access_token)
            ->post("https://graph.facebook.com/v25.0/{$client->phone_number_id}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => preg_replace('/\D/', '', $conversation->contact->phone),
                'type' => 'text',
                'text' => ['body' => $body],
            ]);

        $response->throw();

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'direction' => 'outbound',
            'body' => $body,
            'wa_message_id' => $response->json('messages.0.id'),
            'type' => 'text',
        ]);

        $conversation->update(['last_message_at' => now(), 'last_message_body' => $body]);

        return $message;
    }
}
