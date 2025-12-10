<?php
// Simple script to list anggota rows with nim starting with G.211.24.
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$rows = DB::table('mst_anggota')->where('nim', 'like', 'G.211.24.%')->orderBy('nim')->get();
foreach ($rows as $r) {
    echo $r->ID_Anggota . " | " . $r->nim . " | " . $r->nama . "\n";
}
