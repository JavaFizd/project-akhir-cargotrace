# CargoTrace Architecture & Entity Relationship Diagram (ERD)

## 1. Service-Layer Architecture & Request Lifecycle

CargoTrace separates HTTP transport concerns from domain business rules:

```mermaid
flowchart LR
    Client["Web Browser / Sanctum REST Client"] --> MW["Middleware (SetLocale, Auth/Sanctum, EnsureRole)"]
    MW --> Ctrl["Thin Web / API Controller"]
    Ctrl --> FR["FormRequest Validation"]
    Ctrl --> Pol["Laravel Policy (ShipmentPolicy, WatchlistPolicy)"]
    Ctrl --> Svc["Domain Service Layer"]
    Svc --> Eta["EtaService (Deterministic Threshold Rules)"]
    Svc --> Trk["TrackingService (Append-Only Chronological)"]
    Svc --> Exc["ExceptionService (Workflow + Resolution)"]
    Svc --> Sea["MaritimeRouteService (Chokepoint Waypoints)"]
    Svc --> Risk["RiskScoringService + LexiconSentimentService"]
    Svc --> Ext["External API Clients (Http:: with Timeout + Cache + DB Snapshot)"]
    Svc --> Aud["AuditLogService + NotificationService"]
    Svc --> DB[("MySQL 8 / SQLite Database (20 Tables)")]
```

---

## 2. Complete 20-Table Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ shipments : "owns (customer_id)"
    users ||--o{ shipments : "creates (created_by)"
    users ||--o{ tracking_events : "records (recorded_by)"
    users ||--o{ shipment_exceptions : "reports / resolves"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "performs (actor_id)"
    users ||--o{ watchlists : "monitors"
    users ||--o{ articles : "publishes (author_id)"
    users ||--o{ settings : "updates (updated_by)"
    users ||--o{ personal_access_tokens : "authenticates"

    carriers ||--o{ shipments : "transports"
    locations ||--o{ shipments : "origin / destination / current"
    locations ||--o{ tracking_events : "checkpoint location"

    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "chronological history"
    shipments ||--o{ shipment_exceptions : "raises alerts"
    shipments ||--o{ notifications : "triggers"
    tracking_events ||--o{ shipment_exceptions : "linked anomaly"

    countries ||--o{ ports : "hosts (country_code)"
    countries ||--o{ risk_scores : "evaluated by"
    countries ||--o{ watchlists : "monitored in"
    countries ||--o{ articles : "analyzed in"
```

---

## 3. Core Database Tables Summary (20 Tables)

| Domain | Tables | Key Constraints & Indexes |
| :--- | :--- | :--- |
| **Auth & Tokens** | `users`, `personal_access_tokens`, `sessions` | Unique `users.email`; `role` (`ADMIN`, `OPERATOR`, `CUSTOMER`), `is_active`, `locale` |
| **Core Logistics** | `carriers`, `locations`, `shipments`, `shipment_items` | Unique `carriers.code`, `locations.code`, `shipments.shipment_number`; SoftDeletes on `shipments`; Composite index on `(customer_id, current_status)` |
| **Tracking & Exceptions** | `tracking_events`, `shipment_exceptions` | Append-only chronological `(shipment_id, event_time)`; Exception `status` + `severity` indexes |
| **Alerts & Governance** | `notifications`, `audit_logs`, `settings` | Indexed unread `(user_id, read_at)`; Immutable `audit_logs.created_at`; Unique `settings.key` |
| **Global Risk Intelligence** | `countries`, `ports`, `risk_scores`, `currency_rates` | Unique `countries.iso2/iso3`, `ports.unlocode`, `(base_currency, target_currency)`; Indexed `(country_id, calculated_at)` |
| **Lexicon & Analysis** | `news_cache`, `positive_words`, `negative_words`, `watchlists`, `articles` | Unique `news_cache.url_hash`, unique `(user_id, country_id)` on `watchlists`, unique `articles.slug` |

---

## 4. Deterministic Rules Implemented

### A. Shipment Lifecycle State Machine (`ShipmentService`)
Only strictly ordered forward progression is permitted:

```mermaid
stateDiagram-v2
    [*] --> CREATED
    CREATED --> BOOKED
    BOOKED --> PICKED_UP
    PICKED_UP --> IN_TRANSIT
    IN_TRANSIT --> DELIVERED
    DELIVERED --> [*]
```

Attempting to skip stages (e.g., `CREATED -> IN_TRANSIT`) or mutate terminal `DELIVERED` raises `DomainRuleException` with HTTP `422`.

### B. Deterministic ETA & Delay Severity (`EtaService`)
- Compared target: `actual_arrival` (if `DELIVERED` and timestamp exists) otherwise `estimated_arrival`.
- If `compared > expected_arrival`, delay hours = `ceil(diffSeconds / 3600)` and `is_delayed = true`.
- Severity classification: `0 < hours <= 6` → **LOW**, `6 < hours <= 24` → **MEDIUM**, `hours > 24` → **HIGH**.
- Threshold check: `exceeds_threshold = delay_hours >= active_threshold_hours` (default configurable `12h` / `18h` / `24h`).
- Note: External weather feeds never automatically alter ETA or claim weather predicts shipment delays.

### C. Weighted Country Risk Scoring (`RiskScoringService`)
$$\text{Total Risk} = (0.30 \times \text{Weather}) + (0.20 \times \text{Inflation}) + (0.40 \times \text{Political News}) + (0.10 \times \text{Currency Volatility})$$
- **LOW Risk**: `0 – 33.99`
- **MEDIUM Risk**: `34 – 66.99`
- **HIGH Risk**: `67 – 100.00`
