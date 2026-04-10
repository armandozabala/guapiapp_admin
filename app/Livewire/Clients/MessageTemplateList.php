<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use App\Models\MessageTemplate;
use Livewire\Component;

class MessageTemplateList extends Component
{
    public Client $client;

    // Form fields
    public bool   $showForm  = false;
    public ?int   $editId    = null;
    public string $title     = '';
    public string $body      = '';
    public string $category  = 'general';

    // Delete confirm
    public ?int   $deleteId  = null;

    public function mount(Client $client): void
    {
        $this->client = $client;
    }

    public function openCreate(): void
    {
        $this->reset(['editId', 'title', 'body', 'category', 'deleteId']);
        $this->category  = 'general';
        $this->showForm  = true;
    }

    public function openEdit(int $id): void
    {
        $tpl = MessageTemplate::where('client_id', $this->client->id)->findOrFail($id);
        $this->editId   = $id;
        $this->title    = $tpl->title;
        $this->body     = $tpl->body;
        $this->category = $tpl->category;
        $this->showForm = true;
        $this->deleteId = null;
    }

    public function save(): void
    {
        $this->validate([
            'title'    => 'required|string|max:80',
            'body'     => 'required|string|max:1000',
            'category' => 'required|in:' . implode(',', array_keys(MessageTemplate::categories())),
        ], [
            'title.required' => 'El nombre es obligatorio.',
            'body.required'  => 'El texto del mensaje es obligatorio.',
        ]);

        if ($this->editId) {
            MessageTemplate::where('client_id', $this->client->id)
                ->findOrFail($this->editId)
                ->update(['title' => $this->title, 'body' => $this->body, 'category' => $this->category]);
        } else {
            $max = MessageTemplate::where('client_id', $this->client->id)->max('sort_order') ?? 0;
            MessageTemplate::create([
                'client_id'  => $this->client->id,
                'title'      => $this->title,
                'body'       => $this->body,
                'category'   => $this->category,
                'sort_order' => $max + 1,
            ]);
        }

        $this->showForm = false;
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
    }

    public function delete(): void
    {
        if (!$this->deleteId) return;
        MessageTemplate::where('client_id', $this->client->id)->findOrFail($this->deleteId)->delete();
        $this->deleteId = null;
    }

    public function render()
    {
        $templates = MessageTemplate::where('client_id', $this->client->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('livewire.clients.message-template-list', [
            'templates'  => $templates,
            'categories' => MessageTemplate::categories(),
        ]);
    }
}
