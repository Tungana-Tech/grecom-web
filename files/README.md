# GRECOM-RDC Honey Platform

A web-based honey supply chain management platform for GRECOM-RDC, built with Laravel 12. The platform manages the full lifecycle of honey production in the DRC — from farmer onboarding and hive monitoring to collection, quality testing, logistics, payments, and product sales.

---

## Features

- **Farmer Management** — Register farmers, assign farms and hives, track profiles and payments
- **Hive & IoT Monitoring** — Register hives, connect IoT sensor devices, view real-time and historical hive data from MongoDB
- **Honey Collection** — Record collection batches per farm, approve collections, track quantities
- **Quality Testing** — Log honey test results (moisture, pH, HMF, enzymatic activity, sugar profile, microbiological, residue)
- **Logistics & Transportation** — Manage transporters, dispatch batches to collection centers, confirm deliveries
- **Payments** — Record farmer payments per kg at configurable price, track payment status
- **Cooperatives & Clusters** — Organise farmers into cooperatives and regional clusters
- **Product Shop** — Public honey product catalogue with cart and checkout
- **Reports & Exports** — Payment, collection, hive, order and test reports; Excel exports for farmers, farms, payments, logistics
- **AI Insights** — Claude-powered agronomic recommendations for farmers
- **Email Notifications** — OTP, registration, payment, collection, test result, and order emails via Laravel Mail
- **QR Code** — Farmer card verification via QR code
- **Multi-language** — Locale switching (French / English)
- **Mobile API** — REST API (token-based auth) consumed by the companion Flutter app

---

## Architecture

```mermaid
graph TD
    subgraph Clients
        WEB[Web Browser]
        APP[Flutter Mobile App]
    end

    subgraph grecom-web ["Laravel 12 Application"]
        WEB_ROUTES[Web Routes<br/>routes/web.php]
        CONTROLLERS[Controllers]
        MODELS[Eloquent Models]
        MAIL[Mail / Notifications]
        EXPORTS[Excel Exports<br/>Maatwebsite]
        AI[AI Service<br/>Claude API]
        SMS[SMS Service]
    end

    subgraph External
        MYSQL[(MySQL / MariaDB)]
        MONGO[(MongoDB<br/>IoT Hive Data)]
        MONGOBRIDGE[Mongobridge API<br/>mongobridge.wirelessplanet.co.ke]
        CLAUDE[Anthropic Claude API]
        SMTP[SMTP Mail Server]
    end

    WEB --> WEB_ROUTES
    APP --> WEB_ROUTES

    WEB_ROUTES --> CONTROLLERS
    CONTROLLERS --> MODELS
    CONTROLLERS --> MAIL
    CONTROLLERS --> EXPORTS
    CONTROLLERS --> AI

    MODELS --> MYSQL
    AI --> CLAUDE
    MAIL --> SMTP
    CONTROLLERS --> MONGOBRIDGE
    MONGOBRIDGE --> MONGO
```

---

## Data Model

```mermaid
erDiagram
    users ||--o{ farmer_details : "has"
    users ||--o{ partner_details : "has"
    users ||--o{ insights : "sends"
    users ||--o{ ai_insights : "requests"
    users ||--o{ notifications : "receives"

    farmer_details }o--|| cooperatives : "belongs to"
    farmer_details }o--|| clusters : "belongs to"
    farmer_details }o--|| provinces : "in"

    farms }o--|| provinces : "in"
    farm_assignments }o--|| farms : "assigns"
    farm_assignments }o--|| users : "farmer"
    farm_images }o--|| farms : "of"

    hives ||--o{ hive_assignment : "assigned via"
    hive_assignment }o--|| farms : "to"
    hives ||--o{ device_assignment : "connected via"
    device_assignment }o--|| devices : "device"

    honey_collection }o--|| farms : "from"
    honey_collection }o--|| users : "recorded by"
    honey_collection ||--o{ honey_tests : "tested via"
    honey_collection ||--o{ transportations : "transported via"

    transportations }o--|| transporters : "by"
    transportations }o--|| centers : "to"
    honey_tests }o--|| transportations : "on"

    payments }o--|| honey_collection : "for"
    payments }o--|| users : "farmer"

    cooperatives }o--|| cities : "in"
    cooperatives }o--|| provinces : "in"
    cities }o--|| provinces : "in"

    products }o--|| cooperatives : "by"
    orders ||--o{ order_items : "contains"
    order_items }o--|| products : "product"
```

---

## Folder Structure

```
files/
├── app/
│   ├── AI/
│   │   └── AI.php                   # Claude API integration
│   ├── Exports/
│   │   ├── FarmersExport.php
│   │   ├── FarmsExport.php
│   │   ├── PaymentsExport.php
│   │   └── LogisticsExport.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth.php             # Login, registration, users, provinces
│   │   │   ├── Farmers.php          # Farmers, farms, assignments
│   │   │   ├── Hives.php            # Hives, IoT device data
│   │   │   ├── Devices.php          # IoT device registration
│   │   │   ├── HoneyCollection.php  # Collection batches
│   │   │   ├── Logistics.php        # Transportation, centers, tests, transporters
│   │   │   ├── Payments.php         # Payments, settings
│   │   │   ├── Products.php         # Shop, cart, orders
│   │   │   ├── Cooperatives.php     # Cooperatives
│   │   │   ├── Clusters.php         # Clusters
│   │   │   ├── Insights.php         # Field insights, AI insights
│   │   │   ├── Reports.php          # All report pages
│   │   │   └── Pages.php            # Public pages (home, map, shop)
│   │   └── Middleware/
│   │       ├── CheckLoggedIn.php    # Session auth guard
│   │       └── SetLocale.php        # Language switcher
│   ├── Mail/                        # Laravel Mailable classes (OTP, payments, etc.)
│   ├── Models/
│   │   └── User.php
│   ├── Services/
│   │   └── Sms.php
│   └── Support/
│       └── helpers.php
├── database/
│   ├── migrations/                  # 33 migration files
│   └── seeders/                     # 9 seeder files (provinces, cities, cooperatives…)
├── resources/
│   └── views/
│       ├── layouts/                 # head, header, sidebar, topbar, footer
│       ├── dashboard/               # ~80 blade templates for all management pages
│       ├── emails/                  # Email templates
│       └── *.blade.php              # Public pages (shop, login, register…)
└── routes/
    └── web.php                      # All routes (web + API endpoints)
```

---

## User Roles

| Role | Value | Access |
|------|-------|--------|
| Admin | 0 | Full access — users, provinces, settings |
| Farmer | 1 | My farms, my collections, my payments, insights |
| Finance | 2 | Payments, payment settings, reports |
| Field Agent | 3 | Farmers, farms, hives, collection recording |
| Collection Officer | 4 | Collections, logistics |
| Logistics | 5 | Transportation, centers, quality tests |
| Sr. Collection | 6 | Collections + logistics oversight |

---

## Local Setup

### Requirements

- PHP 8.2+
- Composer
- MySQL 8 / MariaDB 10.6+
- Node.js 18+ (for Vite asset bundling)

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/Tungana-Tech/grecom-web.git
cd grecom-web/files

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies and build assets
npm install && npm run build

# 4. Copy and configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database and mail credentials:

```env
APP_NAME="GRECOM Honey Platform"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grecom
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=noreply@grecom.cd
MAIL_FROM_NAME="GRECOM-RDC"

# Anthropic Claude (for AI insights)
ANTHROPIC_API_KEY=

# Mongobridge IoT API
MONGOBRIDGE_URL=https://mongobridge.wirelessplanet.co.ke
MONGOBRIDGE_API_KEY=
```

```bash
# 5. Run migrations and seed reference data
php artisan migrate
php artisan db:seed

# 6. Link storage for uploaded files
php artisan storage:link

# 7. Start dev server
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000).

---

## Seeded Reference Data

Running `php artisan db:seed` populates:

| Seeder | Records |
|--------|---------|
| ProvincesSeeder | 6 DRC provinces |
| CitiesSeeder | 19 cities/territories |
| ClustersSeeder | 3 clusters (Goma, Lubero, Walikale) |
| CooperativesSeeder | 35 cooperatives |
| CentersSeeder | 6 collection/processing centers |
| DevicesSeeder | 1 IoT device |
| ProductsSeeder | 7 honey products |
| PaymentSettingsSeeder | Default price: 200 CDF/kg |
| TransportersSeeder | 4 transporters |

---

## Request Flow

```mermaid
sequenceDiagram
    participant U as User/Browser
    participant R as Router (web.php)
    participant M as Middleware
    participant C as Controller
    participant DB as MySQL
    participant EXT as External API

    U->>R: HTTP Request
    R->>M: CheckLoggedIn / SetLocale
    M-->>R: Pass or redirect to /login
    R->>C: Dispatch to controller method
    C->>DB: Query via Eloquent / DB facade
    DB-->>C: Result
    opt IoT hive data
        C->>EXT: GET Mongobridge API
        EXT-->>C: Sensor readings
    end
    opt AI insight
        C->>EXT: POST Anthropic Claude API
        EXT-->>C: AI response
    end
    C-->>U: Blade view or JSON response
```

---

## Deployment (Shared Hosting)

1. Upload the contents of `files/` to your hosting `public_html` or subdirectory.
2. Point the document root to `public/`.
3. Set file permissions: `storage/` and `bootstrap/cache/` must be writable (`755`).
4. Import `oxebmccy_portal.sql` into your hosting MySQL database (available separately — not committed to the repo).
5. Set `.env` values via the hosting control panel or file manager.
6. Run `php artisan migrate` via SSH or a web-based terminal if available, or import the migration SQL directly.

---

## Key Dependencies

| Package | Purpose |
|---------|---------|
| `laravel/framework ^12.0` | Core framework |
| `jenssegers/mongodb ^5.5` | MongoDB Eloquent driver (IoT data) |
| `maatwebsite/excel ^3.1` | Excel report exports |
| `simplesoftwareio/simple-qrcode ^4.2` | Farmer card QR codes |
| `laravel/tinker ^2.10.1` | REPL for debugging |
