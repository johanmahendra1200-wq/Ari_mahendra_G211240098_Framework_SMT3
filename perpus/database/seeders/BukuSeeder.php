<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mst_buku')->insert([
            [
                'Judul' => 'Donal Bebek',
                'Pengarang' => 'Disney',
                'Kategori' => 'komik',
            ],
            [
                'Judul' => 'UML',
                'Pengarang' => 'Rosa',
                'Kategori' => 'teori',
            ],
            [
                'Judul' => 'Pemrograman Web',
                'Pengarang' => 'April',
                'Kategori' => 'pemrograman',
            ],
        ]);
    }
}
