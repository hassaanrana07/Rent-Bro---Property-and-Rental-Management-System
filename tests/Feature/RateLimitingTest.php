<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PasswordResetPin;
use App\Models\User;
use App\Services\AuthRateLimiter;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Clear cache and rate limiters between tests
        Cache::flush();
        RateLimiter::clear('public');
        RateLimiter::clear('public-forms');
        RateLimiter::clear('authenticated');
        RateLimiter::clear('api-public');
        RateLimiter::clear('api-authenticated');

        $this->admin = Admin::create([
            'name' => 'Sec Admin',
            'email' => 'admin_sec@rentbro.com',
            'password' => bcrypt('AdminPassword123!'),
        ]);

        $this->user = User::create([
            'name' => 'Sec User',
            'email' => 'user_sec@rentbro.com',
            'phone' => '+923001112233',
            'password' => bcrypt('UserPassword123!'),
            'status' => 'active',
        ]);
    }

    public function test_all_rate_limiting_thresholds_are_configurable(): void
    {
        $this->assertIsInt(config('rate_limiting.auth.ip_max_attempts'));
        $this->assertIsInt(config('rate_limiting.auth.account_max_attempts'));
        $this->assertIsInt(config('rate_limiting.auth.base_delay_seconds'));
        $this->assertIsInt(config('rate_limiting.auth.max_delay_seconds'));
        $this->assertIsInt(config('rate_limiting.auth.decay_minutes'));
        $this->assertIsNumeric(config('rate_limiting.auth.exponential_factor'));

        $this->assertIsInt(config('rate_limiting.public.per_minute'));
        $this->assertIsInt(config('rate_limiting.public.forms_per_minute'));
        $this->assertIsInt(config('rate_limiting.authenticated.per_minute'));
        $this->assertIsInt(config('rate_limiting.api.public_per_minute'));
        $this->assertIsInt(config('rate_limiting.api.authenticated_per_minute'));
    }

    public function test_public_routes_enforce_moderate_rate_limits(): void
    {
        config(['rate_limiting.public.per_minute' => 3]);

        // First 3 requests should succeed
        for ($i = 0; $i < 3; $i++) {
            $response = $this->get(route('home'));
            $response->assertStatus(200);
        }

        // 4th request must be throttled with HTTP 429
        $throttled = $this->get(route('home'));
        $throttled->assertStatus(429);
        $this->assertTrue($throttled->headers->has('Retry-After'));
    }

    public function test_public_form_routes_enforce_stricter_moderate_limits(): void
    {
        config(['rate_limiting.public.forms_per_minute' => 2]);

        for ($i = 0; $i < 2; $i++) {
            $response = $this->post(route('contact.submit'), [
                'name' => 'Visitor',
                'email' => 'visitor@test.com',
                'subject' => 'Inquiry',
                'message' => 'Hello team',
            ]);
            $this->assertNotEquals(429, $response->status());
        }

        // 3rd attempt exceeds forms threshold
        $throttled = $this->post(route('contact.submit'), [
            'name' => 'Visitor',
            'email' => 'visitor@test.com',
            'subject' => 'Inquiry',
            'message' => 'Hello team',
        ]);
        $throttled->assertStatus(429);
        $this->assertTrue($throttled->headers->has('Retry-After'));
    }

    public function test_authenticated_routes_allow_looser_limits(): void
    {
        config(['rate_limiting.authenticated.per_minute' => 5]);

        $this->actingAs($this->admin, 'admin');

        for ($i = 0; $i < 5; $i++) {
            $response = $this->get(route('admin.dashboard'));
            $response->assertStatus(200);
        }

        $throttled = $this->get(route('admin.dashboard'));
        $throttled->assertStatus(429);
    }

    public function test_auth_routes_enforce_per_account_exponential_backoff(): void
    {
        config([
            'rate_limiting.auth.account_max_attempts' => 3,
            'rate_limiting.auth.base_delay_seconds' => 10,
            'rate_limiting.auth.exponential_factor' => 2.0,
            'rate_limiting.auth.max_delay_seconds' => 120,
        ]);

        $targetAccount = 'victim_user@rentbro.com';

        // Attempts 1, 2, 3: Should fail credential check normally without 429
        for ($i = 1; $i <= 3; $i++) {
            $response = $this->post(route('login'), [
                'login' => $targetAccount,
                'password' => 'WrongPassword!',
            ]);
            $response->assertStatus(302);
            $response->assertSessionHasErrors('login');
        }

        // 4th attempt causes threshold breach (3 allowed, 4th triggers exponential backoff: 10 * 2^0 = 10s)
        $throttled = $this->post(route('login'), [
            'login' => $targetAccount,
            'password' => 'WrongPassword!',
        ]);

        $throttled->assertStatus(429);
        $this->assertTrue($throttled->headers->has('Retry-After'));
        $retryAfter = (int) $throttled->headers->get('Retry-After');
        $this->assertGreaterThanOrEqual(1, $retryAfter);
        $this->assertLessThanOrEqual(10, $retryAfter);
    }

    public function test_auth_routes_exponential_delay_scales_with_consecutive_failures(): void
    {
        config([
            'rate_limiting.auth.account_max_attempts' => 2,
            'rate_limiting.auth.base_delay_seconds' => 10,
            'rate_limiting.auth.exponential_factor' => 2.0,
            'rate_limiting.auth.max_delay_seconds' => 300,
        ]);

        $service = app(AuthRateLimiter::class);
        $ip = '203.0.113.55';
        $account = 'scaling_test@rentbro.com';

        // Failure 1: allowed (strike 1 < 2)
        $f1 = $service->recordFailure($ip, $account);
        $this->assertEquals(0, $f1['backoff_seconds']);
        $this->assertFalse($service->isBlocked($ip, $account));

        // Failure 2: reaches threshold 2 -> delay = 10 * 2^0 = 10s
        $f2 = $service->recordFailure($ip, $account);
        $this->assertEquals(10, $f2['backoff_seconds']);
        $this->assertTrue($service->isBlocked($ip, $account));

        // Failure 3: 1st subsequent excessive strike (exponent 1) -> delay = 10 * 2^1 = 20s
        $f3 = $service->recordFailure($ip, $account);
        $this->assertEquals(20, $f3['backoff_seconds']);

        // Failure 4: 2nd subsequent excessive strike (exponent 2) -> delay = 10 * 2^2 = 40s
        $f4 = $service->recordFailure($ip, $account);
        $this->assertEquals(40, $f4['backoff_seconds']);

        // Failure 5: 3rd subsequent excessive strike (exponent 3) -> delay = 10 * 2^3 = 80s
        $f5 = $service->recordFailure($ip, $account);
        $this->assertEquals(80, $f5['backoff_seconds']);
    }

    public function test_auth_routes_enforce_per_ip_exponential_backoff_across_different_accounts(): void
    {
        config([
            'rate_limiting.auth.ip_max_attempts' => 3,
            'rate_limiting.auth.base_delay_seconds' => 15,
            'rate_limiting.auth.exponential_factor' => 2.0,
        ]);

        $ip = '198.51.100.42';

        // Attacker attempts 3 different accounts from the same IP
        for ($i = 1; $i <= 3; $i++) {
            $response = $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->post(route('login'), [
                    'login' => "target_account_{$i}@rentbro.com",
                    'password' => 'WrongPassword!',
                ]);
            $response->assertStatus(302);
        }

        // 4th attempt from this IP with a brand new account MUST be throttled
        $throttled = $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->post(route('login'), [
                'login' => 'fresh_account@rentbro.com',
                'password' => 'WrongPassword!',
            ]);

        $throttled->assertStatus(429);
        $this->assertTrue($throttled->headers->has('Retry-After'));
    }

    public function test_successful_authentication_clears_exponential_backoff(): void
    {
        $service = app(AuthRateLimiter::class);
        $ip = '127.0.0.1';
        $account = $this->user->email;

        // Accumulate 3 failures
        $service->recordFailure($ip, $account);
        $service->recordFailure($ip, $account);
        $service->recordFailure($ip, $account);

        $strikesBefore = $service->getStrikes($ip, $account);
        $this->assertGreaterThan(0, $strikesBefore['account']);

        // Perform valid login
        $response = $this->post(route('login'), [
            'login' => $this->user->email,
            'password' => 'UserPassword123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($this->user, 'web');

        // Verify rate limiter was cleared
        $strikesAfter = $service->getStrikes($ip, $account);
        $this->assertEquals(0, $strikesAfter['account']);
        $this->assertFalse($service->isBlocked($ip, $account));
    }

    public function test_password_reset_pin_verification_protected_by_exponential_backoff(): void
    {
        config([
            'rate_limiting.auth.account_max_attempts' => 2,
            'rate_limiting.auth.base_delay_seconds' => 15,
        ]);

        PasswordResetPin::create([
            'email' => $this->user->email,
            'pin' => '99999',
            'user_type' => 'user',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // 2 bad PIN attempts allowed
        for ($i = 0; $i < 2; $i++) {
            $res = $this->post(route('password.verify-pin.submit'), [
                'email' => $this->user->email,
                'pin' => '11111',
            ]);
            $res->assertSessionHasErrors('pin');
        }

        // 3rd attempt is throttled
        $throttled = $this->post(route('password.verify-pin.submit'), [
            'email' => $this->user->email,
            'pin' => '11111',
        ]);

        $throttled->assertStatus(429);
    }

    public function test_api_auth_rate_limiting_returns_json_with_retry_after(): void
    {
        config([
            'rate_limiting.auth.account_max_attempts' => 2,
            'rate_limiting.auth.base_delay_seconds' => 20,
        ]);

        $target = 'api_target@rentbro.com';

        // 2 failed API login attempts
        for ($i = 0; $i < 2; $i++) {
            $res = $this->postJson('/api/auth/login', [
                'login' => $target,
                'password' => 'WrongPass',
            ]);
            $this->assertNotEquals(429, $res->status());
        }

        // 3rd attempt is throttled and returns JSON
        $throttled = $this->postJson('/api/auth/login', [
            'login' => $target,
            'password' => 'WrongPass',
        ]);

        $throttled->assertStatus(429);
        $throttled->assertJsonStructure([
            'message',
            'retry_after',
        ]);
        $this->assertTrue($throttled->headers->has('Retry-After'));
    }
}
