<?php

namespace App\Jobs;

use App\Actions\SendWhatsAppMessage;
use App\Models\Conversation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWelcomeMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Conversation $conversation) {}

    public function handle(SendWhatsAppMessage $action): void
    {
        $name = $this->conversation->contact->name ?? 'cliente';
        $businessName = $this->conversation->client->name;

        $action->execute(
            $this->conversation,
            "¡Hola {$name}! 👋 Gracias por escribirnos a {$businessName}. En breve te atendemos. ¿En qué podemos ayudarte?"
        );
    }
}
