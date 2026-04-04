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

Route::get('/portal/{token}/historial', [App\Http\Controllers\ClientPortalController::class, 'history'])
    ->name('portal.history');

Route::get('/reservar/{token}', function (string $token) {
    $client = \App\Models\Client::where('portal_token', $token)
        ->where('active', true)
        ->firstOrFail();
    return view('portal.booking', ['client' => $client]);
})->name('portal.booking');

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'tenant'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth', 'tenant'])
    ->name('profile');

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/bandeja', InboxPanel::class)->name('inbox');
    Route::get('/agenda', CalendarView::class)->name('calendar');
});

Route::middleware(['auth', 'tenant', 'admin-only'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/negocios/{client}/servicios', function (App\Models\Client $client) {
        return view('clients.show', ['client' => $client]);
    })->name('clients.services');
    Route::get('/usuarios', UserList::class)->name('users.index');
});

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/tenants', \App\Livewire\SuperAdmin\TenantList::class)->name('tenants');
    Route::get('/trazabilidad', \App\Livewire\SuperAdmin\AppointmentStats::class)->name('stats');
});

require __DIR__.'/auth.php';
