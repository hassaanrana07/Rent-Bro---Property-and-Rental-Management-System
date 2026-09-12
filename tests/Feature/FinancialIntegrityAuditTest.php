<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Expense;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use App\Services\FinancialService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialIntegrityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $manager;

    protected Property $property;

    protected FinancialService $financialService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->financialService = app(FinancialService::class);

        $this->admin = Admin::create([
            'name' => 'Financial Auditor',
            'email' => 'auditor@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $this->manager = User::create([
            'name' => 'Portfolio Manager',
            'email' => 'manager_audit@rentbro.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $this->property = Property::create([
            'name' => 'Audit Luxury Villa',
            'address' => 'Margalla Road, Sector F-6',
            'city' => 'Islamabad',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 30000000.00,
            'area' => 20,
            'area_unit' => 'Marla',
            'manager_id' => $this->manager->id,
        ]);
    }

    /**
     * 1. Sale creation with NO payment creates Sale only (0 payments, 0 collected, outstanding = agreed price)
     */
    public function test_sale_creation_with_no_payment_does_not_fabricate_payments(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.sales.store'), [
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Deferred Buyer',
            'buyer_email' => 'deferred@example.com',
            'buyer_phone' => '+923001112233',
            'final_sale_price' => 28000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
            // No payment_amount provided
        ]);

        $response->assertRedirect(route('admin.sales.index'));

        $sale = Sale::where('property_id', $this->property->id)->first();
        $this->assertNotNull($sale);
        $this->assertEquals(28000000.00, $sale->final_sale_price);

        // Assert zero payments fabricated
        $this->assertEquals(0, $sale->payments()->count());
        $this->assertEquals(0.0, $sale->total_paid);
        $this->assertEquals(28000000.00, $sale->outstanding_balance);
        $this->assertFalse($sale->is_fully_paid);
        $this->assertEquals(0.0, $sale->payment_progress_percentage);

        // Property status updated to Sold
        $this->property->refresh();
        $this->assertEquals('Sold', $this->property->status);
    }

    /**
     * 2. Sale creation with partial down payment creates exactly 1 linked payment
     */
    public function test_sale_creation_with_down_payment_records_correct_initial_state(): void
    {
        $this->actingAs($this->admin, 'admin');

        $downPayment = 8000000.00;
        $agreedPrice = 28000000.00;

        $response = $this->post(route('admin.sales.store'), [
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Token Buyer',
            'buyer_email' => 'token_buyer@example.com',
            'buyer_phone' => '+923002223344',
            'final_sale_price' => $agreedPrice,
            'sale_date' => Carbon::today()->format('Y-m-d'),
            'payment_amount' => $downPayment,
            'payment_method' => 'Bank Transfer',
            'payment_status' => 'Received',
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'transaction_id' => 'TXN-AUDIT-DOWNPAY-1',
        ]);

        $response->assertRedirect(route('admin.sales.index'));

        $sale = Sale::where('property_id', $this->property->id)->first();
        $this->assertNotNull($sale);

        $this->assertEquals(1, $sale->payments()->count());
        $this->assertEquals($downPayment, $sale->total_paid);
        $this->assertEquals(20000000.00, $sale->outstanding_balance);
        $this->assertEquals(28.6, round($sale->payment_progress_percentage, 1));
        $this->assertFalse($sale->is_fully_paid);

        $payment = $sale->payments()->first();
        $this->assertEquals('sale', $payment->type);
        $this->assertEquals('received', $payment->status);
        $this->assertEquals($downPayment, $payment->amount);
    }

    /**
     * 3. Sale editing preserves historical payments and recalculates outstanding balance dynamically
     */
    public function test_editing_sale_price_never_overwrites_existing_payments(): void
    {
        $this->actingAs($this->admin, 'admin');

        $sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Settling Buyer',
            'buyer_email' => 'settling@example.com',
            'buyer_phone' => '+923003334455',
            'original_price' => 25000000.00,
            'final_sale_price' => 25000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        // Historical down payment
        $payment = Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Settling Buyer',
            'type' => 'sale',
            'amount' => 5000000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Pay Order',
            'status' => 'received',
            'transaction_id' => 'HISTORICAL-TXN-1',
        ]);

        // Update the sale price to 27,000,000 (renegotiated)
        $response = $this->put(route('admin.sales.update', $sale->id), [
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Settling Buyer',
            'buyer_email' => 'settling@example.com',
            'buyer_phone' => '+923003334455',
            'final_sale_price' => 27000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('admin.sales.index'));

        // Payment must remain completely untouched
        $payment->refresh();
        $this->assertEquals(5000000.00, $payment->amount);
        $this->assertEquals('HISTORICAL-TXN-1', $payment->transaction_id);

        // Sale dynamically recalculates outstanding balance
        $sale->refresh();
        $this->assertEquals(27000000.00, $sale->final_sale_price);
        $this->assertEquals(5000000.00, $sale->total_paid);
        $this->assertEquals(22000000.00, $sale->outstanding_balance);
    }

    /**
     * 4. Multiple payments linked to a single sale correctly accumulate
     */
    public function test_multiple_payments_linked_to_sale_accumulate_to_full_settlement(): void
    {
        $this->actingAs($this->admin, 'admin');

        $sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Multi-Payment Buyer',
            'buyer_email' => 'multipay@example.com',
            'buyer_phone' => '+923004445566',
            'original_price' => 10000000.00,
            'final_sale_price' => 10000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        // Tranche 1: 3,000,000
        Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Multi-Payment Buyer',
            'type' => 'token',
            'amount' => 3000000.00,
            'payment_date' => Carbon::today()->subDays(5)->format('Y-m-d'),
            'method' => 'Cheque',
            'status' => 'received',
            'transaction_id' => 'TRANCHE-1',
        ]);

        $sale->refresh();
        $this->assertEquals(3000000.00, $sale->total_paid);
        $this->assertEquals(7000000.00, $sale->outstanding_balance);
        $this->assertFalse($sale->is_fully_paid);

        // Tranche 2: 7,000,000 (full settlement)
        Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Multi-Payment Buyer',
            'type' => 'sale',
            'amount' => 7000000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Bank Transfer',
            'status' => 'received',
            'transaction_id' => 'TRANCHE-2',
        ]);

        $sale->refresh();
        $this->assertEquals(10000000.00, $sale->total_paid);
        $this->assertEquals(0.0, $sale->outstanding_balance);
        $this->assertTrue($sale->is_fully_paid);
        $this->assertEquals(100.0, $sale->payment_progress_percentage);
    }

    /**
     * 5. Canonical status normalization (lowercase: received, pending, failed, cancelled)
     */
    public function test_payment_status_is_canonically_normalized_to_lowercase(): void
    {
        $p1 = Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Case Test Payer 1',
            'amount' => 100000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'Received',
        ]);

        $p2 = Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Case Test Payer 2',
            'amount' => 100000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'PAID',
        ]);

        $p3 = Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Case Test Payer 3',
            'amount' => 100000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'Pending',
        ]);

        $this->assertEquals('received', $p1->status);
        $this->assertEquals('received', $p2->status);
        $this->assertEquals('pending', $p3->status);
    }

    /**
     * 6. Pending payments are excluded from realized revenue until received
     */
    public function test_pending_payments_do_not_inflate_realized_revenue(): void
    {
        $initialRevenue = $this->financialService->getTotalRevenue();
        $initialPending = $this->financialService->getPendingPaymentsTotal();

        $pendingPayment = Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Pending Clearance Payer',
            'amount' => 500000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cheque',
            'status' => 'pending',
            'transaction_id' => 'PENDING-CHQ-1',
        ]);

        // Revenue must NOT increase
        $this->assertEquals($initialRevenue, $this->financialService->getTotalRevenue());
        // Pending total MUST increase
        $this->assertEquals($initialPending + 500000.00, $this->financialService->getPendingPaymentsTotal());

        // Now clear payment to 'received'
        $pendingPayment->update(['status' => 'received']);

        $this->assertEquals($initialRevenue + 500000.00, $this->financialService->getTotalRevenue());
        $this->assertEquals($initialPending, $this->financialService->getPendingPaymentsTotal());
    }

    /**
     * 7. Rent and Lease revenues are explicitly classified
     */
    public function test_rent_and_lease_revenues_are_authoritatively_isolated(): void
    {
        $rentProp = Property::create([
            'name' => 'Rental Flat',
            'address' => 'G-11 Markaz',
            'city' => 'Islamabad',
            'category' => 'Apartment',
            'type' => 'Rent',
            'status' => 'available',
            'price' => 10000000,
            'rent_price' => 75000,
            'area' => 4,
            'area_unit' => 'Marla',
            'manager_id' => $this->manager->id,
        ]);

        $leaseProp = Property::create([
            'name' => 'Commercial Lease Plaza',
            'address' => 'Blue Area',
            'city' => 'Islamabad',
            'category' => 'Commercial',
            'type' => 'Lease',
            'status' => 'available',
            'price' => 50000000,
            'area' => 50,
            'area_unit' => 'Marla',
            'manager_id' => $this->manager->id,
        ]);

        Payment::create([
            'property_id' => $rentProp->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Apartment Tenant',
            'type' => 'rent',
            'amount' => 75000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'received',
            'transaction_id' => 'RENT-1',
        ]);

        Payment::create([
            'property_id' => $leaseProp->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Corporate Lessee',
            'type' => 'lease',
            'amount' => 300000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Bank Transfer',
            'status' => 'received',
            'transaction_id' => 'LEASE-1',
        ]);

        $this->assertEquals(75000.00, $this->financialService->getRentRevenue());
        $this->assertEquals(300000.00, $this->financialService->getLeaseRevenue());
        $this->assertEquals(375000.00, $this->financialService->getTotalRevenue());
    }

    /**
     * 8. Expenses table is the single source of truth (no double-counting of MaintenanceRequest.cost)
     */
    public function test_expenses_table_is_sole_operating_expense_source_of_truth(): void
    {
        $initialExpenses = $this->financialService->getTotalExpenses();

        // Create an operating expense
        Expense::create([
            'title' => 'Building Generator Maintenance',
            'category' => 'Maintenance',
            'amount' => 45000.00,
            'expense_date' => Carbon::today()->format('Y-m-d'),
            'recorded_by' => $this->manager->id,
        ]);

        $unit = Unit::create([
            'property_id' => $this->property->id,
            'unit_number' => 'Villa-Unit-1',
            'rent_amount' => 150000.00,
            'status' => 'vacant',
        ]);

        $tenant = Tenant::create([
            'user_id' => $this->manager->id,
            'emergency_contact' => '+923001234567',
            'status' => 'active',
        ]);

        // Create a maintenance request with cost
        MaintenanceRequest::create([
            'property_id' => $this->property->id,
            'unit_id' => $unit->id,
            'tenant_id' => $tenant->id,
            'title' => 'Plumbing Repair',
            'description' => 'Fix leaking valve',
            'status' => 'resolved',
            'priority' => 'high',
            'cost' => 15000.00,
        ]);

        // Total expenses must strictly reflect the Expense model only
        $this->assertEquals($initialExpenses + 45000.00, $this->financialService->getTotalExpenses());
    }

    /**
     * 9. Strict date logic bounds period calculations correctly
     */
    public function test_date_range_filtering_respects_payment_and_expense_dates(): void
    {
        // Payment yesterday
        Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Yesterday Payer',
            'amount' => 100000.00,
            'payment_date' => Carbon::yesterday()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'received',
            'transaction_id' => 'YESTERDAY-1',
        ]);

        // Payment today
        Payment::create([
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Today Payer',
            'amount' => 200000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Cash',
            'status' => 'received',
            'transaction_id' => 'TODAY-1',
        ]);

        $todayRange = $this->financialService->getDateRangeForPeriod('today');
        $todayRevenue = $this->financialService->getTotalRevenue($todayRange['startStr'], $todayRange['endStr']);

        $this->assertEquals(200000.00, $todayRevenue);
    }

    /**
     * 10. Receipt balance calculation accounts for previous payments, current payment, and remaining balance
     */
    public function test_receipt_computes_accurate_settlement_ledger(): void
    {
        $this->actingAs($this->admin, 'admin');

        $sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Detailed Receipt Buyer',
            'buyer_email' => 'receipt_buyer@example.com',
            'buyer_phone' => '+923005556677',
            'original_price' => 20000000.00,
            'final_sale_price' => 20000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        // Payment 1: 5,000,000
        Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Detailed Receipt Buyer',
            'type' => 'token',
            'amount' => 5000000.00,
            'payment_date' => Carbon::today()->subDays(3)->format('Y-m-d'),
            'method' => 'Pay Order',
            'status' => 'received',
            'transaction_id' => 'RCPT-TXN-1',
        ]);

        // Payment 2: 7,000,000
        $p2 = Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Detailed Receipt Buyer',
            'type' => 'sale',
            'amount' => 7000000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Bank Transfer',
            'status' => 'received',
            'transaction_id' => 'RCPT-TXN-2',
        ]);

        // View receipt for Payment 2
        $response = $this->get(route('admin.payments.receipt', $p2->id));
        $response->assertStatus(200);

        // Previous payments for p2: 5,000,000
        $this->assertEquals(5000000.00, $response->viewData('previousPayments'));
        // Total paid to date for p2: 12,000,000
        $this->assertEquals(12000000.00, $response->viewData('totalPaidToDate'));
        // Remaining balance: 8,000,000
        $this->assertEquals(8000000.00, $response->viewData('remainingBalance'));
    }

    /**
     * 11. Zero payments sale receipt graceful redirection
     */
    public function test_sale_receipt_with_zero_payments_redirects_with_informational_notice(): void
    {
        $this->actingAs($this->admin, 'admin');

        $sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Zero Payment Buyer',
            'buyer_email' => 'zero@example.com',
            'buyer_phone' => '+923006667788',
            'original_price' => 15000000.00,
            'final_sale_price' => 15000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        $response = $this->get(route('admin.sales.receipt', $sale->id));
        $response->assertRedirect(route('admin.sales.show', $sale->id));
        $response->assertSessionHas('info');
    }

    /**
     * 12. Symmetrical 6 Property & 8 Financial KPIs in Dashboard
     */
    public function test_dashboard_delivers_symmetrical_property_and_financial_kpis(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $stats = $response->viewData('stats');

        // 6 Property Inventory KPIs
        $this->assertArrayHasKey('total_properties', $stats);
        $this->assertArrayHasKey('available_properties', $stats);
        $this->assertArrayHasKey('for_sale_properties', $stats);
        $this->assertArrayHasKey('for_rent_properties', $stats);
        $this->assertArrayHasKey('under_lease_properties', $stats);
        $this->assertArrayHasKey('sold_properties', $stats);

        // 8 Financial Performance KPIs
        $this->assertArrayHasKey('sales_revenue', $stats);
        $this->assertArrayHasKey('rent_collected', $stats);
        $this->assertArrayHasKey('lease_payments', $stats);
        $this->assertArrayHasKey('total_revenue', $stats);
        $this->assertArrayHasKey('total_expenses', $stats);
        $this->assertArrayHasKey('net_profit', $stats);
        $this->assertArrayHasKey('outstanding_sales_balance', $stats);
        $this->assertArrayHasKey('pending_payments', $stats);

        // Revenue addition identity
        $this->assertEquals($stats['total_revenue'], $stats['sales_revenue'] + $stats['rent_collected'] + $stats['lease_payments']);
        $this->assertEquals($stats['net_profit'], $stats['total_revenue'] - $stats['total_expenses']);
    }

    /**
     * 13. Period bucketing time-series accuracy
     */
    public function test_period_bucketing_maintains_consistent_coordinate_dimensions(): void
    {
        $periods = ['today', 'this_week', 'this_month', 'this_quarter', 'this_year', 'all_time'];

        foreach ($periods as $period) {
            $data = $this->financialService->getChartDataForPeriod($period);

            $this->assertNotEmpty($data['labels']);
            $count = count($data['labels']);

            $this->assertCount($count, $data['revenue']);
            $this->assertCount($count, $data['expenses']);
            $this->assertCount($count, $data['profit']);
            $this->assertCount($count, $data['rent']);
            $this->assertCount($count, $data['lease']);
            $this->assertCount($count, $data['sales']);
        }
    }

    /**
     * 14. Financial report export integrity
     */
    public function test_financial_report_export_matches_authoritative_calculations(): void
    {
        $this->actingAs($this->admin, 'admin');

        $sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'buyer_name' => 'Report Buyer',
            'buyer_email' => 'report@example.com',
            'buyer_phone' => '+923007778899',
            'original_price' => 12000000.00,
            'final_sale_price' => 12000000.00,
            'sale_date' => Carbon::today()->format('Y-m-d'),
        ]);

        Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => 'Report Buyer',
            'type' => 'sale',
            'amount' => 4000000.00,
            'payment_date' => Carbon::today()->format('Y-m-d'),
            'method' => 'Bank Transfer',
            'status' => 'received',
            'transaction_id' => 'RPT-TXN-1',
        ]);

        $response = $this->get(route('admin.reports.sales-revenue'));
        $response->assertStatus(200);

        $sales = $response->viewData('sales');
        $this->assertTrue($sales->contains('id', $sale->id));

        $matchedSale = $sales->firstWhere('id', $sale->id);
        $this->assertEquals(4000000.00, $matchedSale->total_paid);
        $this->assertEquals(8000000.00, $matchedSale->outstanding_balance);

        // Test CSV export endpoint
        $exportResponse = $this->get(route('admin.reports.sales.export', ['format' => 'csv']));
        $exportResponse->assertStatus(200);
        $exportResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
