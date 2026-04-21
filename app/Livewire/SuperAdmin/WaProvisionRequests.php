<?php

namespace App\Livewire\SuperAdmin;

use App\Mail\WhatsAppReadyMail;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Tenant;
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

    // Confirm: rechazar solicitud
    public bool  $showConfirmReject  = false;
    public ?int  $confirmRejectId    = null;

    // Confirm: desconectar número
    public bool   $showConfirmDisconnect  = false;
    public ?int   $confirmDisconnectId    = null;
    public string $confirmDisconnectName  = '';

    // Form para asignación directa
    public bool   $assigningDirect   = false;
    public ?int   $assignClientId    = null;
    public string $assignPhoneId     = '';
    public string $assignToken       = '';
    public string $assignNotes       = '';
    public string $assignCountryCode = '+57';
    public string $assignPhoneNumber = '';

    protected function rules(): array
    {
        return [
            'phone_number_id' => 'required|string|max:50',
            'wa_access_token' => 'required|string|max:1000',
            'superadmin_notes' => 'nullable|string|max:500',
        ];
    }

    protected function assignRules(): array
    {
        return [
            'assignClientId' => 'required|integer|exists:clients,id',
            'assignPhoneId'  => 'required|string|max:50',
            'assignToken'    => 'required|string|max:1000',
            'assignNotes'    => 'nullable|string|max:500',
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

        $req = WhatsAppProvisionRequest::with(['client', 'branch', 'requestedBy'])->findOrFail($this->completingId);

        // Guardar en la sucursal (si es solicitud de branch) o en el cliente
        if ($req->branch_id && $req->branch) {
            $req->branch->update([
                'phone_number_id' => trim($this->phone_number_id),
                'wa_access_token' => trim($this->wa_access_token),
            ]);
        } else {
            $req->client->update([
                'phone_number_id' => trim($this->phone_number_id),
                'wa_access_token' => trim($this->wa_access_token),
            ]);
        }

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

    public function askReject(int $id): void
    {
        $this->confirmRejectId   = $id;
        $this->showConfirmReject = true;
    }

    public function cancelReject(): void
    {
        $this->showConfirmReject = false;
        $this->confirmRejectId   = null;
    }

    public function reject(): void
    {
        if (!$this->confirmRejectId) return;
        WhatsAppProvisionRequest::findOrFail($this->confirmRejectId)->delete();
        $this->cancelReject();
        $this->dispatch('toast', message: 'Solicitud eliminada', type: 'warning');
    }

    public function openAssign(): void
    {
        $this->assigningDirect   = true;
        $this->assignClientId    = null;
        $this->assignPhoneId     = '';
        $this->assignToken       = '';
        $this->assignNotes       = '';
        $this->assignCountryCode = '+57';
        $this->assignPhoneNumber = '';
        $this->resetValidation();
    }

    public function cancelAssign(): void
    {
        $this->assigningDirect = false;
        $this->reset(['assignClientId', 'assignPhoneId', 'assignToken', 'assignNotes', 'assignPhoneNumber', 'assignCountryCode']);
    }

    public function saveAssign(): void
    {
        $this->validate($this->assignRules());

        $client = Client::withoutGlobalScopes()->findOrFail($this->assignClientId);

        $requestedPhone = $this->assignPhoneNumber
            ? trim($this->assignCountryCode) . trim($this->assignPhoneNumber)
            : null;

        $client->update([
            'phone_number_id' => trim($this->assignPhoneId),
            'wa_access_token' => trim($this->assignToken),
        ]);

        // Registrar el número en la solicitud si existe, o crear un registro
        if ($requestedPhone) {
            \App\Models\WhatsAppProvisionRequest::updateOrCreate(
                ['client_id' => $client->id, 'status' => 'completed'],
                [
                    'tenant_id'       => $client->tenant_id,
                    'requested_by'    => auth()->id(),
                    'requested_phone' => $requestedPhone,
                    'status'          => 'completed',
                    'completed_at'    => now(),
                    'superadmin_notes' => $this->assignNotes ?: 'Asignación directa',
                ]
            );
        }

        $this->cancelAssign();
        $this->dispatch('toast', message: 'Número asignado correctamente', type: 'success');
    }

    public function askDisconnect(int $clientId, string $clientName): void
    {
        $this->confirmDisconnectId   = $clientId;
        $this->confirmDisconnectName = $clientName;
        $this->showConfirmDisconnect = true;
    }

    public function cancelDisconnectClient(): void
    {
        $this->showConfirmDisconnect = false;
        $this->confirmDisconnectId   = null;
        $this->confirmDisconnectName = '';
    }

    public function disconnectClient(): void
    {
        if (!$this->confirmDisconnectId) return;
        $client = Client::withoutGlobalScopes()->findOrFail($this->confirmDisconnectId);
        $client->update(['phone_number_id' => null, 'wa_access_token' => null]);
        WhatsAppProvisionRequest::where('client_id', $this->confirmDisconnectId)->delete();
        $this->cancelDisconnectClient();
        $this->dispatch('toast', message: 'WhatsApp desconectado', type: 'warning');
    }

    public function render()
    {
        $query = WhatsAppProvisionRequest::with(['client', 'branch', 'tenant', 'requestedBy'])
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest();

        $requests = $query->paginate(20);

        $pendingCount = WhatsAppProvisionRequest::whereIn('status', ['pending', 'processing'])->count();

        // Negocios con número activo
        $activeNumbers = Client::withoutGlobalScopes()
            ->whereNotNull('phone_number_id')
            ->where('phone_number_id', '!=', '')
            ->with('tenant')
            ->orderBy('name')
            ->get();

        // Todos los negocios para el select del modal
        $allClients = Client::withoutGlobalScopes()
            ->orderBy('name')
            ->get(['id', 'name', 'tenant_id']);

        return view('livewire.super-admin.wa-provision-requests', compact('requests', 'pendingCount', 'activeNumbers', 'allClients'));
    }
}
