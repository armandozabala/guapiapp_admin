<?php

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Clients\ClientList;
use App\Livewire\Inbox\InboxPanel;
use App\Livewire\Users\UserList;
use Illuminate\Support\Facades\Route;

Route::prefix('webhook/whatsapp/{client}')
    ->name('webhook.whatsapp.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'verify'])
            ->name('verify');
        Route::post('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'receive'])
            ->name('receive');
    });

Route::get('/portal/{token}', [App\Http\Controllers\ClientPortalController::class, 'show'])
    ->name('portal.agenda');

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {
    Route::get('/bandeja', InboxPanel::class)->name('inbox');
    Route::get('/agenda', CalendarView::class)->name('calendar');
});

Route::middleware(['auth', \App\Http\Middleware\AdminOnly::class])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/negocios/{client}/servicios', function (App\Models\Client $client) {
        return view('clients.show', ['client' => $client]);
    })->name('clients.services');
    Route::get('/usuarios', UserList::class)->name('users.index');
});

require __DIR__.'/auth.php';
