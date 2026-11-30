<?php

namespace Database\Seeders;

use App\Models\MasterRole;
use App\Models\MasterUser;
use Illuminate\Database\Seeder;

class MasterUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = MasterRole::query()
            ->where('role_slug', MasterRole::ROLE_SUPER_ADMIN)
            ->firstOrFail();

        $salesRole = MasterRole::query()
            ->where('role_slug', MasterRole::ROLE_SALES)
            ->firstOrFail();

        $now = now();

        $users = [
            [
                'r_userID' => 'WLG-ADM-001',
                'email' => 'admin@wuling.local',
                'firstName' => 'Super',
                'lastName' => 'Admin',
                'site' => 'Head Office',
                'departement' => 'IT & Operations',
                'position' => 'System Administrator',
                'roleID' => $superAdminRole->roleID,
                'status' => MasterUser::STATUS_ACTIVE,
                'requestDate' => $now,
                'approveDate' => $now,
                'modifyDate' => $now,
                'modifyBy' => 'seeder',
                'password' => 'password',
                'flagInitialChangePassword' => 'NO',
                'dateLastChangePassword' => $now,
            ],
            [
                'r_userID' => 'WLG-SLS-001',
                'email' => 'sales@wuling.local',
                'firstName' => 'Budi',
                'lastName' => 'Santoso',
                'site' => 'Dealer Jakarta Pusat',
                'departement' => 'Sales',
                'position' => 'Senior Sales Executive',
                'roleID' => $salesRole->roleID,
                'status' => MasterUser::STATUS_ACTIVE,
                'requestDate' => $now,
                'approveDate' => $now,
                'modifyDate' => $now,
                'modifyBy' => 'seeder',
                'password' => 'password',
                'flagInitialChangePassword' => 'NO',
                'dateLastChangePassword' => $now,
            ],
            [
                'r_userID' => 'WLG-SLS-002',
                'email' => 'pending@wuling.local',
                'firstName' => 'Siti',
                'lastName' => 'Rahma',
                'site' => 'Dealer Jakarta Selatan',
                'departement' => 'Sales',
                'position' => 'Sales Counter',
                'roleID' => $salesRole->roleID,
                'status' => MasterUser::STATUS_PENDING,
                'requestDate' => $now,
                'approveDate' => null,
                'modifyDate' => $now,
                'modifyBy' => 'seeder',
                'password' => 'password',
                'flagInitialChangePassword' => 'NO',
                'dateLastChangePassword' => $now,
            ],
            [
                'r_userID' => 'WLG-SLS-003',
                'email' => 'newuser@wuling.local',
                'firstName' => 'Andi',
                'lastName' => 'Wijaya',
                'site' => 'Dealer Bandung',
                'departement' => 'Sales',
                'position' => 'Sales Executive',
                'roleID' => $salesRole->roleID,
                'status' => MasterUser::STATUS_ACTIVE,
                'requestDate' => $now,
                'approveDate' => $now,
                'modifyDate' => $now,
                'modifyBy' => 'seeder',
                'password' => 'password',
                'flagInitialChangePassword' => 'YES',
                'dateLastChangePassword' => $now->copy()->subDays(30),
            ],
        ];

        foreach ($users as $userData) {
            MasterUser::query()->updateOrCreate(
                ['email' => $userData['email']],
                $userData,
            );
        }
    }
}
