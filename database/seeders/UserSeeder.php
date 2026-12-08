<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the initial admin and two test players. Every account uses the password "password".
     */
    public function run(): void
    {
        $accounts = [
            ['email' => 'admin@venue.test', 'name' => 'Venue Admin', 'phone' => '+60120000001', 'role' => UserRole::Admin],
            ['email' => 'alice@player.test', 'name' => 'Alice Tan', 'phone' => '+60120000002', 'role' => UserRole::Player],
            ['email' => 'bob@player.test', 'name' => 'Bob Lim', 'phone' => '+60120000003', 'role' => UserRole::Player],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(['email' => $account['email']], [
                'name' => $account['name'],
                'phone' => $account['phone'],
                'password' => 'password',
                'role' => $account['role'],
                'is_active' => true,
            ]);
        }
    }
}
