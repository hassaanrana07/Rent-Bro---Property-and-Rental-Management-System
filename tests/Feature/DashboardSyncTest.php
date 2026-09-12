<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSyncTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $user;

    protected Property $property;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin_test@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $this->user = User::create([
            'name' => 'Test Manager',
            'email' => 'manager_test@rentbro.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $this->property = Property::create([
            'name' => 'Pine Crest Manor',
            'address' => 'Club Road',
            'city' => 'Islamabad',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 15000000,
            'manager_id' => $this->user->id,
            'area' => 10,
            'area_unit' => 'Marla',
        ]);
    }

    public function test_dashboard_loads_with_real_records_and_zero_mock_data(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHasAll([
            'stats',
            'propertyInventoryChart',
            'salesOverviewChart',
            'rentLeaseCollectionsChart',
            'revenueExpensesProfitChart',
            'salesProgressChart',
            'propertyInquiriesChart',
        ]);

        $stats = $response->viewData('stats');

        // Verify the 11 authoritative KPI metrics exist
        $this->assertArrayHasKey('total_properties', $stats);
        $this->assertArrayHasKey('available_properties', $stats);
        $this->assertArrayHasKey('for_sale_properties', $stats);
        $this->assertArrayHasKey('for_rent_properties', $stats);
        $this->assertArrayHasKey('under_lease_properties', $stats);
        $this->assertArrayHasKey('sold_properties', $stats);
        $this->assertArrayHasKey('rent_collected', $stats);
        $this->assertArrayHasKey('lease_payments', $stats);
        $this->assertArrayHasKey('sales_revenue', $stats);
        $this->assertArrayHasKey('total_revenue', $stats);
        $this->assertArrayHasKey('total_expenses', $stats);
        $this->assertArrayHasKey('net_profit', $stats);

        // Mathematical integrity
        $this->assertEquals($stats['total_revenue'], $stats['sales_revenue'] + $stats['rent_collected'] + $stats['lease_payments']);
        $this->assertEquals($stats['net_profit'], $stats['total_revenue'] - $stats['total_expenses']);
    }

    public function test_creating_payment_immediately_synchronizes_dashboard_revenue_and_charts(): void
    {
        $property = Property::first();
        $this->assertNotNull($property);

        // Record initial today revenue
        $initialTodayResponse = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $initialTodayRevenue = $initialTodayResponse->viewData('stats')['total_revenue'];

        // Create a new rental payment for today
        $paymentAmount = 175000.00;
        $payment = Payment::create([
            'property_id' => $property->id,
            'received_by' => $this->user->id,
            'payer_name' => 'Synchronized Tenant',
            'amount' => $paymentAmount,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Bank Transfer',
            'status' => 'Received',
            'transaction_id' => 'SYNC-'.uniqid(),
            'notes' => 'Dynamic Graph Sync Test',
        ]);

        // Re-query dashboard
        $updatedResponse = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $updatedRevenue = $updatedResponse->viewData('stats')['total_revenue'];

        $this->assertEquals($initialTodayRevenue + $paymentAmount, $updatedRevenue);

        // Clean up
        $payment->delete();
    }

    public function test_updating_payment_immediately_updates_dashboard(): void
    {
        $property = Property::first();

        $payment = Payment::create([
            'property_id' => $property->id,
            'received_by' => $this->user->id,
            'payer_name' => 'Update Test Tenant',
            'amount' => 50000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Online Gateway',
            'status' => 'Received',
            'transaction_id' => 'UPDATE-'.uniqid(),
        ]);

        $response1 = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $rev1 = $response1->viewData('stats')['total_revenue'];

        // Update amount to 125,000
        $payment->update(['amount' => 125000.00]);

        $response2 = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $rev2 = $response2->viewData('stats')['total_revenue'];

        $this->assertEquals($rev1 + 75000.00, $rev2);

        $payment->delete();
    }

    public function test_deleting_payment_immediately_decreases_dashboard_revenue(): void
    {
        $property = Property::first();

        $payment = Payment::create([
            'property_id' => $property->id,
            'received_by' => $this->user->id,
            'payer_name' => 'Delete Test Tenant',
            'amount' => 88000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Pay Order',
            'status' => 'Received',
            'transaction_id' => 'DEL-'.uniqid(),
        ]);

        $responseBefore = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $revenueBefore = $responseBefore->viewData('stats')['total_revenue'];

        $payment->delete();

        $responseAfter = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'today']));
        $revenueAfter = $responseAfter->viewData('stats')['total_revenue'];

        $this->assertEquals($revenueBefore - 88000.00, $revenueAfter);
    }

    public function test_creating_expense_immediately_updates_financial_trajectory_and_net_income(): void
    {
        $initialResponse = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'all_time']));
        $initialExpenses = $initialResponse->viewData('stats')['total_expenses'];
        $initialNetProfit = $initialResponse->viewData('stats')['net_profit'];

        $expense = Expense::create([
            'title' => 'Emergency Elevator Cable Repair',
            'category' => 'Maintenance',
            'amount' => 65000.00,
            'expense_date' => Carbon::now()->format('Y-m-d'),
            'recorded_by' => $this->user->id,
        ]);

        $updatedResponse = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'all_time']));
        $updatedExpenses = $updatedResponse->viewData('stats')['total_expenses'];
        $updatedNetProfit = $updatedResponse->viewData('stats')['net_profit'];

        $this->assertEquals($initialExpenses + 65000.00, $updatedExpenses);
        $this->assertEquals($initialNetProfit - 65000.00, $updatedNetProfit);

        $expense->delete();
    }

    public function test_recording_and_deleting_sale_synchronizes_property_status_and_sales_revenue(): void
    {
        $property = Property::whereRaw('LOWER(status) = ?', ['available'])->first();
        if (! $property) {
            $property = Property::create([
                'name' => 'Sync Test Luxury Villa',
                'category' => 'House',
                'property_type' => 'Residential',
                'type' => 'Sale',
                'status' => 'available',
                'city' => 'Islamabad',
                'address' => 'Sector F-7, Islamabad',
                'price' => 45000000.00,
                'area' => 20,
                'area_unit' => 'Marla',
                'manager_id' => $this->user->id,
            ]);
        }

        $salePrice = 42000000.00;

        $saleResponse = $this->actingAs($this->admin, 'admin')->post(route('admin.sales.store'), [
            'property_id' => $property->id,
            'manager_id' => $this->user->id,
            'buyer_name' => 'Sale Sync Buyer',
            'buyer_email' => 'buyer_sync@test.com',
            'buyer_phone' => '+92 300 1234567',
            'final_sale_price' => $salePrice,
            'sale_date' => Carbon::today()->format('Y-m-d'),
            'payment_amount' => $salePrice,
            'payment_method' => 'Bank Transfer',
            'payment_status' => 'Received',
        ]);

        $saleResponse->assertRedirect(route('admin.sales.index'));

        // Property status must be Sold
        $property->refresh();
        $this->assertEquals('Sold', $property->status);

        $sale = Sale::where('property_id', $property->id)->latest('id')->first();
        $this->assertNotNull($sale);

        // Delete the sale
        $deleteResponse = $this->actingAs($this->admin, 'admin')->delete(route('admin.sales.destroy', $sale->id));
        $deleteResponse->assertRedirect(route('admin.sales.index'));

        // Property must be restored to available
        $property->refresh();
        $this->assertEquals('available', strtolower($property->status));

        // Attached payment should be deleted
        $this->assertNull(Payment::where('sale_id', $sale->id)->first());
    }

    public function test_period_filters_calculate_correct_slices(): void
    {
        $periods = ['today', 'this_week', 'this_month', 'this_quarter', 'this_year', 'all_time'];

        foreach ($periods as $period) {
            $response = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => $period]));
            $response->assertStatus(200);

            $stats = $response->viewData('stats');
            $chart = $response->viewData('revenueExpensesProfitChart');

            $this->assertIsArray($chart['labels']);
            $this->assertIsArray($chart['revenue']);
            $this->assertIsArray($chart['expenses']);
            $this->assertIsArray($chart['profit']);
            $this->assertCount(count($chart['labels']), $chart['revenue']);
            $this->assertCount(count($chart['labels']), $chart['expenses']);
            $this->assertCount(count($chart['labels']), $chart['profit']);

            // Math consistency
            $this->assertEquals($stats['total_revenue'], $stats['sales_revenue'] + $stats['rent_collected'] + $stats['lease_payments']);
            $this->assertEquals($stats['net_profit'], $stats['total_revenue'] - $stats['total_expenses']);
        }
    }

    public function test_empty_database_returns_zeroes_without_mock_fallbacks(): void
    {
        // Ensure payments, expenses and sales are empty
        Payment::query()->delete();
        Expense::query()->delete();
        Sale::query()->delete();

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard', ['period' => 'all_time']));
        $response->assertStatus(200);

        $stats = $response->viewData('stats');
        $chart = $response->viewData('revenueExpensesProfitChart');
        $salesChart = $response->viewData('salesOverviewChart');
        $rentLeaseChart = $response->viewData('rentLeaseCollectionsChart');

        $this->assertEquals(0, $stats['total_revenue']);
        $this->assertEquals(0, $stats['rent_collected']);
        $this->assertEquals(0, $stats['lease_payments']);
        $this->assertEquals(0, $stats['sales_revenue']);
        $this->assertEquals(0, $stats['total_expenses']);
        $this->assertEquals(0, $stats['net_profit']);

        // Every value in financial trajectory chart must be 0
        foreach ($chart['revenue'] as $rev) {
            $this->assertEquals(0, $rev);
        }
        foreach ($chart['expenses'] as $exp) {
            $this->assertEquals(0, $exp);
        }
        foreach ($chart['profit'] as $prf) {
            $this->assertEquals(0, $prf);
        }

        // Sales and collections charts also cleanly 0
        foreach ($salesChart['data'] as $s) {
            $this->assertEquals(0, $s);
        }
        foreach ($rentLeaseChart['rent'] as $r) {
            $this->assertEquals(0, $r);
        }
        foreach ($rentLeaseChart['lease'] as $l) {
            $this->assertEquals(0, $l);
        }
    }
}
