<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AnggotaSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed users
        $this->call(UserSeeder::class);

        // Seed buku
        $this->call(BukuSeeder::class);

        // Seed anggota names (inserts or updates existing rows by `nim`)
        $this->call(AnggotaSeeder::class);
    }
}
