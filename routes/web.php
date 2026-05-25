<?php

use App\Livewire\Calendar\CalendarView;
use App\Livewire\Clients\ClientList;
use App\Livewire\Customers\CustomerList;
use App\Livewire\Inbox\InboxPanel;
use App\Livewire\Reports\PaymentReport;
use App\Livewire\Reports\ReportsDashboard;
use App\Livewire\Reports\ReportsNegocios;
use App\Livewire\Reports\ReportsServicios;
use App\Livewire\Reports\ReportsEmpleados;
use App\Livewire\Users\UserList;
use Illuminate\Support\Facades\Route;

Route::prefix('webhook/whatsapp')
    ->name('webhook.whatsapp.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'verify'])
            ->name('verify');
        Route::post('/', [\App\Http\Controllers\WhatsAppWebhookController::class, 'receive'])
            ->name('receive');
    });

Route::get('/debug-logs-xyz', function() {
    $logFile = storage_path('logs/laravel.log');
    if (!file_exists($logFile)) {
        return "El archivo de log no existe en: " . $logFile;
    }
    $lines = file($logFile);
    $lastLines = array_slice($lines, -150);
    $html = "<html><body style='background:#111;color:#eee;font-family:monospace;padding:20px;'><pre>";
    foreach ($lastLines as $line) {
        $html .= htmlspecialchars($line);
    }
    $html .= "</pre></body></html>";
    return $html;
});

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/portal/staff/{staffToken}', [App\Http\Controllers\ClientPortalController::class, 'showStaff'])
        ->name('portal.staff.agenda');

    Route::get('/portal/staff/{staffToken}/historial', [App\Http\Controllers\ClientPortalController::class, 'historyStaff'])
        ->name('portal.staff.history');

    Route::get('/portal/{token}', [App\Http\Controllers\ClientPortalController::class, 'show'])
        ->name('portal.agenda');

    Route::get('/portal/{token}/historial', [App\Http\Controllers\ClientPortalController::class, 'history'])
        ->name('portal.history');

    Route::get('/reservar/{token}', function (string $token) {
        $client = \App\Models\Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();
        return view('portal.booking', ['client' => $client, 'branch' => null, 'staffMember' => null]);
    })->name('portal.booking');

    Route::get('/reservar/{token}/staff/{staffToken}', function (string $token, string $staffToken) {
        $client = \App\Models\Client::where('portal_token', $token)
            ->where('active', true)
            ->firstOrFail();
        $staffMember = \App\Models\StaffMember::where('portal_token', $staffToken)
            ->where('client_id', $client->id)
            ->where('active', true)
            ->firstOrFail();
        return view('portal.booking', ['client' => $client, 'branch' => null, 'staffMember' => $staffMember]);
    })->name('portal.booking.staff');

    Route::get('/reservar/sucursal/{branchToken}', function (string $branchToken) {
        $branch = \App\Models\Branch::where('portal_token', $branchToken)
            ->where('active', true)
            ->with('client')
            ->firstOrFail();
        if (!$branch->client->active) abort(404);
        return view('portal.booking', ['client' => $branch->client, 'branch' => $branch, 'staffMember' => null]);
    })->name('portal.booking.branch');

    Route::get('/reservar/sucursal/{branchToken}/staff/{staffToken}', function (string $branchToken, string $staffToken) {
        $branch = \App\Models\Branch::where('portal_token', $branchToken)
            ->where('active', true)
            ->with('client')
            ->firstOrFail();
        if (!$branch->client->active) abort(404);
        $staffMember = \App\Models\StaffMember::where('portal_token', $staffToken)
            ->where('branch_id', $branch->id)
            ->where('active', true)
            ->firstOrFail();
        return view('portal.booking', ['client' => $branch->client, 'branch' => $branch, 'staffMember' => $staffMember]);
    })->name('portal.booking.branch.staff');

    Route::get('/map-image', [App\Http\Controllers\MapController::class, 'image'])
        ->middleware('throttle:30,1')
        ->name('map.image');

    Route::get('/confirmar/{token}', [App\Http\Controllers\AppointmentConfirmationController::class, 'show'])
        ->name('appointment.confirm.show');

    Route::post('/confirmar/{token}', [App\Http\Controllers\AppointmentConfirmationController::class, 'confirm'])
        ->middleware('throttle:10,1')
        ->name('appointment.confirm.do');

    Route::get('/cancelar/{token}', [App\Http\Controllers\AppointmentConfirmationController::class, 'showCancel'])
        ->name('appointment.cancel.show');

    Route::post('/cancelar/{token}', [App\Http\Controllers\AppointmentConfirmationController::class, 'cancelByClient'])
        ->middleware('throttle:5,1')
        ->name('appointment.cancel.by_client');
});

Route::get('/', fn () => response()->file(public_path('landing.html')));

Route::get('/app', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

Route::get('/bienvenida', fn () => view('onboarding'))->name('onboarding');

Route::get('/sin-acceso', function () {
    $allowed = ['no_tenant', 'not_found', 'suspended'];
    $reason  = in_array(request('reason'), $allowed) ? request('reason') : 'no_tenant';
    return view('errors.sin-organizacion', ['reason' => $reason]);
})->middleware('auth')->name('no-access');

Route::post('/salir-y-registrar', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('register.organization');
})->middleware('auth')->name('logout.to.register');

Livewire\Volt\Volt::route('/registro', 'pages.auth.register-organization')
    ->middleware('guest')
    ->name('register.organization');

Route::get('dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified', 'tenant'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth', 'tenant'])
    ->name('profile');

Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    Route::view('/configuracion', 'settings')->name('settings');
    Route::get('/agenda', CalendarView::class)->name('calendar');

    Route::get('/bandeja', InboxPanel::class)
        ->middleware('permission:view_whatsapp')
        ->name('inbox');

    Route::middleware('permission:view_reports')->group(function () {
        Route::get('/reportes', ReportsDashboard::class)->name('reports.dashboard');
        Route::get('/reportes/negocios', ReportsNegocios::class)->name('reports.negocios');
        Route::get('/reportes/servicios', ReportsServicios::class)->name('reports.servicios');
        Route::get('/reportes/empleados', ReportsEmpleados::class)->name('reports.empleados');
        Route::get('/reportes/cobros', PaymentReport::class)->name('reports.cobros');
        Route::redirect('/cobros', '/reportes/cobros');
    });
});

Route::middleware(['auth', 'verified', 'tenant'])->group(function () {
    Route::get('/profesionales', \App\Livewire\Professionals\ProfessionalList::class)
        ->middleware('permission:manage_employees')
        ->name('professionals.index');

    Route::get('/servicios', \App\Livewire\Services\ServiceCategoryList::class)
        ->middleware('permission:manage_services')
        ->name('services.index');
});

Route::middleware(['auth', 'verified', 'tenant', 'admin-only'])->group(function () {
    Route::get('/negocios', ClientList::class)->name('clients.index');
    Route::get('/usuarios', UserList::class)->name('users.index');
    Route::get('/roles', \App\Livewire\Roles\RoleList::class)->name('roles.index');
    Route::get('/clientes', CustomerList::class)->name('customers.index');
});

Route::middleware(['auth', 'verified', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/tenants', \App\Livewire\SuperAdmin\TenantList::class)->name('tenants');
    Route::get('/negocios', \App\Livewire\SuperAdmin\ClientsOverview::class)->name('clients');
    Route::get('/trazabilidad', \App\Livewire\SuperAdmin\AppointmentStats::class)->name('stats');
    Route::get('/usuarios', UserList::class)->name('users');
    Route::get('/whatsapp', \App\Livewire\SuperAdmin\WaProvisionRequests::class)->name('wa-requests');
    Route::view('/configuracion', 'settings')->name('settings');
});

// ─── PREVIEW DE EMAILS (solo superadmin) ─────────────────────────────────────
Route::prefix('mail-preview')->middleware(['auth', 'superadmin'])->group(function () {
    Route::get('/reminder-2h', function () {
        $appt = \App\Models\Appointment::with(['contact', 'service', 'client'])->latest()->first();
        return new \App\Mail\AppointmentReminderSoonMail($appt);
    });
    Route::get('/reminder-24h', function () {
        $appt = \App\Models\Appointment::with(['contact', 'service', 'client'])->latest()->first();
        return new \App\Mail\BookingReminderMail($appt);
    });
    Route::get('/booking-pending', function () {
        $appt = \App\Models\Appointment::with(['contact', 'service', 'client'])->latest()->first();
        return new \App\Mail\BookingPendingMail($appt);
    });
    Route::get('/booking-confirmed', function () {
        $appt = \App\Models\Appointment::with(['contact', 'service', 'client'])->latest()->first();
        return new \App\Mail\AppointmentConfirmedMail($appt);
    });
    Route::get('/whatsapp-ready', function () {
        $client = \App\Models\Client::latest()->first();
        return new \App\Mail\WhatsAppReadyMail($client);
    });
    Route::get('/whatsapp-requested', function () {
        $request = \App\Models\WhatsAppProvisionRequest::with(['client', 'tenant', 'requestedBy'])->latest()->first();
        return new \App\Mail\WhatsAppRequestedMail($request);
    });
});

// ─── RUTA DE PRUEBA DE CORREO (solo superadmin) ──────────────────────────────
Route::get('/test-mail', function () {
    $to = auth()->user()->email; // siempre al propio usuario, no aceptamos parámetro externo

    \Illuminate\Support\Facades\Mail::raw(
        "✅ El correo funciona correctamente.\n\nEnviado desde: " . config('mail.from.address') . "\nServidor: " . config('mail.host') . ':' . config('mail.port'),
        fn ($m) => $m->to($to)->subject('Prueba de correo — ' . config('app.name'))
    );

    return response()->json([
        'status' => 'enviado',
        'to'     => $to,
        'from'   => config('mail.from.address'),
        'host'   => config('mail.host') . ':' . config('mail.port'),
    ]);
})->middleware(['auth', 'superadmin']);

require __DIR__.'/auth.php';
