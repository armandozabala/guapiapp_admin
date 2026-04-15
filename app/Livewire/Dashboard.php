<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WhatsAppProvisionRequest;
use Livewire\Component;

class Dashboard extends Component
{
    public ?int $filterTenantId = null;

    public function render()
    {
        $user    = auth()->user();
        $tenants = $user->isSuperAdmin() ? Tenant::orderBy('name')->get() : collect();

        if ($user->isSuperAdmin()) {
            $clientQuery = Client::withoutGlobalScopes()->where('active', true);
            if ($this->filterTenantId) {
                $clientQuery->where('tenant_id', $this->filterTenantId);
            }
            $clientIds = $clientQuery->pluck('id');
        } elseif ($user->isAdmin()) {
            $clientIds = Client::where('tenant_id', $user->tenant_id)->where('active', true)->pluck('id');
        } else {
            $clientIds = $user->clients()->where('active', true)->pluck('clients.id');
        }

        $openConversations = Conversation::withoutGlobalScopes()
            ->whereIn('client_id', $clientIds)
            ->where('status', 'open')
            ->count();

        $unreadMessages = Conversation::withoutGlobalScopes()
            ->whereIn('client_id', $clientIds)
            ->sum('unread_count');

        $activeClients = $clientIds->count();

        $todayAppointments = Appointment::withoutGlobalScopes()
            ->whereIn('client_id', $clientIds)
            ->whereDate('scheduled_at', today())
            ->count();

        $recentConversations = $user->isSuperAdmin() ? collect() : Conversation::withoutGlobalScopes()
            ->whereIn('client_id', $clientIds)
            ->with(['contact', 'client'])
            ->where('status', 'open')
            ->orderByDesc('last_message_at')
            ->limit(5)
            ->get();

        $totalTenants = $user->isSuperAdmin() ? Tenant::withoutGlobalScopes()->count() : 0;
        $totalUsers   = $user->isSuperAdmin() ? User::withoutGlobalScopes()->whereIn('role', ['admin', 'recepcionista'])->count() : 0;

        $pendingWaRequests = $user->isSuperAdmin()
            ? WhatsAppProvisionRequest::with(['client', 'tenant', 'requestedBy'])
                ->whereIn('status', ['pending', 'processing'])
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('dashboard', [
            'user'               => $user,
            'tenants'            => $tenants,
            'openConversations'  => $openConversations,
            'unreadMessages'     => $unreadMessages,
            'activeClients'      => $activeClients,
            'todayAppointments'  => $todayAppointments,
            'recentConversations'=> $recentConversations,
            'totalTenants'       => $totalTenants,
            'totalUsers'         => $totalUsers,
            'pendingWaRequests'  => $pendingWaRequests,
        ])->layout('components.layouts.app');
    }
}
