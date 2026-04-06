<?php

namespace App\Mail;

use App\Models\WhatsAppProvisionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WhatsAppRequestedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WhatsAppProvisionRequest $provisionRequest) {}

    public function envelope(): Envelope
    {
        $client = $this->provisionRequest->client->name ?? '—';
        return new Envelope(subject: "📲 Nueva solicitud de WhatsApp — {$client}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.whatsapp-requested');
    }
}
