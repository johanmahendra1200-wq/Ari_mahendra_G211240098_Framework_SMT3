<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $rows = [];
        $base = 22; // start suffix for nim
        $names = [
            'Agus Fernando',
            'Budi Santoso',
            'Citra Dewi',
            'Doni Hermawan',
            'Eka Putri',
            'Farah Zahra',
            'Gunawan Wijaya',
            'Hana Kusuma',
            'Ika Ramadhani',
            'Joko Supriyanto'
        ];
        
        for ($i = 0; $i < 10; $i++) {
            $n = $base + $i;
            $nim = sprintf('G.211.24.%04d', $n);
            $rows[] = [
                'nim' => $nim,
                'nama' => $names[$i],
                'progdi' => 'TI',
            ];
        }

        // Use upsert so running the seeder updates existing records with the same `nim`
        // This avoids creating duplicates and ensures names are corrected.
        DB::table('mst_anggota')->upsert($rows, ['nim']);
    }
}
