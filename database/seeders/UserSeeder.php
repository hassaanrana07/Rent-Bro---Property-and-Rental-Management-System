<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        $tenantRole = Role::where('slug', 'tenant')->first();

        // Admin
        User::firstOrCreate(
            ['email' => 'admin@rentbro.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'phone' => '+923001234567',
                'status' => 'active',
            ]
        );

        // Manager
        User::firstOrCreate(
            ['email' => 'manager@rentbro.com'],
            [
                'name' => 'Ali Khan',
                'password' => Hash::make('password'),
                'role_id' => $managerRole->id,
                'phone' => '+923007654321',
                'status' => 'active',
            ]
        );

        // Tenant
        User::firstOrCreate(
            ['email' => 'tenant@rentbro.com'],
            [
                'name' => 'Sara Ahmed',
                'password' => Hash::make('password'),
                'role_id' => $tenantRole->id,
                'phone' => '+923119876543',
                'status' => 'active',
            ]
        );
    }
}
