<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;

$email = $argv[1] ?? 'ali@gmail.com';
$password = $argv[2] ?? 'ali12345';

$user = App\Models\User::where('email', $email)->first();
if (! $user) {
    echo "USER_NOT_FOUND\n";
    exit(1);
}

$user->update(['password' => Hash::make($password)]);

echo "PASSWORD_SET: {$user->email}\n";
