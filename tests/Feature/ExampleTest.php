<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Property;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public pages return successful responses.
     */
    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_properties_catalog_returns_successful_response(): void
    {
        $response = $this->get('/properties');
        $response->assertStatus(200);
    }

    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_services_page_returns_successful_response(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);
    }

    public function test_contact_page_returns_successful_response(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_admin_login_returns_successful_response(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    public function test_admin_panel_pages_accessible_by_authenticated_admin(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'testadmin@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($admin, 'admin');

        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/team')->assertStatus(200);
        $this->get('/admin/properties')->assertStatus(200);
        $this->get('/admin/payments')->assertStatus(200);
        $this->get('/admin/inquiries')->assertStatus(200);
    }

    public function test_admin_can_create_payment_without_lease_id(): void
    {
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin_payment@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $property = Property::create([
            'name' => 'Test Estate',
            'address' => '123 Main Blvd, Gulberg III',
            'city' => 'Lahore',
            'type' => 'Buy',
            'floors' => 2,
            'property_type' => 'Residential',
            'status' => 'active',
            'area_unit' => 'Kanal',
            'kitchens' => 2,
            'price' => 10000000,
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->post('/admin/payments', [
            'property_id' => $property->id,
            'payer_name' => 'Hamdan',
            'amount' => 250000,
            'payment_date' => '2026-09-08',
            'method' => 'Online Gateway',
            'status' => 'Received',
        ]);

        $response->assertRedirect('/admin/payments');
        $this->assertDatabaseHas('payments', [
            'property_id' => $property->id,
            'payer_name' => 'Hamdan',
            'lease_id' => null,
            'amount' => 250000,
        ]);
    }

    public function test_admin_can_view_property_dossier(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Dossier',
            'email' => 'admin_dossier@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $property = Property::create([
            'name' => 'Al-Miraj Penthouse',
            'address' => 'Sector F-7/2',
            'city' => 'Islamabad',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 45000000,
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get('/admin/properties/'.$property->id);
        $response->assertStatus(200);
        $response->assertSee('Al-Miraj Penthouse');
        $response->assertSee('Sector F-7/2');
    }

    public function test_admin_can_record_sale_and_update_property_status(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Sales',
            'email' => 'admin_sales@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $property = Property::create([
            'name' => 'Royal Heights Villa',
            'address' => 'DHA Phase 5',
            'city' => 'Lahore',
            'type' => 'Buy',
            'status' => 'available',
            'price' => 65000000,
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->post('/admin/sales', [
            'property_id' => $property->id,
            'buyer_name' => 'Tariq Mehmood',
            'buyer_email' => 'tariq@example.com',
            'buyer_phone' => '+923001234567',
            'final_sale_price' => 62000000,
            'sale_date' => '2026-09-11',
            'notes' => 'Full payment received via bank transfer.',
        ]);

        $response->assertRedirect('/admin/sales');

        // Verify sale record exists with both original and final prices
        $this->assertDatabaseHas('sales', [
            'property_id' => $property->id,
            'buyer_name' => 'Tariq Mehmood',
            'original_price' => 65000000,
            'final_sale_price' => 62000000,
        ]);

        // Verify property status was marked as Sold and listed price was preserved
        $property->refresh();
        $this->assertEquals('Sold', $property->status);
        $this->assertEquals(65000000, (float) $property->price);
    }

    public function test_sold_property_protects_buyer_privacy_on_storefront(): void
    {
        $property = Property::create([
            'name' => 'Sunset Ridge Estate',
            'address' => 'Bahria Town',
            'city' => 'Rawalpindi',
            'type' => 'Buy',
            'status' => 'Sold',
            'price' => 38000000,
        ]);

        Sale::create([
            'property_id' => $property->id,
            'original_price' => 38000000,
            'final_sale_price' => 37000000,
            'sale_date' => '2026-09-10',
            'buyer_name' => 'Private Buyer Confidential',
            'buyer_email' => 'private@confidential.com',
            'buyer_phone' => '+923119876543',
        ]);

        // Public page must show SOLD badge and NO buyer details
        $response = $this->get('/properties/'.$property->id);
        $response->assertStatus(200);
        $response->assertSee('SOLD');
        $response->assertDontSee('Private Buyer Confidential');
        $response->assertDontSee('private@confidential.com');
        $response->assertDontSee('+923119876543');
    }

    public function test_admin_properties_filters_work_dynamically(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Filters',
            'email' => 'admin_filters@rentbro.com',
            'password' => bcrypt('password'),
        ]);

        $p1 = Property::create([
            'name' => 'Emerald Heights Villa',
            'address' => 'Sector F-6/1',
            'city' => 'Islamabad',
            'type' => 'Buy',
            'category' => 'Villa',
            'status' => 'available',
            'price' => 50000000,
        ]);

        $p2 = Property::create([
            'name' => 'Sapphire Tower Apartment',
            'address' => 'Gulberg III',
            'city' => 'Lahore',
            'type' => 'Rent',
            'category' => 'Apartment',
            'status' => 'Sold',
            'price' => 200000,
        ]);

        $this->actingAs($admin, 'admin');

        // Test filter by sold status
        $resSold = $this->get('/admin/properties?sold=sold');
        $resSold->assertStatus(200);
        $resSold->assertSee('Sapphire Tower Apartment');
        $resSold->assertDontSee('Emerald Heights Villa');

        // Test filter by not_sold
        $resNotSold = $this->get('/admin/properties?sold=not_sold');
        $resNotSold->assertStatus(200);
        $resNotSold->assertSee('Emerald Heights Villa');
        $resNotSold->assertDontSee('Sapphire Tower Apartment');

        // Test filter by location
        $resCity = $this->get('/admin/properties?city=Islamabad');
        $resCity->assertStatus(200);
        $resCity->assertSee('Emerald Heights Villa');
        $resCity->assertDontSee('Sapphire Tower Apartment');

        // Test keyword search
        $resSearch = $this->get('/admin/properties?search=Emerald');
        $resSearch->assertStatus(200);
        $resSearch->assertSee('Emerald Heights Villa');
        $resSearch->assertDontSee('Sapphire Tower Apartment');
    }

    public function test_faqs_and_terms_support_pages_render_successfully(): void
    {
        $resFaq = $this->get('/faqs');
        $resFaq->assertStatus(200);
        $resFaq->assertSee('Frequently Asked Questions');

        $resTerms = $this->get('/terms');
        $resTerms->assertStatus(200);
        $resTerms->assertSee('Terms & Conditions');
        $resTerms->assertSee('Introduction & Acceptance');
    }

    public function test_public_properties_catalog_filters_do_not_contain_manager_or_min_max_price(): void
    {
        $response = $this->get('/properties');
        $response->assertStatus(200);
        $response->assertDontSee('By Manager');
        $response->assertDontSee('Min Price');
        $response->assertDontSee('Max Price');
        $response->assertSee('name="search"', false);
        $response->assertSee('name="property_type"', false);
        $response->assertSee('name="transaction_type"', false);
        $response->assertSee('name="location"', false);
        $response->assertSee('name="status"', false);
    }
}
