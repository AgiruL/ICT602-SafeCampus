<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = $argv[1] ?? 'ali@example.com';
$user = App\Models\User::where('email', $email)->first();
if (! $user) {
    echo "USER_NOT_FOUND\n";
    exit(1);
}

$user->delete();

echo "DELETED: {$user->email}\n";
