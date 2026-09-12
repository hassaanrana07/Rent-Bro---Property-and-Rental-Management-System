<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ContactMessage;
use App\Models\ContentSection;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrictInputValidationTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $manager;

    protected Property $property;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@rentbro.com',
            'password' => bcrypt('password123'),
        ]);

        $this->manager = User::create([
            'name' => 'Operations Manager',
            'email' => 'manager@rentbro.com',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ]);

        $this->property = Property::create([
            'name' => 'Gulberg Heights Executive Suite',
            'address' => 'Main Boulevard, Gulberg III',
            'city' => 'Lahore',
            'category' => 'Apartment',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 15000000,
            'manager_id' => $this->manager->id,
            'area' => 10,
            'area_unit' => 'Marla',
        ]);
    }

    public function test_contact_form_rejects_invalid_phone_and_excessive_message(): void
    {
        // Letters and malicious characters in phone number
        $response = $this->post('/contact/submit', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => 'phone-with-letters-and-<script>',
            'subject' => 'General Inquiry',
            'message' => 'Hello there',
        ]);
        $response->assertSessionHasErrors(['phone']);

        // Message exceeding 5000 characters
        $responseExcessive = $this->post('/contact/submit', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+92 300 1234567',
            'subject' => 'General Inquiry',
            'message' => str_repeat('A', 5001),
        ]);
        $responseExcessive->assertSessionHasErrors(['message']);
    }

    public function test_property_inquiry_rejects_invalid_phone_and_excessive_message(): void
    {
        $response = $this->post("/properties/{$this->property->id}/inquiry", [
            'name' => 'Prospective Buyer',
            'email' => 'buyer@example.com',
            'phone' => 'invalid#phone!@',
            'message' => str_repeat('B', 2001),
        ]);

        $response->assertSessionHasErrors(['phone', 'message']);
    }

    public function test_property_creation_rejects_unbound_address_and_invalid_schema(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/properties', [
            'name' => 'Luxury Villa',
            'manager_id' => $this->manager->id,
            'property_type' => 'UnallowedType',
            'category' => 'Villa',
            'type' => 'InvalidType',
            'status' => 'invalid_status',
            'city' => 'Lahore',
            'address' => str_repeat('Long Address ', 60), // > 500 chars
            'area' => -5,
            'area_unit' => 'UnknownUnit',
            'price' => -100,
        ]);

        $response->assertSessionHasErrors([
            'property_type',
            'type',
            'status',
            'address',
            'area',
            'area_unit',
            'price',
        ]);
    }

    public function test_sale_creation_rejects_invalid_phone_and_invalid_payment_status(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/sales', [
            'property_id' => $this->property->id,
            'buyer_name' => 'Ahmed Khan',
            'buyer_email' => 'ahmed@example.com',
            'buyer_phone' => 'phone-not-a-number',
            'final_sale_price' => -5000,
            'sale_date' => '2026-09-12',
            'payment_status' => 'illegal_status',
            'notes' => str_repeat('N', 2001),
        ]);

        $response->assertSessionHasErrors([
            'buyer_phone',
            'final_sale_price',
            'payment_status',
            'notes',
        ]);
    }

    public function test_payment_creation_rejects_invalid_status_and_excessive_notes(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/payments', [
            'property_id' => $this->property->id,
            'payer_name' => 'Tariq Mehmood',
            'amount' => -1000,
            'payment_date' => '2026-09-12',
            'method' => 'Cash',
            'status' => 'UnapprovedStatus',
            'notes' => str_repeat('X', 2001),
        ]);

        $response->assertSessionHasErrors(['amount', 'status', 'notes']);
    }

    public function test_payment_mass_assignment_protection(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/payments', [
            'property_id' => $this->property->id,
            'payer_name' => 'Legitimate Payer',
            'amount' => 500000,
            'payment_date' => '2026-09-12',
            'method' => 'Bank Transfer',
            'status' => 'Received',
            'notes' => 'Valid settlement',
            'id' => 99999,
            'injected_arbitrary_field' => 'malicious_content',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'payer_name' => 'Legitimate Payer',
            'amount' => 500000,
            'status' => 'received',
        ]);
    }

    public function test_operating_expense_rejects_zero_or_negative_amount(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/expenses', [
            'title' => 'Utility Bill',
            'amount' => 0,
            'expense_date' => '2026-09-12',
            'category' => 'Utilities',
            'notes' => str_repeat('E', 2001),
        ]);

        $response->assertSessionHasErrors(['amount', 'notes']);
    }

    public function test_cms_settings_rejects_non_array_payload(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/settings', [
            'settings' => 'not-an-array',
        ]);

        $response->assertSessionHasErrors(['settings']);
    }

    public function test_cms_block_rejects_excessive_content(): void
    {
        $this->actingAs($this->admin, 'admin');

        $section = ContentSection::create([
            'page' => 'home',
            'section_key' => 'hero',
            'title' => 'Hero Section',
            'order' => 1,
            'is_visible' => true,
        ]);

        $response = $this->post("/admin/cms/section/{$section->id}/block", [
            'title' => 'Block Title',
            'content' => str_repeat('Long content ', 2000), // > 20,000 characters
        ]);

        $response->assertSessionHasErrors(['content']);
    }

    public function test_contact_message_status_update_rejects_unallowed_status(): void
    {
        $this->actingAs($this->admin, 'admin');

        $message = ContactMessage::create([
            'name' => 'Inquirer',
            'email' => 'inq@example.com',
            'message' => 'Need info',
            'status' => 'new',
        ]);

        $response = $this->put("/admin/messages/{$message->id}", [
            'status' => 'invalid_unallowed_status',
        ]);

        $response->assertSessionHasErrors(['status']);
        $this->assertEquals('new', $message->fresh()->status);
    }

    public function test_registration_rejects_invalid_phone_and_excessive_password(): void
    {
        $response = $this->post('/signup', [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'phone' => 'abc-not-valid-phone',
            'password' => str_repeat('P', 256),
        ]);

        $response->assertSessionHasErrors(['phone', 'password']);
    }

    public function test_password_reset_rejects_invalid_pin_length(): void
    {
        $response = $this->post('/password/verify-pin', [
            'email' => 'test@example.com',
            'pin' => '123', // not 5 digits
        ]);

        $response->assertSessionHasErrors(['pin']);
    }

    public function test_team_creation_rejects_invalid_phone_and_invalid_schema(): void
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post('/admin/team', [
            'name' => 'Agent 007',
            'email' => 'invalid-email',
            'role_id' => 999999,
            'status' => 'not_a_valid_status',
            'phone' => 'call-me-maybe-invalid',
        ]);

        $response->assertSessionHasErrors([
            'email',
            'role_id',
            'status',
            'phone',
        ]);
    }
}
