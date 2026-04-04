<?php

namespace App\Console\Commands;

use App\Mail\BookingReminderMail;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    protected $signature   = 'app:send-appointment-reminders';
    protected $description = 'Send 24-hour reminder via WhatsApp and email for upcoming confirmed appointments';

    public function handle(): int
    {
        $appointments = Appointment::query()
            ->with(['contact', 'service', 'client'])
            ->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now()->addHours(23), now()->addHours(25)])
            ->get();

        $this->info("Found {$appointments->count()} appointment(s) to remind.");

        foreach ($appointments as $appt) {
            $whatsappOk = $this->sendWhatsApp($appt);
            $this->sendEmail($appt);

            if ($whatsappOk) {
                $appt->update(['reminder_sent_at' => now()]);
            }
        }

        return self::SUCCESS;
    }

    private function sendWhatsApp(Appointment $appt): bool
    {
        $client  = $appt->client;
        $contact = $appt->contact;
        $service = $appt->service;
        $time    = $appt->scheduled_at->format('H:i');

        $body = "Hola {$contact->name}, te recordamos que tenés un turno mañana: "
              . "{$service->name} a las {$time}. — {$client->name}";

        try {
            Http::withToken($client->wa_access_token)
                ->post("https://graph.facebook.com/v19.0/{$client->phone_number_id}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $contact->phone,
                    'type'              => 'text',
                    'text'              => ['body' => $body],
                ])
                ->throw();

            return true;
        } catch (\Throwable $e) {
            Log::error("WhatsApp reminder failed for appointment {$appt->id}: " . $e->getMessage());
            return false;
        }
    }

    private function sendEmail(Appointment $appt): void
    {
        if (! $appt->contact->email) {
            return;
        }

        try {
            Mail::to($appt->contact->email)->send(new BookingReminderMail($appt));
        } catch (\Throwable $e) {
            Log::error("Email reminder failed for appointment {$appt->id}: " . $e->getMessage());
        }
    }
}
