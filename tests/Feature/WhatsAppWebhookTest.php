<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Message;
use App\Jobs\SendWelcomeMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
{
    use RefreshDatabase;

    private function webhookPayload(string $phone, string $body, string $waId): array
    {
        return [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'contacts' => [['profile' => ['name' => 'María García']]],
                        'messages' => [[
                            'from' => $phone,
                            'id' => $waId,
                            'type' => 'text',
                            'text' => ['body' => $body],
                        ]],
                    ],
                ]],
            ]],
        ];
    }

    public function test_webhook_verification_succeeds_with_correct_token(): void
    {
        config(['services.whatsapp.verify_token' => 'test_token']);
        $client = Client::factory()->create();

        $this->get("/webhook/whatsapp/{$client->id}?" . http_build_query([
            'hub_mode' => 'subscribe',
            'hub_verify_token' => 'test_token',
            'hub_challenge' => '12345',
        ]))->assertOk()->assertSee('12345');
    }

    public function test_incoming_message_creates_contact_and_conversation(): void
    {
        Queue::fake();
        $client = Client::factory()->create();

        $this->postJson("/webhook/whatsapp/{$client->id}",
            $this->webhookPayload('+573001234567', 'Hola!', 'wamid_123')
        )->assertOk();

        $this->assertDatabaseHas('contacts', [
            'client_id' => $client->id,
            'phone' => '+573001234567',
            'name' => 'María García',
        ]);

        $this->assertDatabaseHas('conversations', [
            'client_id' => $client->id,
            'unread_count' => 1,
        ]);

        $this->assertDatabaseHas('messages', [
            'direction' => 'inbound',
            'body' => 'Hola!',
            'wa_message_id' => 'wamid_123',
        ]);
    }

    public function test_welcome_message_dispatched_only_on_first_message(): void
    {
        Queue::fake();
        $client = Client::factory()->create();

        $this->postJson("/webhook/whatsapp/{$client->id}",
            $this->webhookPayload('+573001234567', 'Hola!', 'wamid_001')
        );
        Queue::assertPushed(SendWelcomeMessage::class);

        Queue::fake();

        $this->postJson("/webhook/whatsapp/{$client->id}",
            $this->webhookPayload('+573001234567', 'Sigo aquí', 'wamid_002')
        );
        Queue::assertNotPushed(SendWelcomeMessage::class);
    }

    public function test_duplicate_message_ignored(): void
    {
        Queue::fake();
        $client = Client::factory()->create();

        $this->postJson("/webhook/whatsapp/{$client->id}",
            $this->webhookPayload('+573001234567', 'Hola!', 'wamid_dup')
        )->assertOk();

        $this->postJson("/webhook/whatsapp/{$client->id}",
            $this->webhookPayload('+573001234567', 'Hola!', 'wamid_dup')
        )->assertOk();

        $this->assertCount(1, Message::all());
    }
}
