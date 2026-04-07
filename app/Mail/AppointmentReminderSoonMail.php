<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Services\MapService;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentReminderSoonMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment)
    {
        $this->mapUrl = $appointment->client->address
            ? MapService::staticMapUrl($appointment->client->address)
            : null;
    }

    public ?string $mapUrl = null;

    public function envelope(): Envelope
    {
        $service = $this->appointment->service->name;
        $time    = $this->appointment->scheduled_at->format('g:i A');
        $client  = $this->appointment->client->name;

        return new Envelope(
            subject: "⏰ Tu cita es en 2 horas: {$service} a las {$time} — {$client}"
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-reminder-soon');
    }
}
