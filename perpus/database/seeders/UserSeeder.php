<?php

namespace Database\Seeders;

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
        // User ari
        User::create([
            'username' => 'ari',
            'password' => Hash::make('ari123'),
        ]);

        // User admin 1
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // User admin 2
        User::create([
            'username' => 'adminuser',
            'password' => Hash::make('password456'),
        ]);

        // Guest user
        User::create([
            'username' => 'guest',
            'password' => Hash::make('guest'),
        ]);
    }
}
