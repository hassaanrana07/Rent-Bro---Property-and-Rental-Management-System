<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

echo "=== Admin Authentication Test ===\n\n";

$admin = Admin::where('email', 'admin@rentbro.com')->first();

if ($admin) {
    echo "✓ Admin found in database\n";
    echo "  Name: {$admin->name}\n";
    echo "  Email: {$admin->email}\n";
    echo "  Password hash exists: " . (!empty($admin->password) ? 'YES' : 'NO') . "\n";

    // Test password verification
    $passwordCheck = Hash::check('password', $admin->password);
    echo "  Password 'password' verifies: " . ($passwordCheck ? 'YES ✓' : 'NO ✗') . "\n";

    // Test guard configuration
    echo "\n=== Guard Configuration ===\n";
    $guardConfig = config('auth.guards.admin');
    echo "  Guard driver: {$guardConfig['driver']}\n";
    echo "  Guard provider: {$guardConfig['provider']}\n";

    $providerConfig = config('auth.providers.admins');
    echo "  Provider driver: {$providerConfig['driver']}\n";
    echo "  Provider model: {$providerConfig['model']}\n";

    echo "\n=== Test Complete ===\n";
} else {
    echo "✗ Admin NOT found in database\n";
}
