<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentPayment;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Service;
use App\Models\Branch;
use App\Models\StaffMember;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        // Tenant demo
        $tenant = Tenant::create([
            'name'   => 'Demo Organización',
            'slug'   => 'demo',
            'active' => true,
        ]);

        // Superadmin (no tenant)
        User::factory()->create([
            'name'              => 'Super Admin',
            'email'             => 'superadmin@admin.com',
            'password'          => bcrypt('admin123'),
            'role'              => 'superadmin',
            'active'            => true,
            'tenant_id'         => null,
            'email_verified_at' => now(),
        ]);

        // Admin del tenant
        $admin = User::factory()->create([
            'name'              => 'Admin',
            'email'             => 'admin@admin.com',
            'password'          => bcrypt('admin123'),
            'role'              => 'admin',
            'active'            => true,
            'tenant_id'         => $tenant->id,
            'email_verified_at' => now(),
        ]);

        // Agente
        $agent = User::factory()->create([
            'name'              => 'Carlos Agente',
            'email'             => 'agente@admin.com',
            'password'          => bcrypt('admin123'),
            'role'              => 'agent',
            'active'            => true,
            'tenant_id'         => $tenant->id,
            'email_verified_at' => now(),
        ]);

        // Negocio 1: Barbería
        $barberia = Client::factory()->create([
            'name'            => 'Barbería Don Luis',
            'phone_number_id' => '123456789012345',
            'wa_access_token' => 'EAADemo1TokenBarberia',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        Branch::create(['client_id' => $barberia->id, 'name' => 'Sede Principal', 'active' => true, 'is_main' => true]);

        Service::factory()->createMany([
            ['client_id' => $barberia->id, 'name' => 'Corte de cabello',  'duration_minutes' => 30, 'price' => 25000,  'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Corte + barba',     'duration_minutes' => 45, 'price' => 40000,  'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Afeitado clásico',  'duration_minutes' => 30, 'price' => 20000,  'active' => true],
            ['client_id' => $barberia->id, 'name' => 'Coloración',        'duration_minutes' => 90, 'price' => 80000,  'active' => true],
        ]);

        // Negocio 2: Salón
        $salon = Client::factory()->create([
            'name'            => 'Salón Belleza Total',
            'phone_number_id' => '987654321098765',
            'wa_access_token' => 'EAADemo2TokenSalon',
            'portal_token'    => \Illuminate\Support\Str::uuid(),
            'active'          => true,
            'tenant_id'       => $tenant->id,
        ]);

        Branch::create(['client_id' => $salon->id, 'name' => 'Sede Principal', 'active' => true, 'is_main' => true]);

        Service::factory()->createMany([
            ['client_id' => $salon->id, 'name' => 'Manicure',        'duration_minutes' => 45,  'price' => 35000,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Pedicure',        'duration_minutes' => 60,  'price' => 40000,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Tinte',           'duration_minutes' => 120, 'price' => 120000, 'active' => true],
            ['client_id' => $salon->id, 'name' => 'Corte femenino',  'duration_minutes' => 45,  'price' => 45000,  'active' => true],
            ['client_id' => $salon->id, 'name' => 'Peinado',         'duration_minutes' => 60,  'price' => 50000,  'active' => true],
        ]);

        // Profesionales — Barbería
        StaffMember::create(['client_id' => $barberia->id, 'name' => 'Luis Herrera',   'color' => '#6366f1', 'active' => true]);
        StaffMember::create(['client_id' => $barberia->id, 'name' => 'Carlos Mendoza', 'color' => '#0d9488', 'active' => true]);

        // Profesionales — Salón
        StaffMember::create(['client_id' => $salon->id, 'name' => 'María González', 'color' => '#e11d48', 'active' => true]);
        StaffMember::create(['client_id' => $salon->id, 'name' => 'Valentina Ríos', 'color' => '#8b5cf6', 'active' => true]);
        StaffMember::create(['client_id' => $salon->id, 'name' => 'Andrea Suárez',  'color' => '#f97316', 'active' => true]);

        // Asignar agente a ambos negocios
        $agent->clients()->attach([$barberia->id, $salon->id]);

        // Conversaciones barbería
        $contactosBarberia = [
            ['name' => 'Juan Pérez',    'phone' => '+573001234567'],
            ['name' => 'Andrés García', 'phone' => '+573009876543'],
            ['name' => 'Miguel Torres', 'phone' => '+573005554433'],
        ];

        $mensajesBarberia = [
            ['Hola! quiero agendar una cita',             'outbound', 'Claro! ¿Para qué servicio?'],
            ['Necesito un corte urgente para mañana',     'outbound', 'Tenemos disponibilidad a las 3pm, ¿te queda bien?'],
            ['¿Cuál es el precio del corte + barba?',     'outbound', 'El combo corte + barba está en $25.000'],
        ];

        foreach ($contactosBarberia as $i => $datos) {
            $contact = Contact::create([
                'client_id'    => $barberia->id,
                'phone'        => $datos['phone'],
                'name'         => $datos['name'],
                'last_seen_at' => now()->subMinutes(rand(5, 120)),
            ]);

            $lastMsg = $mensajesBarberia[$i];
            $conv = Conversation::create([
                'client_id'         => $barberia->id,
                'contact_id'        => $contact->id,
                'status'            => $i === 2 ? 'resolved' : 'open',
                'unread_count'      => $i === 0 ? 2 : 0,
                'last_message_at'   => now()->subMinutes(rand(2, 60)),
                'last_message_body' => $lastMsg[2],
            ]);

            Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $lastMsg[0], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => $lastMsg[1], 'body' => '¿Para qué servicio?', 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $lastMsg[2], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
        }

        // Conversaciones salón
        $contactosSalon = [
            ['name' => 'Laura Martínez',  'phone' => '+573012345678'],
            ['name' => 'Sofía Rodríguez', 'phone' => '+573018765432'],
        ];

        $mensajesSalon = [
            ['Buenas! ¿tienen disponibilidad para manicure hoy?', 'outbound', 'Sí tenemos a las 4pm y 5:30pm 💅'],
            ['Quiero hacerme el tinte, ¿cuánto tiempo toma?',    'outbound', 'El tinte toma aprox 2 horas, incluye lavado y secado'],
        ];

        foreach ($contactosSalon as $i => $datos) {
            $contact = Contact::create([
                'client_id'    => $salon->id,
                'phone'        => $datos['phone'],
                'name'         => $datos['name'],
                'last_seen_at' => now()->subMinutes(rand(5, 60)),
            ]);

            $lastMsg = $mensajesSalon[$i];
            $conv = Conversation::create([
                'client_id'         => $salon->id,
                'contact_id'        => $contact->id,
                'status'            => 'open',
                'unread_count'      => $i === 0 ? 1 : 0,
                'last_message_at'   => now()->subMinutes(rand(2, 30)),
                'last_message_body' => $lastMsg[2],
            ]);

            Message::create(['conversation_id' => $conv->id, 'direction' => 'inbound',  'body' => $lastMsg[0], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
            Message::create(['conversation_id' => $conv->id, 'direction' => 'outbound', 'body' => $lastMsg[2], 'wa_message_id' => 'demo_' . uniqid(), 'type' => 'text']);
        }

        // ── Citas pasadas con pagos ──────────────────────────────────
        $salonServices  = $salon->services;
        $barberServices = $barberia->services;

        $salonContacts   = Contact::where('client_id', $salon->id)->get();
        $barberContacts  = Contact::where('client_id', $barberia->id)->get();

        // Helper para crear cita + pago
        $makeAppt = function (Client $client, $contacts, $services, int $daysAgo, string $payType = null) {
            $service = $services->random();
            $contact = $contacts->random();
            $at = now()->subDays($daysAgo)->setHour(rand(9, 17))->setMinute([0,30][rand(0,1)])->setSecond(0);
            $appt = Appointment::create([
                'client_id'    => $client->id,
                'contact_id'   => $contact->id,
                'service_id'   => $service->id,
                'title'        => $service->name . ' — ' . $contact->name,
                'scheduled_at' => $at,
                'ends_at'      => $at->copy()->addMinutes($service->duration_minutes),
                'status'       => 'confirmed',
            ]);
            if ($payType) {
                AppointmentPayment::create([
                    'appointment_id' => $appt->id,
                    'type'           => $payType,
                    'amount'         => $payType === 'final' ? $service->price : round($service->price * 0.4),
                    'notes'          => $payType === 'final' ? 'Pago completo' : 'Abono inicial',
                    'paid_at'        => $at,
                ]);
            }
            return $appt;
        };

        // Salón — últimos 3 meses (mix de pagadas, abono y sin pago)
        foreach ([1,3,5,8,12,15,20,25,35,42,55,62,75,80] as $days) {
            $pay = $days % 3 === 0 ? 'final' : ($days % 3 === 1 ? 'abono' : null);
            $makeAppt($salon, $salonContacts, $salonServices, $days, $pay);
        }

        // Barbería — últimos 2 meses
        foreach ([2,4,7,10,18,22,30,45,50,60] as $days) {
            $pay = $days % 2 === 0 ? 'final' : 'abono';
            $makeAppt($barberia, $barberContacts, $barberServices, $days, $pay);
        }
    }
}
