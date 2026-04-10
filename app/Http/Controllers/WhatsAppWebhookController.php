<?php

namespace App\Http\Controllers;

use App\Events\MessageReceived;
use App\Jobs\SendWelcomeMessage;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WhatsAppWebhookController extends Controller
{
    public function verify(Request $request): mixed
    {
        $mode      = $request->query('hub_mode');
        $token     = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode === 'subscribe' && $token === config('services.whatsapp.verify_token')) {
            return response($challenge, 200);
        }

        return response('Forbidden', 403);
    }

    public function receive(Request $request): Response
    {
        $payload = $request->all();

        // Identificar el negocio por el phone_number_id del payload
        $phoneNumberId = data_get($payload, 'entry.0.changes.0.value.metadata.phone_number_id');

        logger()->info('WA Webhook received', [
            'phone_number_id' => $phoneNumberId,
            'has_messages'    => (bool) data_get($payload, 'entry.0.changes.0.value.messages.0'),
            'payload_keys'    => array_keys($payload),
        ]);

        $client = Client::where('phone_number_id', $phoneNumberId)
            ->where('active', true)
            ->first();

        if (!$client) {
            logger()->warning('WA Webhook: no client found for phone_number_id', ['phone_number_id' => $phoneNumberId]);
            return response('ok', 200);
        }

        $messageData = data_get($payload, 'entry.0.changes.0.value.messages.0');
        if (!$messageData) {
            return response('ok', 200);
        }

        $senderPhone = $messageData['from'];
        $waMessageId = $messageData['id'];
        $body        = data_get($messageData, 'text.body', '');
        $type        = $messageData['type'] ?? 'text';

        // Evitar duplicados
        if (Message::where('wa_message_id', $waMessageId)->exists()) {
            return response('ok', 200);
        }

        $contactName = data_get($payload, 'entry.0.changes.0.value.contacts.0.profile.name');

        $contact = Contact::firstOrCreate(
            ['client_id' => $client->id, 'phone' => $senderPhone],
            ['name' => $contactName]
        );
        $contact->update(['last_seen_at' => now()]);

        $isFirstMessage = !Conversation::where('client_id', $client->id)
            ->where('contact_id', $contact->id)
            ->exists();

        $conversation = Conversation::firstOrCreate(
            ['client_id' => $client->id, 'contact_id' => $contact->id],
            ['status' => 'open', 'last_message_at' => now()]
        );

        $conversation->increment('unread_count');
        $conversation->update(['last_message_at' => now(), 'last_message_body' => $body]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'direction'       => 'inbound',
            'body'            => $body,
            'wa_message_id'   => $waMessageId,
            'type'            => $type,
        ]);

        try {
            broadcast(new MessageReceived($message));
        } catch (\Exception $e) {
            logger()->warning('Broadcast failed: ' . $e->getMessage());
        }

        if ($isFirstMessage) {
            SendWelcomeMessage::dispatch($conversation);
        }

        return response('ok', 200);
    }
}
