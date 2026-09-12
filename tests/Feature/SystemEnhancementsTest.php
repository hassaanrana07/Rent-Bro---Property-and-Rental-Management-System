<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $manager;

    protected Property $property;

    protected Sale $sale;

    protected Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Chief Auditor',
            'email' => 'auditor@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $this->manager = User::create([
            'name' => 'Zeeshan Malik',
            'email' => 'zeeshan@rentbro.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $this->property = Property::create([
            'name' => 'Rosewood Executive Residency',
            'address' => 'Boulevard 5, Gulberg III',
            'city' => 'Lahore',
            'category' => 'Apartment',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 22000000,
            'manager_id' => $this->manager->id,
        ]);

        $this->sale = Sale::create([
            'property_id' => $this->property->id,
            'manager_id' => $this->manager->id,
            'original_price' => 22000000,
            'final_sale_price' => 21500000,
            'sale_date' => '2026-09-12',
            'buyer_name' => 'Bilal Ahmed',
            'buyer_email' => 'bilal@example.com',
            'buyer_phone' => '+92 321 7654321',
        ]);

        $this->payment = Payment::create([
            'sale_id' => $this->sale->id,
            'property_id' => $this->property->id,
            'received_by' => $this->manager->id,
            'payer_name' => $this->sale->buyer_name,
            'amount' => 15000000,
            'payment_date' => '2026-09-12',
            'method' => 'Bank Transfer',
            'status' => 'Received',
            'transaction_id' => 'TXN-REV-TEST-001',
            'notes' => 'Advance sale deposit',
        ]);
    }

    public function test_unauthenticated_users_cannot_access_reports_or_audit_logs(): void
    {
        $this->get('/admin/reports')->assertRedirect('/admin/login');
        $this->get('/admin/reports/sales-revenue')->assertRedirect('/admin/login');
        $this->get('/admin/reports/properties/export')->assertRedirect('/admin/login');
        $this->get('/admin/reports/sales/export')->assertRedirect('/admin/login');
        $this->get('/admin/reports/payments/export')->assertRedirect('/admin/login');
        $this->get('/admin/payments/receipts/bulk')->assertRedirect('/admin/login');
        $this->get('/admin/audit-logs')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_and_export_sales_revenue_analysis(): void
    {
        $this->actingAs($this->admin, 'admin');

        // Revenue Analysis view
        $response = $this->get('/admin/reports/sales-revenue');
        $response->assertStatus(200);
        $response->assertSee('Sale Revenue Analysis');
        $response->assertSee('21,500,000');

        // CSV Export
        $csvResponse = $this->get('/admin/reports/sales-revenue?format=csv');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Rosewood Executive Residency', $csvResponse->streamedContent());

        // PDF Printable View
        $pdfResponse = $this->get('/admin/reports/sales-revenue?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('Rosewood Executive Residency');
        $pdfResponse->assertSee('Sale Revenue Analysis &amp; Portfolio Financial Summary', false);
    }

    public function test_admin_can_export_property_reports(): void
    {
        $this->actingAs($this->admin, 'admin');

        // PDF View
        $pdfResponse = $this->get('/admin/reports/properties/export?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('Rosewood Executive Residency');
        $pdfResponse->assertSee('Properties &amp; Real Estate Portfolio Report', false);

        // CSV Export
        $csvResponse = $this->get('/admin/reports/properties/export?format=csv');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Rosewood Executive Residency', $csvResponse->streamedContent());
    }

    public function test_admin_can_export_sales_reports(): void
    {
        $this->actingAs($this->admin, 'admin');

        // PDF View
        $pdfResponse = $this->get('/admin/reports/sales/export?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('Bilal Ahmed');
        $pdfResponse->assertSee('Property Sales &amp; Revenue Transactions Report', false);

        // CSV Export
        $csvResponse = $this->get('/admin/reports/sales/export?format=csv');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Bilal Ahmed', $csvResponse->streamedContent());
    }

    public function test_admin_can_export_payment_reports(): void
    {
        $this->actingAs($this->admin, 'admin');

        // PDF View
        $pdfResponse = $this->get('/admin/reports/payments/export?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('TXN-REV-TEST-001');
        $pdfResponse->assertSee('Payment History &amp; Settlement Ledger Report', false);

        // CSV Export
        $csvResponse = $this->get('/admin/reports/payments/export?format=csv');
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('TXN-REV-TEST-001', $csvResponse->streamedContent());
    }

    public function test_admin_can_generate_bulk_receipts_pdf_and_csv(): void
    {
        $this->actingAs($this->admin, 'admin');

        // Combined Multi-Receipt PDF
        $pdfResponse = $this->get('/admin/payments/receipts/bulk?format=pdf&ids='.$this->payment->id);
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('Official Financial Settlement Receipt');
        $pdfResponse->assertSee('TXN-REV-TEST-001');

        // Bulk Receipts CSV Export
        $csvResponse = $this->get('/admin/payments/receipts/bulk?format=csv&ids='.$this->payment->id);
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('TXN-REV-TEST-001', $csvResponse->streamedContent());
    }

    public function test_admin_can_view_and_export_audit_logs(): void
    {
        $this->actingAs($this->admin, 'admin');

        AuditLog::record(
            'security_event',
            'Test security log message',
            'System',
            1
        );

        $response = $this->get('/admin/audit-logs');
        $response->assertStatus(200);
        $response->assertSee('Test security log message');

        // Export Audit CSV
        $csvResponse = $this->get('/admin/audit-logs/export?format=csv');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('Test security log message', $csvResponse->streamedContent());

        // Export Audit PDF
        $pdfResponse = $this->get('/admin/audit-logs/export?format=pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertSee('Test security log message');
    }

    public function test_audit_logs_are_strictly_immutable_and_cannot_be_deleted(): void
    {
        $log = AuditLog::record('critical_action', 'Permanent record', 'Test', 99);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Audit logs are permanent and immutable');

        $log->delete();
    }

    public function test_sale_creation_with_pdf_document_upload_and_download(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->actingAs($this->admin, 'admin');

        $prop2 = Property::create([
            'name' => 'Silver Oaks Penthouse',
            'address' => 'F-10 Markaz',
            'city' => 'Islamabad',
            'category' => 'Penthouse',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 35000000,
            'manager_id' => $this->manager->id,
        ]);

        $fakePdf = UploadedFile::fake()->createWithContent('signed_contract.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

        $response = $this->post('/admin/sales', [
            'property_id' => $prop2->id,
            'manager_id' => $this->manager->id,
            'final_sale_price' => 34000000,
            'sale_date' => '2026-09-12',
            'buyer_name' => 'Farhan Akhtar',
            'buyer_email' => 'farhan@example.com',
            'buyer_phone' => '+92 333 1122334',
            'document' => $fakePdf,
        ]);

        $response->assertRedirect('/admin/sales');

        $sale = Sale::where('property_id', $prop2->id)->firstOrFail();
        $this->assertNotNull($sale->document);
        $this->assertEquals('signed_contract.pdf', $sale->document->filename);
        // Assert stored in isolated private storage outside web root
        Storage::disk('local')->assertExists($sale->document->file_path);
        Storage::disk('public')->assertMissing($sale->document->file_path);

        // Test secure document download
        $downloadResponse = $this->get('/admin/documents/'.$sale->document->id.'/download');
        $downloadResponse->assertStatus(200);
        $downloadResponse->assertHeader('Content-Type', 'application/pdf');
        $downloadResponse->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
