<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule', 'view_whatsapp',
            'manage_employees', 'manage_services', 'assign_services',
            'manage_users', 'manage_businesses', 'view_reports',
        ];

        $recepcionistaPermissions = [
            'view_agenda', 'create_appointment', 'edit_appointment',
            'cancel_appointment', 'confirm_appointment', 'change_appointment_status',
            'notify_client', 'block_schedule',
            'manage_employees', 'manage_services', 'assign_services',
        ];

        $roles = [
            [
                'tenant_id'           => null,
                'name'                => 'Admin',
                'slug'                => 'admin',
                'is_system'           => true,
                'default_permissions' => json_encode($allPermissions),
            ],
            [
                'tenant_id'           => null,
                'name'                => 'Recepcionista',
                'slug'                => 'recepcionista',
                'is_system'           => true,
                'default_permissions' => json_encode($recepcionistaPermissions),
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['tenant_id' => $role['tenant_id'], 'slug' => $role['slug']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // Migrate existing users: assign role_id based on current role column value
        $adminRoleId = DB::table('roles')->where('slug', 'admin')->whereNull('tenant_id')->value('id');
        $recepRoleId = DB::table('roles')->where('slug', 'recepcionista')->whereNull('tenant_id')->value('id');

        if ($adminRoleId) {
            DB::table('users')->where('role', 'admin')->update(['role_id' => $adminRoleId]);
        }
        if ($recepRoleId) {
            DB::table('users')->whereIn('role', ['agent', 'recepcionista'])->update([
                'role_id' => $recepRoleId,
                'role'    => 'recepcionista',
            ]);
        }
    }
}
