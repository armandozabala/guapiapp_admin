<?php

namespace App\Console\Commands;

use App\Mail\AppointmentReminderSoonMail;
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
        $this->send24hReminders();
        $this->send2hReminders();

        return self::SUCCESS;
    }

    private function send24hReminders(): void
    {
        $appointments = Appointment::query()
            ->with(['contact', 'service', 'client'])
            ->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now()->addHours(23), now()->addHours(25)])
            ->get();

        $this->info("24h reminders: {$appointments->count()} appointment(s).");

        foreach ($appointments as $appt) {
            $this->sendWhatsApp($appt, '24h');
            $this->sendEmail($appt, 'booking-reminder');
            $appt->update(['reminder_sent_at' => now()]);
        }
    }

    private function send2hReminders(): void
    {
        $appointments = Appointment::query()
            ->with(['contact', 'service', 'client'])
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereNull('reminder_2h_sent_at')
            ->whereBetween('scheduled_at', [now()->addMinutes(110), now()->addMinutes(130)])
            ->get();

        $this->info("2h reminders: {$appointments->count()} appointment(s).");

        foreach ($appointments as $appt) {
            $this->sendWhatsApp($appt, '2h');
            $this->sendEmail($appt, '2h');
            $appt->update(['reminder_2h_sent_at' => now()]);
        }
    }

    private function sendWhatsApp(Appointment $appt, string $type): void
    {
        $client  = $appt->client;
        $contact = $appt->contact;
        $service = $appt->service;
        $time    = $appt->scheduled_at->format('g:i A');

        $body = $type === '2h'
            ? "⏰ Hola {$contact->name}, tu cita es en 2 horas: {$service->name} a las {$time}. — {$client->name}"
            : "Hola {$contact->name}, te recordamos que tenés un turno mañana: {$service->name} a las {$time}. — {$client->name}";

        try {
            Http::withToken($client->wa_access_token)
                ->post("https://graph.facebook.com/v25.0/{$client->phone_number_id}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => preg_replace('/\D/', '', $contact->phone),
                    'type'              => 'text',
                    'text'              => ['body' => $body],
                ])
                ->throw();
        } catch (\Throwable $e) {
            Log::error("WhatsApp {$type} reminder failed for appointment {$appt->id}: " . $e->getMessage());
        }
    }

    private function sendEmail(Appointment $appt, string $type): void
    {
        if (! $appt->contact->email) {
            return;
        }

        try {
            $mailable = $type === '2h'
                ? new AppointmentReminderSoonMail($appt)
                : new BookingReminderMail($appt);

            Mail::to($appt->contact->email)->send($mailable);
        } catch (\Throwable $e) {
            Log::error("Email {$type} reminder failed for appointment {$appt->id}: " . $e->getMessage());
        }
    }
}
