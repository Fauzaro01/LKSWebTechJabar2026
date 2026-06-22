<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed demo users for manual testing via Postman.
     * Default password for every seeded user is: password
     */
    public function run(): void
    {
        $users = [
            ['name' => 'John Doe', 'email' => 'john.doe@gmail.com'],
            ['name' => 'Richard Roe', 'email' => 'richard.roe@gmail.com'],
            ['name' => 'Jane Poe', 'email' => 'jane.poe@gmail.com'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
