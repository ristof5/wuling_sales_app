<?php

namespace Database\Seeders;

use App\Models\MasterRole;
use Illuminate\Database\Seeder;

class MasterRoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'role_slug' => MasterRole::ROLE_SUPER_ADMIN,
                'role_name' => 'Super Admin',
                'description' => 'Full access to master user management, approval, and vehicle catalog.',
            ],
            [
                'role_slug' => MasterRole::ROLE_SALES,
                'role_name' => 'Sales',
                'description' => 'Manage vehicle catalog, variants, specifications, colors, and images.',
            ],
        ];

        foreach ($roles as $role) {
            MasterRole::query()->updateOrCreate(
                ['role_slug' => $role['role_slug']],
                [
                    'role_name' => $role['role_name'],
                    'description' => $role['description'],
                ],
            );
        }
    }
}
