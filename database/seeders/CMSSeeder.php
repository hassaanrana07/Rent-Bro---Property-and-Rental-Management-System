<?php

namespace Database\Seeders;

use App\Models\ContentSection;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CMSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Site Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'RentBro', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'support@rentbro.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+92 300 1234567', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Main Gulberg III, Lahore, Pakistan', 'group' => 'contact'],
            ['key' => 'currency', 'value' => '$', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2. Homepage Hero Section
        $hero = ContentSection::updateOrCreate(
            ['section_key' => 'home_hero'],
            [
                'page' => 'home',
                'title' => 'Find Your Perfect <span class="accent-text">Home</span> Today',
                'subtitle' => 'Premium rental properties in the heart of Pakistan. Experience a new standard of living with RentBro.',
                'order' => 1,
            ]
        );

        $hero->allBlocks()->create([
            'title' => 'Main Hero Image',
            'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80',
            'order' => 1,
        ]);

        // 3. Homepage Features
        $features = ContentSection::updateOrCreate(
            ['section_key' => 'home_features'],
            [
                'page' => 'home',
                'title' => 'Why Choose <span class="accent-text">RentBro</span>?',
                'subtitle' => 'We provide the most streamlined and secure rental experience for both tenants and landlords.',
                'order' => 2,
            ]
        );

        $featureBlocks = [
            [
                'title' => 'Verified Properties',
                'content' => 'Every listing on our platform undergoes a rigorous verification process to ensure transparency.',
                'link' => 'shield-check', // Using as icon name for now
            ],
            [
                'title' => 'Secure Payments',
                'content' => 'Integrated payment gateway for seamless and secure rent transactions via UPI, Card, or Bank.',
                'link' => 'credit-card',
            ],
            [
                'title' => 'Maintenance Support',
                'content' => '24/7 dedicated support for all your property maintenance needs with real-time tracking.',
                'link' => 'wrench',
            ],
        ];

        foreach ($featureBlocks as $index => $block) {
            $features->allBlocks()->create(array_merge($block, ['order' => $index + 1]));
        }

        // 4. Services Section
        $services = ContentSection::updateOrCreate(
            ['section_key' => 'home_services'],
            [
                'page' => 'home',
                'title' => 'Our Premium <span class="accent-text">Services</span>',
                'subtitle' => 'Professional property management solutions tailored to your unique needs.',
                'order' => 3,
            ]
        );

        $serviceBlocks = [
            [
                'title' => 'Property Listing',
                'content' => 'Reach thousands of verified tenants with our high-visibility listing platform.',
                'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'title' => 'Rent Collection',
                'content' => 'Automated rent collection and financial reporting for landlords.',
                'image' => 'https://images.unsplash.com/photo-1554224155-1696413575b9?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'title' => 'Tenant Vetting',
                'content' => 'Comprehensive background checks and verification for peace of mind.',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($serviceBlocks as $index => $block) {
            $services->allBlocks()->create(array_merge($block, ['order' => $index + 1]));
        }
    }
}
