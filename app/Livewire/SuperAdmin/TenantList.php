<?php

namespace App\Livewire\SuperAdmin;

use Livewire\Component;

class TenantList extends Component
{
    public function render()
    {
        return view('livewire.super-admin.tenant-list')
            ->layout('components.layouts.app');
    }
}
