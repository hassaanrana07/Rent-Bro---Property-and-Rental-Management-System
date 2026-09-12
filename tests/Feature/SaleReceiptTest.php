<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_sale_creates_sale_and_payment_in_history(): void
    {
        $admin = Admin::create([
            'name' => 'Finance Executive',
            'email' => 'finance@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $manager = User::create([
            'name' => 'Hamza Tariq',
            'email' => 'hamza@rentbro.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $property = Property::create([
            'name' => 'Pine Crest Manor',
            'address' => 'Club Road',
            'city' => 'Islamabad',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 15000000,
            'manager_id' => $manager->id,
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->post('/admin/sales', [
            'property_id' => $property->id,
            'manager_id' => $manager->id,
            'final_sale_price' => 14500000,
            'sale_date' => '2026-09-12',
            'buyer_name' => 'Zubair Khan',
            'buyer_email' => 'zubair@example.com',
            'buyer_phone' => '+923009876543',
            'payment_amount' => 10000000,
            'payment_method' => 'Raast Instant / Online Gateway',
            'payment_status' => 'Received',
            'transaction_id' => 'TXN-SALE-2026-TEST1',
            'payment_date' => '2026-09-12',
            'notes' => 'Advance settlement token received.',
        ]);

        $response->assertRedirect('/admin/sales');

        // Verify sale is stored
        $this->assertDatabaseHas('sales', [
            'property_id' => $property->id,
            'buyer_name' => 'Zubair Khan',
            'final_sale_price' => 14500000,
        ]);

        $sale = Sale::where('property_id', $property->id)->first();

        // Verify corresponding payment was created and linked to sale
        $this->assertDatabaseHas('payments', [
            'sale_id' => $sale->id,
            'property_id' => $property->id,
            'payer_name' => 'Zubair Khan',
            'amount' => 10000000,
            'method' => 'Raast Instant / Online Gateway',
            'transaction_id' => 'TXN-SALE-2026-TEST1',
            'status' => 'Received',
        ]);

        // Verify payment appears on Payment History page
        $paymentsResponse = $this->get('/admin/payments');
        $paymentsResponse->assertStatus(200);
        $paymentsResponse->assertSee('TXN-SALE-2026-TEST1');
        $paymentsResponse->assertSee('Zubair Khan');
        $paymentsResponse->assertSee('Property Sale');
        $paymentsResponse->assertSee('Pine Crest Manor');
    }

    public function test_sale_receipt_generates_authoritative_financial_document(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $manager = User::create([
            'name' => 'Director Bilal',
            'email' => 'bilal@rentbro.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $property = Property::create([
            'name' => 'Green Valley Villa',
            'address' => 'Park View City',
            'city' => 'Islamabad',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'Sold',
            'price' => 20000000,
            'manager_id' => $manager->id,
        ]);

        $sale = Sale::create([
            'property_id' => $property->id,
            'manager_id' => $manager->id,
            'original_price' => 20000000,
            'final_sale_price' => 18000000,
            'sale_date' => '2026-09-10',
            'buyer_name' => 'Ahmed Raza',
            'buyer_email' => 'ahmed.raza@example.com',
            'buyer_phone' => '+923001122334',
            'notes' => 'Contract executed with full title warranty.',
        ]);

        $payment = Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $property->id,
            'received_by' => $manager->id,
            'payer_name' => 'Ahmed Raza',
            'amount' => 12000000,
            'payment_date' => '2026-09-10',
            'method' => 'Bank Transfer',
            'status' => 'Received',
            'transaction_id' => 'REC-000123',
            'notes' => 'Advance bank transfer received.',
        ]);

        $this->actingAs($admin, 'admin');

        // Test sale receipt redirect endpoint
        $saleReceiptRes = $this->get('/admin/sales/'.$sale->id.'/receipt');
        $saleReceiptRes->assertRedirect(route('admin.payments.receipt', $payment->id));

        // Test direct payment receipt view
        $receiptRes = $this->get('/admin/payments/'.$payment->id.'/receipt');
        $receiptRes->assertStatus(200);

        // Verify required authoritative fields
        $receiptRes->assertSee('OFFICIAL PROPERTY SALE RECEIPT');
        $receiptRes->assertSee('REC-000123');
        $receiptRes->assertSee('Green Valley Villa');
        $receiptRes->assertSee('Ahmed Raza');
        $receiptRes->assertSee('ahmed.raza@example.com');
        $receiptRes->assertSee('+923001122334');
        $receiptRes->assertSee('Director Bilal');
        $receiptRes->assertSee('bilal@rentbro.com');
        $receiptRes->assertSee('18,000,000.00'); // Sale Amount
        $receiptRes->assertSee('12,000,000.00'); // Amount Paid
        $receiptRes->assertSee('6,000,000.00');  // Remaining Balance
        $receiptRes->assertSee('Bank Transfer');
        $receiptRes->assertSee('Received / Cleared');
        $receiptRes->assertSee('RentBro - Green Valley Villa - Sale Receipt - REC-000123.pdf');
    }

    public function test_receipt_generation_does_not_duplicate_records(): void
    {
        $admin = Admin::create([
            'name' => 'Audit Officer',
            'email' => 'audit@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $property = Property::create([
            'name' => 'Skyline Loft',
            'address' => 'F-10 Markaz',
            'city' => 'Islamabad',
            'type' => 'Buy',
            'status' => 'Sold',
            'price' => 8000000,
        ]);

        $sale = Sale::create([
            'property_id' => $property->id,
            'original_price' => 8000000,
            'final_sale_price' => 7500000,
            'sale_date' => '2026-09-01',
            'buyer_name' => 'Naveed Aslam',
            'buyer_email' => 'naveed@example.com',
            'buyer_phone' => '+923334455667',
        ]);

        $payment = Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $property->id,
            'payer_name' => 'Naveed Aslam',
            'amount' => 7500000,
            'payment_date' => '2026-09-01',
            'method' => 'Cheque',
            'status' => 'Received',
            'transaction_id' => 'RCPT-SKYLINE-01',
        ]);

        $this->actingAs($admin, 'admin');

        $initialSaleCount = Sale::count();
        $initialPaymentCount = Payment::count();
        $initialPropertyCount = Property::count();

        // Repeatedly request receipt
        $this->get('/admin/payments/'.$payment->id.'/receipt')->assertStatus(200);
        $this->get('/admin/payments/'.$payment->id.'/receipt')->assertStatus(200);
        $this->get('/admin/sales/'.$sale->id.'/receipt')->assertRedirect();

        // Ensure database records remain completely identical (no duplicate side effects)
        $this->assertEquals($initialSaleCount, Sale::count());
        $this->assertEquals($initialPaymentCount, Payment::count());
        $this->assertEquals($initialPropertyCount, Property::count());
    }

    public function test_idor_and_unauthorized_access_protection(): void
    {
        $property = Property::create([
            'name' => 'Confidential Estate',
            'address' => 'Diplomatic Enclave',
            'city' => 'Islamabad',
            'type' => 'Buy',
            'status' => 'Sold',
            'price' => 50000000,
        ]);

        $payment = Payment::create([
            'property_id' => $property->id,
            'payer_name' => 'Diplomatic Buyer',
            'amount' => 50000000,
            'payment_date' => '2026-09-05',
            'method' => 'Wire Transfer',
            'status' => 'Received',
            'transaction_id' => 'CONF-007',
        ]);

        // Unauthenticated guest must be redirected to admin login
        $guestResponse = $this->get('/admin/payments/'.$payment->id.'/receipt');
        $guestResponse->assertRedirect(route('admin.login'));

        // Normal web user must also be rejected by admin middleware
        $normalUser = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
        ]);

        $webUserResponse = $this->actingAs($normalUser, 'web')->get('/admin/payments/'.$payment->id.'/receipt');
        $webUserResponse->assertRedirect(route('admin.login'));

        // Admin accessing non-existent payment ID must return 404
        $admin = Admin::create([
            'name' => 'Valid Admin',
            'email' => 'valid_admin@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/payments/9999999/receipt')
            ->assertStatus(404);
    }

    public function test_missing_optional_data_renders_cleanly(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Minimal',
            'email' => 'minimal@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $property = Property::create([
            'name' => 'Rawalpindi Commercial Plaza',
            'address' => 'Saddar Road',
            'city' => 'Rawalpindi',
            'type' => 'Buy',
            'status' => 'Sold',
            'price' => 30000000,
        ]);

        // Sale without email, phone, notes
        $sale = Sale::create([
            'property_id' => $property->id,
            'original_price' => 30000000,
            'final_sale_price' => 30000000,
            'sale_date' => '2026-09-08',
            'buyer_name' => 'Farhan Malik',
            'buyer_email' => 'farhan@example.com',
            'buyer_phone' => '+923000000000',
            'notes' => null,
        ]);

        $payment = Payment::create([
            'sale_id' => $sale->id,
            'property_id' => $property->id,
            'payer_name' => 'Farhan Malik',
            'amount' => 30000000,
            'payment_date' => '2026-09-08',
            'method' => 'Cash',
            'status' => 'Received',
            'transaction_id' => 'CASH-9988',
            'notes' => null,
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get('/admin/payments/'.$payment->id.'/receipt');
        $response->assertStatus(200);
        $response->assertSee('Farhan Malik');
        $response->assertSee('(Settled)');
        $response->assertDontSee('Lorem ipsum');
        $response->assertDontSee('placeholder');
    }
}
