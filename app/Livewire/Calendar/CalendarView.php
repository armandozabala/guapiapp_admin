<?php

namespace App\Livewire\Calendar;

use App\Actions\SyncGoogleCalendar;
use App\Mail\AppointmentConfirmedMail;
use App\Models\AgendaBlock;
use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\Contact;
use App\Models\Service;
use App\Models\StaffMember;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class CalendarView extends Component
{
    public string $view = '3days';
    public int $slotInterval = 30;
    public int $zoomLevel = 60;
    public string $currentDate;
    #[Url(as: 'negocio', except: null)]
    public ?int $filterClientId = null;
    #[Url(as: 'sucursal', except: null)]
    public ?int $filterBranchId = null;
    public ?int $calAdvanceMinutes = null;
    public bool $advanceSaved = false;
    #[Url(as: 'empleado', except: null)]
    public ?int $filterStaffId = null;
    public string $panelMonth = '';
    public bool $showSelectBusinessModal = false;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public bool $showShare = false;
    public ?int $shareClientId = null;
    public ?int $shareStaffId = null;

    // Block modal
    public bool $showBlock = false;
    public ?int $blockClientId = null;
    public string $blockDate = '';
    public string $blockStartTime = '08:00';
    public string $blockEndTime = '18:00';
    public bool $blockAllDay = false;
    public string $blockReason = '';
    public ?int $blockStaffId = null;
    public ?int $confirmBlockId = null;
    public bool $showConfirmBlock = false;

    // Payment modal
    public bool $showPayment = false;
    public ?int $paymentAppointmentId = null;
    public string $paymentType = 'abono';
    public string $paymentAmount = '';
    public string $paymentMethod = 'efectivo';
    public string $paymentDate = '';
    public string $paymentNotes = '';

    // Edit modal
    public bool $showEdit = false;
    public ?int $editId = null;
    public ?string $waSuccess = null;
    public ?string $waError = null;
    public string $waTemplateType = '';
    public string $editDate = '';
    public string $editTime = '';
    public string $editNotes = '';
    public ?int $editServiceId = null;
    public ?int $editStaffId = null;
    public ?int $editClientId = null;
    public ?int $editBranchId = null;
    public string $editStatus = 'pending';
    public ?string $editAttendance = null; // 'attended' | 'no_show' | null

    // Edit contact (inline within edit modal)
    public bool $editingContact = false;
    public string $editContactName = '';
    public string $editContactPhoneCode = '+57';
    public string $editContactPhone = '';
    public string $editContactEmail = '';

    // Create modal
    public bool $showCreate = false;
    public string $createDate = '';
    public string $createTime = '';
    public string $createNotes = '';
    public ?int $createClientId = null;
    public ?int $createContactId = null;
    public ?int $createServiceId = null;
    public string $createContactPhoneCode = '+57';
    public string $createContactPhone = '';
    public string $createContactName = '';
    public string $createContactEmail = '';
    public string $createContactType = 'existing'; // existing | new
    public string $createEndsAt = '';
    public ?int $createStaffId = null;

    public function mount(): void
    {
        $this->currentDate = now()->format('Y-m-d');
        $this->panelMonth  = now()->format('Y-m');

        // Si no viene negocio en la URL, restaurar la última selección de sesión
        if (! $this->filterClientId && session()->has('cal_client_id')) {
            $this->filterClientId = session('cal_client_id');
            $this->filterBranchId = session('cal_branch_id');
        }

        if ($this->filterClientId) {
            if ($this->filterBranchId === null) {
                $this->filterBranchId = $this->resolveMainBranch($this->filterClientId);
            }
            $this->calAdvanceMinutes = $this->resolveAdvanceMinutes();
        }
        // Si hay un profesional filtrado (restaurado desde URL), mostrar semana completa
        if ($this->filterStaffId) {
            $this->view = 'week';
        }
    }

    public function panelPrevMonth(): void
    {
        $this->panelMonth = Carbon::parse($this->panelMonth . '-01')->subMonth()->format('Y-m');
    }

    public function panelNextMonth(): void
    {
        $this->panelMonth = Carbon::parse($this->panelMonth . '-01')->addMonth()->format('Y-m');
    }

    public function goToDate(string $date): void
    {
        $this->currentDate = $date;
        $this->panelMonth  = Carbon::parse($date)->format('Y-m');
    }

    public function previous(): void
    {
        // Semana filtrada por profesional → navegar de a semana completa
        if ($this->filterStaffId && $this->view === 'week') {
            $this->currentDate = Carbon::parse($this->currentDate)->subWeek()->format('Y-m-d');
            return;
        }

        // Vista columnas por profesional (sin filtro individual) → navegar de a día
        $hasStaff = $this->filterClientId
            && StaffMember::where('client_id', $this->filterClientId)->where('active', true)->exists();

        if ($hasStaff) {
            $this->currentDate = Carbon::parse($this->currentDate)->subDay()->format('Y-m-d');
            return;
        }

        $this->currentDate = Carbon::parse($this->currentDate)
            ->sub(match($this->view) {
                'day'    => '1 day',
                '2days'  => '2 days',
                '3days'  => '3 days',
                '4days'  => '4 days',
                'week'   => '1 week',
                'month'  => '1 month',
            })
            ->format('Y-m-d');
    }

    public function next(): void
    {
        // Semana filtrada por profesional → navegar de a semana completa
        if ($this->filterStaffId && $this->view === 'week') {
            $this->currentDate = Carbon::parse($this->currentDate)->addWeek()->format('Y-m-d');
            return;
        }

        // Vista columnas por profesional (sin filtro individual) → navegar de a día
        $hasStaff = $this->filterClientId
            && StaffMember::where('client_id', $this->filterClientId)->where('active', true)->exists();

        if ($hasStaff) {
            $this->currentDate = Carbon::parse($this->currentDate)->addDay()->format('Y-m-d');
            return;
        }

        $this->currentDate = Carbon::parse($this->currentDate)
            ->add(match($this->view) {
                'day'    => '1 day',
                '2days'  => '2 days',
                '3days'  => '3 days',
                '4days'  => '4 days',
                'week'   => '1 week',
                'month'  => '1 month',
            })
            ->format('Y-m-d');
    }

    public function goToday(): void
    {
        $this->currentDate = now()->format('Y-m-d');
        $this->panelMonth  = now()->format('Y-m');
    }

    public function zoomIn(): void
    {
        $this->zoomLevel = min(320, $this->zoomLevel + 40);
    }

    public function zoomOut(): void
    {
        $this->zoomLevel = max(60, $this->zoomLevel - 40);
    }

    public function confirm(int $id): void
    {
        $appointment = Appointment::with(['contact', 'client', 'service'])->findOrFail($id);
        $this->authorize('access-client', $appointment->client);

        $appointment->update([
            'status'       => 'confirmed',
            'confirmed_by' => auth()->user()->name,
            'confirmed_at' => now(),
        ]);

        if ($appointment->contact->email) {
            try {
                Mail::to($appointment->contact->email)
                    ->send(new AppointmentConfirmedMail($appointment));
            } catch (\Throwable) {}
        }
    }

    public function openCreate(?string $date = null, ?string $time = null, ?int $staffId = null): void
    {
        if (! $this->filterClientId) {
            $this->showSelectBusinessModal = true;
            return;
        }

        $this->reset(['createClientId', 'createContactId', 'createServiceId', 'createStaffId', 'createNotes', 'createContactPhone', 'createContactPhoneCode', 'createContactName', 'createContactEmail', 'createEndsAt']);
        $this->createContactPhoneCode = '+57';
        $this->createContactType = 'existing';
        $this->createDate     = $date ?? $this->currentDate;
        $this->createTime     = $time ?? '09:00';
        $this->createClientId = $this->filterClientId;
        $this->createStaffId  = $staffId ?? $this->filterStaffId;
        $this->showCreate     = true;
    }

    private function resolveAdvanceMinutes(): ?int
    {
        if ($this->filterBranchId) {
            $branch = \App\Models\Branch::find($this->filterBranchId);
            return $branch?->booking_advance_minutes ?? Client::find($this->filterClientId)?->booking_advance_minutes;
        }
        return Client::find($this->filterClientId)?->booking_advance_minutes;
    }

    /**
     * Combined sede selector: sets both filterClientId and filterBranchId in one click.
     * $clientId = 0 and $branchId = 0 means "Todas las sedes".
     */
    public function selectSede(int $clientId, int $branchId): void
    {
        $this->filterClientId = $clientId ?: null;
        $this->filterBranchId = $branchId ?: null;
        $this->filterStaffId  = null;
        $this->currentDate    = now()->format('Y-m-d');
        $this->calAdvanceMinutes = $this->filterClientId ? $this->resolveAdvanceMinutes() : null;
        $this->advanceSaved   = false;
        session(['cal_client_id' => $this->filterClientId, 'cal_branch_id' => $this->filterBranchId]);
    }

    /**
     * Select a negocio and automatically pre-select its sede principal.
     * Called from the negocio dropdown in the sidebar.
     */
    public function selectClient(?int $clientId): void
    {
        $this->filterClientId    = $clientId;
        $this->filterBranchId    = $clientId ? $this->resolveMainBranch($clientId) : null;
        $this->filterStaffId     = null;
        $this->currentDate       = now()->format('Y-m-d');
        $this->calAdvanceMinutes = $clientId ? $this->resolveAdvanceMinutes() : null;
        $this->advanceSaved      = false;
        session(['cal_client_id' => $this->filterClientId, 'cal_branch_id' => $this->filterBranchId]);
    }

    /**
     * Switch the calendar to week view filtered to a single staff member.
     * Called by the eye button in each staff column header.
     */
    public function selectStaffWeek(int $staffId): void
    {
        abort_unless(
            $this->filterClientId &&
            \App\Models\StaffMember::where('id', $staffId)
                       ->where('client_id', $this->filterClientId)
                       ->where('active', true)
                       ->exists(),
            403
        );

        $this->filterStaffId = $staffId;
        $this->view          = 'week';
        $this->currentDate   = now()->format('Y-m-d');
    }

    /**
     * Clear the staff week filter and return to the multi-column staff view.
     * Called by the × chip in the toolbar.
     */
    public function clearStaffWeek(): void
    {
        $this->filterStaffId = null;
        $this->view          = '3days';
        // currentDate is preserved intentionally so the user returns to the same week
    }

    public function updatedFilterClientId(): void
    {
        $this->filterBranchId    = $this->filterClientId ? $this->resolveMainBranch($this->filterClientId) : null;
        $this->filterStaffId     = null;
        $this->currentDate       = now()->format('Y-m-d');
        $this->calAdvanceMinutes = $this->filterClientId ? $this->resolveAdvanceMinutes() : null;
        $this->advanceSaved      = false;
        session(['cal_client_id' => $this->filterClientId, 'cal_branch_id' => $this->filterBranchId]);
    }

    private function resolveMainBranch(int $clientId): ?int
    {
        return Branch::where('client_id', $clientId)->where('is_main', true)->value('id')
            ?? Branch::where('client_id', $clientId)->orderBy('id')->value('id');
    }

    public function saveAdvanceMinutes(): void
    {
        if (!$this->filterClientId) return;

        if ($this->filterBranchId) {
            \App\Models\Branch::findOrFail($this->filterBranchId)->update([
                'booking_advance_minutes' => $this->calAdvanceMinutes,
            ]);
        } else {
            Client::findOrFail($this->filterClientId)->update([
                'booking_advance_minutes' => $this->calAdvanceMinutes,
            ]);
        }

        $this->advanceSaved = true;
    }

    public function updatedFilterBranchId(): void
    {
        $this->filterStaffId     = null;
        $this->calAdvanceMinutes = $this->filterClientId ? $this->resolveAdvanceMinutes() : null;
        $this->advanceSaved      = false;
        session(['cal_client_id' => $this->filterClientId, 'cal_branch_id' => $this->filterBranchId]);
    }

    public function updatedEditDate(): void       { unset($this->availableEditStaff); }
    public function updatedEditTime(): void       { unset($this->availableEditStaff); }
    public function updatedEditServiceId(): void  { unset($this->availableEditStaff); }
    public function updatedEditBranchId(): void   { unset($this->availableEditStaff); }

    public function updatedCreateClientId(): void
    {
        $this->createContactId = null;
        $this->createServiceId = null;
        $this->createStaffId = null;
        $this->createEndsAt = '';
    }

    public function updatedCreateServiceId(): void
    {
        $this->recalculateCreateEnd();
    }

    public function updatedCreateTime(): void
    {
        $this->recalculateCreateEnd();
    }

    public function updatedCreateDate(): void
    {
        $this->recalculateCreateEnd();
    }

    private function recalculateCreateEnd(): void
    {
        if ($this->createDate && $this->createTime && $this->createServiceId) {
            $service = Service::find($this->createServiceId);
            if ($service) {
                $start = Carbon::parse("{$this->createDate} {$this->createTime}");
                $this->createEndsAt = $start->addMinutes((int) $service->duration_minutes)->format('H:i');
            }
        }
    }

    public function saveCreate(): void
    {
        $this->validate([
            'createDate'      => 'required|date',
            'createTime'      => 'required',
            'createClientId'  => 'required|exists:clients,id',
            'createServiceId' => 'required|exists:services,id',
            'createStaffId'   => 'nullable|exists:staff_members,id',
            'createContactPhone' => $this->createContactType === 'new' ? 'required|string' : 'nullable',
            'createContactName'  => $this->createContactType === 'new' ? 'required|string|max:120' : 'nullable',
            'createContactEmail' => $this->createContactType === 'new' ? 'nullable|email' : 'nullable',
            'createContactId' => $this->createContactType === 'existing' ? 'required|exists:contacts,id' : 'nullable',
        ], [
            'createClientId.required'    => 'Selecciona un negocio.',
            'createServiceId.required'   => 'Selecciona un servicio.',
            'createContactId.required'   => 'Selecciona un contacto.',
            'createContactPhone.required' => 'Ingresa el teléfono del contacto.',
            'createContactName.required' => 'Ingresa el nombre del contacto.',
            'createContactEmail.email'   => 'Ingresa un email válido.',
        ]);

        $client  = Client::findOrFail($this->createClientId);
        $this->authorize('access-client', $client);

        $service     = Service::findOrFail($this->createServiceId);
        $scheduledAt = Carbon::parse("{$this->createDate} {$this->createTime}");
        $endsAt      = $scheduledAt->copy()->addMinutes((int) $service->duration_minutes);

        $conflict = AgendaBlock::active()
            ->where('client_id', $this->createClientId)
            ->overlapping($scheduledAt, $endsAt)
            ->first();
        if ($conflict) {
            $this->addError('createDate', "Ese horario está bloqueado: {$conflict->reason}");
            return;
        }

        if ($this->createContactType === 'new') {
            $fullPhone = trim($this->createContactPhoneCode . $this->createContactPhone);
            $contact = Contact::firstOrCreate(
                ['client_id' => $this->createClientId, 'phone' => $fullPhone],
                [
                    'name'         => $this->createContactName ?: $fullPhone,
                    'email'        => $this->createContactEmail ?: null,
                    'last_seen_at' => now(),
                ]
            );
            // Update name/email if contact already existed with incomplete data
            if ($contact->wasRecentlyCreated === false) {
                $updates = [];
                if ($this->createContactName && $contact->name === $contact->phone) {
                    $updates['name'] = $this->createContactName;
                }
                if ($this->createContactEmail && !$contact->email) {
                    $updates['email'] = $this->createContactEmail;
                }
                if ($updates) {
                    $contact->update($updates);
                }
            }
        } else {
            $contact = Contact::findOrFail($this->createContactId);
        }

        // Resolve branch: use active filter, or fall back to the staff member's branch
        $branchId = $this->filterBranchId
            ?? ($this->createStaffId ? \App\Models\StaffMember::find($this->createStaffId)?->branch_id : null);

        $appt = Appointment::create([
            'client_id'       => $this->createClientId,
            'branch_id'       => $branchId,
            'contact_id'      => $contact->id,
            'service_id'      => $service->id,
            'staff_member_id' => $this->createStaffId,
            'title'           => $service->name,
            'scheduled_at'    => $scheduledAt,
            'ends_at'         => $endsAt,
            'status'          => 'pending',
            'notes'           => $this->createNotes ?: null,
        ]);

        if ($contact->email) {
            try {
                Mail::to($contact->email)->send(
                    new \App\Mail\BookingPendingMail($appt->fresh(['contact', 'client', 'service']))
                );
            } catch (\Throwable) {}
        }

        $this->showCreate = false;
    }

    public function openEdit(int $id): void
    {
        $appt = Appointment::with(['service', 'client'])->findOrFail($id);
        $this->authorize('access-client', $appt->client);
        $this->editId        = $id;
        $this->editDate      = $appt->scheduled_at->format('Y-m-d');
        $this->editTime      = $appt->scheduled_at->format('H:i');
        $this->editNotes     = $appt->notes ?? '';
        $this->editServiceId = $appt->service_id;
        $this->editStaffId   = $appt->staff_member_id;
        $this->editClientId  = $appt->client_id;
        $this->editBranchId   = $appt->branch_id ?? $this->filterBranchId;
        $this->editStatus     = $appt->status;
        $this->editAttendance = $appt->attendance;
        $this->editingContact = false;
        $this->waSuccess      = null;
        $this->waError        = null;
        $this->waTemplateType = '';
        $this->showEdit       = true;
        unset($this->currentEditAppt);
        unset($this->availableEditStaff);
    }

    public function openEditContact(): void
    {
        $appt = Appointment::with('contact')->findOrFail($this->editId);
        $this->editContactName  = $appt->contact->name ?? '';
        $this->editContactEmail = $appt->contact->email ?? '';

        // Split stored phone into code + number
        $fullPhone = $appt->contact->phone ?? '';
        [$this->editContactPhoneCode, $this->editContactPhone] = $this->splitPhoneCode($fullPhone);

        $this->editingContact = true;
    }

    private function splitPhoneCode(string $phone): array
    {
        // Try to match known codes, longest first to avoid false matches
        $codes = [
            '+1787', '+1809',
            '+506', '+503', '+502', '+504', '+505', '+507',
            '+591', '+593', '+595', '+598',
            '+54', '+55', '+56', '+57', '+58',
            '+51', '+52', '+34', '+1',
        ];

        foreach ($codes as $code) {
            if (str_starts_with($phone, $code)) {
                return [$code, substr($phone, strlen($code))];
            }
        }

        // No known code found: keep default and put full phone as number
        return ['+57', $phone];
    }

    public function saveEditContact(): void
    {
        $this->validate([
            'editContactName'      => 'required|string|max:120',
            'editContactPhoneCode' => 'required|string',
            'editContactPhone'     => 'required|string|max:30',
            'editContactEmail'     => 'nullable|email|max:150',
        ], [
            'editContactName.required'      => 'El nombre es requerido.',
            'editContactPhone.required'     => 'El teléfono es requerido.',
            'editContactEmail.email'        => 'Ingresa un email válido.',
        ]);

        $appt = Appointment::with('contact')->findOrFail($this->editId);
        $this->authorize('access-client', $appt->client);

        $appt->contact->update([
            'name'  => $this->editContactName,
            'phone' => trim($this->editContactPhoneCode . $this->editContactPhone),
            'email' => $this->editContactEmail ?: null,
        ]);

        $this->editingContact = false;
        unset($this->currentEditAppt);
    }

    #[Computed]
    public function availableEditStaff(): \Illuminate\Support\Collection
    {
        if (!$this->editClientId || !$this->editServiceId || !$this->editDate || !$this->editTime) {
            return collect();
        }

        $service = Service::with('staffMembers')->find($this->editServiceId);
        if (!$service) return collect();

        // All active staff for this client/branch
        $allStaff = StaffMember::where('client_id', $this->editClientId)
            ->when($this->editBranchId, fn($q) => $q->where('branch_id', $this->editBranchId))
            ->where('active', true)
            ->orderBy('name')
            ->get();

        // Filter by service assignment (if service has assigned staff)
        if ($service->staffMembers->isNotEmpty()) {
            $assignedIds = $service->staffMembers->pluck('id');
            $allStaff = $allStaff->filter(fn($s) => $assignedIds->contains($s->id));
        }

        // Calculate the appointment window for the new time
        $start = Carbon::parse("{$this->editDate} {$this->editTime}");
        $end   = $start->copy()->addMinutes(max(1, (int) $service->duration_minutes));

        // Find staff with conflicting appointments (exclude the appointment being edited)
        $conflictingIds = Appointment::whereNotIn('status', ['cancelled'])
            ->whereNotNull('staff_member_id')
            ->where('id', '!=', $this->editId)
            ->where('scheduled_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->pluck('staff_member_id')
            ->unique();

        // Mark availability; always include the currently assigned staff even if busy
        return $allStaff
            ->map(function ($staff) use ($conflictingIds) {
                $staff->is_available = !$conflictingIds->contains($staff->id);
                return $staff;
            })
            ->filter(fn($s) => $s->is_available || $s->id === $this->editStaffId)
            ->sortByDesc('is_available')
            ->values();
    }

    #[Computed]
    public function currentEditAppt(): ?Appointment
    {
        if (!$this->editId) return null;
        return Appointment::with(['contact.conversations', 'client', 'service'])->find($this->editId);
    }

    public function saveEdit(): void
    {
        $rules = [
            'editDate'      => 'required|date',
            'editTime'      => 'required',
            'editServiceId' => 'required|exists:services,id',
            'editStatus'     => 'required|in:pending,confirmed',
            'editAttendance' => 'nullable|in:attended,no_show',
        ];

        // Si hay datos de pago cargados, validarlos también
        $savingPayment = $this->paymentAppointmentId && $this->paymentAmount;
        if ($savingPayment) {
            $rules['paymentAmount'] = 'required|numeric|min:1';
            $rules['paymentMethod'] = 'required|in:efectivo,transferencia,tarjeta,otro';
            $rules['paymentDate']   = 'required|date';
        }

        $this->validate($rules, [
            'paymentAmount.required' => 'El monto es requerido.',
            'paymentAmount.min'      => 'El monto debe ser mayor a cero.',
            'paymentMethod.required' => 'El medio de pago es requerido.',
            'paymentDate.required'   => 'La fecha es requerida.',
        ]);

        $appt    = Appointment::with(['contact', 'client', 'service'])->findOrFail($this->editId);
        $service = Service::findOrFail($this->editServiceId);
        $start   = Carbon::parse("{$this->editDate} {$this->editTime}");

        $wasConfirmed = $appt->isConfirmed();
        $nowConfirming = $this->editStatus === 'confirmed' && !$wasConfirmed;

        $updateData = [
            'scheduled_at'    => $start,
            'ends_at'         => $start->copy()->addMinutes((int) $service->duration_minutes),
            'service_id'      => $this->editServiceId,
            'staff_member_id' => $this->editStaffId,
            'notes'           => $this->editNotes ?: null,
            'status'          => $this->editStatus,
            'attendance'      => $this->editAttendance ?: null,
        ];

        if ($nowConfirming) {
            $updateData['confirmed_by'] = auth()->user()->name;
            $updateData['confirmed_at'] = now();
        }

        $appt->update($updateData);

        if ($nowConfirming && $appt->contact->email) {
            try {
                Mail::to($appt->contact->email)
                    ->send(new AppointmentConfirmedMail($appt->fresh(['contact', 'client', 'service'])));
            } catch (\Throwable) {}
        }

        if ($savingPayment) {
            AppointmentPayment::create([
                'appointment_id' => $this->paymentAppointmentId,
                'type'           => $this->paymentType,
                'amount'         => $this->paymentAmount,
                'method'         => $this->paymentMethod,
                'paid_at'        => Carbon::parse($this->paymentDate),
                'notes'          => $this->paymentNotes ?: null,
            ]);
        }

        $this->showEdit = false;
    }

    public function sendWhatsApp(int $id, string $type): void
    {
        $appt = Appointment::with(['contact', 'client', 'service'])->findOrFail($id);
        $this->authorize('access-client', $appt->client);

        $client  = $appt->client;
        $contact = $appt->contact;
        $service = $appt->service;

        $this->waSuccess = null;
        $this->waError   = null;

        if (!$client->wa_access_token || !$client->phone_number_id) {
            $this->waError = 'El negocio no tiene WhatsApp configurado.';
            return;
        }

        $to       = preg_replace('/\D/', '', $contact->phone);
        $date     = $appt->scheduled_at->locale('es')->isoFormat('dddd D [de] MMMM');
        $time     = $appt->scheduled_at->format('g:i A');
        $dateTime = "{$date} {$time}";

        if ($type === 'welcome') {
            $body     = "¡Hola! 👋 Bienvenido/a a {$client->name}  Estamos aquí para ayudarte con todo lo que necesites. ¿En qué podemos ayudarte hoy? 😊";
            $template = [
                'name'       => 'bienvenida_whatsapp',
                'language'   => ['code' => 'es'],
                'components' => [
                    [
                        'type'       => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $client->name],
                        ],
                    ],
                ],
            ];
            $successMsg = "Bienvenida enviada a {$contact->name}.";
        } else {
            $body     = "¡Hola! 👋 Te escribimos de {$client->name} recordamos que hoy tienes una cita con nosotros.\n\n💆 Servicio: {$service->name}\n🕐 Hora: {$date} {$time}\n\n¡Te esperamos! 😊";
            $template = [
                'name'       => 'recordatorio_cita_es',
                'language'   => ['code' => 'es'],
                'components' => [
                    [
                        'type'       => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $client->name],
                            ['type' => 'text', 'text' => $service->name],
                            ['type' => 'text', 'text' => $date],
                            ['type' => 'text', 'text' => $time],
                        ],
                    ],
                ],
            ];
            $successMsg = "Recordatorio enviado a {$contact->name}.";
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withToken($client->wa_access_token)
                ->post("https://graph.facebook.com/v25.0/{$client->phone_number_id}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $to,
                    'type'              => 'template',
                    'template'          => $template,
                ])
                ->throw();

            $conversation = \App\Models\Conversation::firstOrCreate(
                ['client_id' => $client->id, 'contact_id' => $contact->id],
                ['status' => 'open', 'unread_count' => 0]
            );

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

            $this->waSuccess      = $successMsg;
            $this->waTemplateType = $type;
        } catch (\Throwable $e) {
            $responseBody = method_exists($e, 'response') ? $e->response?->body() : null;
            $this->waError = $responseBody
                ? 'Error API: ' . $responseBody
                : 'No se pudo enviar: ' . $e->getMessage();
        }
    }

    public function askCancel(int $id): void
    {
        $this->confirmId  = $id;
        $this->showConfirm = true;
        $this->showEdit   = false;
    }

    public function cancel(): void
    {
        if (!$this->confirmId) return;
        $appointment = Appointment::with(['contact', 'client', 'service'])
            ->findOrFail($this->confirmId);
        $this->authorize('access-client', $appointment->client);
        $appointment->update(['status' => 'cancelled']);
        app(SyncGoogleCalendar::class)->delete($appointment);

        if ($appointment->contact->email) {
            try {
                Mail::to($appointment->contact->email)
                    ->send(new \App\Mail\AppointmentCancelledMail($appointment));
            } catch (\Throwable) {}
        }

        $this->showConfirm = false;
        $this->confirmId = null;
    }

    public function openShare(): void
    {
        if (! $this->filterClientId) {
            $this->showSelectBusinessModal = true;
            return;
        }

        $this->shareStaffId  = null;
        $this->shareClientId = $this->filterClientId;
        $this->showShare     = true;
    }

    public function openShareForStaff(int $staffId): void
    {
        $this->shareStaffId  = $staffId;
        $this->shareClientId = $this->filterClientId;
        $this->showShare     = true;
    }

    public function closeShare(): void
    {
        $this->showShare    = false;
        $this->shareStaffId = null;
    }

    public function openBlock(): void
    {
        $this->reset(['blockClientId', 'blockStaffId', 'blockDate', 'blockStartTime', 'blockEndTime', 'blockAllDay', 'blockReason']);
        $this->blockDate      = $this->currentDate;
        $this->blockStartTime = '08:00';
        $this->blockEndTime   = '18:00';
        $this->blockClientId  = $this->filterClientId;
        $this->showBlock = true;
    }

    public function saveBlock(): void
    {
        $this->authorize('manage-clients');

        $this->validate([
            'blockClientId' => 'required|exists:clients,id',
            'blockDate'     => 'required|date',
            'blockReason'   => 'required|string|max:255',
        ], [
            'blockClientId.required' => 'Selecciona un negocio.',
            'blockDate.required'     => 'La fecha es requerida.',
            'blockReason.required'   => 'El motivo es requerido.',
        ]);

        if (!$this->blockAllDay) {
            $this->validate([
                'blockStartTime' => 'required',
                'blockEndTime'   => 'required',
            ]);
            if ($this->blockEndTime <= $this->blockStartTime) {
                $this->addError('blockEndTime', 'La hora fin debe ser posterior a la hora inicio.');
                return;
            }
            $starts = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockStartTime}");
            $ends   = \Carbon\Carbon::parse("{$this->blockDate} {$this->blockEndTime}");
        } else {
            $starts = \Carbon\Carbon::parse($this->blockDate)->startOfDay();
            $ends   = \Carbon\Carbon::parse($this->blockDate)->endOfDay();
        }

        AgendaBlock::create([
            'client_id'       => $this->blockClientId,
            'staff_member_id' => $this->blockStaffId,
            'starts_at'       => $starts,
            'ends_at'         => $ends,
            'all_day'         => $this->blockAllDay,
            'reason'          => $this->blockReason,
        ]);

        $this->showBlock = false;
    }

    public function askDeleteBlock(int $id): void
    {
        $this->confirmBlockId   = $id;
        $this->showConfirmBlock = true;
    }

    public function deleteBlock(): void
    {
        if (!$this->confirmBlockId) return;
        $this->authorize('manage-clients');
        AgendaBlock::findOrFail($this->confirmBlockId)->delete();
        $this->showConfirmBlock = false;
        $this->confirmBlockId   = null;
    }

    public function openPayment(int $appointmentId): void
    {
        $appt = Appointment::with(['payments', 'service'])->findOrFail($appointmentId);
        $this->authorize('access-client', $appt->client);

        $this->paymentAppointmentId = $appointmentId;
        $this->paymentDate          = now()->format('Y-m-d');
        $this->paymentMethod        = 'efectivo';
        $this->paymentNotes         = '';

        $totalPaid           = $appt->payments->sum('amount');
        $hasAbono            = $appt->payments->where('type', 'abono')->isNotEmpty();
        $this->paymentType   = $hasAbono ? 'final' : 'abono';

        $price = $appt->service?->price;
        if ($hasAbono && $price) {
            // Sugerir el restante
            $remaining = max(0, $price - $totalPaid);
            $this->paymentAmount = $remaining > 0 ? (string) $remaining : '';
        } else {
            $this->paymentAmount = $price ? (string) $price : '';
        }

        // showPayment ya no se usa (el formulario está integrado en el modal de edición)
    }

    public function savePayment(): void
    {
        $appt = Appointment::with(['payments', 'client'])->findOrFail($this->paymentAppointmentId);
        $this->authorize('access-client', $appt->client);

        $this->validate([
            'paymentAmount' => 'required|numeric|min:1',
            'paymentMethod' => 'required|in:efectivo,transferencia,tarjeta,otro',
            'paymentDate'   => 'required|date',
        ], [
            'paymentAmount.required' => 'El monto es requerido.',
            'paymentAmount.min'      => 'El monto debe ser mayor a cero.',
            'paymentMethod.required' => 'El medio de pago es requerido.',
            'paymentDate.required'   => 'La fecha es requerida.',
        ]);

        AppointmentPayment::create([
            'appointment_id' => $appt->id,
            'type'           => $this->paymentType,
            'amount'         => $this->paymentAmount,
            'method'         => $this->paymentMethod,
            'paid_at'        => \Carbon\Carbon::parse($this->paymentDate),
            'notes'          => $this->paymentNotes ?: null,
        ]);

        $this->dispatch('payment-saved');
    }

    public function render()
    {
        $user = auth()->user();
        $date = Carbon::parse($this->currentDate);

        [$start, $end] = match($this->view) {
            'week'   => [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()],
            '2days'  => [$date->copy()->startOfDay(), $date->copy()->addDays(1)->endOfDay()],
            '3days'  => [$date->copy()->startOfDay(), $date->copy()->addDays(2)->endOfDay()],
            '4days'  => [$date->copy()->startOfDay(), $date->copy()->addDays(3)->endOfDay()],
            'month'  => [$date->copy()->startOfMonth()->startOfWeek(), $date->copy()->endOfMonth()->endOfWeek()],
            default  => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
        };

        if ($user->isSuperAdmin()) {
            $clientIds = null; // ve todo
            $clients   = Client::where('active', true)->orderBy('name')->get();
        } elseif ($user->isAdmin()) {
            $clientIds = Client::where('tenant_id', $user->tenant_id)->pluck('id');
            $clients   = Client::where('tenant_id', $user->tenant_id)->where('active', true)->orderBy('name')->get();
        } else {
            $clientIds = $user->clients()->pluck('clients.id');
            $clients   = $user->clients()->where('active', true)->orderBy('name')->get();
        }

        $date = Carbon::parse($this->currentDate);
        $dateLabel = match($this->view) {
            'week'   => $date->copy()->startOfWeek()->isoFormat('D MMM') . ' – ' . $date->copy()->endOfWeek()->isoFormat('D MMM YYYY'),
            '2days'  => $date->isoFormat('D MMM') . ' – ' . $date->copy()->addDays(1)->isoFormat('D MMM YYYY'),
            '3days'  => $date->isoFormat('D MMM') . ' – ' . $date->copy()->addDays(2)->isoFormat('D MMM YYYY'),
            '4days'  => $date->isoFormat('D MMM') . ' – ' . $date->copy()->addDays(3)->isoFormat('D MMM YYYY'),
            'month'  => $date->isoFormat('MMMM YYYY'),
            default  => $date->isoFormat('dddd D [de] MMMM YYYY'),
        };

        // All branches grouped by client (for the unified sede selector in the sidebar)
        $allBranches = Branch::whereIn('client_id', $clients->pluck('id'))
            ->where('active', true)
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get()
            ->groupBy('client_id');

        // Branches for the currently selected client (for filtering logic)
        $branches = $this->filterClientId
            ? ($allBranches[$this->filterClientId] ?? collect())
            : collect();

        if (! $this->filterClientId) {
            return view('livewire.calendar.calendar-view', [
                'appointments'      => collect(),
                'clients'           => $clients,
                'branches'          => $branches,
                'dateLabel'         => $dateLabel,
                'editServices'      => collect(),
                'createServices'    => collect(),
                'createContacts'    => collect(),
                'blocks'            => collect(),
                'blocksByDay'       => [],
                'scheduleByDow'     => [],
                'staffMembers'      => collect(),
                'createStaffMembers' => collect(),
                'editStaffMembers'  => collect(),
            ]);
        }

        $query = Appointment::with(['contact', 'client', 'service', 'staffMember', 'payments'])
            ->whereBetween('scheduled_at', [$start, $end])
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at');

        $query->where('client_id', $this->filterClientId);

        if ($this->filterBranchId) {
            $isMain = $branches->firstWhere('id', $this->filterBranchId)?->is_main ?? false;

            if ($isMain) {
                // Sede principal: citas de esta sede + citas sin sede asignada (staff sin branch o sin staff)
                $mainBranchStaffIds = StaffMember::where('client_id', $this->filterClientId)
                    ->where(function ($q) {
                        $q->where('branch_id', $this->filterBranchId)->orWhereNull('branch_id');
                    })->pluck('id');

                $query->where(function ($q) use ($mainBranchStaffIds) {
                    $q->where('branch_id', $this->filterBranchId)
                      ->orWhere(function ($q2) use ($mainBranchStaffIds) {
                          $q2->whereNull('branch_id')
                             ->where(function ($q3) use ($mainBranchStaffIds) {
                                 $q3->whereNull('staff_member_id')
                                    ->orWhereIn('staff_member_id', $mainBranchStaffIds);
                             });
                      });
                });
            } else {
                // Sucursal específica: solo citas de esta sucursal o su staff
                $branchStaffIds = StaffMember::where('branch_id', $this->filterBranchId)->pluck('id');
                $query->where(function ($q) use ($branchStaffIds) {
                    $q->where('branch_id', $this->filterBranchId)
                      ->orWhere(function ($q2) use ($branchStaffIds) {
                          $q2->whereNull('branch_id')
                             ->whereIn('staff_member_id', $branchStaffIds);
                      });
                });
            }
        }

        if ($this->filterStaffId) {
            $query->where('staff_member_id', $this->filterStaffId);
        }

        $editServices = $this->editClientId
            ? Service::where('client_id', $this->editClientId)->where('active', true)->get()
            : collect();

        $createServices  = $this->createClientId
            ? Service::where('client_id', $this->createClientId)->where('active', true)->with('category')->orderBy('name')->get()
            : collect();

        $createContacts  = $this->createClientId
            ? Contact::where('client_id', $this->createClientId)->orderBy('name')->get()
            : collect();

        $blocks = AgendaBlock::with('client')
            ->overlapping($start, $end)
            ->where('client_id', $this->filterClientId)
            ->get();

        $blocksByDay = [];
        foreach ($blocks as $block) {
            $cursor = $block->starts_at->copy()->startOfDay();
            $endDay = $block->ends_at->copy()->startOfDay();
            while ($cursor->lte($endDay)) {
                $blocksByDay[$cursor->format('Y-m-d')][] = $block;
                $cursor->addDay();
            }
        }

        // Schedule by day-of-week: prefer branch schedule if branch is selected
        $scheduleByDow = [];
        if ($this->filterClientId) {
            $scheduleQuery = $this->filterBranchId
                ? ClientSchedule::where('branch_id', $this->filterBranchId)
                : ClientSchedule::where('client_id', $this->filterClientId);
            foreach ($scheduleQuery->get() as $s) {
                $scheduleByDow[$s->day_of_week] = $s;
            }
        }

        // Determine if the selected branch is the sede principal
        $selectedBranchIsMain = $this->filterBranchId
            && $branches->firstWhere('id', $this->filterBranchId)?->is_main;

        $staffMembers = $this->filterClientId
            ? StaffMember::where('client_id', $this->filterClientId)
                ->when($this->filterBranchId, function ($q) use ($selectedBranchIsMain) {
                    if ($selectedBranchIsMain) {
                        // Sede principal: staff assigned to main branch, OR legacy staff with no branch
                        $q->where(function ($q2) {
                            $q2->where('branch_id', $this->filterBranchId)
                               ->orWhereNull('branch_id');
                        });
                    } else {
                        // Sucursal específica: only staff explicitly assigned
                        $q->where('branch_id', $this->filterBranchId);
                    }
                })
                ->where('active', true)->orderBy('name')->get()
            : collect();

        // Mini calendar: appointment dates for the panel month
        $panelApptDays = [];
        if ($this->filterClientId && $this->panelMonth) {
            $pmDate  = Carbon::parse($this->panelMonth . '-01');
            $pmAppts = Appointment::where('client_id', $this->filterClientId)
                ->where('status', '!=', 'cancelled')
                ->whereBetween('scheduled_at', [$pmDate->copy()->startOfMonth(), $pmDate->copy()->endOfMonth()->endOfDay()])
                ->pluck('scheduled_at');
            foreach ($pmAppts as $ad) {
                $panelApptDays[$ad->format('Y-m-d')] = true;
            }
        }

        $createStaffMembers = $this->createClientId
            ? StaffMember::where('client_id', $this->createClientId)->where('active', true)->orderBy('name')->get()
            : collect();

        $editStaffMembers = $this->editClientId
            ? StaffMember::where('client_id', $this->editClientId)->where('active', true)->orderBy('name')->get()
            : collect();

        return view('livewire.calendar.calendar-view', [
            'appointments'       => $query->get(),
            'clients'            => $clients,
            'branches'           => $branches,
            'allBranches'        => $allBranches,
            'dateLabel'          => $dateLabel,
            'editServices'       => $editServices,
            'createServices'     => $createServices,
            'createContacts'     => $createContacts,
            'blocks'             => $blocks,
            'blocksByDay'        => $blocksByDay,
            'scheduleByDow'      => $scheduleByDow,
            'staffMembers'       => $staffMembers,
            'createStaffMembers' => $createStaffMembers,
            'editStaffMembers'   => $editStaffMembers,
            'panelApptDays'      => $panelApptDays,
        ]);
    }
}
