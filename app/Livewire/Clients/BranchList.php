<?php

namespace App\Livewire\Clients;

use App\Mail\WhatsAppRequestedMail;
use App\Models\Branch;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\WhatsAppProvisionRequest;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class BranchList extends Component
{
    public Client $client;

    // CRUD form
    public bool $showForm    = false;
    public ?int $editingId   = null;
    public string $name      = '';
    public string $address   = '';
    public string $phoneCode   = '+57';
    public string $phoneNumber = '';

    // WhatsApp request modal
    public bool   $showWaModal      = false;
    public ?int   $waRequestBranchId = null;
    public string $waRequestCode    = '+57';
    public string $waRequestNumber  = '';

    // Schedule inline per branch
    public ?int $scheduleOpenFor = null;
    public array $scheduleDays   = [];

    // Confirm delete
    public bool $showConfirm = false;
    public ?int $confirmId   = null;

    public bool $saved = false;

    const DAY_NAMES = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];

    protected array $rules = [
        'name'        => 'required|string|max:120',
        'address'     => 'nullable|string|max:255',
        'phoneCode'   => 'nullable|string|max:6',
        'phoneNumber' => 'nullable|string|max:25',
    ];

    const PHONE_CODES = ['+1','+52','+53','+54','+55','+56','+57','+58','+591','+593','+595','+598','+51','+502','+503','+504','+505','+506','+507','+34','+44','+49','+33','+39'];

    public function openCreate(): void
    {
        $this->reset(['name', 'address', 'phoneNumber', 'editingId', 'waPhoneNumberId', 'waAccessToken']);
        $this->phoneCode = '+57';
        $this->showForm  = true;
    }

    public function openEdit(int $id): void
    {
        $branch = $this->client->branches()->findOrFail($id);
        $this->editingId = $id;
        $this->name      = $branch->name;
        $this->address   = $branch->address ?? '';

        $phone = $branch->phone ?? '';
        $this->phoneCode   = '+57';
        $this->phoneNumber = $phone;
        foreach (self::PHONE_CODES as $code) {
            if (str_starts_with($phone, $code)) {
                $this->phoneCode   = $code;
                $this->phoneNumber = substr($phone, strlen($code));
                break;
            }
        }

        $this->waPhoneNumberId = $branch->phone_number_id ?? '';
        $this->waAccessToken   = $branch->wa_access_token ?? '';

        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $fullPhone = $this->phoneNumber
            ? trim($this->phoneCode . $this->phoneNumber)
            : null;

        $data = [
            'name'             => $this->name,
            'address'          => $this->address ?: null,
            'phone'            => $fullPhone,
            'phone_number_id'  => $this->waPhoneNumberId ?: null,
            'wa_access_token'  => $this->waAccessToken ?: null,
        ];

        if ($this->editingId) {
            $this->client->branches()->findOrFail($this->editingId)->update($data);
        } else {
            $this->client->branches()->create(array_merge($data, ['active' => true]));
        }

        $this->reset(['name', 'address', 'phoneNumber', 'editingId', 'showForm', 'waPhoneNumberId', 'waAccessToken']);
        $this->phoneCode = '+57';
        $this->saved = true;
    }

    public function toggleActive(int $id): void
    {
        $branch = $this->client->branches()->findOrFail($id);
        if (!$branch->is_main) {
            $branch->update(['active' => !$branch->active]);
        }
    }

    public function askDelete(int $id): void
    {
        $branch = $this->client->branches()->findOrFail($id);
        if ($branch->is_main) return; // No eliminar principal
        $this->confirmId   = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        if ($this->confirmId) {
            $branch = $this->client->branches()->findOrFail($this->confirmId);
            if (!$branch->is_main) {
                $branch->delete();
            }
        }
        $this->showConfirm = false;
        $this->confirmId   = null;
    }

    // ── Schedule management ────────────────────────────────

    public function openSchedule(int $branchId): void
    {
        if ($this->scheduleOpenFor === $branchId) {
            $this->scheduleOpenFor = null;
            return;
        }

        $branch    = $this->client->branches()->findOrFail($branchId);
        $schedules = $branch->schedules->keyBy('day_of_week');

        $days = [];
        for ($i = 0; $i <= 6; $i++) {
            $s = $schedules->get($i);
            $days[$i] = [
                'active'    => $s?->active ?? false,
                'opens_at'  => substr($s?->opens_at ?? '08:00', 0, 5),
                'closes_at' => substr($s?->closes_at ?? '18:00', 0, 5),
            ];
        }

        $this->scheduleDays   = $days;
        $this->scheduleOpenFor = $branchId;
    }

    public function saveSchedule(): void
    {
        $this->validate([
            'scheduleDays.*.opens_at'  => 'required|date_format:H:i',
            'scheduleDays.*.closes_at' => 'required|date_format:H:i',
        ]);

        $branch = $this->client->branches()->findOrFail($this->scheduleOpenFor);

        for ($i = 0; $i <= 6; $i++) {
            ClientSchedule::updateOrCreate(
                ['branch_id' => $branch->id, 'day_of_week' => $i],
                [
                    'client_id'  => $this->client->id,
                    'active'     => $this->scheduleDays[$i]['active'],
                    'opens_at'   => $this->scheduleDays[$i]['opens_at'],
                    'closes_at'  => $this->scheduleDays[$i]['closes_at'],
                ]
            );
        }

        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.clients.branch-list', [
            'branches' => $this->client->branches()->get(),
            'dayNames' => self::DAY_NAMES,
        ]);
    }
}
