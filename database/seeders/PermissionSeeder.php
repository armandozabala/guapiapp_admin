<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // agenda
            ['key' => 'view_agenda',               'description' => 'Ver agenda',                         'group' => 'agenda'],
            ['key' => 'create_appointment',         'description' => 'Crear citas',                        'group' => 'agenda'],
            ['key' => 'edit_appointment',           'description' => 'Editar citas',                       'group' => 'agenda'],
            ['key' => 'cancel_appointment',         'description' => 'Cancelar citas',                     'group' => 'agenda'],
            ['key' => 'confirm_appointment',        'description' => 'Confirmar citas',                    'group' => 'agenda'],
            ['key' => 'change_appointment_status',  'description' => 'Cambiar estado de citas',            'group' => 'agenda'],
            ['key' => 'notify_client',              'description' => 'Enviar aviso al cliente',            'group' => 'agenda'],
            ['key' => 'block_schedule',             'description' => 'Bloquear horarios de empleados',     'group' => 'agenda'],
            // whatsapp
            ['key' => 'view_whatsapp',              'description' => 'Acceder a la bandeja de WhatsApp',   'group' => 'whatsapp'],
            // config
            ['key' => 'manage_employees',           'description' => 'Crear y editar empleados',           'group' => 'config'],
            ['key' => 'manage_services',            'description' => 'Crear y editar servicios',           'group' => 'config'],
            ['key' => 'assign_services',            'description' => 'Asignar servicios a empleados',      'group' => 'config'],
            // management
            ['key' => 'manage_users',               'description' => 'Gestionar usuarios del tenant',      'group' => 'management'],
            ['key' => 'manage_businesses',          'description' => 'Gestionar negocios y sucursales',    'group' => 'management'],
            ['key' => 'view_reports',               'description' => 'Ver reportes',                       'group' => 'management'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['key' => $perm['key']],
                array_merge($perm, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
