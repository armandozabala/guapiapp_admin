<?php

namespace Tests\Feature;

use App\Livewire\Inbox\ConversationSlide;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ConversationSlideTest extends TestCase
{
    use RefreshDatabase;

    private function makeConversation(User $user): Conversation
    {
        $client = Client::factory()->create();
        if ($user->isAgent()) {
            UserScopeAssignment::create(['user_id' => $user->id, 'client_id' => $client->id]);
        }
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        return Conversation::factory()->create([
            'client_id' => $client->id,
            'contact_id' => $contact->id,
        ]);
    }

    public function test_conversation_slide_renders_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->makeConversation($admin);
        Message::factory()->create([
            'conversation_id' => $conversation->id,
            'direction' => 'inbound',
            'body' => 'Hola quiero una cita',
        ]);

        Livewire::actingAs($admin)
            ->test(ConversationSlide::class, ['conversationId' => $conversation->id])
            ->assertSee('Hola quiero una cita');
    }

    public function test_send_message_calls_meta_api(): void
    {
        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'messages' => [['id' => 'wamid_outbound_123']],
            ], 200),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->makeConversation($admin);

        Livewire::actingAs($admin)
            ->test(ConversationSlide::class, ['conversationId' => $conversation->id])
            ->set('messageText', 'Hola! Te atendemos pronto.')
            ->call('sendMessage');

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'direction' => 'outbound',
            'body' => 'Hola! Te atendemos pronto.',
        ]);
    }

    public function test_resolve_conversation_changes_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $conversation = $this->makeConversation($admin);

        Livewire::actingAs($admin)
            ->test(ConversationSlide::class, ['conversationId' => $conversation->id])
            ->call('resolveConversation');

        $this->assertEquals('resolved', $conversation->fresh()->status);
    }

    public function test_agent_cannot_access_unassigned_conversation(): void
    {
        $tenant = \App\Models\Tenant::factory()->create();
        $agent = User::factory()->create(['role' => 'recepcionista', 'tenant_id' => $tenant->id]);
        $unassignedClient = Client::factory()->create(['tenant_id' => $tenant->id]);
        $contact = Contact::factory()->create(['client_id' => $unassignedClient->id]);
        $conversation = Conversation::factory()->create([
            'client_id' => $unassignedClient->id,
            'contact_id' => $contact->id,
        ]);

        Livewire::actingAs($agent)
            ->test(ConversationSlide::class, ['conversationId' => $conversation->id])
            ->assertForbidden();
    }
}
