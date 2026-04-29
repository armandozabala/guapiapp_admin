<?php

namespace App\Livewire\Professionals;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Service;
use App\Models\StaffMember;
use App\Models\StaffSchedule;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfessionalList extends Component
{
    use WithFileUploads;

    public ?int $filterClientId  = null;
    public ?int $filterBranchId = null;

    public bool   $showForm    = false;
    public ?int   $editingId   = null;
    public bool   $showConfirm = false;
    public ?int   $confirmId   = null;

    public string  $name        = '';
    public string  $color       = '#6366f1';
    public string  $phoneCode   = '+57';
    public string  $phoneNumber = '';
    public string  $bio         = '';
    public ?int    $clientId    = null;
    public ?int    $branchId    = null;
    public $photo               = null;
    public ?string $existingPhoto = null;
    public array   $selectedServiceIds = [];

    // Schedule per day (0=Dom ... 6=Sáb)
    public array $scheduleDays = [];

    const DAY_NAMES = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];

    const PHONE_CODES = ['+1','+52','+53','+54','+55','+56','+57','+58',
                          '+591','+593','+595','+598','+51','+502','+503',
                          '+504','+505','+506','+507','+34','+44','+49','+33','+39'];

    protected function rules(): array
    {
        return [
            'name'                 => 'required|string|max:120',
            'color'                => 'required|string|size:7',
            'phoneCode'            => 'nullable|string|max:6',
            'phoneNumber'          => 'nullable|string|max:25',
            'clientId'             => 'required|exists:clients,id',
            'branchId'             => 'nullable|exists:branches,id',
            'photo'                => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'bio'                  => 'nullable|string|max:500',
            'selectedServiceIds'   => 'array',
            'selectedServiceIds.*' => 'exists:services,id',
        ];
    }

    public function mount(): void
    {
        if (! $this->filterClientId && session()->has('prof_client_id')) {
            $this->filterClientId = session('prof_client_id');
            $this->filterBranchId = session('prof_branch_id');
        }
    }

    public function openCreate(): void
    {
        $this->authorize('manage-employees');
        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'bio', 'clientId', 'branchId',
                       'editingId', 'photo', 'existingPhoto', 'selectedServiceIds']);
        $this->color     = '#6366f1';
        $this->phoneCode = '+57';
        // Default schedule (Mon-Fri active, 8am-6pm)
        $this->scheduleDays = [];
        for ($i = 0; $i <= 6; $i++) {
            $this->scheduleDays[$i] = [
                'active'    => in_array($i, [1, 2, 3, 4, 5]), // Mon-Fri
                'opens_at'  => '08:00',
                'closes_at' => '18:00',
            ];
        }
        $this->showForm  = true;
    }

    public function removePhoto(): void
    {
        if ($this->existingPhoto) {
            Storage::disk('uploads')->delete($this->existingPhoto);
            $this->existingPhoto = null;
        }
        $this->photo = null;
    }

    public function openEdit(int $id): void
    {
        $this->authorize('manage-employees');
        $staff = StaffMember::with('services')->findOrFail($id);
        $allowed = $this->allowedClientIds();
        if (!empty($allowed)) {
            abort_unless(in_array($staff->client_id, $allowed), 403);
        }

        $this->editingId     = $id;
        $this->name          = $staff->name;
        $this->color         = $staff->color;
        $this->bio           = $staff->bio ?? '';
        $this->clientId      = $staff->client_id;
        $this->branchId      = $staff->branch_id;
        $this->existingPhoto = $staff->avatar_path;
        $this->photo         = null;

        $phone = $staff->phone ?? '';
        $this->phoneCode   = '+57';
        $this->phoneNumber = $phone;
        foreach (self::PHONE_CODES as $code) {
            if (str_starts_with($phone, $code)) {
                $this->phoneCode   = $code;
                $this->phoneNumber = substr($phone, strlen($code));
                break;
            }
        }

        $this->selectedServiceIds = $staff->services->pluck('id')->map(fn($id) => (string) $id)->toArray();

        // Load schedule
        $schedules = $staff->schedules->keyBy('day_of_week');
        $this->scheduleDays = [];
        for ($i = 0; $i <= 6; $i++) {
            $s = $schedules->get($i);
            $this->scheduleDays[$i] = [
                'active'    => $s?->active ?? false,
                'opens_at'  => substr($s?->opens_at ?? '08:00', 0, 5),
                'closes_at' => substr($s?->closes_at ?? '18:00', 0, 5),
            ];
        }

        $this->showForm = true;
    }

    public function saveSchedule(): void
    {
        $this->authorize('manage-employees');

        if (!$this->editingId) return;

        $this->validate([
            'scheduleDays.*.opens_at'  => 'required|date_format:H:i',
            'scheduleDays.*.closes_at' => 'required|date_format:H:i',
        ]);

        for ($i = 0; $i <= 6; $i++) {
            StaffSchedule::updateOrCreate(
                ['staff_member_id' => $this->editingId, 'day_of_week' => $i],
                [
                    'active'     => $this->scheduleDays[$i]['active'] ?? false,
                    'opens_at'   => $this->scheduleDays[$i]['opens_at'],
                    'closes_at'  => $this->scheduleDays[$i]['closes_at'],
                ]
            );
        }

        $this->showForm = false;
        $this->dispatch('toast', message: 'Horario guardado', type: 'success');
    }

    public function save(): void
    {
        $this->authorize('manage-employees');
        $this->validate();

        $fullPhone = $this->phoneNumber
            ? trim($this->phoneCode . $this->phoneNumber)
            : null;

        $avatarPath = $this->existingPhoto;
        if ($this->photo) {
            if ($this->existingPhoto) {
                Storage::disk('uploads')->delete($this->existingPhoto);
            }
            $avatarPath = $this->photo->store('staff', 'uploads');
        }

        // If no branch is explicitly chosen, assign to the sede principal of the negocio
        $resolvedBranchId = $this->branchId
            ?: Branch::where('client_id', $this->clientId)
                ->where('is_main', true)
                ->value('id');

        $data = [
            'name'        => $this->name,
            'color'       => $this->color,
            'phone'       => $fullPhone,
            'avatar_path' => $avatarPath,
            'bio'         => $this->bio ?: null,
            'client_id'   => $this->clientId,
            'branch_id'   => $resolvedBranchId,
        ];

        $serviceIds = array_map('intval', $this->selectedServiceIds);
        $msg = $this->editingId ? 'Profesional actualizado' : 'Profesional creado';

        if ($this->editingId) {
            $staff = StaffMember::findOrFail($this->editingId);
            $staff->update($data);
            $staff->services()->sync($serviceIds);
        } else {
            $staff = StaffMember::create($data);
            $staff->services()->sync($serviceIds);
        }

        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'bio', 'clientId', 'branchId',
                       'editingId', 'showForm', 'photo', 'existingPhoto', 'selectedServiceIds']);
        $this->dispatch('toast', message: $msg, type: 'success');
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-employees');
        $staff = StaffMember::findOrFail($id);
        $staff->update(['active' => !$staff->active]);
    }

    public function askDelete(int $id): void
    {
        $this->authorize('manage-employees');
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-employees');
        if ($this->confirmId) {
            StaffMember::findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId   = null;
        }
    }

    private function allowedClientIds(): array
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) return [];
        return Client::where('tenant_id', $user->tenant_id)->pluck('id')->toArray();
    }

    public function updatedFilterClientId(): void
    {
        $this->filterBranchId = null;
        session(['prof_client_id' => $this->filterClientId, 'prof_branch_id' => null]);
    }

    public function updatedFilterBranchId(): void
    {
        session(['prof_client_id' => $this->filterClientId, 'prof_branch_id' => $this->filterBranchId]);
    }

    public function getBranchesForSelectedClientProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->clientId) return collect();
        return Branch::where('client_id', $this->clientId)->where('active', true)->orderBy('name')->get();
    }

    public function getFilterBranchesProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->filterClientId) return new \Illuminate\Database\Eloquent\Collection();
        return Branch::where('client_id', $this->filterClientId)
            ->where('active', true)
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get();
    }

    public function getServicesForSelectedClientProperty(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->clientId) return collect();
        return Service::where('client_id', $this->clientId)
            ->where('active', true)
            ->with('category')
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        $user     = auth()->user();
        $tenantId = $user->tenant_id;

        $clients = Client::when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->where('active', true)
            ->orderBy('name')
            ->get();

        $professionals = StaffMember::with(['client', 'branch', 'services'])
            ->when(!$user->isSuperAdmin(), fn($q) => $q->whereIn('client_id', $clients->pluck('id')))
            ->when($this->filterClientId, fn($q) => $q->where('client_id', $this->filterClientId))
            ->when($this->filterBranchId, fn($q) => $q->where('branch_id', $this->filterBranchId))
            ->orderBy('name')
            ->get();

        return view('livewire.professionals.professional-list', [
            'professionals'  => $professionals,
            'clients'        => $clients,
            'filterBranches' => $this->filterBranches,
        ]);
    }
}
