<?php

namespace Database\Seeders;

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

        // SERVICES PAGE
        $this->seedServicesPage();

        // ABOUT PAGE
        $this->seedAboutPage();

        // CONTACT PAGE
        $this->seedContactPage();

        // PROPERTIES PAGE
        $this->seedPropertiesPage();

        // SUPPORT PAGES
        $this->seedHelpCenterPage();
        $this->seedPrivacyPolicyPage();
        $this->seedTermsOfServicePage();
        $this->seedFAQsPage();
    }

    private function seedHomePage()
    {
        // Hero Section
        $hero = ContentSection::create([
            'page' => 'home',
            'section_key' => 'hero',
            'title' => '<span class="highlight">V</span>erified Rentals',
            'subtitle' => 'ARCHITECTURAL MASTERPIECES WITH END-TO-END DIGITAL LEASING & ZERO BROKERAGE.',
            'order' => 1,
            'is_visible' => true,
        ]);

        $hero->allBlocks()->createMany([
            ['title' => 'Hero Pre-Title', 'content' => 'C U R A T E D • E S T A T E S', 'order' => 1, 'is_visible' => true],
            ['title' => 'Hero Subtitle Badge', 'content' => 'NEXT-GEN RENTAL & PROPERTY MANAGEMENT', 'order' => 2, 'is_visible' => true],
        ]);

        // Villa Showcase Section
        $villa = ContentSection::create([
            'page' => 'home',
            'section_key' => 'villa',
            'title' => 'Where Elegance Meets High Yields',
            'subtitle' => 'A rare collection of verified residences and commercial assets crafted for discerning tenants and institutional investors seeking zero-brokerage digital leasing.',
            'order' => 2,
            'is_visible' => true,
        ]);

        $villa->allBlocks()->createMany([
            [
                'title' => 'Zero Brokerage Fee',
                'subtitle' => 'Direct Leases',
                'content' => 'Direct landlord & resident leases with 0% middleman commission.',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => '100% Certified Titles',
                'subtitle' => 'Legal Forensics',
                'content' => 'Every estate verified for legal compliance and pristine ownership.',
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => '24/7 Digital Concierge',
                'subtitle' => 'Automated Dispatch',
                'content' => 'Automated maintenance dispatch, payment ledgers & tenant support.',
                'order' => 3,
                'is_visible' => true,
            ],
        ]);

        // Featured Estates Section
        $featured = ContentSection::create([
            'page' => 'home',
            'section_key' => 'featured_estates',
            'title' => 'Featured Estates',
            'subtitle' => 'Verified architectural penthouses, beachfront villas, and executive office spaces ready for immediate occupancy.',
            'order' => 3,
            'is_visible' => true,
        ]);

        $featured->allBlocks()->createMany([
            ['title' => 'Badge Text', 'content' => 'CURATED PORTFOLIOS', 'order' => 1, 'is_visible' => true],
        ]);
    }

    private function seedServicesPage()
    {
        // Hero Section
        $hero = ContentSection::create([
            'page' => 'services',
            'section_key' => 'services_hero',
            'title' => 'End-to-End Luxury Property Services',
            'subtitle' => 'From automated digital tenancy covenants to institutional asset stewardship, discover how Rent-Bro maximizes net rental yields, enforces title security, and eliminates landlord friction.',
            'order' => 1,
            'is_visible' => true,
        ]);

        // Slider Cards Section (The 8 luxury service cards in the continuous carousel)
        $slider = ContentSection::create([
            'page' => 'services',
            'section_key' => 'slider_cards',
            'title' => 'Full Service Spectrum',
            'subtitle' => 'Comprehensive management and advisory services',
            'order' => 2,
            'is_visible' => true,
        ]);

        $slider->allBlocks()->createMany([
            [
                'title' => 'Title & Deed Verification',
                'subtitle' => 'LEGAL DUE DILIGENCE',
                'content' => 'Every residential estate and commercial asset undergoes thorough municipal registry audits, encumbrance checks, and title forensics to guarantee 100% dispute-free occupancy.',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => 'Instant Digital Leases',
                'subtitle' => 'DIGITAL LEASING',
                'content' => 'Legally binding electronic tenancy covenants executed seamlessly with cryptographic authentication. Automated stamping, customized clauses, and instant cloud archiving.',
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'Rigorous Tenant Screening',
                'subtitle' => 'OCCUPANT AUDITING',
                'content' => 'Proprietary multi-tier vetting assessing creditworthiness, source of income, corporate background, and historical tenancy references to place exemplary residents.',
                'order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => '24/7 Rapid Maintenance',
                'subtitle' => 'CONCIERGE & FACILITY',
                'content' => 'Automated resident ticketing connected directly to certified electrical, plumbing, and HVAC master tradesmen. Real-time photographic approvals and transparent invoicing.',
                'order' => 4,
                'is_visible' => true,
            ],
            [
                'title' => 'Automated Rent Collection',
                'subtitle' => 'FINANCIAL ESCROW',
                'content' => 'Direct debit, wire transfer, and localized payment gateway integration. Automated monthly ledger balancing, prompt security deposit safeguarding, and instant owner payouts.',
                'order' => 5,
                'is_visible' => true,
            ],
            [
                'title' => 'Yield & Price Optimization',
                'subtitle' => 'PORTFOLIO INTELLIGENCE',
                'content' => 'Hyper-local pricing algorithms that calibrate rent according to season, sub-market inventory, and tenant demand curves, minimizing vacancy intervals and driving annual ROI.',
                'order' => 6,
                'is_visible' => true,
            ],
            [
                'title' => 'Luxury Staging & Media',
                'subtitle' => 'ARCHITECTURAL PRESENTATION',
                'content' => 'High-end architectural photography, 4K video walk-throughs, and spatial staging guidance that positions your luxury listing ahead of ordinary market comps.',
                'order' => 7,
                'is_visible' => true,
            ],
            [
                'title' => 'Regulatory & Tax Compliance',
                'subtitle' => 'LEGAL FRAMEWORK',
                'content' => 'Complete adherence to provincial tenancy laws, stamp duties, local municipal filings, and audited withholding tax compliance.',
                'order' => 8,
                'is_visible' => true,
            ],
        ]);
    }

    private function seedAboutPage()
    {
        // Hero Section
        $hero = ContentSection::create([
            'page' => 'about',
            'section_key' => 'about_hero',
            'title' => 'Redefining Modern Real Estate & Digital Tenancy',
            'subtitle' => 'Rent-Bro was conceived to eliminate friction, opaque fees, and paper bureaucracy from the luxury property ecosystem. By uniting municipal legal title verification with cryptographic digital leasing, we deliver effortless tenancy for discerning owners and residents worldwide.',
            'order' => 1,
            'is_visible' => true,
        ]);

        // Narrative Section
        $narrative = ContentSection::create([
            'page' => 'about',
            'section_key' => 'about_narrative',
            'title' => 'Bridging Architectural Grandeur with Frictionless Technology',
            'subtitle' => 'Rent-Bro connects discerning tenants directly with verified institutional and private owners—delivering complete legal transparency, guaranteed zero brokerage, and institutional-grade portfolio peace of mind.',
            'order' => 2,
            'is_visible' => true,
        ]);

        // Pillars Section
        $pillars = ContentSection::create([
            'page' => 'about',
            'section_key' => 'about_pillars',
            'title' => 'Why Discerning Clients Choose Rent-Bro',
            'subtitle' => 'Fundamental pillars of trust, speed, and diligence',
            'order' => 3,
            'is_visible' => true,
        ]);

        $pillars->allBlocks()->createMany([
            [
                'title' => 'Zero Brokerage',
                'subtitle' => 'Direct & Transparent',
                'content' => 'We eliminate commission brokers. Tenants contract directly with verified estate managers, saving hundreds of thousands in unnecessary middleman transaction fees.',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => '100% Certified Legal Titles',
                'subtitle' => 'Uncompromising Diligence',
                'content' => 'Every asset undergoes municipal title checks, encumbrance audits, and legal verification before ever being showcased on our portfolio.',
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'Automated Digital Tenancy',
                'subtitle' => 'Paperless Speed',
                'content' => 'Digital lease signing, encrypted covenants, and integrated escrow payments replace tedious paperwork with instantaneous execution.',
                'order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'Proactive Asset Care',
                'subtitle' => 'Institutional Stewardship',
                'content' => '24/7 rapid dispatch maintenance, regular inspection logs, and verified master tradesmen keep properties in flawless condition.',
                'order' => 4,
                'is_visible' => true,
            ],
        ]);
    }

    private function seedContactPage()
    {
        // Hero Section
        $hero = ContentSection::create([
            'page' => 'contact',
            'section_key' => 'contact_hero',
            'title' => 'Bespoke Advisory & Inquiries',
            'subtitle' => 'Connect with Rent-Bro luxury property advisors. Schedule private consultations, list properties, or request confidential tenancy support.',
            'order' => 1,
            'is_visible' => true,
        ]);

        // Contact Channels
        $channels = ContentSection::create([
            'page' => 'contact',
            'section_key' => 'contact_channels',
            'title' => 'Contact Channels & Headquarters',
            'subtitle' => 'Direct communication pathways',
            'order' => 2,
            'is_visible' => true,
        ]);

        $channels->allBlocks()->createMany([
            [
                'title' => 'Headquarters & Executive Offices',
                'subtitle' => 'Financial District, Blue Area, Islamabad',
                'content' => 'RentBro Towers, 14th Avenue, Financial District, Blue Area, Islamabad, Pakistan. Monday - Saturday: 9:00 AM - 7:00 PM',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => 'Direct Inquiries & Advisory',
                'subtitle' => '+92 300 123-4567',
                'content' => 'advisory@rentbro.com &bull; support@rentbro.com. Instant concierge assistance for tenants, landlords, and institutional portfolios.',
                'order' => 2,
                'is_visible' => true,
            ],
        ]);
    }

    private function seedPropertiesPage()
    {
        $hero = ContentSection::create([
            'page' => 'properties',
            'section_key' => 'properties_hero',
            'title' => 'Explore Verified Pakistani Properties',
            'subtitle' => 'Every estate in the Rent-Bro collection is vetted for legal compliance, architectural excellence, and pristine living conditions across Pakistan\'s prime metropolitan centers.',
            'order' => 1,
            'is_visible' => true,
        ]);
    }

    private function seedHelpCenterPage()
    {
        ContentSection::create([
            'page' => 'help',
            'section_key' => 'help_hero',
            'title' => 'Rent-Bro Client Concierge & Support',
            'subtitle' => 'Comprehensive guidance on rental covenants, legal registries, and digital escrow.',
            'order' => 1,
            'is_visible' => true,
        ]);
    }

    private function seedPrivacyPolicyPage()
    {
        ContentSection::create([
            'page' => 'privacy',
            'section_key' => 'privacy_hero',
            'title' => 'Privacy Policy & Data Stewardship',
            'subtitle' => 'How Rent-Bro protects confidential tenant identity, transaction ledgers, and property records.',
            'order' => 1,
            'is_visible' => true,
        ]);
    }

    private function seedTermsOfServicePage()
    {
        $hero = ContentSection::create([
            'page' => 'terms',
            'section_key' => 'terms_hero',
            'title' => 'Terms & Conditions',
            'subtitle' => 'Last Updated: August 2026. Please read these terms carefully before utilizing the Rent-Bro platform.',
            'order' => 1,
            'is_visible' => true,
        ]);

        $sections = ContentSection::create([
            'page' => 'terms',
            'section_key' => 'terms_sections',
            'title' => 'Terms & Conditions of Service',
            'subtitle' => 'Legal framework governing digital tenancy, certified title warranties, and platform use.',
            'order' => 2,
            'is_visible' => true,
        ]);

        $sections->allBlocks()->createMany([
            [
                'title' => '1. Introduction & Acceptance',
                'content' => 'These Terms & Conditions ("Terms") constitute a legally binding agreement between you ("User", "Client", or "Resident") and Rent-Bro ("we", "our", or "Platform"). By accessing the website, browsing verified properties, submitting private inquiries, or executing digital tenancy covenants, you agree unconditionally to be bound by these Terms.',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => '2. Website Usage & Eligibility',
                'content' => 'You must be at least 18 years of age and possess the legal capacity to enter into binding agreements under applicable property and contract laws. The platform is provided for personal luxury residence leasing, commercial office acquisition, and real estate portfolio inquiry. Unauthorized automated data scraping, crawling, or malicious system testing is strictly prohibited.',
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => '3. Property Information & Certified Listings',
                'content' => 'While Rent-Bro enforces rigorous title verification and physical estate inspection standards, all property images, architectural specifications, square footages, floor plans, and rental rates are subject to real-time lease status and contract confirmation. Listings represent verified private offerings, but do not constitute an irrevocable unilateral offer until a formal lease covenant is executed.',
                'order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => '4. User Responsibilities & Due Care',
                'content' => 'When engaging with the Platform, you agree to: Provide genuine, verifiable identity information and proof of funds when requested for tenancy approval; Treat private viewing personnel, property owners, and concierge staff with professionalism and respect; Refrain from attempting to circumvent our direct zero-brokerage model through off-platform misrepresentation.',
                'order' => 4,
                'is_visible' => true,
            ],
            [
                'title' => '5. Tenancy Execution & Escrow Payments',
                'content' => 'All digital agreements executed on Rent-Bro are governed by municipal tenancy legislation. Security deposits, reservation retainers, and advance rents must be remitted through authorized escrow channels. Funds remain secured until contract verification milestones are satisfied.',
                'order' => 5,
                'is_visible' => true,
            ],
            [
                'title' => '6. Intellectual Property Rights',
                'content' => 'All visual elements, architectural photographs, branding, trademarks, 3D animations, software code, and interface designs on Rent-Bro are the exclusive intellectual property of Rent-Bro and its licensors. No content may be reproduced, redistributed, or repurposed without express written authorization.',
                'order' => 6,
                'is_visible' => true,
            ],
            [
                'title' => '7. Limitation of Liability',
                'content' => 'Rent-Bro provides an advanced property matching and digital leasing system. While we ensure legal title diligence, Rent-Bro shall not be held liable for indirect, incidental, or consequential damages resulting from force majeure events, municipal zoning revisions, or tenant-landlord contractual disputes arising beyond the platform\'s verifiable scope.',
                'order' => 7,
                'is_visible' => true,
            ],
            [
                'title' => '8. Amendments & Modifications',
                'content' => 'We reserve the right to revise or modify these Terms at our sole discretion. Any changes will become effective immediately upon posting to the Platform. Continued use of Rent-Bro following such revisions constitutes your ongoing acceptance of the updated Terms.',
                'order' => 8,
                'is_visible' => true,
            ],
            [
                'title' => '9. Governing Law & Dispute Resolution',
                'content' => 'These Terms shall be interpreted and governed by the laws of Pakistan. Any dispute arising in connection with the Platform shall first be submitted to confidential amicable mediation before proceeding to competent courts of jurisdiction.',
                'order' => 9,
                'is_visible' => true,
            ],
            [
                'title' => '10. Legal Contact Information',
                'content' => 'If you have questions regarding these Terms & Conditions, please direct correspondence to our legal department: Email: legal@rentbro.com | Office: Blue Area, Financial District, Islamabad, Pakistan | Helpline: +92 (51) 889-LUXE.',
                'order' => 10,
                'is_visible' => true,
            ],
        ]);
    }

    private function seedFAQsPage()
    {
        $faq = ContentSection::create([
            'page' => 'faqs',
            'section_key' => 'faqs_general',
            'title' => 'Frequently Asked Questions',
            'subtitle' => 'Everything you need to know about navigating Rent-Bro: certified title verification, digital leasing, zero brokerage, and scheduling confidential property viewings.',
            'order' => 1,
            'is_visible' => true,
        ]);

        $faq->allBlocks()->createMany([
            [
                'title' => 'How does Rent-Bro verify property authenticity and legal ownership?',
                'content' => 'Every single residential and commercial listing undergoes exhaustive in-person physical inspections and legal title forensics. Our legal team cross-checks records directly against municipal development authorities and provincial land revenue registries. We verify that all municipal taxes, mortgage liens, and utility encumbrances are fully settled before any listing is published.',
                'order' => 1,
                'is_visible' => true,
            ],
            [
                'title' => 'Is there truly zero brokerage fee charged to tenants and buyers?',
                'content' => 'Yes, Rent-Bro strictly enforces a 0% middleman brokerage model on our public marketplace. Traditional real estate agents routinely charge one to two months’ rent or substantial commission percentages. At Rent-Bro, tenants and buyers deal directly with verified landlords and certified portfolio managers, saving significant capital on every lease.',
                'order' => 2,
                'is_visible' => true,
            ],
            [
                'title' => 'How do I schedule a confidential private viewing of an estate?',
                'content' => 'You can request a viewing directly from any property page by using the confidential inquiry form, or through our Contact Advisory page. Our private client team will reach out to confirm your preferred date and time, providing dedicated VIP walkthroughs or immersive virtual tours for overseas clients.',
                'order' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'What does the digital leasing process look like?',
                'content' => 'Once terms are agreed upon, our system generates an authorized, legally binding tenancy agreement tailored to local property laws. Both tenant and owner review and execute the contract electronically via cryptographic digital signature. The finalized document is stamped, cloud-archived, and instantly downloadable with zero paper delays.',
                'order' => 4,
                'is_visible' => true,
            ],
            [
                'title' => 'How are security deposits and monthly rental payments processed?',
                'content' => 'Rent-Bro utilizes banking-grade encrypted escrow rails. Monthly rents and security deposits are remitted through automated IBAN transfers, Raast instant payments, or verified credit cards. Funds are logged in real time with automated tax-compliant receipts generated instantly for both parties.',
                'order' => 5,
                'is_visible' => true,
            ],
            [
                'title' => 'Can I sublease or list my property on Rent-Bro as an owner?',
                'content' => 'Yes. Property owners, corporate developers, and overseas investors can submit their estates for onboarding. Once submitted, an executive portfolio surveyor is dispatched within 24 hours to conduct visual documentation, title verification, and valuation before public marketplace publication.',
                'order' => 6,
                'is_visible' => true,
            ],
            [
                'title' => 'What happens if maintenance or urgent repairs are required during tenancy?',
                'content' => 'Tenants enjoy 24/7 access to our Digital Concierge ticketing system. Simply log the issue from your resident dashboard with photos or video. We dispatch pre-vetted master electricians, plumbers, and HVAC technicians within guaranteed SLA windows with zero out-of-pocket hassle.',
                'order' => 7,
                'is_visible' => true,
            ],
            [
                'title' => 'How does Rent-Bro handle privacy, security, and confidential data?',
                'content' => 'We adhere to ISO 27001 data protection protocols and TLS 1.3 cryptographic encryption. Tenant personal data, financial information, and transaction ledgers are strictly siloed and never monetized or shared with third-party advertising brokers.',
                'order' => 8,
                'is_visible' => true,
            ],
        ]);
    }
}
