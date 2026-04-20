<?php

namespace App\Livewire\Customers;

use App\Actions\SendWhatsAppMessage;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Service;
use App\Models\StaffMember;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class CustomerList extends Component
{
    use WithPagination;

    // ── Filtros ───────────────────────────────────────────────────────────────
    public string $search       = '';
    public string $filterService  = '';
    public string $filterStaff    = '';
    public string $filterBranch   = '';
    public string $filterDateFrom = '';
    public string $filterDateTo   = '';
    public string $filterStatus   = '';

    // ── Paginación ────────────────────────────────────────────────────────────
    public int $perPage = 10;

    // ── Selección de contactos ────────────────────────────────────────────────
    public array $selectedContacts = [];
    public bool  $selectAll        = false;

    // ── Modal envío masivo ────────────────────────────────────────────────────
    public bool   $showBulkModal    = false;
    public int    $bulkStep         = 1;
    public string $selectedTemplate = '';
    public string $bulkMessage      = '';
    public int    $sendingTotal     = 0;
    public array  $sendErrors       = [];
    public array  $currentPageIds   = [];   // IDs de la página visible — se actualiza en render()

    // ── Ordenamiento ──────────────────────────────────────────────────────────
    public string $sortBy  = 'last_appointment';
    public string $sortDir = 'desc';

    // ── Helpers de ordenamiento ───────────────────────────────────────────────
    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'desc';
        }
        $this->resetPage();
    }

    // ── Reset paginación cuando cambia cualquier filtro ───────────────────────
    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedFilterService(): void  { $this->resetPage(); }
    public function updatedFilterStaff(): void    { $this->resetPage(); }
    public function updatedFilterBranch(): void   { $this->resetPage(); }
    public function updatedFilterDateFrom(): void  { $this->resetPage(); }
    public function updatedFilterDateTo(): void    { $this->resetPage(); }
    public function updatedFilterStatus(): void    { $this->resetPage(); }
    public function updatedPerPage(): void         { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->search        = '';
        $this->filterService  = '';
        $this->filterStaff    = '';
        $this->filterBranch   = '';
        $this->filterDateFrom = '';
        $this->filterDateTo   = '';
        $this->filterStatus   = '';
        $this->resetPage();
    }

    // ── Métodos de selección ──────────────────────────────────────────────────

    public function toggleContact(int $id): void
    {
        if (in_array($id, $this->selectedContacts)) {
            $this->selectedContacts = array_values(array_filter(
                $this->selectedContacts, fn ($v) => $v !== $id
            ));
            $this->selectAll = false;
        } else {
            $this->selectedContacts[] = $id;
        }
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selectedContacts = $this->currentPageIds;
        } else {
            $this->selectedContacts = [];
        }
    }

    public function clearSelection(): void
    {
        $this->selectedContacts = [];
        $this->selectAll        = false;
    }

    // ── Métodos del modal bulk ────────────────────────────────────────────────

    public function openBulkModal(): void
    {
        $this->bulkStep         = 1;
        $this->selectedTemplate = '';
        $this->bulkMessage      = '';
        $this->sendingTotal     = 0;
        $this->sendErrors       = [];
        $this->showBulkModal    = true;
    }

    public function selectTemplate(string $key): void
    {
        $this->selectedTemplate = $key;
        $this->bulkMessage      = $this->getBulkTemplates()[$key]['body'] ?? '';
    }

    public function nextStep(): void
    {
        $this->validate(['bulkMessage' => 'required|max:4096']);
        $this->bulkStep = 2;
    }

    public function prevStep(): void
    {
        $this->bulkStep = 1;
    }

    public function closeBulkModal(): void
    {
        $this->showBulkModal    = false;
        $this->bulkStep         = 1;
        $this->bulkMessage      = '';
        $this->selectedTemplate = '';
        $this->sendErrors       = [];
    }

    public function closeBulkModalAndClear(): void
    {
        $this->closeBulkModal();
        $this->clearSelection();
    }

    public function sendBulk(SendWhatsAppMessage $action): void
    {
        if (empty($this->selectedContacts)) {
            $this->addError('selectedContacts', 'Seleccioná al menos un contacto.');
            return;
        }

        $this->validate(['bulkMessage' => 'required|max:4096']);

        $templates   = $this->getBulkTemplates();
        $tplDef      = $templates[$this->selectedTemplate] ?? [];
        $metaName    = $tplDef['meta_template'] ?? null;
        $metaParams  = $tplDef['meta_params'] ?? [];

        $contacts = Contact::with('client')
            ->whereIn('id', $this->selectedContacts)
            ->get();

        $this->sendingTotal = $contacts->count();
        $this->sendErrors   = [];

        foreach ($contacts as $contact) {
            try {
                $client = $contact->client;

                $conversation = Conversation::firstOrCreate(
                    ['client_id' => $contact->client_id, 'contact_id' => $contact->id],
                    ['status' => 'open', 'unread_count' => 0]
                );

                if ($metaName && $client->wa_access_token && $client->phone_number_id) {
                    $resolved = array_map(fn($p) => [
                        'type' => 'text',
                        'text' => match($p['field']) {
                            'contact_name' => $contact->name ?? '',
                            'client_name'  => $client->name ?? '',
                            default        => '',
                        },
                    ], $metaParams);

                    $body = str_replace(
                        ['{{nombre_cliente}}', '{{nombre_negocio}}'],
                        [$contact->name ?? '', $client->name ?? ''],
                        $this->bulkMessage
                    );

                    $response = \Illuminate\Support\Facades\Http::withToken($client->wa_access_token)
                        ->post("https://graph.facebook.com/v25.0/{$client->phone_number_id}/messages", [
                            'messaging_product' => 'whatsapp',
                            'to'                => ltrim($contact->phone, '+'),
                            'type'              => 'template',
                            'template'          => [
                                'name'       => $metaName,
                                'language'   => ['code' => 'es'],
                                'components' => [['type' => 'body', 'parameters' => $resolved]],
                            ],
                        ])
                        ->throw();

                    \App\Models\Message::create([
                        'conversation_id' => $conversation->id,
                        'direction'       => 'outbound',
                        'body'            => $body,
                        'wa_message_id'   => $response->json('messages.0.id'),
                        'type'            => 'text',
                    ]);

                    $conversation->update([
                        'last_message_at'   => now(),
                        'last_message_body' => $body,
                    ]);
                } else {
                    $conversation->load(['client', 'contact']);
                    $finalMessage = str_replace('{{nombre_negocio}}', $client->name ?? '', $this->bulkMessage);
                    $action->execute($conversation, $finalMessage);
                }
            } catch (Throwable $e) {
                $this->sendErrors[] = $contact->name ?? $contact->phone;
            }
        }

        $this->bulkStep = 3;
    }

    // ── Plantillas predefinidas ───────────────────────────────────────────────

    public function getBulkTemplates(): array
    {
        return [
            'bienvenida' => [
                'emoji'         => '🙌',
                'title'         => 'Bienvenida',
                'desc'          => 'Primer contacto con el negocio',
                'body'          => '¡Hola! 👋 Bienvenido/a a {{nombre_negocio}}  Estamos aquí para ayudarte con todo lo que necesites. ¿En qué podemos ayudarte hoy? 😊',
                'meta_template' => 'bienvenida_whatsapp',
                'meta_params'   => [['type' => 'text', 'field' => 'client_name']],
            ],
            'saludo_cordial' => [
                'emoji'         => '🤝',
                'title'         => 'Saludo cordial',
                'desc'          => 'Mantener el contacto',
                'body'          => "¡Hola, {{nombre_cliente}}! 👋\n\nTe saludamos cordialmente desde {{nombre_negocio}}.\n\nEstamos encantados de tenerte como cliente y queremos recordarte que estamos aquí para ayudarte en todo lo que necesites.\n\nSi tienes alguna pregunta o inquietud, no dudes en escribirnos. ¡Con gusto te atendemos! 😊\n\nSaludos!!!",
                'meta_template' => 'salud_cordial',
                'meta_params'   => [
                    ['type' => 'text', 'field' => 'contact_name'],
                    ['type' => 'text', 'field' => 'client_name'],
                ],
            ],
            'sin_verte' => [
                'emoji'  => '👋',
                'title'  => 'Tanto tiempo sin verte',
                'desc'   => 'Reactivar clientes inactivos',
                'body'   => '¡Hola! 👋 Hace tiempo que no te vemos por aquí y nos gustaría saber cómo estás. Te esperamos con los mejores servicios. ¡Reservá tu turno y te esperamos con gusto! 😊',
            ],
            'oferta' => [
                'emoji'         => '🎉',
                'title'         => 'Oferta especial',
                'desc'          => 'Descuentos y promociones',
                'body'          => "¡Hola! 🎉 Tenemos una oferta especial para ti. Esta semana contamos con descuentos exclusivos en nuestros servicios. ¡No te lo pierdas y reservá tu turno ahora! ✨\n\n{{nombre_negocio}}\n\nSaludos!!",
                'meta_template' => 'ofertas',
                'meta_params'   => [['type' => 'text', 'field' => 'client_name']],
            ],
            'novedad' => [
                'emoji'  => '📢',
                'title'  => 'Novedad / Nuevo servicio',
                'desc'   => 'Anunciar algo nuevo',
                'body'   => '¡Hola! 📢 Tenemos novedades para ti. Incorporamos nuevos servicios que creemos que te van a encantar. ¡Pasate a conocerlos y reservá tu cita! 🙌',
            ],
            'visitanos' => [
                'emoji'  => '🏠',
                'title'  => 'Visítanos',
                'desc'   => 'Invitar a reservar',
                'body'   => '¡Hola! 🏠 Te invitamos a visitarnos. Nuestro equipo está listo para atenderte con todo el cariño de siempre. ¡Reservá tu turno y te esperamos! 💫',
            ],
            'felicitacion' => [
                'emoji'  => '🎂',
                'title'  => 'Felicitación',
                'desc'   => 'Cumpleaños u ocasión especial',
                'body'   => '¡Hola! 🎂 Queremos felicitarte en este día especial. Gracias por confiar en nosotros. ¡Tenemos algo especial esperándote, pasate a visitarnos! 🥳',
            ],
            'personalizado' => [
                'emoji'  => '✍️',
                'title'  => 'Mensaje personalizado',
                'desc'   => 'Escribir desde cero',
                'body'   => '',
            ],
        ];
    }

    // ── Query base (reutilizada en render() y exportCsv()) ────────────────────
    private function getCustomersQuery(): Builder
    {
        // Client tiene TenantScope global — pluck('id') ya filtra por tenant del usuario autenticado
        $clientIds = Client::pluck('id');

        $query = Contact::query()
            ->whereIn('client_id', $clientIds)
            ->withCount('appointments')
            ->withMax('appointments', 'scheduled_at')
            ->withMin('appointments', 'scheduled_at');

        // Búsqueda libre
        if ($this->search !== '') {
            $search = $this->search;
            $query->where(fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        // Filtro por servicio
        if ($this->filterService !== '') {
            $serviceId = (int) $this->filterService;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('service_id', $serviceId)
            );
        }

        // Filtro por profesional
        if ($this->filterStaff !== '') {
            $staffId = (int) $this->filterStaff;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('staff_member_id', $staffId)
            );
        }

        // Filtro por negocio/sucursal
        if ($this->filterBranch !== '') {
            $branchId = (int) $this->filterBranch;
            $query->whereHas('appointments', fn ($q) =>
                $q->where('branch_id', $branchId)
            );
        }

        // Filtro por fecha desde
        if ($this->filterDateFrom !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '>=', $this->filterDateFrom)
            );
        }

        // Filtro por fecha hasta
        if ($this->filterDateTo !== '') {
            $query->whereHas('appointments', fn ($q) =>
                $q->where('scheduled_at', '<=', $this->filterDateTo . ' 23:59:59')
            );
        }

        // Filtro por estado (calculado sobre agregados)
        $sixtyDaysAgo = now()->subDays(60)->toDateTimeString();
        if ($this->filterStatus === 'nuevo') {
            $query->havingRaw('appointments_count < 3')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'regular') {
            $query->havingRaw('appointments_count BETWEEN 3 AND 4')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'frecuente') {
            $query->havingRaw('appointments_count >= 5')
                  ->havingRaw('appointments_max_scheduled_at >= ?', [$sixtyDaysAgo]);
        } elseif ($this->filterStatus === 'inactivo') {
            $query->havingRaw(
                '(appointments_count = 0 OR appointments_max_scheduled_at < ?)',
                [$sixtyDaysAgo]
            );
        }

        // Ordenamiento
        $dir = in_array(strtolower($this->sortDir), ['asc', 'desc']) ? $this->sortDir : 'desc';
        $query = match ($this->sortBy) {
            'name'             => $query->orderBy('name', $dir),
            'total_reservas'   => $query->orderBy('appointments_count', $dir),
            'primera_visita'   => $query->orderBy('appointments_min_scheduled_at', $dir),
            default            => $query->orderByRaw(
                "CASE WHEN appointments_max_scheduled_at IS NULL THEN 1 ELSE 0 END, appointments_max_scheduled_at {$dir}"
            ),
        };

        return $query;
    }

    // ── Stats rápidas ─────────────────────────────────────────────────────────
    private function getStats(): array
    {
        // Client tiene TenantScope global — filtra automáticamente por tenant
        $clientIds = Client::pluck('id');

        $base = Contact::query()->whereIn('client_id', $clientIds);

        $total = (clone $base)->count();

        $activeIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->where('scheduled_at', '>=', now()->subDays(30))
            ->distinct()
            ->pluck('contact_id');
        $activos = $activeIds->count();

        $frecuentesIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, COUNT(*) as cnt')
            ->groupBy('contact_id')
            ->havingRaw('cnt >= 5')
            ->pluck('contact_id');
        $frecuentes = $frecuentesIds->count();

        $inactivosIds = Appointment::query()
            ->whereIn('client_id', $clientIds)
            ->selectRaw('contact_id, MAX(scheduled_at) as last_appt')
            ->groupBy('contact_id')
            ->havingRaw('last_appt < ?', [now()->subDays(60)->toDateTimeString()])
            ->pluck('contact_id');
        // También incluir contactos sin ninguna cita
        $sinCitas = (clone $base)
            ->whereDoesntHave('appointments')
            ->count();
        $inactivos = $inactivosIds->count() + $sinCitas;

        return compact('total', 'activos', 'frecuentes', 'inactivos');
    }

    // ── Exportar CSV ──────────────────────────────────────────────────────────
    public function exportCsv()
    {
        $contacts = $this->getCustomersQuery()
            ->with(['appointments.service', 'appointments.staffMember', 'appointments.branch'])
            ->get();

        $filename = 'clientes-export-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->streamDownload(function () use ($contacts) {
            $handle = fopen('php://output', 'w');
            // BOM para Excel en Windows
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nombre', 'Teléfono', 'Email',
                'Servicios', 'Profesional (más frecuente)', 'Negocio/Sucursal (más frecuente)',
                'Total Reservas', 'Última Visita', 'Primera Visita', 'Estado',
            ]);

            foreach ($contacts as $contact) {
                $services  = $contact->appointments->pluck('service.name')->filter()->unique()->implode(', ');
                $staffName = $contact->appointments
                    ->groupBy('staff_member_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->staffMember?->name ?? '—';
                $branchName = $contact->appointments
                    ->groupBy('branch_id')
                    ->sortByDesc(fn ($g) => $g->count())
                    ->first()?->first()?->branch?->name ?? '—';

                $lastAppt  = $contact->appointments_max_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_max_scheduled_at)->format('d/m/Y')
                    : '—';
                $firstAppt = $contact->appointments_min_scheduled_at
                    ? \Carbon\Carbon::parse($contact->appointments_min_scheduled_at)->format('d/m/Y')
                    : '—';

                fputcsv($handle, [
                    $contact->name    ?? '(sin nombre)',
                    $contact->phone,
                    $contact->email   ?? '',
                    $services,
                    $staffName,
                    $branchName,
                    $contact->appointments_count,
                    $lastAppt,
                    $firstAppt,
                    $this->resolveStatus($contact),
                ]);
            }

            fclose($handle);
        }, $filename, $headers);
    }

    // ── Helper: calcular estado de un contacto ────────────────────────────────
    private function resolveStatus(Contact $contact): string
    {
        $count   = $contact->appointments_count ?? 0;
        $lastRaw = $contact->appointments_max_scheduled_at;

        if ($lastRaw === null || \Carbon\Carbon::parse($lastRaw)->lt(now()->subDays(60))) {
            return 'Inactivo';
        }
        if ($count >= 5)           return 'Frecuente';
        if ($count >= 3)           return 'Regular';
        return 'Nuevo';
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render()
    {
        $customers = $this->getCustomersQuery()
            ->with([
                'appointments' => fn ($q) => $q->with(['service', 'staffMember', 'branch'])
                                              ->orderBy('scheduled_at', 'desc'),
            ])
            ->paginate($this->perPage);

        $this->currentPageIds = $customers->pluck('id')->toArray();

        $stats    = $this->getStats();
        $clientIds = Client::pluck('id');
        $services = Service::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $staffMembers = StaffMember::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $branches = Branch::whereIn('client_id', $clientIds)
            ->where('active', true)->orderBy('name')->get(['id', 'name']);
        $resolveStatus = fn(Contact $contact): string => $this->resolveStatus($contact);
        $bulkTemplates = $this->getBulkTemplates();
        $selectedContactsData = $this->bulkStep === 2
            ? \App\Models\Contact::whereIn('id', $this->selectedContacts)
                  ->get(['id', 'name', 'phone'])
            : collect();

        return view('livewire.customers.customer-list', compact(
            'customers', 'stats', 'services', 'staffMembers', 'branches', 'resolveStatus', 'bulkTemplates', 'selectedContactsData'
        ));
    }
}
