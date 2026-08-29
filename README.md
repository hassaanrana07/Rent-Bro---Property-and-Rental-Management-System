# Rent-Bro &mdash; Next-Gen Luxury Property & Rental Management System

<p align="center">
  <img src="public/images/property_cliffside.png" alt="Rent-Bro Luxury Property Showcase" width="100%" style="border-radius: 16px; max-height: 420px; object-fit: cover;">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/Canvas-60FPS_Lerp-000000?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5 Canvas">
  <img src="https://img.shields.io/badge/License-MIT-gold?style=for-the-badge" alt="License">
</p>

---

## 🏛️ Executive Overview

**Rent-Bro** is an enterprise-grade luxury property and rental management ecosystem engineered for modern real estate brokerages, institutional asset managers, and discerning tenants.

The platform bridges architectural grandeur with frictionless digital infrastructure &mdash; offering a **cinematic 300-frame scroll-controlled landing page**, zero-brokerage direct leasing, verified municipal deed titles, automated maintenance dispatch, and an isolated executive administration console.

---

## ✨ Key Features & Capabilities

### 🌐 Public Client Experience
- **Cinematic 300-Frame Scroll Sequence**: Smooth Linear Interpolation (Lerp) physics rendering high-definition architectural frames across a 650vh scroll track at 60 FPS.
- **Curated Property Marketplace (`/properties`)**:
  - Live filtering by category (*Luxury Villas, Modern Apartments, Office Spaces*), acquisition type (*Rent, Buy, Lease*), city, and budget.
  - Paginated presentation of verified estate records populated with real unit configurations and price metrics.
- **Architectural Property Details (`/properties/{id}`)**:
  - Multi-image gallery showcases, unit breakdown matrices, spatial statistics (sq ft, bedrooms, bathrooms), and confidential viewing inquiry forms.
- **Continuous Services Carousel (`/services`)**:
  - Interactive infinite horizontal carousel featuring 8 core real estate capabilities (*Title Forensics, Biometric Leases, Tenant Screening, 24/7 Concierge Maintenance, Yield Optimization, Automated Rent Escrow, Luxury Staging, Tax Compliance*).
  - 4-step operational workflow breakdown.
- **Company Heritage & Governance (`/about`)**:
  - In-depth brand narrative, core values, and an executive leadership panel featuring 4 core organizational roles.
- **High-Contrast Knowledge Base & Legal Infrastructure**:
  - Dedicated **FAQ Center (`/faqs`)** with responsive luxury accordions resolving title verification, zero-brokerage models, and escrow policies.
  - **Help Center (`/help`)**, **Privacy Policy (`/privacy-policy`)**, and **Terms & Conditions (`/terms-and-conditions`)**.
- **Streamlined Public Navigation**:
  - Clean desktop & mobile navigation pill strictly structured: `Home` &rarr; `Services` &rarr; `About` &rarr; `Properties` &rarr; `Contact`.
  - Zero exposed customer registration or login barriers on the public storefront.

### 🛡️ Isolated Administrative Console (`/admin`)
- **Multi-Guard Security Architecture**: Administrative authentication is strictly separated from public traffic using isolated session guards (`admin` vs `web`).
- **Unified Property & Unit Governance**:
  - Full CRUD operations for multi-floor properties, residential apartments, villas, and commercial complexes.
  - Real-time unit status tracking (*Vacant, Occupied, Under Maintenance*).
- **Digital Leases & Tenant Management**:
  - Tenancy contract lifecycle management, rent amounts, security deposits, start/end dates, and tenant profiling.
- **Financial Payments & Escrow Ledger**:
  - Payment tracking, transaction receipts, invoice statuses, and automated revenue accounting.
- **Maintenance Ticketing Engine**:
  - Real-time maintenance dispatch, contractor assignments, status updates, and priority tagging.
- **Custom Content Management System (CMS)**:
  - Dynamic page section editing, block management, and visual preview controllers.

---

## 🛠️ Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend Framework** | [Laravel 12](https://laravel.com/) (PHP 8.2+) |
| **Architecture** | Model-View-Controller (MVC), Multi-Guard Authentication, Repository & Service patterns |
| **Database & ORM** | [SQLite](https://www.sqlite.org/) (Default for local development) / MySQL, PostgreSQL (Production-ready via Eloquent ORM) |
| **Frontend UI / Templating** | Blade Templates, HTML5 Canvas API, CSS3 Glassmorphism (`backdrop-filter`) |
| **Animation & Physics** | Custom Linear Interpolation (Lerp) inertia loop (`requestAnimationFrame`), Scroll Tracking |
| **Typography & Icons** | [Cormorant Garamond](https://fonts.google.com/specimen/Cormorant+Garamond), [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans), [Lucide Icons](https://lucide.dev/) |
| **Package Management** | [Composer](https://getcomposer.org/) (PHP) & [NPM](https://nodejs.org/) (Frontend toolchain) |

---

## 📁 Project Directory Structure

```text
Rent-Bro-Property-and-Rental-Management-System/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                 # Admin Controllers (Dashboard, Properties, Leases, CMS, Auth)
│   │   │   ├── Auth/                  # User Auth Controllers
│   │   │   ├── PageController.php     # Public Front-End Controller (Home, Properties, Services, etc.)
│   │   │   └── UserController.php     # Tenant Dashboard Controller
│   │   └── Middleware/                # Admin & Redirect Middleware
│   └── Models/                        # Eloquent Models (Property, Unit, Lease, Tenant, Payment, etc.)
├── config/
│   ├── admin.php                      # Super Admin Credentials Configuration
│   ├── auth.php                       # Multi-Guard Auth Settings (Admin Guard & Web Guard)
│   └── database.php                   # Database Connections
├── database/
│   ├── migrations/                    # Database Schemas (Properties, Units, Leases, Payments, CMS, etc.)
│   └── seeders/                       # Database Seeders (AdminSeeder, PropertySeeder, RoleSeeder, etc.)
├── public/
│   ├── css/
│   │   └── style.css                  # Core Luxury Dark & Glassmorphic Stylesheet
│   ├── js/
│   │   └── app.js                     # 60 FPS Canvas Lerp Scroll Controller & UI Milestone Engine
│   ├── images/                        # Architectural Showcase & Property Media
│   └── ezgif-650b095c819b5fa9-jpg/    # 300 Optimized Jpeg Frame Sequence for Hero Animation
├── resources/
│   └── views/
│       ├── admin/                     # Admin Views (Auth Login, Dashboard, CMS, Properties, etc.)
│       ├── layouts/                   # Main Layout (layouts/app.blade.php with clean Navbar)
│       ├── support/                   # Support Views (faqs.blade.php, help.blade.php, privacy.blade.php, terms.blade.php)
│       ├── home.blade.php             # Cinematic 4-Stage Landing Page
│       ├── properties.blade.php       # 10-Property Public Catalog with Dynamic Filters
│       ├── property-details.blade.php # Comprehensive Property Dossier & Inquiry System
│       ├── services.blade.php         # 8-Service Continuous Loop Carousel
│       ├── about.blade.php            # Company Heritage & 4-Person Leadership Section
│       └── contact.blade.php          # Bespoke Advisory Contact Desk
├── routes/
│   └── web.php                        # Public, Tenant, and Admin Panel Routing
├── .env.example                       # Environment Configuration Blueprint
├── composer.json                      # PHP Dependencies
├── package.json                       # JavaScript Dependencies
└── README.md                          # Project Documentation
```

---

## 🚀 Quick Start & Installation

### 1. Prerequisites
Ensure you have the following installed on your development machine:
- **PHP** >= 8.2 with `pdo`, `sqlite3` or `mysql`, `mbstring`, `openssl`, `curl` extensions.
- **Composer** >= 2.0
- **Node.js** >= 18.0 & **NPM**

### 2. Clone the Repository
```bash
git clone https://github.com/hassaanrana07/Rent-Bro-Property-and-Rental-Management-System.git
cd Rent-Bro-Property-and-Rental-Management-System
```

### 3. Install Dependencies
```bash
composer install
npm install
```

### 4. Configure Environment
Copy the example environment file and generate a unique application encryption key:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Initialize Database & Seed Records
By default, the application is configured for zero-configuration SQLite storage. Run migrations and database seeders to populate initial roles, admin credentials, and 10 verified properties:
```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

### 6. Run the Application
Launch the built-in development server:
```bash
php artisan serve
```
The application will be live at **`http://127.0.0.1:8000`**.

---

## 🔐 Administration Credentials

The backend administration portal is decoupled from the public storefront and accessible at its dedicated route:

- **Admin Login URL**: [`http://127.0.0.1:8000/admin/login`](http://127.0.0.1:8000/admin/login)
- **Admin Email**: `admin@rentbro.com`
- **Master Password**: `password`
- **Dashboard URL**: [`http://127.0.0.1:8000/admin/dashboard`](http://127.0.0.1:8000/admin/dashboard)

---

## 📄 License

This project is open-source software licensed under the **[MIT License](LICENSE)**.
