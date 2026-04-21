<?php

namespace App\Livewire\Settings;

use App\Mail\WhatsAppRequestedMail;
use App\Models\Client;
use App\Models\WhatsAppProvisionRequest;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class WaProvisionRequest extends Component
{
    // Modal: solicitar número
    public bool   $showRequestModal   = false;
    public ?int   $requestClientId    = null;
    public string $requestCountryCode = '+57';
    public string $requestPhoneNumber = '';

    // Modal: cancelar solicitud
    public bool $showCancelModal  = false;
    public ?int $cancelRequestId  = null;

    // Modal: editar credenciales (phone_number_id + token)
    public bool   $showEditModal    = false;
    public ?int   $editClientId     = null;
    public string $phone_number_id  = '';
    public string $wa_access_token  = '';
    public string $booking_email    = '';

    // Modal: confirmar desconexión
    public bool   $showDisconnectModal  = false;
    public ?int   $disconnectClientId   = null;
    public string $disconnectClientName = '';

    protected function rules(): array
    {
        return [
            'requestCountryCode'  => 'required|string|regex:/^\+[0-9]{1,4}$/|max:6',
            'requestPhoneNumber'  => 'required|string|regex:/^[0-9\s\-]{6,15}$/|max:20',
            'phone_number_id' => 'required|string|max:50',
            'wa_access_token' => 'required|string|max:1000',
            'booking_email'  => 'nullable|email|max:255',
        ];
    }

    protected function messages(): array
    {
        return [
            'requestCountryCode.required' => 'Ingresá el código de país.',
            'requestCountryCode.regex'    => 'Formato inválido. Ej: +57',
            'requestPhoneNumber.required' => 'Ingresá el número de teléfono.',
            'requestPhoneNumber.regex'    => 'Solo números, sin código de país.',
            'phone_number_id.required' => 'El Phone Number ID es requerido.',
            'wa_access_token.required' => 'El Access Token es requerido.',
        ];
    }

    // ── Cancelar solicitud ───────────────────────────────────────────────────

    public function askCancelRequest(int $requestId): void
    {
        $this->cancelRequestId = $requestId;
        $this->showCancelModal = true;
    }

    public function closeCancelModal(): void
    {
        $this->showCancelModal = false;
        $this->cancelRequestId = null;
    }

    public function deleteRequest(): void
    {
        if (!$this->cancelRequestId) return;
        $user = auth()->user();
        WhatsAppProvisionRequest::where('id', $this->cancelRequestId)
            ->where('tenant_id', $user->tenant_id)
            ->delete();
        $this->closeCancelModal();
        $this->dispatch('toast', message: 'Solicitud cancelada', type: 'warning');
    }

    // ── Solicitar número ──────────────────────────────────────────────────────

    public function openRequest(int $clientId): void
    {
        $this->requestClientId    = $clientId;
        $this->requestPhoneNumber = '';
        $this->requestCountryCode = '+57';
        $this->resetValidation();
        $this->showRequestModal   = true;
    }

    public function cancelRequest(): void
    {
        $this->showRequestModal   = false;
        $this->requestClientId    = null;
        $this->requestCountryCode = '+57';
        $this->requestPhoneNumber = '';
    }

    public function submitRequest(): void
    {
        $this->validateOnly('requestCountryCode');
        $this->validateOnly('requestPhoneNumber');

        $user   = auth()->user();
        $client = Client::where('tenant_id', $user->tenant_id)->findOrFail($this->requestClientId);

        $exists = WhatsAppProvisionRequest::where('client_id', $client->id)
            ->whereIn('status', ['pending', 'processing'])
            ->exists();

        if ($exists) {
            $this->addError('requestPhone', 'Ya hay una solicitud activa para este negocio.');
            return;
        }

        $req = WhatsAppProvisionRequest::create([
            'client_id'       => $client->id,
            'tenant_id'       => $user->tenant_id,
            'requested_by'    => $user->id,
            'requested_phone' => trim($this->requestCountryCode) . trim($this->requestPhoneNumber),
            'status'          => 'pending',
        ]);

        // Notificar al superadmin
        try {
            $notifyEmail = config('guapi.superadmin_notify_email', 'superadmin@admin.com');
            $req->load(['client', 'tenant', 'requestedBy']);
            Mail::to($notifyEmail)->send(new WhatsAppRequestedMail($req));
        } catch (\Throwable) {
            // No bloquear el flujo si el mail falla
        }

        $this->cancelRequest();
        $this->dispatch('toast', message: 'Solicitud enviada — el equipo de Guapi la procesará pronto', type: 'success');
    }

    // ── Editar credenciales ───────────────────────────────────────────────────

    public function openEdit(int $clientId): void
    {
        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($clientId);

        $this->editClientId    = $clientId;
        $this->phone_number_id = $client->phone_number_id ?? '';
        $this->wa_access_token = $client->wa_access_token ?? '';
        $this->booking_email   = $client->booking_email   ?? '';
        $this->resetValidation();
        $this->showEditModal = true;
    }

    public function cancelEdit(): void
    {
        $this->showEditModal   = false;
        $this->editClientId    = null;
        $this->reset(['phone_number_id', 'wa_access_token', 'booking_email']);
    }

    public function saveEdit(): void
    {
        $this->validateOnly('phone_number_id');
        $this->validateOnly('wa_access_token');
        $this->validateOnly('booking_email');

        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($this->editClientId);

        $client->update([
            'phone_number_id' => trim($this->phone_number_id),
            'wa_access_token' => trim($this->wa_access_token),
            'booking_email'   => $this->booking_email ?: null,
        ]);

        $this->cancelEdit();
        $this->dispatch('toast', message: 'Credenciales actualizadas', type: 'success');
    }

    // ── Desconectar ───────────────────────────────────────────────────────────

    public function confirmDisconnect(int $clientId, string $clientName): void
    {
        $this->disconnectClientId   = $clientId;
        $this->disconnectClientName = $clientName;
        $this->showDisconnectModal  = true;
    }

    public function disconnect(): void
    {
        $client = Client::where('tenant_id', auth()->user()->tenant_id)->findOrFail($this->disconnectClientId);

        $client->update(['phone_number_id' => null, 'wa_access_token' => null]);

        $this->showDisconnectModal  = false;
        $this->disconnectClientId   = null;
        $this->disconnectClientName = '';

        $this->dispatch('toast', message: 'WhatsApp desconectado', type: 'warning');
    }

    public function cancelDisconnect(): void
    {
        $this->showDisconnectModal  = false;
        $this->disconnectClientId   = null;
        $this->disconnectClientName = '';
    }

    // ── Render ────────────────────────────────────────────────────────────────

    public function render()
    {
        $tenantId = auth()->user()->tenant_id;

        $clients = Client::where('tenant_id', $tenantId)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        $requests = WhatsAppProvisionRequest::where('tenant_id', $tenantId)
            ->latest()
            ->get()
            ->groupBy('client_id')
            ->map(fn($group) => $group->first());

        return view('livewire.settings.wa-provision-request', compact('clients', 'requests'));
    }
}
