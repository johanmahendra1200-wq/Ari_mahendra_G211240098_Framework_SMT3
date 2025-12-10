<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateAnggotaNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $map = [
            'G.211.24.0022' => 'Agus Fernando',
            'G.211.24.0023' => 'Budi Santoso',
            'G.211.24.0024' => 'Citra Permata',
            'G.211.24.0025' => 'Dedi Kurniawan',
            'G.211.24.0026' => 'Eka Pratama',
            'G.211.24.0027' => 'Fitri Amalia',
            'G.211.24.0028' => 'Gita Rahma',
            'G.211.24.0029' => 'Hendra Wijaya',
            'G.211.24.0030' => 'Indra Prasetya',
            'G.211.24.0031' => 'Joko Susanto',
        ];

        foreach ($map as $nim => $name) {
            DB::table('mst_anggota')
                ->where('nim', $nim)
                ->update(['nama' => $name]);
        }
    }
}
