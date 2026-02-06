<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
foreach ($rows as $row) {
    $cols = (array)$row;
    echo array_values($cols)[0] . "\n";
}
