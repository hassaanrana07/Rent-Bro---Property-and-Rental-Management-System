<?php

namespace App\Providers;

use App\Models\ContentSection;
use App\Models\SiteSetting;
use App\Services\AuthRateLimiter;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // Share CMS sections and settings with all views safely
        view()->composer('*', function ($view) {
            $sections = collect();
            $settings = collect([
                'site_name' => 'Rent-Bro',
                'meta_description' => 'Rent-Bro - Luxury Property and Rental Management System',
                'contact_email' => 'contact@rentbro.com',
                'contact_phone' => '+92 300 123-4567',
            ]);

            try {
                if (Schema::hasTable('content_sections')) {
                    $sections = ContentSection::with('blocks')->get()->keyBy('section_key');
                }
                if (Schema::hasTable('site_settings')) {
                    $dbSettings = SiteSetting::all()->mapWithKeys(function ($item) {
                        return [$item->key => $item->value];
                    });
                    $settings = $settings->merge($dbSettings);
                }
            } catch (\Throwable $e) {
                // Keep default fallbacks during migrations or CLI commands
            }

            $view->with('cms_sections', $sections);
            $view->with('site_settings', $settings);
        });
    }

    /**
     * Configure named rate limiters and authentication event listeners.
     */
    protected function configureRateLimiting(): void
    {
        // 1. Moderate limit for public browsing
        RateLimiter::for('public', function (Request $request) {
            $limit = (int) config('rate_limiting.public.per_minute', 60);

            return Limit::perMinute($limit)->by($request->ip());
        });

        // 2. Moderate limit for public form submissions (contact, newsletter, inquiries)
        RateLimiter::for('public-forms', function (Request $request) {
            $limit = (int) config('rate_limiting.public.forms_per_minute', 15);

            return Limit::perMinute($limit)->by($request->ip());
        });

        // 3. Looser limit for authenticated user & admin sessions
        RateLimiter::for('authenticated', function (Request $request) {
            $limit = (int) config('rate_limiting.authenticated.per_minute', 180);

            return Limit::perMinute($limit)->by($request->user()?->id ?: $request->ip());
        });

        // 4. API public rate limit
        RateLimiter::for('api-public', function (Request $request) {
            $limit = (int) config('rate_limiting.api.public_per_minute', 60);

            return Limit::perMinute($limit)->by($request->ip());
        });

        // 5. API authenticated rate limit
        RateLimiter::for('api-authenticated', function (Request $request) {
            $limit = (int) config('rate_limiting.api.authenticated_per_minute', 180);

            return Limit::perMinute($limit)->by($request->user()?->id ?: $request->ip());
        });

        // 6. Automatically clear authentication strikes on any successful login event
        Event::listen(Login::class, function (Login $event) {
            $identifier = $event->user->email ?? $event->user->phone ?? null;
            app(AuthRateLimiter::class)->clear((string) request()->ip(), $identifier);
        });
    }
}
