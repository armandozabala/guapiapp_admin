<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use App\Models\StaffMember;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class StaffMemberList extends Component
{
    use WithFileUploads;

    public Client $client;
    public ?int $filterBranchId = null;
    public bool $showForm = false;
    public bool $showConfirm = false;
    public ?int $confirmId = null;
    public ?int $editingId = null;
    public string $name = '';
    public string $color = '#6366f1';
    public string $phoneCode = '+57';
    public string $phoneNumber = '';
    public $photo = null;
    public ?string $existingPhoto = null;
    public bool $saved = false;
    public string $savedMessage = '';

    protected array $rules = [
        'name'        => 'required|string|max:120',
        'color'       => 'required|string|size:7',
        'phoneCode'   => 'nullable|string|max:6',
        'phoneNumber' => 'nullable|string|max:25',
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
    ];

    public function mount(Client $client): void
    {
        $this->client = $client;
        $main = $client->mainBranch;
        if ($main) {
            $this->filterBranchId = $main->id;
        }
    }

    public function openCreate(): void
    {
        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'editingId', 'photo', 'existingPhoto']);
        $this->color     = '#6366f1';
        $this->phoneCode = '+57';
        $this->showForm  = true;
    }

    public function openEdit(int $id): void
    {
        $staff = $this->client->staffMembers()->findOrFail($id);
        $this->editingId = $id;
        $this->name  = $staff->name;
        $this->color = $staff->color;

        // Separar código de país del número guardado
        $phone = $staff->phone ?? '';
        $codes = ['+1','+52','+53','+54','+55','+56','+57','+58','+591','+593','+594','+595','+596','+598','+51','+502','+503','+504','+505','+506','+507','+509','+34','+44','+49','+33','+39'];
        $this->phoneCode   = '+57';
        $this->phoneNumber = $phone;
        foreach ($codes as $code) {
            if (str_starts_with($phone, $code)) {
                $this->phoneCode   = $code;
                $this->phoneNumber = substr($phone, strlen($code));
                break;
            }
        }

        $this->existingPhoto = $staff->avatar_path;
        $this->photo         = null;
        $this->showForm = true;
    }

    public function removePhoto(): void
    {
        if ($this->existingPhoto) {
            Storage::disk('uploads')->delete($this->existingPhoto);
            $this->existingPhoto = null;
        }
        $this->photo = null;
    }

    public function save(): void
    {
        $this->authorize('manage-clients');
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

        $data = [
            'name'        => $this->name,
            'color'       => $this->color,
            'phone'       => $fullPhone,
            'avatar_path' => $avatarPath,
        ];

        if ($this->editingId) {
            $this->client->staffMembers()->findOrFail($this->editingId)->update($data);
            $msg = 'Empleado actualizado';
        } else {
            $this->client->staffMembers()->create(array_merge($data, [
                'branch_id' => $this->filterBranchId,
            ]));
            $msg = 'Empleado creado';
        }

        $this->reset(['name', 'color', 'phoneCode', 'phoneNumber', 'editingId', 'showForm', 'photo', 'existingPhoto']);
        $this->savedMessage = $msg;
        $this->saved = true;
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage-clients');
        $staff = $this->client->staffMembers()->findOrFail($id);
        $staff->update(['active' => !$staff->active]);
    }

    public function askDelete(int $id): void
    {
        $this->client->staffMembers()->findOrFail($id);
        $this->confirmId = $id;
        $this->showConfirm = true;
    }

    public function delete(): void
    {
        $this->authorize('manage-clients');
        if ($this->confirmId) {
            $this->client->staffMembers()->findOrFail($this->confirmId)->delete();
            $this->showConfirm = false;
            $this->confirmId = null;
        }
    }

    public function render()
    {
        $query = $this->client->staffMembers();
        if ($this->filterBranchId) {
            $query->where('branch_id', $this->filterBranchId);
        }

        return view('livewire.clients.staff-member-list', [
            'staffMembers' => $query->get(),
            'branches'     => $this->client->activeBranches()->get(),
        ]);
    }
}
