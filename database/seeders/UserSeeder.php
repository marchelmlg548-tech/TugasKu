<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@mail.com',
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ],
            [
                'email' => 'user@mail.com',
                'name' => 'Marchel Yohannes',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'password' => $user['password'],
                ]
            );
        }
    }
}
