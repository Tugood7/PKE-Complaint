<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'test_debug_' . time() . '@gmail.com';

echo "1. Creating new user: $email\n";
$user = App\Models\Pengguna::create([
    'name' => 'Debug User',
    'email' => $email,
    'password' => Hash::make('password'),
    'role' => 'resident'
]);

echo "2. User Created. Initial Verified At: [" . ($user->email_verified_at ?: 'NULL') . "]\n";

echo "3. Simulating OTP Verification Update...\n";
$user->update([
    'email_verified_at' => now(),
]);

echo "4. After Update. Instance Verified At: [" . ($user->email_verified_at ?: 'NULL') . "]\n";

$fresh = App\Models\Pengguna::find($user->id);
echo "5. Database State (Fresh). Verified At: [" . ($fresh->email_verified_at ?: 'NULL') . "]\n";

if ($fresh->email_verified_at) {
    echo "\nRESULT: PERSISTENCE WORKING!\n";
} else {
    echo "\nRESULT: PERSISTENCE FAILED!\n";
}
