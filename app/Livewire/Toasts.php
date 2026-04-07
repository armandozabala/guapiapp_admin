<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class Toasts extends Component
{
    public array $toasts = [];

    #[On('toast')]
    public function add(string $message, string $type = 'success'): void
    {
        $this->toasts[] = ['id' => uniqid('t'), 'message' => $message, 'type' => $type];
    }

    public function remove(string $id): void
    {
        $this->toasts = array_values(array_filter($this->toasts, fn($t) => $t['id'] !== $id));
    }

    public function render()
    {
        return view('livewire.toasts');
    }
}
