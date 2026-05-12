<?php

namespace App\Livewire\Portal;

use App\Mail\BookingConfirmedMail;
use App\Mail\BookingPendingMail;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\Contact;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\StaffMember;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class BookingWizard extends Component
{
    public Client $client;

    // Branch
    public ?Branch $branch       = null;
    public bool    $branchLocked = false;
    public ?int    $selectedBranchId = null;

    // Staff
    public ?StaffMember $staffMember = null;
    public bool $staffLocked = false;

    // Step: 0 = branch selection, 1 = service, 2 = staff, 3 = date/time, 4 = contact
    public int $step = 1;

    // Step 1 — Service search & category filter
    public string $searchQuery        = '';
    public ?int   $selectedCategoryId = null;

    // Step 1 — Service selection
    public ?int $selectedServiceId = null;

    // Step 2 — Staff selection (optional)
    public ?int $selectedStaffId = null;
    public bool $hasStaff = false;

    // Step 3 — Date/time selection
    public string $weekStart;
    public string $windowDay;
    public ?string $selectedDate = null;
    public ?string $selectedTime = null;

    // Step 4 — Customer data
    public string $customerName      = '';
    public string $customerPhoneCode = '+57';
    public string $customerPhone     = '';
    public string $customerEmail     = '';
    public bool $booked = false;

    // Step 4 phone-lookup sub-steps: 'input' | 'found' | 'form'
    public string $phoneSubStep = 'input';
    public string $foundName    = '';
    public string $foundEmail   = '';

    public function mount(Client $client, ?Branch $branch = null, ?StaffMember $staffMember = null): void
    {
        $this->client    = $client;
        $this->weekStart = now()->startOfWeek()->format('Y-m-d');
        $this->windowDay = now()->format('Y-m-d');

        // Branch setup
        if ($branch) {
            $this->branch           = $branch;
            $this->selectedBranchId = $branch->id;
            $this->branchLocked     = true;
        } elseif ($staffMember && $staffMember->branch_id) {
            // Staff member belongs to a specific branch → auto-select it, skip branch step
            $this->branch           = $staffMember->branch;
            $this->selectedBranchId = $staffMember->branch_id;
            $this->branchLocked     = true;
        } else {
            $activeBranches = $client->activeBranches()->get();
            if ($activeBranches->count() === 1) {
                // Auto-select single branch — transparent for the user
                $this->branch           = $activeBranches->first();
                $this->selectedBranchId = $this->branch->id;
                $this->branchLocked     = true;
            } else {
                // Multiple branches → show branch selection first
                $this->step = 0;
            }
        }

        // Staff setup
        if ($staffMember) {
            $this->staffMember     = $staffMember;
            $this->selectedStaffId = $staffMember->id;
            $this->staffLocked     = true;
        }
    }

    // ── Step navigation ──────────────────────────────────────

    public function selectBranch(int $branchId): void
    {
        $this->branch             = Branch::findOrFail($branchId);
        $this->selectedBranchId   = $branchId;
        $this->searchQuery        = '';
        $this->selectedCategoryId = null;
        $this->step               = 1;
    }

    public function selectCategory(?int $categoryId): void
    {
        $this->selectedCategoryId = $categoryId;
        $this->searchQuery        = '';
    }

    public function selectService(int $serviceId): void
    {
        $this->selectedServiceId = $serviceId;
        $this->selectedDate      = null;
        $this->selectedTime      = null;
        $this->windowDay         = now()->format('Y-m-d');
        $this->weekStart         = now()->startOfWeek()->format('Y-m-d');

        try {
            $availableStaff = $this->staffForService($serviceId);
            $this->hasStaff = $availableStaff->isNotEmpty();
        } catch (\Throwable $e) {
            logger()->error('BookingWizard::selectService error', [
                'serviceId' => $serviceId,
                'error'     => $e->getMessage(),
                'trace'     => $e->getTraceAsString(),
            ]);
            // Fallback: assume all staff can do this service
            $this->hasStaff = false;
        }

        if ($this->staffLocked) {
            $this->step = 3;
        } elseif ($this->hasStaff) {
            $this->selectedStaffId = null;
            $this->step = 2;
        } else {
            $this->selectedStaffId = null;
            $this->step = 3;
        }
    }

    public function selectStaff(?int $staffId): void
    {
        $this->selectedStaffId = $staffId;
        $this->selectedDate    = null;
        $this->selectedTime    = null;
        $this->windowDay       = now()->format('Y-m-d');
        $this->weekStart       = now()->startOfWeek()->format('Y-m-d');
        $this->step            = 3;
    }

    public function selectSlot(string $date, string $time): void
    {
        $this->selectedDate = $date;
        $this->selectedTime = $time;
        $this->phoneSubStep = 'input';
        $this->foundName    = '';
        $this->foundEmail   = '';
        $this->step         = 4;
    }

    public function selectWindowDay(string $date): void
    {
        $this->windowDay = $date;
        $this->weekStart = Carbon::parse($date)->startOfWeek()->format('Y-m-d');
    }

    public function previousDays(): void
    {
        $new = Carbon::parse($this->windowDay)->subDays(5);
        $this->windowDay = ($new->isFuture() || $new->isToday())
            ? $new->format('Y-m-d')
            : now()->format('Y-m-d');
        $this->weekStart = Carbon::parse($this->windowDay)->startOfWeek()->format('Y-m-d');
    }

    public function nextDays(): void
    {
        $new = Carbon::parse($this->windowDay)->addDays(5);
        $this->windowDay = $new->format('Y-m-d');
        $this->weekStart = Carbon::parse($this->windowDay)->startOfWeek()->format('Y-m-d');
    }

    public function previousWeek(): void
    {
        $new = Carbon::parse($this->weekStart)->subWeek();
        $this->weekStart = $new->format('Y-m-d');
        $this->windowDay = max(now()->format('Y-m-d'), $new->format('Y-m-d'));
    }

    public function nextWeek(): void
    {
        $new = Carbon::parse($this->weekStart)->addWeek();
        $this->weekStart = $new->format('Y-m-d');
        $this->windowDay = $new->format('Y-m-d');
    }

    /** Jump to the first available day of a given month/year. */
    public function jumpToMonth(int $year, int $month): void
    {
        $target = Carbon::create($year, $month, 1);
        // If target month is in the past, jump to today
        if ($target->copy()->endOfMonth()->isPast()) {
            $target = now();
        }
        $this->weekStart = $target->copy()->startOfWeek()->format('Y-m-d');
        $this->windowDay = $target->format('Y-m-d');
    }

    public function backToStep(int $step): void
    {
        $this->step = $step;
    }

    public function startOver(): void
    {
        $this->step              = $this->branchLocked ? 1 : 0;
        $this->selectedServiceId = null;
        $this->selectedStaffId   = $this->staffLocked ? $this->staffMember?->id : null;
        $this->hasStaff          = false;
        $this->selectedDate      = null;
        $this->selectedTime      = null;
        $this->customerName      = '';
        $this->customerPhoneCode = '+57';
        $this->customerPhone     = '';
        $this->customerEmail     = '';
        $this->booked            = false;
        $this->phoneSubStep      = 'input';
        $this->foundName         = '';
        $this->foundEmail        = '';
        $this->windowDay         = now()->format('Y-m-d');
        $this->weekStart         = now()->startOfWeek()->format('Y-m-d');

        if (!$this->branchLocked) {
            $this->branch           = null;
            $this->selectedBranchId = null;
        }
    }

    // ── Staff / service filtering ────────────────────────────

    /**
     * Returns active staff that can perform the given service.
     * Rule: if the service has no staff assigned → all active staff qualify.
     *       if it has assignments → only those staff qualify.
     */
    private function staffForService(int $serviceId): \Illuminate\Support\Collection
    {
        $service = Service::with('staffMembers')->find($serviceId);

        // If the service has no assigned professionals, return empty:
        // no staff selection step will be shown and the appointment is created unassigned.
        if (!$service || $service->staffMembers->isEmpty()) {
            return collect();
        }

        // Only return the professionals explicitly assigned to this service
        // (and that are active in the selected branch/client scope).
        $allStaff = $this->selectedBranchId
            ? Branch::find($this->selectedBranchId)?->activeStaffMembers()->get() ?? collect()
            : $this->client->activeStaffMembers()->get();

        $assignedIds = $service->staffMembers->pluck('id');
        return $allStaff->filter(fn($s) => $assignedIds->contains($s->id))->values();
    }

    // ── Slot calculation ─────────────────────────────────────

    public function availableSlotsForWindow(): array
    {
        if (!$this->selectedServiceId) return [];

        $service   = Service::find($this->selectedServiceId);
        $duration  = (int) $service->duration_minutes;
        $day       = Carbon::parse($this->windowDay);
        $dayKey    = $day->format('Y-m-d');
        $dayOfWeek = (int) $day->format('w');

        $scheduleQuery = $this->selectedBranchId
            ? ClientSchedule::where('branch_id', $this->selectedBranchId)
            : ClientSchedule::where('client_id', $this->client->id);

        $schedule = $scheduleQuery
            ->where('day_of_week', $dayOfWeek)
            ->where('active', true)
            ->first();

        return [$dayKey => $schedule
            ? $this->computeSlots($day, $schedule->opens_at, $schedule->closes_at, $duration)
            : []];
    }

    public function weekDayActivity(): array
    {
        $scheduleQuery = $this->selectedBranchId
            ? ClientSchedule::where('branch_id', $this->selectedBranchId)
            : ClientSchedule::where('client_id', $this->client->id);

        $schedules = $scheduleQuery->where('active', true)
            ->pluck('day_of_week')
            ->flip();

        $result = [];
        for ($d = 0; $d < 7; $d++) {
            $day    = Carbon::parse($this->weekStart)->addDays($d);
            $result[$day->format('Y-m-d')] = isset($schedules[(int) $day->format('w')]);
        }
        return $result;
    }

    private function computeSlots(Carbon $day, string $opensAt, string $closesAt, int $durationMinutes): array
    {
        [$oh, $om] = explode(':', $opensAt);
        [$ch, $cm] = explode(':', $closesAt);

        $current = $day->copy()->setTime((int)$oh, (int)$om);
        $closes  = $day->copy()->setTime((int)$ch, (int)$cm);

        $apptQuery = Appointment::where('client_id', $this->client->id)
            ->whereDate('scheduled_at', $day)
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereNotNull('ends_at');

        if ($this->selectedBranchId) {
            // Include both branch-specific AND unassigned (null) appointments —
            // a null-branch appointment blocks capacity at any branch.
            $apptQuery->where(function ($q) {
                $q->where('branch_id', $this->selectedBranchId)
                  ->orWhereNull('branch_id');
            });
        }
        if ($this->selectedStaffId) {
            // Include both staff-specific AND unassigned (null) appointments —
            // a null-staff appointment blocks the time slot for any staff member.
            $apptQuery->where(function ($q) {
                $q->where('staff_member_id', $this->selectedStaffId)
                  ->orWhereNull('staff_member_id');
            });
        }

        $appointments = $apptQuery->get(['scheduled_at', 'ends_at']);

        $blockQuery = AgendaBlock::where('client_id', $this->client->id)
            ->where(function ($q) use ($day) {
                $q->where('all_day', true)
                  ->orWhere(function ($q2) use ($day) {
                      $q2->whereDate('starts_at', '<=', $day)
                         ->whereDate('ends_at',   '>=', $day);
                  });
            })
            ->active();

        if ($this->selectedBranchId) {
            $blockQuery->where(function ($q) {
                $q->whereNull('branch_id')->orWhere('branch_id', $this->selectedBranchId);
            });
        }
        if ($this->selectedStaffId) {
            $blockQuery->where(function ($q) {
                $q->whereNull('staff_member_id')
                  ->orWhere('staff_member_id', $this->selectedStaffId);
            });
        }

        $blocks = $blockQuery->get(['starts_at', 'ends_at', 'all_day']);
        $slots  = [];

        // Fixed interval between slot start times, independent of service duration.
        // The service duration is still used for conflict checking (slot occupies
        // [start, start + duration]) but slots are offered every 30 minutes so the
        // user can see all actually-available start times.
        $slotInterval = 30;

        while ($current->copy()->addMinutes($durationMinutes)->lte($closes)) {
            $slotStart = $current->copy();
            $slotEnd   = $current->copy()->addMinutes($durationMinutes);
            $occupied  = false;

            foreach ($appointments as $appt) {
                if ($slotStart->lt($appt->ends_at) && $slotEnd->gt($appt->scheduled_at)) {
                    $occupied = true; break;
                }
            }

            if (!$occupied) {
                foreach ($blocks as $block) {
                    if ($block->all_day) { $occupied = true; break; }
                    if ($slotStart->lt($block->ends_at) && $slotEnd->gt($block->starts_at)) {
                        $occupied = true; break;
                    }
                }
            }

            $advanceMinutes = (int) ($this->branch?->booking_advance_minutes
                ?? $this->client->booking_advance_minutes
                ?? 0);

            $slots[] = [
                'time'      => $slotStart->format('H:i'),
                'available' => !$occupied && $slotStart->gt(now()->addMinutes($advanceMinutes)),
            ];

            $current->addMinutes($slotInterval);
        }

        return $slots;
    }

    // ── Step 4 phone lookup ──────────────────────────────────

    public function lookupPhone(): void
    {
        $this->validate(['customerPhone' => 'required|string|max:30']);

        // Normalizar: solo dígitos del código + número
        $fullPhone = '+' . preg_replace('/\D/', '', $this->customerPhoneCode . $this->customerPhone);

        // Validar que queden al menos 8 dígitos (código + número local)
        if (strlen(preg_replace('/\D/', '', $fullPhone)) < 8) {
            $this->addError('customerPhone', 'Ingresá un número de teléfono válido.');
            return;
        }

        // Buscar primero en el negocio actual
        $contact = Contact::where('client_id', $this->client->id)
            ->where('phone', $fullPhone)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->first();

        // Si no está en este negocio, buscar en otros negocios del mismo tenant
        // para pre-llenar los datos sin obligar al usuario a re-registrarse
        if (! $contact && $this->client->tenant_id) {
            $contact = Contact::whereHas('client', function ($q) {
                    $q->where('tenant_id', $this->client->tenant_id);
                })
                ->where('phone', $fullPhone)
                ->whereNotNull('name')
                ->where('name', '!=', '')
                ->first();
        }

        if ($contact) {
            $this->foundName    = $contact->name;
            $this->foundEmail   = $contact->email ?? '';
            $this->customerName = $contact->name;
            $this->customerEmail = $contact->email ?? '';
            // Si el contacto es de este negocio → pantalla de confirmación directa
            // Si es de otro negocio → pantalla 'found' igual, se crea contact nuevo al confirmar
            $this->phoneSubStep = 'found';
        } else {
            $this->phoneSubStep = 'form';
        }
    }

    public function confirmIdentity(): void
    {
        $this->customerName  = $this->foundName;
        $this->customerEmail = $this->foundEmail;
        $this->phoneSubStep  = 'form';
    }

    public function registerAsNew(): void
    {
        $this->customerName  = '';
        $this->customerEmail = '';
        $this->phoneSubStep  = 'form';
    }

    // ── Booking submission ───────────────────────────────────

    public function confirm(): void
    {
        $this->validate([
            'customerName'      => 'required|string|max:120',
            'customerPhone'     => 'required|string|max:30',
            'customerEmail'     => 'nullable|email|max:120',
            'selectedDate'      => 'required|date',
            'selectedTime'      => 'required',
            'selectedServiceId' => 'required|exists:services,id',
        ]);

        $service     = Service::findOrFail($this->selectedServiceId);
        $scheduledAt = Carbon::parse("{$this->selectedDate} {$this->selectedTime}");
        $endsAt      = $scheduledAt->copy()->addMinutes((int) $service->duration_minutes);
        $fullPhone = '+' . preg_replace('/\D/', '', $this->customerPhoneCode . $this->customerPhone);

        // Validar que el teléfono tenga al menos 8 dígitos (código + número)
        if (strlen(preg_replace('/\D/', '', $fullPhone)) < 8) {
            $this->addError('customerPhone', 'El número de teléfono no es válido. Ingresá solo dígitos.');
            $this->phoneSubStep = 'input';
            return;
        }

        // Crear o encontrar el contacto ANTES de la transacción
        // para que no se pierda si el appointment falla
        $contact = Contact::firstOrCreate(
            ['client_id' => $this->client->id, 'phone' => $fullPhone],
            ['name' => $this->customerName, 'email' => $this->customerEmail ?: null]
        );

        // Actualizar solo si los nuevos valores son más completos
        $updates = [];
        if ($this->customerName && (!$contact->name || $contact->name === $contact->phone)) {
            $updates['name'] = $this->customerName;
        }
        if ($this->customerEmail && !$contact->email) {
            $updates['email'] = $this->customerEmail;
        }
        if ($updates) {
            $contact->update($updates);
        }

        $appointment = null;

        try {
            DB::transaction(function () use ($service, $scheduledAt, $endsAt, $contact, &$appointment) {
                // Lock para serializar requests simultáneos en el mismo slot
                Appointment::where('client_id', $this->client->id)
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->whereDate('scheduled_at', $scheduledAt->toDateString())
                    ->when($this->selectedBranchId, fn($q) => $q->where('branch_id', $this->selectedBranchId))
                    ->when($this->selectedStaffId,  fn($q) => $q->where('staff_member_id', $this->selectedStaffId))
                    ->lockForUpdate()
                    ->pluck('id');

                // Re-verificar disponibilidad
                $taken = Appointment::where('client_id', $this->client->id)
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->whereNotNull('ends_at')
                    ->where('scheduled_at', '<', $endsAt)
                    ->where('ends_at',      '>', $scheduledAt)
                    ->when($this->selectedBranchId, fn($q) => $q->where(function ($inner) {
                        $inner->where('branch_id', $this->selectedBranchId)
                              ->orWhereNull('branch_id');
                    }))
                    ->when($this->selectedStaffId, fn($q) => $q->where(function ($inner) {
                        $inner->where('staff_member_id', $this->selectedStaffId)
                              ->orWhereNull('staff_member_id');
                    }))
                    ->exists();

                if ($taken) {
                    throw new \RuntimeException('slot_taken');
                }

                $appointment = Appointment::create([
                    'client_id'       => $this->client->id,
                    'branch_id'       => $this->selectedBranchId,
                    'contact_id'      => $contact->id,
                    'service_id'      => $service->id,
                    'staff_member_id' => $this->selectedStaffId,
                    'title'           => $service->name,
                    'scheduled_at'    => $scheduledAt,
                    'ends_at'         => $endsAt,
                    'status'          => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'slot_taken') {
                $this->addError('slotTaken', 'Este horario ya no está disponible. Por favor elige otro.');
                $this->selectedDate = null;
                $this->selectedTime = null;
                $this->step = 3;
                return;
            }
            throw $e;
        } catch (\Throwable $e) {
            logger()->error('[BookingWizard::confirm] Error inesperado', [
                'client_id' => $this->client->id,
                'phone'     => $fullPhone,
                'error'     => $e->getMessage(),
                'class'     => get_class($e),
                'trace'     => $e->getTraceAsString(),
            ]);
            $this->addError('slotTaken', 'Ocurrió un error al procesar la reserva. Por favor intentá de nuevo.');
            return;
        }

        $loaded = $appointment->load(['service', 'contact', 'client']);

        $adminEmails = $this->client->adminNotificationEmails();
        if ($adminEmails) {
            try { Mail::to($adminEmails)->send(new BookingConfirmedMail($loaded)); } catch (\Throwable) {}
        }
        if ($this->customerEmail) {
            try { Mail::to($this->customerEmail)->send(new BookingPendingMail($loaded)); } catch (\Throwable) {}
        }

        $this->booked = true;
    }

    public function render()
    {
        // All active services for the selected branch/client.
        // Services with branch_id = null are shared across all branches;
        // services with a specific branch_id only appear for that branch.
        $services = $this->selectedBranchId
            ? Service::where('client_id', $this->client->id)
                ->where('active', true)
                ->where(function ($q) {
                    $q->whereNull('branch_id')
                      ->orWhere('branch_id', $this->selectedBranchId);
                })
                ->with(['staffMembers', 'category'])
                ->orderBy('name')
                ->get()
            : $this->client->activeServices()->with(['staffMembers', 'category'])->get();

        // If staff is locked (booking via professional link), only show services
        // explicitly assigned to that professional. Services with no assigned staff
        // are excluded because we cannot guarantee this professional can do them.
        if ($this->staffLocked && $this->selectedStaffId) {
            $services = $services->filter(function ($service) {
                if ($service->staffMembers->isEmpty()) return false;
                return $service->staffMembers->pluck('id')->contains($this->selectedStaffId);
            })->values();
        }

        // Filter by category
        if ($this->selectedCategoryId) {
            $services = $services->where('service_category_id', $this->selectedCategoryId)->values();
        }

        // Filter by search query
        if ($this->searchQuery !== '') {
            $q = mb_strtolower(trim($this->searchQuery));
            $services = $services->filter(
                fn($s) => str_contains(mb_strtolower($s->name), $q)
            )->values();
        }

        // Categories that have at least one active service for this branch/client
        $allServices = $this->selectedBranchId
            ? Service::where('client_id', $this->client->id)
                ->where('active', true)
                ->where(function ($q) {
                    $q->whereNull('branch_id')
                      ->orWhere('branch_id', $this->selectedBranchId);
                })
                ->get()
            : $this->client->activeServices()->get();

        $categoryIds = $allServices->pluck('service_category_id')->filter()->unique();
        $categories  = ServiceCategory::whereIn('id', $categoryIds)
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        $selectedService = $this->selectedServiceId ? Service::find($this->selectedServiceId) : null;
        $windowSlots     = $this->step === 3 ? $this->availableSlotsForWindow() : [];
        $weekActivity    = $this->step === 3 ? $this->weekDayActivity() : [];
        $weekDays        = collect(range(0, 6))->map(fn($d) => Carbon::parse($this->weekStart)->addDays($d));
        $windowDays      = collect([Carbon::parse($this->windowDay)]);

        $staffMembers = $this->selectedServiceId
            ? $this->staffForService($this->selectedServiceId)
            : ($this->selectedBranchId
                ? Branch::find($this->selectedBranchId)?->activeStaffMembers()->get() ?? collect()
                : $this->client->activeStaffMembers()->get());

        $branches = $this->client->activeBranches()->get();

        return view('livewire.portal.booking-wizard', [
            'services'        => $services,
            'categories'      => $categories,
            'selectedService' => $selectedService,
            'windowSlots'     => $windowSlots,
            'weekActivity'    => $weekActivity,
            'weekDays'        => $weekDays,
            'windowDays'      => $windowDays,
            'staffMembers'    => $staffMembers,
            'branches'        => $branches,
        ]);
    }
}
