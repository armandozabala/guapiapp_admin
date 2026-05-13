<?php

namespace App\Livewire\Clients;

use App\Models\Branch;
use App\Models\Client;
use Livewire\Component;

class ScheduleEditor extends Component
{
    public Client  $client;
    public ?Branch $branch = null;
    public ?int    $selectedBranchId = null;
    public string  $bookingEmail = '';
    public ?int    $bookingAdvanceMinutes = null;
    public bool    $saved = false;

    public function mount(Client $client, ?Branch $branch = null): void
    {
        $this->client = $client;
        $this->branch = $branch ?? $client->mainBranch;
        $this->selectedBranchId = $this->branch?->id;

        $this->bookingEmail = $client->booking_email ?? '';
        $this->bookingAdvanceMinutes = $this->branch?->booking_advance_minutes
            ?? $client->booking_advance_minutes;
    }

    public function switchBranch(int $branchId): void
    {
        $this->branch = Branch::findOrFail($branchId);
        $this->selectedBranchId = $branchId;
        $this->bookingAdvanceMinutes = $this->branch->booking_advance_minutes
            ?? $this->client->booking_advance_minutes;
        $this->saved = false;
    }

    public function save(): void
    {
        $this->validate([
            'bookingEmail'          => 'nullable|email|max:120',
            'bookingAdvanceMinutes' => 'nullable|integer|min:0',
        ]);

        $advanceMinutes = ($this->bookingAdvanceMinutes !== '' && $this->bookingAdvanceMinutes !== null)
            ? (int) $this->bookingAdvanceMinutes
            : null;

        $this->client->update(['booking_email' => $this->bookingEmail ?: null]);

        if ($this->branch) {
            $this->branch->update(['booking_advance_minutes' => $advanceMinutes]);
        } else {
            $this->client->update(['booking_advance_minutes' => $advanceMinutes]);
        }

        $this->saved = true;
    }

    public function render()
    {
        $branch = $this->branch ? Branch::find($this->branch->id) : null;
        $branches = $this->client->activeBranches()->get();

        $portalLink = ($branch && $branch->portal_token)
            ? route('portal.booking.branch', $branch->portal_token)
            : route('portal.booking', $this->client->portal_token);

        return view('livewire.clients.schedule-editor', [
            'portalLink' => $portalLink,
            'branches'   => $branches,
        ]);
    }
}
