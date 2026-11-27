<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Country;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\CarrierSeeder;
use Database\Seeders\LocationSeeder;
use App\Services\External\CurrencyService;
use App\Services\External\NewsIntelligenceService;
use App\Services\External\OpenMeteoService;
use App\Services\External\RestCountriesService;
use App\Services\External\WorldBankService;
use Database\Seeders\CountrySeeder;
use Database\Seeders\CurrencyRateSeeder;
use Database\Seeders\LexiconSeeder;
use Database\Seeders\NewsAndRiskSeeder;
use Database\Seeders\PortSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RiskIntelligenceAndApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->create([
            'name' => 'Admin Intel',
            'email' => 'admin.intel@test.local',
            'password' => 'AdminPass123!',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->seed([
            LexiconSeeder::class,
            CurrencyRateSeeder::class,
            CountrySeeder::class,
            PortSeeder::class,
            NewsAndRiskSeeder::class,
        ]);
    }

    public function test_external_api_services_parse_live_http_responses_and_fallback_cleanly(): void
    {
        Cache::flush();

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 14.5,
                    'precipitation' => 6.0,
                    'wind_speed_10m' => 38.0,
                    'weather_code' => 80,
                ],
            ], 200),
            'api.worldbank.org/*' => Http::response([
                ['page' => 1],
                [
                    ['date' => '2025', 'value' => 4.25],
                    ['date' => '2024', 'value' => 3.80],
                ],
            ], 200),
            'restcountries.com/*' => Http::response([[
                'name' => ['official' => 'Federal Republic of Germany'],
                'region' => 'Europe',
                'subregion' => 'Western Europe',
                'capital' => ['Berlin'],
                'population' => 84500000,
                'currencies' => ['EUR' => ['name' => 'Euro', 'symbol' => '€']],
                'languages' => ['deu' => 'German'],
                'timezones' => ['UTC+01:00'],
                'flags' => ['svg' => 'https://flagcdn.com/de.svg'],
            ]], 200),
            'open.er-api.com/*' => Http::response([
                'rates' => ['IDR' => 15950.0, 'EUR' => 0.92, 'CNY' => 7.21, 'AUD' => 1.51, 'JPY' => 152.3],
            ], 200),
            'api.frankfurter.app/*' => Http::response([
                'rates' => [
                    '2026-10-15' => ['IDR' => 15800.0, 'EUR' => 0.91],
                    '2026-11-01' => ['IDR' => 15950.0, 'EUR' => 0.92],
                ],
            ], 200),
        ]);

        $germany = Country::query()->where('iso2', 'DE')->firstOrFail();

        $weather = app(OpenMeteoService::class)->syncCountryWeather($germany, true);
        $this->assertSame('open-meteo-live', $weather['source']);
        $this->assertSame(14.5, $weather['temperature_c']);

        $wb = app(WorldBankService::class)->syncCountryIndicators($germany, true);
        $this->assertNotNull($wb->last_synced_at);

        $rc = app(RestCountriesService::class)->syncCountryProfile($germany);
        $this->assertSame('Berlin', $rc->capital);

        app(CurrencyService::class)->getLatestRates(true);
        $this->assertDatabaseHas('currency_rates', ['target_currency' => 'IDR', 'rate' => 15950.0]);

        // Now verify graceful fallback on 500 timeout without throwing
        Cache::flush();
        Http::fake([
            '*' => Http::response(['error' => 'upstream error'], 500),
        ]);

        $fallbackWeather = app(OpenMeteoService::class)->getWeatherForCoordinates(53.55, 9.99, $germany->weather_snapshot);
        $this->assertArrayHasKey('temperature_c', $fallbackWeather);

        $newsPayload = app(NewsIntelligenceService::class)->getNewsWithSentiment(null, 'DE');
        $this->assertArrayHasKey('sentiment_summary', $newsPayload);
    }

    public function test_rest_api_risk_intelligence_and_master_endpoints_return_expected_contracts(): void
    {
        $client = $this->actingAs($this->admin, 'sanctum');

        $client->getJson('/api/dashboard/summary')
            ->assertStatus(200)
            ->assertJsonStructure(['success', 'data' => ['total_shipments', 'on_time_rate', 'global_avg_risk']]);

        $client->getJson('/api/countries')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $client->getJson('/api/countries/compare?first=DE&second=AU')
            ->assertStatus(200)
            ->assertJsonPath('data.first.country.iso2', 'DE')
            ->assertJsonPath('data.second.country.iso2', 'AU');

        $client->getJson('/api/risk')
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta' => ['weights']]);

        $client->getJson('/api/ports?all=1')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $client->getJson('/api/currency')
            ->assertStatus(200)
            ->assertJsonPath('meta.base_currency', 'USD');

        $client->getJson('/api/news')
            ->assertStatus(200)
            ->assertJsonStructure(['meta' => ['sentiment_summary', 'api_mode']]);

        $client->postJson('/api/news/analyze', [
            'text' => 'Inflation increases while exports decrease due to war.',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.sentiment_label', 'Negative');

        $country = Country::query()->where('iso2', 'DE')->firstOrFail();

        $watch = $client->postJson('/api/watchlists', [
            'country_id' => $country->id,
            'alert_threshold' => 55,
            'notes' => 'Auto parts supply lane',
        ]);
        $watch->assertStatus(201);

        $client->postJson('/api/articles', [
            'country_id' => $country->id,
            'title' => 'Hamburg Terminal Winter Congestion Brief',
            'category' => 'MARITIME',
            'risk_outlook' => 'MEDIUM',
            'summary' => 'Cold weather shifts feeder berthing schedules by 8-12 hours.',
            'content' => 'Full analytical advisory for Indonesian automotive importers.',
        ])->assertStatus(201);

        $client->getJson('/api/articles')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Hamburg Terminal Winter Congestion Brief']);
    }

    public function test_all_web_portal_views_render_cleanly_for_authenticated_admin(): void
    {
        $routes = [
            '/dashboard',
            '/shipments',
            '/shipments/create',
            '/tracking-history',
            '/route-map',
            '/exceptions',
            '/intelligence/countries?country=DE',
            '/intelligence/compare?first=DE&second=AU',
            '/intelligence/weather',
            '/intelligence/analytics?currency=IDR',
            '/intelligence/news?analyze_text=Inflation+increases+while+exports+decrease+due+to+war',
            '/intelligence/watchlist',
            '/carriers',
            '/locations',
            '/notifications',
            '/admin/users',
            '/admin/settings',
            '/admin/audit-logs',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($this->admin)
                ->get($uri)
                ->assertStatus(200);
        }
    }

    public function test_dashboard_live_pulse_and_api_live_feed_sync_batch_weather_and_scope_by_role(): void
    {
        $this->seed([
            CarrierSeeder::class,
            LocationSeeder::class,
        ]);

        $customerA = User::query()->create([
            'name' => 'Importer Alpha',
            'company_name' => 'PT Alpha Impor',
            'email' => 'alpha@importer.test',
            'password' => 'Customer123!',
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $customerB = User::query()->create([
            'name' => 'Importer Beta',
            'company_name' => 'PT Beta Impor',
            'email' => 'beta@importer.test',
            'password' => 'Customer123!',
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $carrier = Carrier::query()->firstOrFail();
        $origin = Location::query()->where('code', 'DEHAM')->firstOrFail();
        $dest = Location::query()->where('code', 'IDTPP')->firstOrFail();

        Shipment::query()->create([
            'shipment_number' => 'CT-LIVE-ALPHA',
            'customer_id' => $customerA->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'current_location_id' => $origin->id,
            'current_location_name' => $origin->name,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'cargo_type' => 'Electronics',
            'expected_departure' => now()->subDay(),
            'expected_arrival' => now()->addDays(2),
            'estimated_arrival' => now()->addDays(2),
            'created_by' => $this->admin->id,
        ]);

        Shipment::query()->create([
            'shipment_number' => 'CT-LIVE-BETA',
            'customer_id' => $customerB->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'current_location_id' => $origin->id,
            'current_location_name' => $origin->name,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'cargo_type' => 'Machinery',
            'expected_departure' => now()->subDay(),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
            'created_by' => $this->admin->id,
        ]);

        Cache::flush();

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 27.5,
                    'precipitation' => 1.2,
                    'wind_speed_10m' => 22.0,
                    'weather_code' => 2,
                ],
            ], 200),
            'open.er-api.com/*' => Http::response([
                'rates' => ['IDR' => 15880.0, 'EUR' => 0.93, 'CNY' => 7.20, 'JPY' => 153.1],
            ], 200),
            'api.frankfurter.app/*' => Http::response([
                'rates' => ['2026-11-10' => ['IDR' => 15880.0, 'EUR' => 0.93]],
            ], 200),
        ]);

        // Admin triggers background live pulse sync
        $adminPulse = $this->actingAs($this->admin)
            ->getJson('/dashboard/live-pulse?sync=1');

        $adminPulse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.metrics.total_shipments', 2)
            ->assertJsonStructure([
                'data' => [
                    'metrics',
                    'fx_strip',
                    'map_shipments',
                    'map_weather_countries',
                    'ticker_items',
                    'sync_meta' => ['synced_at_wib', 'weather_live_count', 'fx_source'],
                ],
            ]);

        $this->assertGreaterThan(0, (int) $adminPulse->json('data.sync_meta.weather_live_count'));

        // Customer A MUST ONLY see Customer A shipments in live pulse & ticker (zero cross-tenant leakage)
        $custPulse = $this->actingAs($customerA)
            ->getJson('/dashboard/live-pulse');

        $custPulse->assertStatus(200)
            ->assertJsonPath('data.metrics.total_shipments', 1)
            ->assertJsonFragment(['shipment_number' => 'CT-LIVE-ALPHA'])
            ->assertJsonMissing(['shipment_number' => 'CT-LIVE-BETA']);

        // Sanctum /api/live-feed endpoint works cleanly
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/live-feed')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['ticker_items', 'sync_meta']]);

        // Weather & Ports batch sync route works cleanly
        $this->actingAs($this->admin)
            ->get('/intelligence/weather?sync_hubs=1')
            ->assertStatus(200);
    }

    public function test_port_berthing_activity_endpoint_returns_live_dock_schedule_and_vessels(): void
    {
        $port = \App\Models\Port::query()->firstOrFail();

        $res = $this->actingAs($this->admin)
            ->getJson("/intelligence/ports/{$port->id}/berthing");

        $res->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    'port' => ['id', 'name', 'unlocode', 'country_name', 'max_draft_m'],
                    'kpis' => ['total_berths', 'occupied_berths', 'occupancy_percent', 'active_sts_cranes'],
                    'active_vessels' => [
                        '*' => ['berth_code', 'vessel_name', 'carrier', 'imo_number', 'vessel_type', 'operation', 'progress_percent', 'current_draft_m', 'etd'],
                    ],
                    'empty_berths',
                    'anchorage_queue',
                ],
            ]);

        $this->assertNotEmpty($res->json('data.active_vessels'));
    }
}
