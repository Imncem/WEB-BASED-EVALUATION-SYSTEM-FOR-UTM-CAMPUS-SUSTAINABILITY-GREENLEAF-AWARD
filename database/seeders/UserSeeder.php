<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'UTMCS Admin',
                'email' => 'admin@utmcs.local',
                'role' => UserRole::Admin->value,
                'evaluator_id' => null,
                'is_available' => false,
                'max_assignments' => 0,
                'current_assignments' => 0,
            ],
            [
                'name' => 'UTMCS Evaluator',
                'email' => 'evaluator@utmcs.local',
                'role' => UserRole::Evaluator->value,
                'evaluator_id' => 'EVL-0001',
                'is_available' => true,
                'max_assignments' => 5,
                'current_assignments' => 0,
            ],
            [
                'name' => 'Fakulti PTJ',
                'email' => 'ptj@utmcs.local',
                'role' => UserRole::Ptj->value,
                'evaluator_id' => null,
                'is_available' => false,
                'max_assignments' => 0,
                'current_assignments' => 0,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'evaluator_id' => $user['evaluator_id'],
                    'is_available' => $user['is_available'],
                    'max_assignments' => $user['max_assignments'],
                    'current_assignments' => $user['current_assignments'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
