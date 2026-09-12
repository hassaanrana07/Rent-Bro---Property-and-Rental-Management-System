<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Document;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class UploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->admin = Admin::create([
            'name' => 'Security Admin',
            'email' => 'admin-sec@rentbro.com',
            'password' => bcrypt('password123'),
        ]);

        $this->manager = User::create([
            'name' => 'Portfolio Manager',
            'email' => 'manager-sec@rentbro.com',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ]);
    }

    public function test_property_creation_rejects_disallowed_file_types(): void
    {
        $disallowedFile = UploadedFile::fake()->create('document.txt', 50, 'text/plain');

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/properties', [
            'name' => 'Luxury Disallowed Type Villa',
            'manager_id' => $this->manager->id,
            'property_type' => 'Residential',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'available',
            'city' => 'Islamabad',
            'address' => 'Sector F-7/2',
            'area' => 500,
            'area_unit' => 'Sq Ft',
            'document' => $disallowedFile,
        ]);

        $response->assertSessionHasErrors(['document']);
        $this->assertEquals(0, Property::where('name', 'Luxury Disallowed Type Villa')->count());
    }

    public function test_property_creation_rejects_spoofed_pdf_with_plain_text_content(): void
    {
        $spoofedFile = UploadedFile::fake()->createWithContent('invalid_header.pdf', 'Plain text content that is not a valid PDF binary.');

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/properties', [
            'name' => 'Spoofed PDF Estate',
            'manager_id' => $this->manager->id,
            'property_type' => 'Residential',
            'category' => 'Villa',
            'type' => 'Buy',
            'status' => 'available',
            'city' => 'Islamabad',
            'address' => 'Sector F-8/1',
            'area' => 600,
            'area_unit' => 'Sq Ft',
            'document' => $spoofedFile,
        ]);

        $response->assertSessionHasErrors(['document']);
        $this->assertEquals(0, Property::where('name', 'Spoofed PDF Estate')->count());
    }

    public function test_property_creation_stores_valid_pdf_outside_web_root_in_isolated_local_storage(): void
    {
        $pdfContent = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF";
        $validPdf = UploadedFile::fake()->createWithContent('official_deed.pdf', $pdfContent);

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/properties', [
            'name' => 'Verified Signature Residence',
            'manager_id' => $this->manager->id,
            'property_type' => 'Residential',
            'category' => 'House',
            'type' => 'Buy',
            'status' => 'available',
            'city' => 'Lahore',
            'address' => 'DHA Phase 6',
            'area' => 10,
            'area_unit' => 'Marla',
            'document' => $validPdf,
        ]);

        $response->assertRedirect(route('admin.properties.index'));

        $property = Property::where('name', 'Verified Signature Residence')->first();
        $this->assertNotNull($property);

        $document = Document::where('documentable_id', $property->id)->first();
        $this->assertNotNull($document);

        // Verify stored in private 'local' disk (storage/app/private), NOT public
        $this->assertTrue(Storage::disk('local')->exists($document->file_path));
        $this->assertFalse(Storage::disk('public')->exists($document->file_path));

        // Verify storage filename uses a randomized UUID, never raw user filename
        $basename = basename($document->file_path);
        $this->assertStringEndsWith('.pdf', $basename);
        $this->assertNotEquals('official_deed.pdf', $basename);
        $uuidPart = str_replace('.pdf', '', $basename);
        $this->assertTrue(Str::isUuid($uuidPart));
    }

    public function test_sale_creation_stores_valid_pdf_in_isolated_local_storage(): void
    {
        $property = Property::create([
            'name' => 'Settlement Penthouse',
            'manager_id' => $this->manager->id,
            'property_type' => 'Residential',
            'category' => 'Apartment',
            'type' => 'Buy',
            'status' => 'available',
            'city' => 'Islamabad',
            'address' => 'Centaurus Tower',
            'area' => 2500,
            'area_unit' => 'Sq Ft',
            'price' => 45000000,
        ]);

        $pdfContent = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF";
        $contractPdf = UploadedFile::fake()->createWithContent('signed_contract.pdf', $pdfContent);

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/sales', [
            'property_id' => $property->id,
            'buyer_name' => 'Tariq Al-Mansoor',
            'buyer_email' => 'tariq@investor.com',
            'buyer_phone' => '+92 300 9876543',
            'final_sale_price' => 45000000,
            'sale_date' => now()->toDateString(),
            'document' => $contractPdf,
        ]);

        $response->assertRedirect(route('admin.sales.index'));

        $document = Document::where('document_type', 'Sale Contract')->first();
        $this->assertNotNull($document);

        // Verify isolation
        $this->assertTrue(Storage::disk('local')->exists($document->file_path));
        $this->assertFalse(Storage::disk('public')->exists($document->file_path));
        $this->assertTrue(Str::isUuid(str_replace('.pdf', '', basename($document->file_path))));
    }

    public function test_document_download_serves_with_nosniff_and_security_headers(): void
    {
        $filePath = 'documents/properties/test-sample.pdf';
        $pdfContent = "%PDF-1.4\nSample Content\n%%EOF";
        Storage::disk('local')->put($filePath, $pdfContent);

        $document = Document::create([
            'title' => 'Test Legal Deed',
            'filename' => 'original_deed.pdf',
            'file_path' => $filePath,
            'file_type' => 'application/pdf',
            'file_size' => strlen($pdfContent),
            'document_type' => 'Property Document',
            'uploaded_by_admin_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.documents.download', $document));

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Content-Security-Policy', "default-src 'none'");
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_image_upload_rejects_fake_image_payloads(): void
    {
        $fakeImage = UploadedFile::fake()->createWithContent('avatar.jpg', 'Arbitrary plain text not representing valid image bytes.');

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/properties', [
            'name' => 'Invalid Image Estate',
            'manager_id' => $this->manager->id,
            'property_type' => 'Residential',
            'category' => 'House',
            'type' => 'Buy',
            'status' => 'available',
            'city' => 'Karachi',
            'address' => 'Clifton Block 4',
            'area' => 500,
            'area_unit' => 'Sq Ft',
            'image' => $fakeImage,
        ]);

        $response->assertSessionHasErrors(['image']);
    }

    public function test_storage_htaccess_prohibits_php_execution(): void
    {
        $htaccessPath = storage_path('app/public/.htaccess');
        $this->assertFileExists($htaccessPath);

        $content = File::get($htaccessPath);
        $this->assertStringContainsString('FilesMatch', $content);
        $this->assertStringContainsString('php_flag engine off', $content);
        $this->assertStringContainsString('Deny from all', $content);
        $this->assertStringContainsString('Options -ExecCGI', $content);
    }
}
