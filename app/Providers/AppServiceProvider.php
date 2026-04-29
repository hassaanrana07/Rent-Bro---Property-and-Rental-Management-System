<?php

namespace App\Providers;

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
        // Share CMS sections and settings with all views
        view()->composer('*', function ($view) {
            $sections = \App\Models\ContentSection::with('blocks')->get()->keyBy('section_key');
            $settings = \App\Models\SiteSetting::all()->mapWithKeys(function ($item) {
                return [$item->key => $item->value];
            });

            $view->with('cms_sections', $sections);
            $view->with('site_settings', $settings);
        });
    }
}
