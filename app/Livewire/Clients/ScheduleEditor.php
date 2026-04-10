<?php

namespace App\Livewire\Clients;

use App\Models\Branch;
use App\Models\Client;
use Livewire\Component;

class ScheduleEditor extends Component
{
    public Client  $client;
    public ?Branch $branch = null;
    public string  $bookingEmail = '';
    public ?int    $bookingAdvanceMinutes = null;
    public bool    $saved = false;

    public function mount(Client $client, ?Branch $branch = null): void
    {
        $this->client  = $client;
        $this->branch  = $branch ?? $client->mainBranch;

        $this->bookingEmail          = $client->booking_email ?? '';
        $this->bookingAdvanceMinutes = $client->booking_advance_minutes;
    }

    public function save(): void
    {
        $this->validate([
            'bookingEmail'          => 'nullable|email|max:120',
            'bookingAdvanceMinutes' => 'nullable|integer|min:0',
        ]);

        $this->client->update([
            'booking_email'           => $this->bookingEmail ?: null,
            'booking_advance_minutes' => $this->bookingAdvanceMinutes,
        ]);

        $this->saved = true;
    }

    public function render()
    {
        // Re-fetch branch fresh from DB to guarantee portal_token is loaded
        $branch = $this->branch ? \App\Models\Branch::find($this->branch->id) : null;

        $portalLink = ($branch && $branch->portal_token)
            ? route('portal.booking.branch', $branch->portal_token)
            : route('portal.booking', $this->client->portal_token);

        return view('livewire.clients.schedule-editor', [
            'portalLink' => $portalLink,
        ]);
    }
}
