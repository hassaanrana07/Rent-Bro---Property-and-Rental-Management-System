<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Property;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Expense::count() > 0) {
            return;
        }

        $manager = User::where('status', 'active')->first();
        $managerId = $manager?->id;
        $properties = Property::take(5)->get();

        $baselineExpenses = [
            [
                'title' => 'Commercial HVAC Periodic Maintenance & Duct Servicing',
                'category' => 'Maintenance',
                'amount' => 145000.00,
                'expense_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'notes' => 'Complete servicing of central chiller units and air handlers.',
            ],
            [
                'title' => 'Municipal Property Tax Assessment & Clearance',
                'category' => 'Taxes & Legal',
                'amount' => 380000.00,
                'expense_date' => Carbon::now()->subDays(12)->format('Y-m-d'),
                'notes' => 'Annual local government property tax clearance challan paid.',
            ],
            [
                'title' => 'Elevator Safety Certification & Hydraulic Maintenance',
                'category' => 'Maintenance',
                'amount' => 95000.00,
                'expense_date' => Carbon::now()->subDays(25)->format('Y-m-d'),
                'notes' => 'Routine biannual elevator safety audit and mechanical lubricant refill.',
            ],
            [
                'title' => 'Commercial Estate Security & Facility Operations',
                'category' => 'Operations',
                'amount' => 220000.00,
                'expense_date' => Carbon::now()->subMonths(1)->startOfMonth()->addDays(5)->format('Y-m-d'),
                'notes' => 'Contracted 24/7 security patrol and janitorial operations overhead.',
            ],
            [
                'title' => 'High-Speed Commercial Fiber & Common Utilities Settlement',
                'category' => 'Utilities',
                'amount' => 75000.00,
                'expense_date' => Carbon::now()->subMonths(2)->startOfMonth()->addDays(10)->format('Y-m-d'),
                'notes' => 'Building common area electricity grid and backup diesel generator fuel.',
            ],
            [
                'title' => 'Architectural Digital Marketing Campaign & 3D Virtual Tour Staging',
                'category' => 'Marketing',
                'amount' => 180000.00,
                'expense_date' => Carbon::now()->subMonths(3)->startOfMonth()->addDays(15)->format('Y-m-d'),
                'notes' => 'High-end drone videography and digital marketing campaign for flagship units.',
            ],
            [
                'title' => 'Exterior Waterproofing & Facade Pressure Washing',
                'category' => 'Maintenance',
                'amount' => 160000.00,
                'expense_date' => Carbon::now()->subMonths(4)->startOfMonth()->addDays(8)->format('Y-m-d'),
                'notes' => 'Pre-monsoon facade weather-proofing and exterior glazing seal replacement.',
            ],
            [
                'title' => 'Emergency Plumbing Main Line Overhaul',
                'category' => 'Maintenance',
                'amount' => 85000.00,
                'expense_date' => Carbon::now()->subMonths(5)->startOfMonth()->addDays(20)->format('Y-m-d'),
                'notes' => 'Subsurface drainage pump replacement and pressure valve installation.',
            ],
        ];

        foreach ($baselineExpenses as $index => $item) {
            $prop = $properties->get($index % max(1, $properties->count()));
            Expense::create([
                'property_id' => $prop?->id,
                'category' => $item['category'],
                'title' => $item['title'],
                'amount' => $item['amount'],
                'expense_date' => $item['expense_date'],
                'recorded_by' => $managerId,
                'notes' => $item['notes'],
            ]);
        }
    }
}
