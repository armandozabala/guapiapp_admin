<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send a WhatsApp message (text or template).
     *
     * @param string $phone The recipient's phone number
     * @param string $body The text body to send
     * @param array|null $template Meta template structure (if using Meta)
     * @param string|null $phoneId Client's Phone Number ID (for Meta)
     * @param string|null $accessToken Client's Access Token (for Meta/open-WA)
     * @return string|null The message ID returned by the API
     */
    public static function sendMessage(
        string $phone,
        string $body,
        ?array $template = null,
        ?string $phoneId = null,
        ?string $accessToken = null
    ): ?string {
        $provider = env('WHATSAPP_PROVIDER', 'meta');
        $cleanPhone = preg_replace('/\D/', '', $phone);

        if ($provider === 'open-wa') {
            $baseUrl = env('WHATSAPP_OPEN_WA_URL', 'http://localhost:8080');
            $apiKey = env('WHATSAPP_OPEN_WA_API_KEY', $accessToken); // Fallback to token if no global key
            
            // Fallback session name if none is configured
            $session = $phoneId ?: 'default';
            $to = $cleanPhone . '@c.us';

            $request = Http::asJson();
            if ($apiKey) {
                $request = $request->withHeaders([
                    'X-API-Key' => $apiKey
                ]);
            }

            // Call the correct NestJS route of the custom OpenWA gateway
            $response = $request->post("{$baseUrl}/sessions/{$session}/messages/send-text", [
                'chatId' => $to,
                'text' => $body,
            ]);

            if ($response->successful()) {
                // Return message ID if available, otherwise generate a unique one
                return $response->json('messageId') ?? $response->json('id') ?? 'openwa_' . uniqid();
            }

            Log::error("open-WA Send Message Failed: " . $response->body());
            $response->throw();
        }

        // Default: Meta Cloud API
        $token = $accessToken ?? '';
        $url = "https://graph.facebook.com/v25.0/{$phoneId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $cleanPhone,
        ];

        if ($template) {
            $payload['type'] = 'template';
            $payload['template'] = $template;
        } else {
            $payload['type'] = 'text';
            $payload['text'] = ['body' => $body];
        }

        $response = Http::withToken($token)->post($url, $payload);

        if ($response->successful()) {
            return $response->json('messages.0.id');
        }

        Log::error("Meta WhatsApp Send Message Failed: " . $response->body());
        $response->throw();
    }

    /**
     * Normalize a phone number to standard E.164 format without WhatsApp specific extra digits (like the '9' in Colombia or '1' in Mexico).
     *
     * @param string $phone
     * @return string
     */
    public static function normalizePhone(string $phone): string
    {
        $clean = preg_replace('/\D/', '', $phone);
        
        // Colombia (57): Si empieza por 5793 y tiene 13 dígitos, quitar el '9'
        if (str_starts_with($clean, '5793') && strlen($clean) === 13) {
            $clean = '57' . substr($clean, 3);
        }
        
        // México (52): Si empieza por 521 y tiene 13 dígitos, quitar el '1'
        if (str_starts_with($clean, '521') && strlen($clean) === 13) {
            $clean = '52' . substr($clean, 3);
        }
        
        return '+' . $clean;
    }
}

