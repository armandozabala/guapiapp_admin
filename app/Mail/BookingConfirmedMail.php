<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        $appt = $this->appointment;
        $service = $appt->service->name;
        $date = $appt->scheduled_at->format('d/m/Y H:i');
        return new Envelope(subject: "Nueva reserva — {$service} — {$date}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-confirmed');
    }
}
