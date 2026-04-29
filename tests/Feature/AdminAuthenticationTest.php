<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user for testing
        Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@rentbro.com',
            'password' => Hash::make('password'),
        ]);
    }

    /** @test */
    public function admin_can_view_login_page()
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.login');
    }

    /** @test */
    public function admin_can_login_with_correct_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@rentbro.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs(Admin::first(), 'admin');
    }

    /** @test */
    public function admin_cannot_login_with_incorrect_password()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@rentbro.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    /** @test */
    public function admin_cannot_login_with_nonexistent_email()
    {
        $response = $this->post('/admin/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    /** @test */
    public function authenticated_admin_can_access_dashboard()
    {
        $admin = Admin::first();

        $response = $this->actingAs($admin, 'admin')
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }

    /** @test */
    public function admin_can_logout()
    {
        $admin = Admin::first();

        $this->actingAs($admin, 'admin');

        $response = $this->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }

    /** @test */
    public function admin_guard_is_properly_configured()
    {
        $guardConfig = config('auth.guards.admin');

        $this->assertEquals('session', $guardConfig['driver']);
        $this->assertEquals('admins', $guardConfig['provider']);

        $providerConfig = config('auth.providers.admins');

        $this->assertEquals('eloquent', $providerConfig['driver']);
        $this->assertEquals(\App\Models\Admin::class, $providerConfig['model']);
    }

    /** @test */
    public function admin_password_is_properly_hashed()
    {
        $admin = Admin::first();

        $this->assertNotEquals('password', $admin->password);
        $this->assertTrue(Hash::check('password', $admin->password));
    }
}
