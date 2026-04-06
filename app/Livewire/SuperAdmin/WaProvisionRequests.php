<?php

namespace App\Livewire\SuperAdmin;

use App\Mail\WhatsAppReadyMail;
use App\Models\Client;
use App\Models\WhatsAppProvisionRequest;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class WaProvisionRequests extends Component
{
    use WithPagination;

    public string $filterStatus = '';

    // Form para completar una solicitud
    public ?int   $completingId    = null;
    public string $phone_number_id = '';
    public string $wa_access_token = '';
    public string $superadmin_notes = '';

    protected function rules(): array
    {
        return [
            'phone_number_id' => 'required|string|max:50',
            'wa_access_token' => 'required|string|max:1000',
            'superadmin_notes' => 'nullable|string|max:500',
        ];
    }

    public function markProcessing(int $id): void
    {
        WhatsAppProvisionRequest::findOrFail($id)->update(['status' => 'processing']);
        $this->dispatch('toast', message: 'Solicitud marcada como en proceso', type: 'info');
    }

    public function openComplete(int $id): void
    {
        $this->completingId     = $id;
        $this->phone_number_id  = '';
        $this->wa_access_token  = '';
        $this->superadmin_notes = '';
        $this->resetValidation();
    }

    public function cancelComplete(): void
    {
        $this->completingId = null;
        $this->reset(['phone_number_id', 'wa_access_token', 'superadmin_notes']);
    }

    public function complete(): void
    {
        $this->validate();

        $req = WhatsAppProvisionRequest::with(['client', 'requestedBy'])->findOrFail($this->completingId);

        // Guardar en el cliente
        $req->client->update([
            'phone_number_id' => trim($this->phone_number_id),
            'wa_access_token' => trim($this->wa_access_token),
        ]);

        // Marcar como completado
        $req->update([
            'status'          => 'completed',
            'superadmin_notes' => $this->superadmin_notes ?: null,
            'completed_at'    => now(),
        ]);

        // Notificar al admin que solicitó
        try {
            Mail::to($req->requestedBy->email)->send(new WhatsAppReadyMail($req->client));
        } catch (\Throwable) {
            // No bloquear si el mail falla
        }

        $this->cancelComplete();
        $this->dispatch('toast', message: 'WhatsApp activado y admin notificado', type: 'success');
    }

    public function reject(int $id): void
    {
        WhatsAppProvisionRequest::findOrFail($id)->update([
            'status' => 'rejected',
            'superadmin_notes' => 'Solicitud rechazada por el administrador del sistema.',
        ]);
        $this->dispatch('toast', message: 'Solicitud rechazada', type: 'warning');
    }

    public function render()
    {
        $query = WhatsAppProvisionRequest::with(['client', 'tenant', 'requestedBy'])
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest();

        $requests = $query->paginate(20);

        $pendingCount = WhatsAppProvisionRequest::whereIn('status', ['pending', 'processing'])->count();

        return view('livewire.super-admin.wa-provision-requests', compact('requests', 'pendingCount'));
    }
}
