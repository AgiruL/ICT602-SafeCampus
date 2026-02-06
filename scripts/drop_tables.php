<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
$tables = ['failed_jobs','locations','migrations','password_reset_tokens','personal_access_tokens','users','reports'];
foreach ($tables as $t) {
    if (Schema::hasTable($t)) {
        Schema::dropIfExists($t);
        echo "Dropped: $t\n";
    } else {
        echo "Not found: $t\n";
    }
}
