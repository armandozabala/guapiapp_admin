<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public string $name  = '';
    public string $email = '';
    public $avatar = null;

    public function mount(): void
    {
        $this->name  = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->fill([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($this->avatar) {
            // Borrar avatar anterior si existe
            if ($user->avatar_path) {
                Storage::disk('uploads')->delete($user->avatar_path);
            }
            $user->avatar_path = $this->avatar->store('avatars', 'uploads');
            $this->avatar = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function removeAvatar(): void
    {
        $user = Auth::user();
        if ($user->avatar_path) {
            Storage::disk('uploads')->delete($user->avatar_path);
            $user->avatar_path = null;
            $user->save();
        }
        $this->dispatch('profile-updated', name: $user->name);
    }

    public function sendVerification(): void
    {
        $user = Auth::user();
        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }
        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Información del perfil</h2>
        <p class="mt-1 text-sm text-gray-600">Actualizá tu nombre, email y foto de perfil.</p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">

        {{-- Avatar --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Foto de perfil</label>
            <div class="flex items-center gap-4">
                {{-- Preview --}}
                <div class="w-16 h-16 rounded-full overflow-hidden shrink-0 bg-indigo-100 flex items-center justify-center">
                    @if($avatar)
                        <img src="{{ $avatar->temporaryUrl() }}" class="w-full h-full object-cover">
                    @elseif(auth()->user()->avatar_path)
                        <img src="{{ asset('uploads/' . auth()->user()->avatar_path) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-indigo-600 text-xl font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    @endif
                </div>

                <div class="space-y-2">
                    <label class="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg px-3 py-2 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        {{ auth()->user()->avatar_path ? 'Cambiar foto' : 'Subir foto' }}
                        <input wire:model="avatar" type="file" accept="image/*" class="hidden">
                    </label>

                    @if(auth()->user()->avatar_path && !$avatar)
                        <button type="button" wire:click="removeAvatar"
                            class="text-xs text-red-500 hover:text-red-700 transition block">
                            Quitar foto
                        </button>
                    @endif

                    <p class="text-xs text-gray-400">PNG, JPG · máx 2MB</p>
                    @error('avatar') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Nombre --}}
        <div>
            <x-input-label for="name" value="Nombre" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Tu email no está verificado.
                        <button wire:click.prevent="sendVerification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Reenviar verificación
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">Enlace de verificación enviado.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Guardar cambios</x-primary-button>
            <x-action-message class="me-3" on="profile-updated">Guardado.</x-action-message>
        </div>
    </form>
</section>
