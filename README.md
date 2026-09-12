# RentBro &mdash; Luxury Property, Sales Settlement & Rental Management System

<p align="center">
  <img src="public/images/property_cliffside.png" alt="RentBro Luxury Real Estate Platform" width="100%" style="border-radius: 16px; max-height: 440px; object-fit: cover; box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
</p>

<p align="center">
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12"></a>
  <a href="https://php.net"><img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+"></a>
  <a href="https://sqlite.org"><img src="https://img.shields.io/badge/SQLite-Zero--Config-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite"></a>
  <a href="https://developer.mozilla.org/en-US/docs/Web/API/Canvas_API"><img src="https://img.shields.io/badge/Canvas-60FPS_Lerp-000000?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5 Canvas"></a>
  <a href="https://github.com/hassaanrana07/Rent-Bro-Property-and-Rental-Management-System"><img src="https://img.shields.io/badge/Tests-83_Passed_(542_assertions)-00C853?style=for-the-badge&logo=checkmarx&logoColor=white" alt="Tests"></a>
  <a href="https://github.com/hassaanrana07/Rent-Bro-Property-and-Rental-Management-System"><img src="https://img.shields.io/badge/Security-Enterprise_Hardened-D4AF37?style=for-the-badge&logo=auth0&logoColor=black" alt="Security Hardened"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-gold?style=for-the-badge" alt="License"></a>
</p>

---

## 🏛️ Executive Overview

**RentBro** is an enterprise-grade luxury property, sales settlement, and rental management ecosystem. Engineered specifically for high-end real estate brokerages, institutional asset managers, and property investment firms, RentBro bridges architectural elegance with institutional financial governance.

The platform provides a dual-interface architecture:
1. **A Cinematic Public Storefront**: Featuring a 300-frame scroll-driven canvas sequence (rendered at 60 FPS via Linear Interpolation physics), interactive property catalogs, verified title credentials, and bespoke inquiry capture.
2. **An Executive Financial & Property Governance Console (`/admin`)**: A centralized operations hub managing verified property inventory, end-to-end sales settlements with printable receipts, unified payment ledgers, operating expense tracking, automated profit calculations, and data-synchronized financial trajectory graphs.

---

## 🇵🇰 Real Estate Market Localization

RentBro includes native support for Pakistani and regional real estate conventions alongside standard international metrics:
- **Area Units**: Seamless handling of **Marla**, **Kanal**, and **Square Feet (Sq. Ft.)** with automatic conversions.
- **Financial Standards**: Formatted in Pakistani Rupee (**PKR / Rs.**) with Lac and Crore numerical clarity.
- **Identity & Compliance**: National Identity Card (**CNIC**) verification (`XXXXX-XXXXXXX-X`) for buyers, tenants, and property sellers.
- **Prime Localities**: Pre-configured support for premier sectors across Islamabad, Lahore, Karachi, and Rawalpindi (e.g., *DHA, Bahria Town, Gulberg, F-6, F-7, Clifton, E-11*).
- **Payment & Settlement Milestones**: Native accounting for Token Money (*Biyana*), initial down payments, installment schedules, and final settlement deeds.

---

## 🌟 Core Business & Operational Modules

### 1. 🏢 Property Inventory Governance
- **Comprehensive Lifecycle Tracking**: Categorize properties by status (**Available**, **Under Offer**, **Sold**, **Under Lease**, **Rented**).
- **Acquisition Models**: Direct management for **Buy**, **Rent**, and **Lease** listings.
- **Spatial Specifications**: Store and filter by bedrooms, bathrooms, floors, built area (Marla / Kanal / Sq. Ft.), amenities, and construction status.
- **Title Deed Vault**: Upload verified municipal deeds and land records with server-side binary validation.

### 2. 📑 Sales Settlement & Closing Engine
- **Buyer Profiling**: Manage buyer identity, contact information, CNIC records, and legal representations.
- **Financial Settlement Tracking**: Record agreed sale price, token money deposit, payment methods, settlement dates, and outstanding balances.
- **Automated Inventory Realignment**: Marking a sale as completed automatically transitions the property status to **Sold** and synchronizes all executive revenue dashboards.
- **Printable Executive Sale Receipts**: Generate professional, watermarked, print-ready sales settlement certificates with unique transaction reference numbers, tax/fee breakdowns, and authorized signature blocks.

### 3. 💳 Unified Payment & Escrow Ledger
- **Multi-Category Payments**: Track payments for **Rent**, **Leases**, **Property Sales**, **Token Deposits**, and **Security Deposits**.
- **Financial Attributes**: Record transaction IDs, payment methods (Bank Transfer, Pay Order, Cash, Cheque, Online), payment dates, and receiver operator tracking.
- **Bulk Receipt Printing**: Select multiple transaction vouchers to generate unified multi-page printable payment receipts for client audits.

### 4. 📉 Operating Expense & Profit Management
- **Categorized Outflows**: Track operational expenditure across **Maintenance & Repairs**, **Legal & Title Verification**, **Marketing & Advertising**, **Utility Bills**, **Staff Salaries**, **Brokerage Commissions**, and **Taxes**.
- **Net Profit Synthesis**: Real-time aggregation deducting all operating expenses and maintenance costs from gross sales and rental revenues.

### 5. 📊 Real-Time Financial Analytics Dashboard
- **100% Data-Driven Synchronization**: Financial KPI cards, revenue charts, and operational graphs update dynamically with zero stale caching.
- **Executive KPI Cards**:
  - *Total Portfolio Inventory & Active Valuation*
  - *Available for Sale vs Available for Rent/Lease*
  - *Completed Property Sales & Realized Sales Revenue*
  - *Total Rental & Lease Revenue Received*
  - *Operating Expenses & Overhead Costs*
  - *Net Business Profit & Margin Yields*
  - *Pending Payments & Unsettled Accounts*
  - *Active Property Inquiries & High-Value Leads*
- **Interactive Visualizations (Chart.js)**:
  - *12-Month Financial Trajectory* (Revenue vs Expenses vs Net Profit).
  - *Property Status Breakdown* (Interactive portfolio distribution donut).

### 6. 🛡️ Isolated Document Management Vault
- **Privatized Storage**: Legal deeds, sales agreements, and tenancy agreements are stored on an isolated private storage disk outside the public web root (`storage/app/private/documents/`).
- **Cryptographic Filenames**: Stored under randomized UUIDs (`{uuid}.pdf`) to eliminate file-enumeration vulnerabilities.
- **Authenticated Downloads**: Document downloads require administrator authorization, binary magic byte verification, and audit logging.

### 7. 👥 Team Governance & Audit Logging
- **Role-Based Access**: Multi-tier administrator permissions (Super Admin, Property Manager, Financial Officer).
- **Tamper-Evident Audit Trail**: Every sensitive action (document download, property deletion, financial transaction, role modification) is logged with the operator's ID, timestamp, and IP address.

---

## 🔒 Enterprise Security Hardening

RentBro is fortified with an industry-grade defense-in-depth security architecture:

```
┌────────────────────────────────────────────────────────────────────────┐
│                          RentBro Security Boundary                     │
├────────────────────────────┬───────────────────────────────────────────┤
│ Multi-Tier Rate Limiting   │ • Auth Routes: Exponential backoff        │
│                            │   (Dual-key: per-IP + per-account)        │
│                            │ • Public Endpoints: 60 req/min            │
│                            │ • Form Submissions: 15 req/min            │
│                            │ • Authenticated: 180 req/min              │
├────────────────────────────┼───────────────────────────────────────────┤
│ Strict Input Validation    │ • Explicit schema types, regex validation │
│                            │ • Monetary caps & enum allowlists         │
│                            │ • Zero unvalidated $request->all()        │
├────────────────────────────┼───────────────────────────────────────────┤
│ File Upload Safety         │ • Server-side binary MIME verification    │
│                            │ • '%PDF-' magic bytes & getimagesize()    │
│                            │ • Isolated storage outside public root    │
│                            │ • Randomized UUID storage naming          │
│                            │ • .htaccess script execution blocker      │
│                            │ • 'nosniff' & strict CSP download headers │
├────────────────────────────┼───────────────────────────────────────────┤
│ Information Shielding      │ • Intercepted DB exceptions (zero leaks)  │
│                            │ • Custom branded error pages (404/500/etc)│
│                            │ • Full server-side logging retained       │
├────────────────────────────┼───────────────────────────────────────────┤
│ Secrets Decoupling         │ • Zero hardcoded tokens or test passwords │
│                            │ • Cryptographically random 5-digit PINs   │
│                            │ • Fortified .gitignore & sanitized .env   │
├────────────────────────────┼───────────────────────────────────────────┤
│ Dependency Health          │ • 0 known Composer / npm vulnerabilities  │
│                            │ • Fully locked package manifests          │
└────────────────────────────┴───────────────────────────────────────────┘
```

1. **Multi-Tier Configurable Rate Limiting**:
   - Protects against brute-force attacks on `/login`, `/admin/login`, `/signup`, and password reset endpoints using progressive exponential backoff ($D = \min(\text{max}, \text{base} \times 2^{\text{strikes} - \text{threshold}})$).
   - Configurable thresholds via `config/rate_limiting.php`.
2. **Strict Schema Input Validation**:
   - Every input across all public and admin controllers is validated against strict boundaries (phone regex `^[\+0-9\s\-\(\)]+$`, string caps, positive monetary limits up to 999,999,999,999.99).
   - Completely eliminates mass-assignment vulnerabilities.
3. **File Upload Safety & Code Execution Prevention**:
   - Disallows executable extensions (`.php`, `.phtml`, `.phar`, `.sh`, `.exe`).
   - Verifies genuine binary headers (`%PDF-` for documents and `getimagesize()` for image dimensions).
   - Deploys `.htaccess` in upload folders with `php_flag engine off` and `Options -ExecCGI`.
   - Transmits HTTP headers `X-Content-Type-Options: nosniff` and `Content-Security-Policy: default-src 'none'` on file downloads.
4. **Information Leakage & Exception Shielding**:
   - Intercepts raw SQL `QueryException` and `PDOException` instances in `bootstrap/app.php`.
   - Client responses receive generic, elegant error messaging, while comprehensive stack traces and query context are logged exclusively server-side.
   - Branded luxury error templates matching the platform aesthetic (`404`, `500`, `403`, `419`, `429`).
5. **Credential Decoupling & Secret Isolation**:
   - All environment templates (`.env.example`) are sanitized.
   - Dynamic cryptographically secure 5-digit PIN generation (`random_int(10000, 99999)`) replacing legacy static values.

---

## 🛠️ Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Backend Framework** | [Laravel 12.x](https://laravel.com/) running on **PHP 8.2+ / 8.5** |
| **Architectural Design** | Domain-driven MVC, Multi-Guard Authentication (`admin` & `web`), Service Pattern |
| **Database & ORM** | [SQLite](https://www.sqlite.org/) (Default zero-configuration) / MySQL / PostgreSQL via Eloquent ORM |
| **Asset Pipeline** | [Vite](https://vitejs.dev/) & [Laravel Vite Plugin](https://github.com/laravel/vite-plugin) |
| **Frontend Technologies** | Blade Templates, HTML5 Canvas API, CSS3 Glassmorphism, Bootstrap 5, Chart.js |
| **Animation Engine** | 60 FPS Linear Interpolation (Lerp) physics loop on `<canvas>` (`requestAnimationFrame`) |
| **Typography & Styling** | [Cormorant Garamond](https://fonts.google.com/specimen/Cormorant+Garamond), [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans), [Font Awesome](https://fontawesome.com/) |
| **Testing & Quality** | [PHPUnit](https://phpunit.de/), [Laravel Pint](https://laravel.com/docs/pint) (PSR-12 coding standard) |

---

## 📁 Repository Directory Layout

```text
Rent-Bro-Property-and-Rental-Management-System/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                 # Executive Controllers (Dashboard, Sales, Properties,
│   │   │   │                          # Expenses, Payments, Documents, CMS, Team, Audit Logs)
│   │   │   ├── Auth/                  # Public Authentication & Password Reset Controllers
│   │   │   ├── PageController.php     # Public Storefront Controller (Home, Properties, Inquiries)
│   │   │   └── UserController.php     # User / Client Profile Controller
│   │   └── Middleware/                # Security Middleware (AdminGuard, ThrottleAuthRequests)
│   ├── Models/                        # Eloquent Models (Property, Sale, Payment, Expense,
│   │                                  # Document, AuditLog, Tenant, Lease, Inquiry, Unit, User)
│   ├── Notifications/                 # Password Reset & Transaction Notifications
│   └── Providers/                     # Rate Limiter & Service Registrations
├── config/
│   ├── admin.php                      # Super Admin Credentials & Environment Hooks
│   ├── auth.php                       # Multi-Guard Configuration ('admin' vs 'web')
│   ├── database.php                   # Database Connections
│   └── rate_limiting.php              # Centralized Configurable Rate Limiting Matrix
├── database/
│   ├── migrations/                    # Database Schemas & Pakistan Real Estate Fields
│   └── seeders/                       # Database Seeders (Comprehensive Seeder, Properties, Expenses)
├── public/
│   ├── css/                           # Luxury Executive Stylesheets (admin.css, style.css)
│   ├── ezgif-650b095c819b5fa9-jpg/    # 300 Optimized HD Frames for Scroll Hero Animation
│   ├── images/                        # Architectural Showcases & Marketing Media
│   └── js/                            # 60 FPS Lerp Canvas & UI Interaction Scripts
├── resources/
│   └── views/
│       ├── admin/                     # Admin Views (Dashboard, Sales, Payments, Properties,
│       │                              # Expenses, Audit Logs, Documents, Team, CMS)
│       ├── errors/                    # Luxury Branded Error Pages (404, 500, 403, 419, 429)
│       ├── layouts/                   # Shared Layout Templates (admin.blade.php, app.blade.php)
│       ├── home.blade.php             # Cinematic 300-Frame Hero Landing Page
│       ├── properties.blade.php       # Filterable Marketplace Catalog
│       └── property-details.blade.php # Comprehensive Property Dossier
├── routes/
│   ├── api.php                        # Rate-Limited REST API Routes
│   └── web.php                        # Public, Administrative, and Authentication Routes
├── storage/
│   └── app/
│       ├── private/documents/         # Isolated Storage for Sensitive Title Deeds & Contracts
│       └── public/                    # Public Media Storage (Protected by .htaccess)
├── tests/
│   └── Feature/                       # Automated Feature Test Suites (83 Tests, 542 Assertions)
├── .env.example                       # Sanitized Environment Configuration Blueprint
├── composer.json                      # PHP Dependencies & Autoloading
├── package.json                       # Node/NPM Dependencies & Build Scripts
└── README.md                          # Project Documentation
```

---

## 🚀 Quick Start & Installation

### 1. System Requirements
- **PHP** >= 8.2 (with `pdo_sqlite` or `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`)
- **Composer** >= 2.2
- **Node.js** >= 18.0 & **NPM** >= 9.0

### 2. Clone the Repository
```bash
git clone https://github.com/hassaanrana07/Rent-Bro-Property-and-Rental-Management-System.git
cd Rent-Bro-Property-and-Rental-Management-System
```

### 3. Install Backend & Frontend Dependencies
```bash
composer install
npm install
```

### 4. Configure Environment
Copy the example environment blueprint and generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Initialize Database & Seed Demo Records
The application is pre-configured for zero-setup SQLite storage. Create the database file and run migrations with seeders:
```bash
# On Linux/macOS:
touch database/database.sqlite

# On Windows (PowerShell):
New-Item -ItemType File -Path database\database.sqlite -Force

# Run migrations and seed verified properties, expenses, and roles:
php artisan migrate:fresh --seed
```

### 6. Build Frontend Assets & Launch Development Server
```bash
# Build frontend assets:
npm run build

# Start the Laravel application:
php artisan serve
```
The application will now be live at **`http://127.0.0.1:8000`**.

---

## 🔑 Administrative Access

The administrative console operates on a separate guard, completely decoupled from public traffic:

| Portal | URL | Default Username | Default Password |
| :--- | :--- | :--- | :--- |
| **Executive Admin Console** | [`http://127.0.0.1:8000/admin/login`](http://127.0.0.1:8000/admin/login) | `admin@rentbro.com` | `password` |
| **Public Storefront** | [`http://127.0.0.1:8000`](http://127.0.0.1:8000) | *Open Access* | *N/A* |

> [!NOTE]
> For production environments, configure `ADMIN_EMAIL` and `ADMIN_PASSWORD` in your `.env` file to customize administrator credentials securely.

---

## 🧪 Automated Testing & Code Quality

RentBro includes a comprehensive automated test suite covering financial calculations, security bounds, rate limiting, and file upload protection:

```bash
# Run the entire test suite:
php artisan test

# Run a specific feature test:
php artisan test --filter=UploadSecurityTest
php artisan test --filter=DashboardSyncTest
php artisan test --filter=RateLimitingTest
```

### Test Suite Summary:
```text
PASS Tests\Feature\DashboardSyncTest (8 tests, 139 assertions)
PASS Tests\Feature\ErrorHandlingAndInformationLeakageTest (9 tests, 49 assertions)
PASS Tests\Feature\RateLimitingTest (10 tests, 72 assertions)
PASS Tests\Feature\SaleReceiptTest (13 tests, 93 assertions)
PASS Tests\Feature\SecretsAndSecurityTest (7 tests, 34 assertions)
PASS Tests\Feature\StrictInputValidationTest (13 tests, 46 assertions)
PASS Tests\Feature\SystemEnhancementsTest (15 tests, 72 assertions)
PASS Tests\Feature\UploadSecurityTest (7 tests, 35 assertions)
PASS Tests\Unit\ExampleTest (1 test, 1 assertion)

Tests:  83 passed (542 assertions)
Time:   12.87s
```

### Code Formatting (Laravel Pint):
To ensure all PHP code complies with PSR-12 and Laravel standards:
```bash
vendor/bin/pint --format agent
```

---

## 📄 License

This software is released under the **[MIT License](LICENSE)**.

---

<p align="center">
  <b>RentBro</b> &mdash; Precision Engineering for Luxury Real Estate
</p>