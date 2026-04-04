<?php

namespace Tests\Feature;

use App\Mail\BookingReminderMail;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_appointments_table_has_reminder_sent_at_column(): void
    {
        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $service = Service::factory()->create(['client_id' => $client->id]);

        $appt = Appointment::factory()->create([
            'client_id'  => $client->id,
            'contact_id' => $contact->id,
            'service_id' => $service->id,
            'status'     => 'confirmed',
            'scheduled_at' => now()->addHours(24),
            'ends_at'      => now()->addHours(25),
        ]);

        $this->assertNull($appt->reminder_sent_at);

        $appt->update(['reminder_sent_at' => now()]);
        $this->assertNotNull($appt->fresh()->reminder_sent_at);
    }

    public function test_booking_reminder_mail_has_correct_subject(): void
    {
        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
        $contact = Contact::factory()->create(['client_id' => $client->id]);
        $service = Service::factory()->create(['client_id' => $client->id, 'name' => 'Corte de pelo']);

        $appt = Appointment::factory()->create([
            'client_id'    => $client->id,
            'contact_id'   => $contact->id,
            'service_id'   => $service->id,
            'status'       => 'confirmed',
            'scheduled_at' => now()->addHours(24),
            'ends_at'      => now()->addHours(25),
        ]);

        $appt->load(['client', 'contact', 'service']);

        $mailable = new BookingReminderMail($appt);
        $subject  = $mailable->envelope()->subject;

        $this->assertStringContainsString('Recordatorio', $subject);
        $this->assertStringContainsString('Corte de pelo', $subject);
    }

    public function test_command_sends_email_to_appointments_in_window(): void
    {
        Mail::fake();

        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create([
            'tenant_id'       => $tenant->id,
            'wa_access_token' => 'fake-token',
            'phone_number_id' => '111222333',
        ]);
        $contact = Contact::factory()->create([
            'client_id' => $client->id,
            'email'     => 'customer@example.com',
        ]);
        $service = Service::factory()->create(['client_id' => $client->id]);

        $appt = Appointment::factory()->create([
            'client_id'        => $client->id,
            'contact_id'       => $contact->id,
            'service_id'       => $service->id,
            'status'           => 'confirmed',
            'scheduled_at'     => now()->addHours(24),
            'ends_at'          => now()->addHours(25),
            'reminder_sent_at' => null,
        ]);

        Http::fake(['*' => Http::response(['messages' => [['id' => 'wamid.123']]], 200)]);

        $this->artisan('app:send-appointment-reminders')->assertSuccessful();

        Mail::assertSent(BookingReminderMail::class, fn ($m) =>
            $m->hasTo('customer@example.com')
        );

        $this->assertNotNull($appt->fresh()->reminder_sent_at);
    }

    public function test_command_skips_already_reminded_appointments(): void
    {
        Mail::fake();

        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create([
            'tenant_id'       => $tenant->id,
            'wa_access_token' => 'fake-token',
            'phone_number_id' => '111222333',
        ]);
        $contact = Contact::factory()->create(['client_id' => $client->id, 'email' => 'x@x.com']);
        $service = Service::factory()->create(['client_id' => $client->id]);

        Appointment::factory()->create([
            'client_id'        => $client->id,
            'contact_id'       => $contact->id,
            'service_id'       => $service->id,
            'status'           => 'confirmed',
            'scheduled_at'     => now()->addHours(24),
            'ends_at'          => now()->addHours(25),
            'reminder_sent_at' => now()->subMinutes(10),
        ]);

        Http::fake(['*' => Http::response([], 200)]);

        $this->artisan('app:send-appointment-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_command_skips_appointments_outside_window(): void
    {
        Mail::fake();

        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create(['tenant_id' => $tenant->id]);
        $contact = Contact::factory()->create(['client_id' => $client->id, 'email' => 'x@x.com']);
        $service = Service::factory()->create(['client_id' => $client->id]);

        Appointment::factory()->create([
            'client_id'        => $client->id,
            'contact_id'       => $contact->id,
            'service_id'       => $service->id,
            'status'           => 'confirmed',
            'scheduled_at'     => now()->addHours(12),
            'ends_at'          => now()->addHours(13),
            'reminder_sent_at' => null,
        ]);

        $this->artisan('app:send-appointment-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_command_skips_contact_with_no_email(): void
    {
        Mail::fake();

        $tenant  = Tenant::factory()->create();
        $client  = Client::factory()->create([
            'tenant_id'       => $tenant->id,
            'wa_access_token' => 'fake-token',
            'phone_number_id' => '111222333',
        ]);
        $contact = Contact::factory()->create([
            'client_id' => $client->id,
            'email'     => null,
        ]);
        $service = Service::factory()->create(['client_id' => $client->id]);

        $appt = Appointment::factory()->create([
            'client_id'        => $client->id,
            'contact_id'       => $contact->id,
            'service_id'       => $service->id,
            'status'           => 'confirmed',
            'scheduled_at'     => now()->addHours(24),
            'ends_at'          => now()->addHours(25),
            'reminder_sent_at' => null,
        ]);

        Http::fake(['*' => Http::response(['messages' => [['id' => 'wamid.456']]], 200)]);

        $this->artisan('app:send-appointment-reminders')->assertSuccessful();

        Mail::assertNothingSent();
        $this->assertNotNull($appt->fresh()->reminder_sent_at);
    }

    public function test_reminder_command_is_scheduled_hourly(): void
    {
        /** @var Schedule $schedule */
        $schedule = app(Schedule::class);

        $commandNames = collect($schedule->events())
            ->map(fn ($e) => $e->command ?? '')
            ->toArray();

        $found = collect($commandNames)->contains(
            fn ($cmd) => str_contains($cmd, 'send-appointment-reminders')
        );

        $this->assertTrue($found, 'app:send-appointment-reminders is not registered in the scheduler');
    }
}
