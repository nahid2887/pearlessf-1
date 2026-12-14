<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Seed all available route-group permissions.
     *
     * The 'default_roles' array defines which roles have this permission
     * by default WITHOUT needing an explicit grant. The CheckPermission
     * middleware reads this via the Permission model's default_roles column.
     *
     * Uses updateOrCreate so it is safe to re-run.
     */
    public function run(): void
    {
        $permissions = [
            // ── Admin-only by default ──────────────────────────────────
            [
                'name'          => 'orders',
                'label'         => 'Orders Management',
                'route_group'   => 'orders',
                'default_roles' => 'admin',
                'description'   => 'Full access to create, view, update and manage orders.',
            ],
            [
                'name'          => 'companies',
                'label'         => 'Companies Management',
                'route_group'   => 'companies',
                'default_roles' => 'admin',
                'description'   => 'Full access to company records, import/export.',
            ],
            [
                'name'          => 'users',
                'label'         => 'User Management',
                'route_group'   => 'users',
                'default_roles' => 'admin',
                'description'   => 'Manage system users (create, edit, deactivate).',
            ],
            [
                'name'          => 'machine',
                'label'         => 'Machine Management',
                'route_group'   => 'machines',
                'default_roles' => 'admin',
                'description'   => 'Manage machine records and calibration equipment.',
            ],

            // ── Admin + Agent by default ───────────────────────────────
            [
                'name'          => 'tasks',
                'label'         => 'Task Management',
                'route_group'   => 'tasks',
                'default_roles' => 'admin,agent',
                'description'   => 'Create, assign and manage calibration tasks.',
            ],
            [
                'name'          => 'certificates',
                'label'         => 'Certificates',
                'route_group'   => 'certificates',
                'default_roles' => 'admin,agent',
                'description'   => 'Manage calibration certificates.',
            ],
            [
                'name'          => 'mailbox',
                'label'         => 'Certificate Mailbox',
                'route_group'   => 'mailbox',
                'default_roles' => 'admin,agent',
                'description'   => 'Access the certificate email/mailbox system.',
            ],
            [
                'name'          => 'standards',
                'label'         => 'Standards',
                'route_group'   => 'standards',
                'default_roles' => 'admin,agent',
                'description'   => 'Manage balance, oven, pressure and speed standards.',
            ],
            [
                'name'          => 'reference-standards',
                'label'         => 'Reference Standards',
                'route_group'   => 'reference-standards',
                'default_roles' => 'admin,agent',
                'description'   => 'Manage reference standard records.',
            ],
        ];

        foreach ($permissions as $data) {
            Permission::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        $this->command->info('✅ Permissions seeded successfully (' . count($permissions) . ' permissions).');
    }
}
