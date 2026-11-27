# CargoTrace — Global Shipment Visibility & Supply Chain Risk Intelligence Platform

**CargoTrace** is a full-stack enterprise logistics visibility and macroeconomic supply-chain risk intelligence platform built with **Laravel 13**, **MySQL**, **Tailwind CSS**, **Laravel Sanctum**, **Leaflet.js**, and **Chart.js**. Modeled around a realistic international freight-forwarding operation (**Nusantara Global Freight** managing multimodal import/export corridors worldwide), it unites strict operational shipment engineering with real-time geopolitical, port, weather, currency, and macroeconomic risk intelligence.

---

## 1. Problem Statement & Core Architecture

International importers and freight forwarders frequently operate across fragmented tracking spreadsheets while remaining blind to upstream macroeconomic, currency, port-congestion, and maritime weather disruptions along critical sea-lanes (e.g., Suez Canal, Strait of Malacca, Strait of Gibraltar, South China Sea, Torres Strait, Panama Canal).

CargoTrace solves both problems in a single **Deep Ocean Navy Glassmorphism** command portal backed by clean **Service-Layer Engineering**:

- **Thin Controllers & Service Layer**: Domain rules live cleanly in `app/Services/`:
  - `ShipmentService`, `TrackingService`, `EtaService`, `ExceptionService`, `MaritimeRouteService`, `DashboardMetricsService`, `LiveTelemetryService`, `AuditLogService`, `NotificationService`, `RiskScoringService`, `LexiconSentimentService`, and fault-tolerant `Services/External/*` integrations.
- **Strict 3-Role RBAC (Web Policies + API Sanctum + Route Middleware)**:
  - **Administrator (`ADMIN`)**: Central system supervisor — manages Operator/Customer accounts, Carriers & Locations/Ports master catalogs, Analyst Articles, Pure-PHP Sentiment Lexicon (`positive_words` & `negative_words`), configurable deterministic delay threshold (`12h` / `18h` / `24h` / custom), immutable `audit_logs`, real MySQL carrier efficiency KPIs, and full Global Risk Intelligence.
  - **Logistics Operator (`OPERATOR`)**: Operational staff — creates & updates shipments, advances strict lifecycle states, appends chronological multimodal tracking events, manages exceptions, and monitors live port clocks/weather/risk. Restricted (`403`) from admin users, system settings, and audit logs.
  - **Customer Importer (`CUSTOMER`)**: Company buyer (e.g., PT Astra Komponen, PT TechIndo Elektronik, PT Medika Farma) — strictly scoped to their **own shipments only** (viewing another customer's shipment returns `403 Forbidden` on both Web & API), plus personal country `watchlists` and read-only global risk/weather/FX/news dashboards.

---

## 2. Key Features

### Part A — CargoTrace Shipment Visibility Engine
- **Strict Lifecycle State Machine (FSM)**: `CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED`. Skipping states or mutating terminal `DELIVERED` records raises `422` validation errors.
- **Append-Only Multimodal Tracking Timeline**: Records chronological checkpoints across `LAND`, `SORTING`, `SEA`, and `AIR` legs with truck/vessel metadata (`vehicle_info`), location coordinates, and immutable historical integrity (`event_time >= latest_event_time`).
- **Deterministic ETA & Delay Threshold Engine**: Compares `estimated_arrival` (or `actual_arrival` once delivered) against `expected_arrival`, classifies severity (`0-6h LOW`, `>6-24h MEDIUM`, `>24h HIGH`), checks the configurable threshold (`12/18/24h`), and produces numeric rule explanations without making unverified weather delay predictions.
- **Exception Management Workflow**: Supports `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, and `DOCUMENTATION_ISSUE` across `OPEN -> INVESTIGATING -> RESOLVED` with `detected_at` & `resolved_at` timestamps and automated timeline event logging.
- **Search, Multi-Filter, Sorting & Pagination**: Server-side filtering by Shipment No., Customer, Carrier, Origin, Destination, Delayed status, Date range, and multi-column sorting.

### Part B — Global Supply Chain Risk Intelligence & 7 External Integrations
1. **Open-Meteo API** (`OpenMeteoService`): Real-time temperature, precipitation, wind speed, and marine storm codes without API key requirements.
2. **World Bank Indicators API** (`WorldBankService`): GDP, CPI inflation, population, exports, imports, real interest rates, and 5-year Chart.js macro series cached in DB.
3. **REST Countries API** (`RestCountriesService`): Sovereign metadata, official currency, spoken languages, flags, coordinates, and IANA timezones across all continents.
4. **ExchangeRate API & Frankfurter API** (`CurrencyService`): Real-time FX quotes (`USD/IDR`, `USD/EUR`, `USD/CNY`, `USD/AUD`, `USD/JPY`, etc.) plus 30-day historical curves in Chart.js.
5. **World Port Index Dataset** (`PortSeeder` + Admin CRUD): 65+ global maritime terminals with UN/LOCODEs, harbor size, max draft, congestion indicator, coordinates, and real-time IANA local clocks.
6. **GNews API + Pure-PHP Lexicon Sentiment Engine** (`NewsIntelligenceService`, `LexiconSentimentService`): Caches logistics/trade/geopolitics news into `news_cache` with graceful fallback when `GNEWS_API_KEY` is blank or quota-limited, scoring every headline in pure PHP against `positive_words` & `negative_words` tables (`Positive % / Neutral % / Negative %`).
7. **Leaflet.js + OpenStreetMap + Maritime Sea-Lanes** (`MaritimeRouteService`): Multi-mode interactive dashboard map (`CargoTrace Monitor`, `Live Weather`, `Port Distribution`), Country Search panel, real-time `UTC` & `WIB` + local port clocks, and sea-lane chokepoint waypoints so shipping lines navigate ocean straits instead of crossing landmasses.
8. **Additional Intelligence Modules**: Country Comparison Engine (`Germany vs Australia`), Customer Watchlists, and Administrator Risk Analysis Articles.
9. **Hybrid Multi-Language Picker**: Globe icon selector on Login and Dashboard topbar combining exact native `EN`/`ID` Laravel dictionaries with world-language translation while protecting technical identifiers via `.notranslate`.

---

## 3. Database Schema (20 Tables)

- **Core Operations**: `users`, `carriers`, `locations`, `shipments`, `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`, `audit_logs`, `settings`, `personal_access_tokens`, `sessions`, `cache`, `jobs`
- **Risk & Intelligence**: `countries`, `ports`, `risk_scores`, `currency_rates`, `news_cache`, `positive_words`, `negative_words`, `watchlists`, `articles`

Full Mermaid ERD and weighted formulas are documented in [`docs/ARCHITECTURE_AND_ERD.md`](docs/ARCHITECTURE_AND_ERD.md).

---

## 4. Local Setup (Laragon / Windows) & Automated Testing

### Prerequisites
- PHP `^8.3` (`ext-pdo_mysql`, `ext-mbstring`, `ext-openssl`, `ext-json`; `ext-pdo_sqlite` for running test suite in memory)
- Composer `2.x`
- MySQL `8.0+`
- Node.js `18+` & NPM

### Installation Steps
```bash
git clone <repository-url> project_akhir
cd project_akhir

# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env DB_DATABASE=cargotrace, DB_USERNAME=root, DB_PASSWORD=

# 3. Migrate and seed all 20 tables + demo data
php artisan migrate:fresh --seed

# 4. Build Tailwind CSS + Leaflet + Chart.js bundle to public/build/
npm run build
```

### Seeded Demo Credentials
| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **ADMIN** | Dr. Hendra Wijaya (Admin) | `admin@cargotrace.id` | `AdminCargo2026!` |
| **OPERATOR** | Raka Pratama (Staff) | `operator@cargotrace.id` | `OperatorCargo2026!` |
| **CUSTOMER** | PT Astra Komponen | `procurement@astrakomponen.co.id` | `CustomerCargo2026!` |
| **CUSTOMER** | PT TechIndo Elektronik | `supply@techindoelektronik.co.id` | `CustomerCargo2026!` |
| **CUSTOMER** | PT Medika Farma | `import@medikafarma.co.id` | `CustomerCargo2026!` |

### Running Automated Tests (PHPUnit)
```bash
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit
```
Covers deterministic `EtaService`, pure-PHP `LexiconSentimentService` + `RiskScoringService`, Sanctum Auth & 3-role RBAC `403` enforcement, shipment CRUD + FSM transitions, append-only chronological tracking, exception workflow, mocked external HTTP integration (`Http::fake()`), and full Web Portal view rendering (`20 tests, 166 assertions`).

### Postman REST API Collection
Import [`docs/CargoTrace.postman_collection.json`](docs/CargoTrace.postman_collection.json) directly into Postman. Authenticate using **Login** to auto-store `{{token}}` and test all 40 Sanctum JSON endpoints.

---

## 5. InfinityFree Shared Hosting Deployment Guide

CargoTrace is engineered specifically for shared PHP/MySQL hosting without SSH or background daemon workers:
1. `QUEUE_CONNECTION=sync`, `CACHE_STORE=database`, and `SESSION_DRIVER=database` are configured in `.env.example` so zero Redis/Horizon workers are needed.
2. Run `npm run build` locally so compiled assets exist inside `public/build/`.
3. Export your migrated local MySQL database (`cargotrace.sql`) from HeidiSQL/phpMyAdmin and import it into your InfinityFree MySQL database.
4. Upload the project files to `htdocs/` (a root `.htaccess` is already included to block dotfiles/internals while routing cleanly into `public/`).
5. Create a production `.env` directly on the server with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-subdomain.infinityfreeapp.com`, and your InfinityFree DB credentials. **Never commit `.env` or private API keys to Git.**

---

## 6. External Data & Attribution
- Map Tiles: `© OpenStreetMap contributors` via **Leaflet.js**
- Weather Telemetry: **Open-Meteo** Free Forecast API
- Macroeconomic Indicators: **World Bank Open Data API**
- Sovereign Metadata & Flags: **REST Countries API** & FlagCDN
- Currency Exchange & 30d History: **ExchangeRate-API** & **Frankfurter (ECB) API**
- Global Maritime Hubs: **World Port Index** baseline dataset
- News Intelligence: **GNews API** with local MySQL cache & lexicon scoring

---

## 7. Known Limitations & Future Improvements
- **Carrier GPS / AIS Telemetry**: Real-time vessel coordinates rely on scheduled operator/forwarder tracking checkpoints and sea-lane waypoints rather than paid commercial AIS transponder feeds.
- **Automated Background Sync & Live Wire Ticker**: On shared hosting without cron/workers, external API updates refresh cleanly in parallel (`Http::pool` for Open-Meteo hub batches, FX, and GNews) on a 30–60m cache window triggered asynchronously by the dashboard's **LIVE WIRE** ticker & 45s auto-polling (`/dashboard/live-pulse` and `/api/live-feed`). Configured with `trustProxies(at: '*')` and automatic HTTPS URL enforcement for InfinityFree SSL compatibility.
- **Webhook & Email Notifications**: Currently persists in-app alerts into the `notifications` table; configuring SMTP mailers or Slack webhooks in `NotificationService` extends alerts externally.
