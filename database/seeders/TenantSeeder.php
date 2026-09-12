<?php

namespace Database\Seeders;

use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenantUser = User::where('email', 'tenant@rentbro.com')->first();
        $unit = Unit::first();

        if ($tenantUser && $unit) {
            // Create Tenant Profile
            $tenant = Tenant::firstOrCreate(
                ['user_id' => $tenantUser->id],
                [
                    'emergency_contact' => '+92 321 0000000',
                    'status' => 'active',
                    'documents' => ['id_card' => 'path/to/id.jpg'],
                ]
            );

            // Create Lease
            Lease::firstOrCreate(
                ['tenant_id' => $tenant->id, 'unit_id' => $unit->id],
                [
                    'start_date' => Carbon::now()->subMonths(1),
                    'end_date' => Carbon::now()->addMonths(11),
                    'monthly_rent' => $unit->rent_amount,
                    'deposit_amount' => $unit->rent_amount * 2,
                    'status' => 'active',
                    'agreement_path' => 'leases/sample_agreement.pdf',
                ]
            );
        }
    }
}
