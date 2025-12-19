<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'nobodytn99@gmail.com';
$user = App\Models\Pengguna::where('email', $email)->first();

if ($user) {
    echo "--- USER DATA ---\n";
    echo "ID: " . $user->id . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Verified At: [" . ($user->email_verified_at ? $user->email_verified_at : "NULL") . "]\n";
    
    echo "\n--- ATTEMPTING MANUAL UPDATE ---\n";
    $user->email_verified_at = now();
    $result = $user->save();
    echo "Save Result: " . ($result ? "SUCCESS" : "FAILED") . "\n";
    
    $freshUser = $user->fresh();
    echo "Fresh Verified At: [" . ($freshUser->email_verified_at ? $freshUser->email_verified_at : "NULL") . "]\n";
}
