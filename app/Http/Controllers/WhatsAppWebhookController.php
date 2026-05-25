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
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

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

        // Detect if payload is from OpenWA Gateway
        if (isset($payload['event']) && isset($payload['sessionId']) && isset($payload['data'])) {
            return $this->handleOpenWaWebhook($request);
        }

        // Identificar el negocio por el phone_number_id del payload (Formato original WhatsApp Cloud API)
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

        $senderPhone = \App\Services\WhatsAppService::normalizePhone($messageData['from']);
        $waMessageId = $messageData['id'];
        $type        = $messageData['type'] ?? 'text';
        $body        = '';
        $mediaUrl    = null;

        if ($type === 'text') {
            $body = data_get($messageData, 'text.body', '');
        } elseif ($type === 'image') {
            $body     = data_get($messageData, 'image.caption', '');
            $mediaId  = data_get($messageData, 'image.id');
            $mimeType = data_get($messageData, 'image.mime_type', 'image/jpeg');
            if ($mediaId) {
                $mediaUrl = $this->downloadMedia($mediaId, $mimeType, $client->wa_access_token);
            }
        }

        // Evitar duplicados
        if (Message::where('wa_message_id', $waMessageId)->exists()) {
            return response('ok', 200);
        }

        // Buscar el nombre del remitente en el array contacts, comparando por wa_id
        $waContacts  = data_get($payload, 'entry.0.changes.0.value.contacts', []);
        $senderWaId  = ltrim($messageData['from'], '+');
        $matchedWaContact = collect($waContacts)->first(
            fn($c) => ltrim($c['wa_id'] ?? '', '+') === $senderWaId
        );
        $contactName = data_get($matchedWaContact, 'profile.name');

        logger()->info('WA Webhook contact', [
            'sender_phone' => $senderPhone,
            'contact_name' => $contactName,
            'wa_contacts'  => $waContacts,
            'client_id'    => $client->id,
        ]);

        $contact = Contact::where('client_id', $client->id)
            ->where('phone', $senderPhone)
            ->first();

        if (!$contact) {
            // Primer mensaje de este número: crear contacto usando nombre de WhatsApp
            $contact = Contact::create([
                'client_id' => $client->id,
                'phone'     => $senderPhone,
                'name'      => $contactName ?? $senderPhone,
            ]);
        } elseif ($contactName && !$contact->email) {
            // Contacto existe pero no tiene email (no fue creado desde el portal)
            // → actualizar nombre con el perfil de WhatsApp
            $contact->update(['name' => $contactName]);
        }

        $contact->update(['last_seen_at' => now()]);

        $isFirstMessage = !Conversation::where('client_id', $client->id)
            ->where('contact_id', $contact->id)
            ->exists();

        $conversation = Conversation::firstOrCreate(
            ['client_id' => $client->id, 'contact_id' => $contact->id],
            ['status' => 'open', 'last_message_at' => now()]
        );

        $lastPreview = match($type) {
            'image' => $body ?: '📷 Imagen',
            'audio', 'ptt' => '🎤 Nota de voz',
            'document' => '📄 Documento',
            default => $body,
        };
        $conversation->increment('unread_count');
        $conversation->update(['last_message_at' => now(), 'last_message_body' => $lastPreview]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'direction'       => 'inbound',
            'body'            => $body,
            'wa_message_id'   => $waMessageId,
            'type'            => $type,
            'media_url'       => $mediaUrl,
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

    private function downloadMedia(string $mediaId, string $mimeType, string $accessToken): ?string
    {
        try {
            $meta = Http::withToken($accessToken)
                ->get("https://graph.facebook.com/v25.0/{$mediaId}");

            if (!$meta->successful()) {
                logger()->warning("WA media meta fetch failed for {$mediaId}", ['status' => $meta->status()]);
                return null;
            }

            $downloadUrl = $meta->json('url');

            $image = Http::withToken($accessToken)->get($downloadUrl);

            if (!$image->successful()) {
                logger()->warning("WA media download failed for {$mediaId}");
                return null;
            }

            $ext      = match($mimeType) {
                'image/png'  => 'png',
                'image/webp' => 'webp',
                default      => 'jpg',
            };
            $path = "wa-media/{$mediaId}.{$ext}";

            Storage::disk('public')->put($path, $image->body());

            return Storage::disk('public')->url($path);
        } catch (\Throwable $e) {
            logger()->error("WA media download exception: " . $e->getMessage());
            return null;
        }
    }

    private function handleOpenWaWebhook(Request $request): Response
    {
        $payload = $request->all();
        $event = $payload['event'] ?? '';

        if ($event !== 'message.received') {
            return response('ok', 200);
        }

        // Obtener el cliente por query param client_id o fallback al primero activo
        $clientId = $request->query('client_id');
        if ($clientId) {
            $client = Client::where('id', $clientId)->where('active', true)->first();
        } else {
            $client = Client::where('active', true)->first();
        }

        if (!$client) {
            logger()->warning('WA Webhook (OpenWA): no active client found');
            return response('ok', 200);
        }

        $messageData = $payload['data'] ?? [];
        
        // Evitar procesar mensajes enviados por el propio bot (fromMe)
        $fromMe = data_get($messageData, 'fromMe') ?? data_get($messageData, 'id.fromMe', false);
        if ($fromMe) {
            return response('ok', 200);
        }

        $from = $messageData['from'] ?? '';
        $senderWaId = explode('@', $from)[0];
        $senderPhone = \App\Services\WhatsAppService::normalizePhone($senderWaId);
        
        // Obtener ID del mensaje de open-WA (a prueba de fallos si viene como string u objeto)
        $rawId = $messageData['id'] ?? null;
        $waMessageId = is_string($rawId) 
            ? $rawId 
            : (data_get($rawId, '_serialized') ?? data_get($rawId, 'id') ?? ('openwa_' . uniqid()));
            
        $type = $messageData['type'] ?? 'text';
        if ($type === 'chat') {
            $type = 'text';
        }
        $body = $messageData['body'] ?? '';
        $mediaUrl = null;

        // Evitar duplicados
        if (Message::where('wa_message_id', $waMessageId)->exists()) {
            return response('ok', 200);
        }

        $contactName = data_get($messageData, 'sender.pushname') ?? data_get($messageData, 'sender.name');

        logger()->info('WA Webhook (OpenWA) contact', [
            'sender_phone' => $senderPhone,
            'contact_name' => $contactName,
            'client_id'    => $client->id,
        ]);

        $contact = Contact::where('client_id', $client->id)
            ->where('phone', $senderPhone)
            ->first();

        if (!$contact) {
            $contact = Contact::create([
                'client_id' => $client->id,
                'phone'     => $senderPhone,
                'name'      => $contactName ?? $senderPhone,
            ]);
        } elseif ($contactName && !$contact->email) {
            $contact->update(['name' => $contactName]);
        }

        $contact->update(['last_seen_at' => now()]);

        $isFirstMessage = !Conversation::where('client_id', $client->id)
            ->where('contact_id', $contact->id)
            ->exists();

        $conversation = Conversation::firstOrCreate(
            ['client_id' => $client->id, 'contact_id' => $contact->id],
            ['status' => 'open', 'last_message_at' => now()]
        );

        $lastPreview = match($type) {
            'image' => $body ?: '📷 Imagen',
            'audio', 'ptt' => '🎤 Nota de voz',
            'document' => '📄 Documento',
            default => $body,
        };
        $conversation->increment('unread_count');
        $conversation->update(['last_message_at' => now(), 'last_message_body' => $lastPreview]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'direction'       => 'inbound',
            'body'            => $body,
            'wa_message_id'   => $waMessageId,
            'type'            => $type,
            'media_url'       => $mediaUrl,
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

