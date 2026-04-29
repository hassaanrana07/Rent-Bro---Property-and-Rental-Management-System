<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\ContentSection;
use Illuminate\Database\Seeder;

class ComprehensiveCMSSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        ContentSection::query()->delete();

        // HOME PAGE
        $this->seedHomePage();

        // ABOUT PAGE
        $this->seedAboutPage();

        // PROPERTIES PAGE
        $this->seedPropertiesPage();

        // SERVICES PAGE
        $this->seedServicesPage();

        // CONTACT PAGE
        $this->seedContactPage();

        // HELP CENTER PAGE
        $this->seedHelpCenterPage();

        // PRIVACY POLICY PAGE
        $this->seedPrivacyPolicyPage();

        // TERMS OF SERVICE PAGE
        $this->seedTermsOfServicePage();

        // FAQS PAGE
        $this->seedFAQsPage();

        // SECURITY PAGE
        $this->seedSecurityPage();
    }

    private function seedHomePage()
    {
        // Hero Section
        $hero = ContentSection::create([
            'page' => 'home',
            'section_key' => 'hero',
            'title' => 'Find Your Perfect <span class="accent-text">Home</span> Today',
            'subtitle' => 'Premium rental properties in the heart of Pakistan',
            'order' => 1,
            'is_visible' => true
        ]);

        $hero->allBlocks()->create([
            'title' => 'Hero Background',
            'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750',
            'order' => 1,
            'is_visible' => true
        ]);

        // Search Bar Section
        $search = ContentSection::create([
            'page' => 'home',
            'section_key' => 'search_bar',
            'title' => 'Property Search',
            'subtitle' => 'Find your ideal property',
            'order' => 2,
            'is_visible' => true
        ]);

        $search->allBlocks()->createMany([
            ['title' => 'Search Placeholder', 'content' => 'Search City, Locality or Landmark', 'order' => 1, 'is_visible' => true],
            ['title' => 'Search Button', 'content' => 'Search', 'order' => 2, 'is_visible' => true],
        ]);

        // Features Section
        $features = ContentSection::create([
            'page' => 'home',
            'section_key' => 'features',
            'title' => 'Why Choose <span class="accent-text">Rent Pro</span>?',
            'subtitle' => 'Experience the best in property rental management',
            'order' => 3,
            'is_visible' => true
        ]);

        $features->allBlocks()->createMany([
            ['title' => 'Verified Properties', 'subtitle' => 'shield-check', 'content' => 'All properties verified and inspected', 'order' => 1, 'is_visible' => true],
            ['title' => 'Secure Payments', 'subtitle' => 'credit-card', 'content' => 'Safe and encrypted payment processing', 'order' => 2, 'is_visible' => true],
            ['title' => '24/7 Support', 'subtitle' => 'headphones', 'content' => 'Round the clock customer support', 'order' => 3, 'is_visible' => true],
        ]);

        // Categories Section
        $categories = ContentSection::create([
            'page' => 'home',
            'section_key' => 'categories',
            'title' => 'Explore <span class="accent-text">Categories</span>',
            'subtitle' => 'Tailored living spaces for every lifestyle',
            'order' => 4,
            'is_visible' => true
        ]);

        $categories->allBlocks()->createMany([
            ['title' => 'Luxury Villas', 'content' => 'Luxury Villas', 'image' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=800&q=80', 'order' => 1, 'is_visible' => true],
            ['title' => 'Modern Apartments', 'content' => 'Modern Apartments', 'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80', 'order' => 2, 'is_visible' => true],
            ['title' => 'Budget PG', 'content' => 'Budget PG', 'image' => 'https://plus.unsplash.com/premium_photo-1689609950112-d66095626efb?w=500&auto=format&fit=crop&q=60', 'order' => 3, 'is_visible' => true],
            ['title' => 'Office Spaces', 'content' => 'Office Spaces', 'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=80', 'order' => 4, 'is_visible' => true],
            ['title' => 'Studio Apartments', 'content' => 'Studio Apartments', 'image' => 'https://images.unsplash.com/photo-1536376074432-cd2da43e6205?auto=format&fit=crop&w=800&q=80', 'order' => 5, 'is_visible' => true],
            ['title' => 'Commercial Plots', 'content' => 'Commercial Plots', 'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80', 'order' => 6, 'is_visible' => true],
        ]);

        // New Listings Section
        $listings = ContentSection::create([
            'page' => 'home',
            'section_key' => 'listings',
            'title' => 'Fresh <span class="accent-text">Listings</span>',
            'subtitle' => 'Hand-picked properties just for you',
            'order' => 5,
            'is_visible' => true
        ]);

        $listings->allBlocks()->createMany([
            ['title' => 'Skyline Penthouse', 'subtitle' => 'Gulberg, Lahore', 'content' => 'PKR 1,20,000 | 3 Beds | 4 Baths | 2400 sqft', 'image' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=500&auto=format&fit=crop&q=60', 'order' => 1, 'is_visible' => true],
            ['title' => 'Silver Oak Villa', 'subtitle' => 'DHA Phase 6, Karachi', 'content' => 'PKR 80,000 | 4 Beds | 4 Baths | 3200 sqft', 'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80', 'order' => 2, 'is_visible' => true],
            ['title' => 'Modern Studio', 'subtitle' => 'Blue Area, Islamabad', 'content' => 'PKR 45,000 | 1 Bed | 1 Bath | 650 sqft', 'image' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=800&q=80', 'order' => 3, 'is_visible' => true],
        ]);

        // Services Section (5 boxes - added 2 more)
        $services = ContentSection::create([
            'page' => 'home',
            'section_key' => 'home_services',
            'title' => 'Professional <span class="accent-text">Services</span>',
            'subtitle' => 'We manage your property, you collect the rent.',
            'order' => 6,
            'is_visible' => true
        ]);

        $services->allBlocks()->createMany([
            ['title' => 'Property Listing', 'content' => 'Professional photography and wide-reach marketing to ensure high occupancy.', 'image' => 'https://images.unsplash.com/photo-1554469384-e58fac16e23a?auto=format&fit=crop&w=400&q=80', 'order' => 1, 'is_visible' => true],
            ['title' => 'Rent Collection', 'content' => 'Automated rent collection and financial reporting for landlords.', 'image' => 'https://images.unsplash.com/photo-1554224155-1696413575b9?auto=format&fit=crop&w=800&q=80', 'order' => 2, 'is_visible' => true],
            ['title' => 'Tenant Vetting', 'content' => 'Comprehensive background checks and verification for peace of mind.', 'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=800&q=80', 'order' => 3, 'is_visible' => true],
            ['title' => 'Maintenance Support', 'content' => '24/7 property maintenance and repair services with real-time tracking.', 'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=800&q=80', 'order' => 4, 'is_visible' => true],
            ['title' => 'Legal Assistance', 'content' => 'Expert legal support for rental agreements and dispute resolution.', 'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=800&q=80', 'order' => 5, 'is_visible' => true],
        ]);

        // Testimonials Section
        $testimonials = ContentSection::create([
            'page' => 'home',
            'section_key' => 'testimonials',
            'title' => 'What Our <span class="accent-text">Community</span> Says',
            'subtitle' => 'Join 10,000+ satisfied users across Pakistan',
            'order' => 7,
            'is_visible' => true
        ]);

        $testimonials->allBlocks()->createMany([
            ['title' => 'Ahmed Khan', 'subtitle' => 'Tenant', 'content' => 'Found a beautiful apartment in Lahore within 2 days. The digital agreement process was incredibly smooth!', 'image' => 'https://randomuser.me/api/portraits/men/44.jpg', 'order' => 1, 'is_visible' => true],
            ['title' => 'Sara Malik', 'subtitle' => 'Property Owner', 'content' => 'Rent Pro handles everything for my three properties in Islamabad. I just receive my rent on the 5th of every month.', 'image' => 'https://randomuser.me/api/portraits/women/32.jpg', 'order' => 2, 'is_visible' => true],
            ['title' => 'Bilal Sheikh', 'subtitle' => 'Software Engineer', 'content' => 'The zero brokerage model is a game changer in Karachi. The maintenance team responded to my plumbing issue in 2 hours!', 'image' => 'https://randomuser.me/api/portraits/men/46.jpg', 'order' => 3, 'is_visible' => true],
        ]);

        // Payments Section
        $payments = ContentSection::create([
            'page' => 'home',
            'section_key' => 'payments',
            'title' => 'Fast <span class="accent-text">Secure</span> and Convenient Payments',
            'subtitle' => 'Supporting all major Pakistani payment methods for a hassle-free experience',
            'order' => 8,
            'is_visible' => true
        ]);

        $payments->allBlocks()->createMany([
            ['title' => 'HBL', 'image' => 'https://upload.wikimedia.org/wikipedia/en/thumb/5/5e/HBL_Logo.svg/1200px-HBL_Logo.svg.png', 'order' => 1, 'is_visible' => true],
            ['title' => 'UBL', 'image' => 'https://upload.wikimedia.org/wikipedia/en/thumb/3/3d/United_Bank_Limited_logo.svg/1200px-United_Bank_Limited_logo.svg.png', 'order' => 2, 'is_visible' => true],
            ['title' => 'Meezan Bank', 'image' => 'https://upload.wikimedia.org/wikipedia/en/thumb/c/ca/Meezan_Bank_Logo.svg/1200px-Meezan_Bank_Logo.svg.png', 'order' => 3, 'is_visible' => true],
            ['title' => 'Bank Alfalah', 'image' => 'https://upload.wikimedia.org/wikipedia/en/thumb/1/1a/Bank_Alfalah_logo.svg/1200px-Bank_Alfalah_logo.svg.png', 'order' => 4, 'is_visible' => true],
            ['title' => 'Google Pay', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/a/a2/Google_Pay_Logo_%282020%29.svg', 'order' => 5, 'is_visible' => true],
        ]);
    }

    private function seedAboutPage()
    {
        $about = ContentSection::create([
            'page' => 'about',
            'section_key' => 'about_hero',
            'title' => 'Our <span class="accent-text">Story</span>',
            'subtitle' => 'Bringing transparency, honesty, and ease to the property rental market since 2024.',
            'order' => 1,
            'is_visible' => true
        ]);

        $mission = ContentSection::create([
            'page' => 'about',
            'section_key' => 'mission',
            'title' => 'Who is <span class="accent-text">Rent Pro?</span>',
            'subtitle' => 'Rent Pro is not just another property portal. We are a team of tech enthusiasts and real estate experts.',
            'order' => 2,
            'is_visible' => true
        ]);

        $mission->allBlocks()->create([
            'title' => 'Main Description',
            'content' => 'Our platform was born out of the frustration of endless site visits, hidden charges, and unsecured deposits.',
            'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
            'order' => 1,
            'is_visible' => true
        ]);

        // About Stats
        $stats = ContentSection::create([
            'page' => 'about',
            'section_key' => 'about_stats',
            'title' => 'Our Impact',
            'order' => 3,
            'is_visible' => true
        ]);

        $stats->allBlocks()->createMany([
            ['title' => '5000+', 'subtitle' => 'Verified Properties', 'link' => 'building-2', 'order' => 1, 'is_visible' => true],
            ['title' => '2000+', 'subtitle' => 'Happy Tenants', 'link' => 'users', 'order' => 2, 'is_visible' => true],
        ]);

        // Core Values
        $values = ContentSection::create([
            'page' => 'about',
            'section_key' => 'core_values',
            'title' => 'Our <span class="accent-text">Core Values</span>',
            'subtitle' => 'The foundation of everything we do at Rent Pro',
            'order' => 4,
            'is_visible' => true
        ]);

        $values->allBlocks()->createMany([
            ['title' => 'Transparency First', 'subtitle' => 'eye', 'content' => 'No hidden fees, no brokerage drama. Every charge is listed upfront.', 'order' => 1, 'is_visible' => true],
            ['title' => 'Verified Only', 'subtitle' => 'check-circle', 'content' => 'Our team physically visits and verifies 100% of the properties listed.', 'order' => 2, 'is_visible' => true],
            ['title' => 'Customer Centric', 'subtitle' => 'heart', 'content' => 'From viewing to move-in and beyond, our dedicated relationship managers are here to help.', 'order' => 3, 'is_visible' => true],
        ]);

        // CTA Section
        $cta = ContentSection::create([
            'page' => 'about',
            'section_key' => 'cta',
            'title' => 'Ready to find your <span style="color: #0F0F0F;">ideal home?</span>',
            'subtitle' => 'Join thousands of tenants who have found their perfect place with Rent Pro.',
            'order' => 5,
            'is_visible' => true
        ]);

        $cta->allBlocks()->create([
            'title' => 'Browse Properties',
            'link' => '/properties',
            'order' => 1,
            'is_visible' => true
        ]);
    }

    private function seedPropertiesPage()
    {
        $properties = ContentSection::create([
            'page' => 'properties',
            'section_key' => 'properties_hero',
            'title' => 'Browse Our <span class="accent-text">Properties</span>',
            'subtitle' => 'Find your perfect rental home from our curated collection',
            'order' => 1,
            'is_visible' => true
        ]);
    }

    private function seedServicesPage()
    {
        $services = ContentSection::create([
            'page' => 'services',
            'section_key' => 'services_hero',
            'title' => 'Our <span class="accent-text">Services</span>',
            'subtitle' => 'Comprehensive property management solutions',
            'order' => 1,
            'is_visible' => true
        ]);

        $servicesList = ContentSection::create([
            'page' => 'services',
            'section_key' => 'services_list',
            'title' => 'What We Offer',
            'subtitle' => 'Professional services for landlords and tenants',
            'order' => 2,
            'is_visible' => true
        ]);

        $servicesList->allBlocks()->createMany([
            ['title' => 'Property Listing', 'subtitle' => 'home', 'content' => 'List your property and reach thousands of tenants', 'order' => 1, 'is_visible' => true],
            ['title' => 'Tenant Screening', 'subtitle' => 'users', 'content' => 'Comprehensive background checks', 'order' => 2, 'is_visible' => true],
            ['title' => 'Maintenance', 'subtitle' => 'wrench', 'content' => '24/7 maintenance support', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedContactPage()
    {
        $contact = ContentSection::create([
            'page' => 'contact',
            'section_key' => 'contact_hero',
            'title' => 'Get In <span class="accent-text">Touch</span>',
            'subtitle' => 'We\'re here to help you with any questions',
            'order' => 1,
            'is_visible' => true
        ]);

        $contactInfo = ContentSection::create([
            'page' => 'contact',
            'section_key' => 'contact_info',
            'title' => 'Contact Information',
            'subtitle' => 'Reach us through any of these channels',
            'order' => 2,
            'is_visible' => true
        ]);

        $contactInfo->allBlocks()->createMany([
            ['title' => 'Email', 'subtitle' => 'mail', 'content' => 'support@Rent Pro.com', 'link' => 'mailto:support@Rent Pro.com', 'order' => 1, 'is_visible' => true],
            ['title' => 'Phone', 'subtitle' => 'phone', 'content' => '+92 300 1234567', 'link' => 'tel:+923001234567', 'order' => 2, 'is_visible' => true],
            ['title' => 'Address', 'subtitle' => 'map-pin', 'content' => 'Main Gulberg III, Lahore, Pakistan', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedHelpCenterPage()
    {
        $help = ContentSection::create([
            'page' => 'help',
            'section_key' => 'help_hero',
            'title' => 'Help <span class="accent-text">Center</span>',
            'subtitle' => 'Find answers to common questions',
            'order' => 1,
            'is_visible' => true
        ]);

        $topics = ContentSection::create([
            'page' => 'help',
            'section_key' => 'help_topics',
            'title' => 'Browse Topics',
            'subtitle' => 'Select a category to learn more',
            'order' => 2,
            'is_visible' => true
        ]);

        $topics->allBlocks()->createMany([
            ['title' => 'Getting Started', 'subtitle' => 'rocket', 'content' => 'Learn the basics of using Rent Pro', 'order' => 1, 'is_visible' => true],
            ['title' => 'Account Management', 'subtitle' => 'user', 'content' => 'Manage your account settings', 'order' => 2, 'is_visible' => true],
            ['title' => 'Payments', 'subtitle' => 'credit-card', 'content' => 'Understanding payments and billing', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedPrivacyPolicyPage()
    {
        $privacy = ContentSection::create([
            'page' => 'privacy',
            'section_key' => 'privacy_hero',
            'title' => 'Privacy <span class="accent-text">Policy</span>',
            'subtitle' => 'How we protect and use your information',
            'order' => 1,
            'is_visible' => true
        ]);

        $sections = ContentSection::create([
            'page' => 'privacy',
            'section_key' => 'privacy_sections',
            'title' => 'Privacy Policy Details',
            'order' => 2,
            'is_visible' => true
        ]);

        $sections->allBlocks()->createMany([
            ['title' => 'Information Collection', 'content' => 'We collect information you provide directly to us when using our services.', 'order' => 1, 'is_visible' => true],
            ['title' => 'Data Usage', 'content' => 'Your data is used to provide and improve our services.', 'order' => 2, 'is_visible' => true],
            ['title' => 'Data Protection', 'content' => 'We implement security measures to protect your personal information.', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedTermsOfServicePage()
    {
        $terms = ContentSection::create([
            'page' => 'terms',
            'section_key' => 'terms_hero',
            'title' => 'Terms of <span class="accent-text">Service</span>',
            'subtitle' => 'Please read these terms carefully before using our service',
            'order' => 1,
            'is_visible' => true
        ]);

        $sections = ContentSection::create([
            'page' => 'terms',
            'section_key' => 'terms_sections',
            'title' => 'Terms and Conditions',
            'order' => 2,
            'is_visible' => true
        ]);

        $sections->allBlocks()->createMany([
            ['title' => 'Acceptance of Terms', 'content' => 'By accessing our service, you agree to be bound by these terms.', 'order' => 1, 'is_visible' => true],
            ['title' => 'User Responsibilities', 'content' => 'You are responsible for maintaining the confidentiality of your account.', 'order' => 2, 'is_visible' => true],
            ['title' => 'Service Modifications', 'content' => 'We reserve the right to modify or discontinue the service at any time.', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedFAQsPage()
    {
        $faqs = ContentSection::create([
            'page' => 'faqs',
            'section_key' => 'faqs_hero',
            'title' => 'Frequently Asked <span class="accent-text">Questions</span>',
            'subtitle' => 'Quick answers to common questions',
            'order' => 1,
            'is_visible' => true
        ]);

        $questions = ContentSection::create([
            'page' => 'faqs',
            'section_key' => 'faqs_list',
            'title' => 'Common Questions',
            'order' => 2,
            'is_visible' => true
        ]);

        $questions->allBlocks()->createMany([
            ['title' => 'How do I list my property?', 'content' => 'Contact us for an account, navigate to the dashboard, and click "Add Property".', 'order' => 1, 'is_visible' => true],
            ['title' => 'What are the fees?', 'content' => 'We charge a small commission on successful rentals. Contact us for details.', 'order' => 2, 'is_visible' => true],
            ['title' => 'How long does verification take?', 'content' => 'Property verification typically takes 24-48 hours.', 'order' => 3, 'is_visible' => true],
        ]);
    }

    private function seedSecurityPage()
    {
        $security = ContentSection::create([
            'page' => 'security',
            'section_key' => 'security_hero',
            'title' => 'Security & <span class="accent-text">Safety</span>',
            'subtitle' => 'Your security is our top priority',
            'order' => 1,
            'is_visible' => true
        ]);

        $measures = ContentSection::create([
            'page' => 'security',
            'section_key' => 'security_measures',
            'title' => 'Security Measures',
            'subtitle' => 'How we keep your data safe',
            'order' => 2,
            'is_visible' => true
        ]);

        $measures->allBlocks()->createMany([
            ['title' => 'Data Encryption', 'subtitle' => 'lock', 'content' => 'All data is encrypted using industry-standard SSL/TLS protocols.', 'order' => 1, 'is_visible' => true],
            ['title' => 'Secure Payments', 'subtitle' => 'shield', 'content' => 'Payment information is processed through PCI-compliant gateways.', 'order' => 2, 'is_visible' => true],
            ['title' => 'Regular Audits', 'subtitle' => 'check-circle', 'content' => 'We conduct regular security audits and penetration testing.', 'order' => 3, 'is_visible' => true],
        ]);
    }
}
