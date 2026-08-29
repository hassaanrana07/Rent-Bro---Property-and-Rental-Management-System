<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        // Share CMS sections and settings with all views safely
        view()->composer('*', function ($view) {
            $sections = collect();
            $settings = collect([
                'site_name' => 'Rent-Bro',
                'meta_description' => 'Rent-Bro - Luxury Property and Rental Management System',
                'contact_email' => 'contact@rentbro.com',
                'contact_phone' => '+1 (800) 555-LUXE',
            ]);

            try {
                if (Schema::hasTable('content_sections')) {
                    $sections = \App\Models\ContentSection::with('blocks')->get()->keyBy('section_key');
                }
                if (Schema::hasTable('site_settings')) {
                    $dbSettings = \App\Models\SiteSetting::all()->mapWithKeys(function ($item) {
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
}
