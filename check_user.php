<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'nobodytn99@gmail.com';
$user = App\Models\Pengguna::where('email', $email)->first();

if ($user) {
    echo "User Found: " . $user->email . "\n";
    echo "Verified At: " . ($user->email_verified_at ? $user->email_verified_at : "NULL") . "\n";
} else {
    echo "User NOT Found!\n";
}
