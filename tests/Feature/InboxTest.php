<?php

namespace Tests\Feature;

use App\Livewire\Inbox\InboxPanel;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserScopeAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_clients_in_inbox(): void
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $client1 = Client::factory()->create(['active' => true, 'tenant_id' => $tenant->id]);
        $client2 = Client::factory()->create(['active' => true, 'tenant_id' => $tenant->id]);
        $contact1 = Contact::factory()->create(['client_id' => $client1->id]);
        $contact2 = Contact::factory()->create(['client_id' => $client2->id]);
        Conversation::factory()->create(['client_id' => $client1->id, 'contact_id' => $contact1->id]);
        Conversation::factory()->create(['client_id' => $client2->id, 'contact_id' => $contact2->id]);

        Livewire::actingAs($admin)
            ->test(InboxPanel::class)
            ->assertSee($client1->name)
            ->assertSee($client2->name);
    }

    public function test_agent_only_sees_assigned_clients(): void
    {
        $tenant = Tenant::factory()->create();
        $agent = User::factory()->create(['role' => 'recepcionista', 'tenant_id' => $tenant->id]);
        $assignedClient = Client::factory()->create(['active' => true, 'tenant_id' => $tenant->id]);
        $otherClient = Client::factory()->create(['active' => true, 'tenant_id' => $tenant->id]);
        UserScopeAssignment::create(['user_id' => $agent->id, 'client_id' => $assignedClient->id]);

        $contact = Contact::factory()->create(['client_id' => $assignedClient->id]);
        Conversation::factory()->create([
            'client_id' => $assignedClient->id,
            'contact_id' => $contact->id,
        ]);

        Livewire::actingAs($agent)
            ->test(InboxPanel::class)
            ->assertSee($assignedClient->name)
            ->assertDontSee($otherClient->name);
    }

    public function test_opening_conversation_marks_as_read(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = Client::factory()->create();
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $conversation = Conversation::factory()->create([
            'client_id' => $client->id,
            'contact_id' => $contact->id,
            'unread_count' => 3,
        ]);

        Livewire::actingAs($admin)
            ->test(InboxPanel::class)
            ->call('openConversation', $conversation->id);

        $this->assertEquals(0, $conversation->fresh()->unread_count);
    }
}
