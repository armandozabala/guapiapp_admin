<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $service = $this->appointment->service->name;
        $date    = $this->appointment->scheduled_at->format('d/m/Y H:i');
        return new Envelope(subject: "Tu cita ha sido cancelada — {$service} — {$date}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-cancelled');
    }
}
