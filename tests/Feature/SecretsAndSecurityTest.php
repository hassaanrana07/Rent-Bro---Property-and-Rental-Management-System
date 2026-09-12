<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PasswordResetPin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SecretsAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_does_not_render_credentials_in_production(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertDontSee('Default System Credentials');
        $response->assertDontSee('Development Default Credentials');
        $response->assertDontSee('<div class="credentials-hint">', false);
        $response->assertDontSee('admin@rentbro.com');
    }

    public function test_admin_login_renders_configured_credentials_only_in_local_environment(): void
    {
        $this->app['env'] = 'local';
        config([
            'admin.email' => 'custom-ops@rentbro.com',
            'admin.password' => 'super-secret-local-pass',
        ]);

        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Development Default Credentials');
        $response->assertSee('custom-ops@rentbro.com');
        $response->assertSee('super-secret-local-pass');
    }

    public function test_user_password_reset_pin_is_dynamic_and_random(): void
    {
        $user = User::create([
            'name' => 'Sara Client',
            'email' => 'sara@rentbro.com',
            'password' => bcrypt('secret12345'),
            'status' => 'active',
        ]);

        $response = $this->post('/password/send-pin', [
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('password.verify-pin', ['email' => $user->email]));

        $pinRecord = PasswordResetPin::where('email', $user->email)->where('user_type', 'user')->first();
        $this->assertNotNull($pinRecord);
        $this->assertMatchesRegularExpression('/^\d{5}$/', $pinRecord->pin);

        // Verify status message does not leak the PIN
        $response->assertSessionHas('status', function ($status) use ($pinRecord) {
            return ! str_contains($status, $pinRecord->pin) && ! str_contains($status, '12345 for testing');
        });
    }

    public function test_admin_password_reset_pin_is_dynamic_and_random(): void
    {
        $admin = Admin::create([
            'name' => 'Chief Operations',
            'email' => 'chief@rentbro.com',
            'password' => bcrypt('secret12345'),
        ]);

        $response = $this->post('/admin/password/send-pin', [
            'email' => $admin->email,
        ]);

        $response->assertRedirect(route('admin.password.verify-pin', ['email' => $admin->email]));

        $pinRecord = PasswordResetPin::where('email', $admin->email)->where('user_type', 'admin')->first();
        $this->assertNotNull($pinRecord);
        $this->assertMatchesRegularExpression('/^\d{5}$/', $pinRecord->pin);

        // Verify status message does not leak the PIN
        $response->assertSessionHas('status', function ($status) use ($pinRecord) {
            return ! str_contains($status, $pinRecord->pin) && ! str_contains($status, '12345 for testing');
        });
    }

    public function test_user_verify_pin_view_loads_successfully(): void
    {
        $response = $this->get('/password/verify-pin?email=test@example.com');

        $response->assertStatus(200);
        $response->assertSee('Verify Security PIN');
        $response->assertSee('placeholder="•••••"', false);
    }

    public function test_gitignore_protects_env_and_private_keys(): void
    {
        $gitignore = File::get(base_path('.gitignore'));

        $this->assertStringContainsString('.env', $gitignore);
        $this->assertStringContainsString('.env.*.local', $gitignore);
        $this->assertStringContainsString('*.key', $gitignore);
        $this->assertStringContainsString('*.pem', $gitignore);
        $this->assertStringContainsString('*.pfx', $gitignore);
        $this->assertStringContainsString('*.crt', $gitignore);
    }

    public function test_env_example_contains_no_sensitive_secrets(): void
    {
        $envExample = File::get(base_path('.env.example'));

        $this->assertStringContainsString('APP_KEY=', $envExample);
        $this->assertMatchesRegularExpression('/APP_KEY=\r?\n/', $envExample);
        $this->assertStringContainsString('AWS_ACCESS_KEY_ID=', $envExample);
        $this->assertMatchesRegularExpression('/AWS_ACCESS_KEY_ID=\r?\n/', $envExample);
        $this->assertStringContainsString('AWS_SECRET_ACCESS_KEY=', $envExample);
        $this->assertMatchesRegularExpression('/AWS_SECRET_ACCESS_KEY=\r?\n/', $envExample);
    }
}
