<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Branch;
use App\Models\Client;
use App\Models\ClientSchedule;
use App\Models\ServiceCategory;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Service;
use App\Models\StaffMember;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        // ── Tenant ───────────────────────────────────────────────────
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'demo'],
            ['name' => 'Demo Organización', 'active' => true]
        );

        // ── Usuarios ─────────────────────────────────────────────────
        User::firstOrCreate(['email' => 'superadmin@admin.com'], [
            'name'              => 'Super Admin',
            'password'          => bcrypt('admin123'),
            'role'              => 'superadmin',
            'active'            => true,
            'tenant_id'         => null,
            'email_verified_at' => now(),
        ]);

        $admin = User::firstOrCreate(['email' => 'admin@admin.com'], [
            'name'              => 'Admin',
            'password'          => bcrypt('admin123'),
            'role'              => 'admin',
            'active'            => true,
            'tenant_id'         => $tenant->id,
            'email_verified_at' => now(),
        ]);

        $agent = User::firstOrCreate(['email' => 'agente@admin.com'], [
            'name'              => 'Carlos Agente',
            'password'          => bcrypt('admin123'),
            'role'              => 'agent',
            'active'            => true,
            'tenant_id'         => $tenant->id,
            'email_verified_at' => now(),
        ]);

        // ── Negocio 1: Barbería (2 sucursales, 2 profesionales) ──────
        $barberia = Client::firstOrCreate(['name' => 'Barbería Don Luis'], [
            'phone_number_id' => '123456789012345',
            'wa_access_token' => 'EAADemo1TokenBarberia',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        $barberiaPrincipal = Branch::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Sede Principal'],
            ['active' => true, 'is_main' => true, 'address' => 'Calle 10 #5-20', 'portal_token' => \Illuminate\Support\Str::uuid()]
        );
        Branch::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Sucursal Norte'],
            ['active' => true, 'is_main' => false, 'address' => 'Av. El Poblado #30-15', 'portal_token' => \Illuminate\Support\Str::uuid()]
        );

        $catCortes = ServiceCategory::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Cortes'],
            ['emoji' => '✂️', 'color' => '#6366f1', 'active' => true, 'order' => 1]
        );
        $catColor = ServiceCategory::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Color'],
            ['emoji' => '🎨', 'color' => '#f97316', 'active' => true, 'order' => 2]
        );

        foreach ([
            ['name' => 'Corte de cabello', 'duration_minutes' => 30, 'price' => 25000, 'service_category_id' => $catCortes->id],
            ['name' => 'Corte + barba',    'duration_minutes' => 45, 'price' => 40000, 'service_category_id' => $catCortes->id],
            ['name' => 'Afeitado clásico', 'duration_minutes' => 30, 'price' => 20000, 'service_category_id' => $catCortes->id],
            ['name' => 'Coloración',       'duration_minutes' => 90, 'price' => 80000, 'service_category_id' => $catColor->id],
        ] as $svc) {
            Service::firstOrCreate(
                ['client_id' => $barberia->id, 'name' => $svc['name']],
                array_merge($svc, ['active' => true])
            );
        }

        StaffMember::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Luis Herrera'],
            ['color' => '#6366f1', 'active' => true, 'branch_id' => $barberiaPrincipal->id]
        );
        StaffMember::firstOrCreate(
            ['client_id' => $barberia->id, 'name' => 'Carlos Mendoza'],
            ['color' => '#0d9488', 'active' => true, 'branch_id' => $barberiaPrincipal->id]
        );

        // ── Negocio 2: Salón (1 sucursal, 3 profesionales) ──────────
        $salon = Client::firstOrCreate(['name' => 'Salón Belleza Total'], [
            'phone_number_id' => '987654321098765',
            'wa_access_token' => 'EAADemo2TokenSalon',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        $salonPrincipal = Branch::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'Sede Principal'],
            ['active' => true, 'is_main' => true, 'address' => 'Carrera 43A #1-50', 'portal_token' => \Illuminate\Support\Str::uuid()]
        );

        $catUnas    = ServiceCategory::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'Uñas'],
            ['emoji' => '💅', 'color' => '#e11d48', 'active' => true, 'order' => 1]
        );
        $catCabello = ServiceCategory::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'Cabello'],
            ['emoji' => '💇', 'color' => '#8b5cf6', 'active' => true, 'order' => 2]
        );

        foreach ([
            ['name' => 'Manicure',       'duration_minutes' => 45,  'price' => 35000,  'service_category_id' => $catUnas->id],
            ['name' => 'Pedicure',       'duration_minutes' => 60,  'price' => 40000,  'service_category_id' => $catUnas->id],
            ['name' => 'Tinte',          'duration_minutes' => 120, 'price' => 120000, 'service_category_id' => $catCabello->id],
            ['name' => 'Corte femenino', 'duration_minutes' => 45,  'price' => 45000,  'service_category_id' => $catCabello->id],
            ['name' => 'Peinado',        'duration_minutes' => 60,  'price' => 50000,  'service_category_id' => $catCabello->id],
        ] as $svc) {
            Service::firstOrCreate(
                ['client_id' => $salon->id, 'name' => $svc['name']],
                array_merge($svc, ['active' => true])
            );
        }

        StaffMember::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'María González'],
            ['color' => '#e11d48', 'active' => true, 'branch_id' => $salonPrincipal->id]
        );
        StaffMember::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'Valentina Ríos'],
            ['color' => '#8b5cf6', 'active' => true, 'branch_id' => $salonPrincipal->id]
        );
        StaffMember::firstOrCreate(
            ['client_id' => $salon->id, 'name' => 'Andrea Suárez'],
            ['color' => '#f97316', 'active' => true, 'branch_id' => $salonPrincipal->id]
        );

        // ── Negocio 3: Centro Médico (1 profesional) ─────────────────
        $medico = Client::firstOrCreate(['name' => 'Centro Médico Salud+'], [
            'phone_number_id' => '111222333444555',
            'wa_access_token' => 'EAADemo3TokenMedico',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        $medicoPrincipal = Branch::firstOrCreate(
            ['client_id' => $medico->id, 'name' => 'Sede Principal'],
            ['active' => true, 'is_main' => true, 'address' => 'Calle 34 #43-25', 'portal_token' => \Illuminate\Support\Str::uuid()]
        );

        $catConsultas = ServiceCategory::firstOrCreate(
            ['client_id' => $medico->id, 'name' => 'Consultas'],
            ['emoji' => '🩺', 'color' => '#0ea5e9', 'active' => true, 'order' => 1]
        );

        foreach ([
            ['name' => 'Consulta general',       'duration_minutes' => 30, 'price' => 80000,  'service_category_id' => $catConsultas->id],
            ['name' => 'Consulta especializada', 'duration_minutes' => 45, 'price' => 120000, 'service_category_id' => $catConsultas->id],
            ['name' => 'Control',                'duration_minutes' => 20, 'price' => 60000,  'service_category_id' => $catConsultas->id],
        ] as $svc) {
            Service::firstOrCreate(
                ['client_id' => $medico->id, 'name' => $svc['name']],
                array_merge($svc, ['active' => true])
            );
        }

        StaffMember::firstOrCreate(
            ['client_id' => $medico->id, 'name' => 'Dr. Roberto Sánchez'],
            ['color' => '#0ea5e9', 'active' => true, 'branch_id' => $medicoPrincipal->id]
        );

        // ── Horarios: todos los días activos (lunes–domingo 08:00–18:00) ─
        foreach ([$barberia, $salon, $medico] as $biz) {
            for ($dow = 0; $dow <= 6; $dow++) {
                ClientSchedule::updateOrCreate(
                    ['client_id' => $biz->id, 'day_of_week' => $dow],
                    ['active' => true, 'opens_at' => '08:00', 'closes_at' => '18:00']
                );
            }
        }

        // ── Asignar agente y admin a todos los negocios ───────────────────────
        $clientIds = [$barberia->id, $salon->id, $medico->id];
        
        // Asignación de pivot legado
        foreach ([$agent, $admin] as $userToAssign) {
            $existing = $userToAssign->clients()->pluck('clients.id')->toArray();
            $toAttach = array_diff($clientIds, $existing);
            if ($toAttach) {
                $userToAssign->clients()->attach($toAttach);
            }
        }

        // Asignación de alcance RBAC nuevo
        foreach ([$agent, $admin] as $userToAssign) {
            foreach ($clientIds as $cId) {
                \App\Models\UserScopeAssignment::firstOrCreate([
                    'user_id' => $userToAssign->id,
                    'client_id' => $cId,
                ]);
            }
        }

        // ── Conversaciones demo — Barbería ────────────────────────────
        if (Contact::where('client_id', $barberia->id)->doesntExist()) {
            foreach ([
                ['Juan Pérez',    '+573001234567', 'Hola! quiero agendar una cita',         'Claro! ¿Para qué servicio?'],
                ['Andrés García', '+573009876543', 'Necesito un corte urgente para mañana',  'Tenemos disponibilidad a las 3pm'],
                ['Miguel Torres', '+573005554433', '¿Cuál es el precio del corte + barba?',  'El combo corte + barba está en $40.000'],
            ] as [$nombre, $phone, $msgIn, $msgOut]) {
                $contact = Contact::create(['client_id' => $barberia->id, 'phone' => $phone, 'name' => $nombre, 'last_seen_at' => now()->subMinutes(rand(5, 120))]);
                $conv = Conversation::create(['client_id' => $barberia->id, 'contact_id' => $contact->id, 'status' => 'open', 'unread_count' => 1, 'last_message_at' => now()->subMinutes(rand(2, 60)), 'last_message_body' => $msgOut]);
                Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $msgIn,  'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
                Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $msgOut, 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            }
        }

        // ── Conversaciones demo — Salón ───────────────────────────────
        if (Contact::where('client_id', $salon->id)->doesntExist()) {
            foreach ([
                ['Laura Martínez',  '+573012345678', '¿Tienen disponibilidad para manicure hoy?', 'Sí tenemos a las 4pm y 5:30pm 💅'],
                ['Sofía Rodríguez', '+573018765432', 'Quiero hacerme el tinte, ¿cuánto toma?',    'El tinte toma aprox 2 horas'],
            ] as [$nombre, $phone, $msgIn, $msgOut]) {
                $contact = Contact::create(['client_id' => $salon->id, 'phone' => $phone, 'name' => $nombre, 'last_seen_at' => now()->subMinutes(rand(5, 60))]);
                $conv = Conversation::create(['client_id' => $salon->id, 'contact_id' => $contact->id, 'status' => 'open', 'unread_count' => 1, 'last_message_at' => now()->subMinutes(rand(2, 30)), 'last_message_body' => $msgOut]);
                Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $msgIn,  'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
                Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $msgOut, 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            }
        }

        // ── Citas pasadas ─────────────────────────────────────────────
        $makeAppt = function (Client $client, $daysAgo) {
            $services = $client->services;
            $contacts = Contact::where('client_id', $client->id)->get();
            if ($services->isEmpty() || $contacts->isEmpty()) return;
            $service = $services->random();
            $contact = $contacts->random();
            $at = now()->subDays($daysAgo)->setHour(rand(9, 17))->setMinute([0, 30][rand(0, 1)])->setSecond(0);
            Appointment::create([
                'client_id'    => $client->id,
                'contact_id'   => $contact->id,
                'service_id'   => $service->id,
                'title'        => $service->name . ' — ' . $contact->name,
                'scheduled_at' => $at,
                'ends_at'      => $at->copy()->addMinutes($service->duration_minutes),
                'status'       => 'confirmed',
            ]);
        };

        if (Appointment::where('client_id', $salon->id)->doesntExist()) {
            foreach ([1, 3, 5, 8, 12, 15, 20, 25] as $days) {
                $makeAppt($salon, $days);
            }
        }
        if (Appointment::where('client_id', $barberia->id)->doesntExist()) {
            foreach ([2, 4, 7, 10, 18, 22] as $days) {
                $makeAppt($barberia, $days);
            }
        }
    }
}
