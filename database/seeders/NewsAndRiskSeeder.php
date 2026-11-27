<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Country;
use App\Models\NewsCache;
use App\Models\Setting;
use App\Models\User;
use App\Models\Watchlist;
use App\Services\LexiconSentimentService;
use App\Services\RiskScoringService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsAndRiskSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        $settings = [
            ['key' => 'delay_threshold_hours', 'value' => '12', 'type' => 'integer', 'group' => 'operations', 'label' => 'Deterministic Delay Threshold (Hours)', 'description' => 'Alert threshold used by EtaService to flag threshold breaches (e.g., 12, 18, or 24 hours).'],
            ['key' => 'company_name', 'value' => 'Nusantara Global Freight', 'type' => 'string', 'group' => 'general', 'label' => 'Logistics Operator Entity', 'description' => 'Primary freight forwarder entity displayed on operational reports.'],
            ['key' => 'default_currency', 'value' => 'USD', 'type' => 'string', 'group' => 'finance', 'label' => 'Base Reporting Currency', 'description' => 'Primary currency reference for declared cargo valuation and FX analytics.'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                array_merge($setting, ['updated_by' => $admin?->id]),
            );
        }

        $sentimentService = app(LexiconSentimentService::class);

        $newsItems = [
            // Positive & stable stories (e.g. Germany, Singapore, Indonesia, Australia, Japan)
            ['DE', 'logistics', 'Hamburg Port Automation Drives Container Turnaround Efficiency and Reliable Growth', 'Terminal operators in Hamburg report stable berth windows and improved inland rail capacity for Asia-bound industrial exports.', 'European Maritime Journal', 2],
            ['DE', 'economy', 'German Industrial Manufacturing Exports Increase Amid Stable Inflation Outlook', 'Machinery and automotive component shipments strengthen as supply chain cooperation eases delivery bottlenecks.', 'EuroTrade Wire', 4],
            ['SG', 'shipping', 'Singapore Tuas Mega Port Expansion Accelerates Automated Vessel Clearance', 'New deepwater berths boost regional transshipment profit and reliable scheduling across Southeast Asia lanes.', 'Straits Logistics Review', 3],
            ['ID', 'trade', 'Tanjung Priok Digital Customs Gate Cleared Record Import Volume with Smooth Flow', 'Indonesian port digitalization improves dwell times and strengthens resilient manufacturing supply chains.', 'Nusantara Trade Post', 1],
            ['AU', 'logistics', 'Sydney Port Botany Cold-Chain Upgrade Strengthens Pharmaceutical Export Capacity', 'Dedicated temperature-controlled corridors improve reliable medical shipment schedules to Southeast Asia.', 'Pacific Freight Daily', 5],
            ['JP', 'economy', 'Yokohama Robotics Exports Surge as Maritime Carriers Normalize Schedules', 'Precision electronics shippers benefit from stable vessel capacity and fast port turnaround.', 'Nikkei Cargo Brief', 6],
            ['NL', 'shipping', 'Rotterdam Green Corridor Partnership Advances Sustainable Freight Operations', 'Clean fuel bunkering investments boost European-Asian container route reliability.', 'North Sea Shipping', 7],

            // Mixed / Negative stories (China, Egypt, India, Brazil, Nigeria, South Africa)
            ['CN', 'shipping', 'Typhoon Warning Causes Temporary Port Congestion and Vessel Delay Along East China Coast', 'Severe coastal storm triggers anchorage backlogs at Shanghai and Ningbo terminals, forcing carriers to adjust departure schedules.', 'Asia Maritime Monitor', 1],
            ['CN', 'trade', 'New Tariff Measures Increase Uncertainty and Slowdown Risk for Electronics Supply Chains', 'Trade restriction discussions raise production cost concerns even as port automation investment grows.', 'Global Trade Wire', 3],
            ['CN', 'logistics', 'Shanghai Container Throughput Shows Recovery Despite Regional Tariff Pressure', 'Export volumes improve after brief weather halt, stabilizing Asia-Indonesia component deliveries.', 'Shenzhen Freight Desk', 5],
            ['EG', 'geopolitics', 'Red Sea Security Tension Forces Major Liners to Reroute Around Cape of Good Hope', 'Ongoing geopolitical conflict and attack threats near Bab-el-Mandeb increase transit delay and insurance surcharges.', 'Suez Maritime Watch', 2],
            ['IN', 'logistics', 'Monsoon Heavy Rain Triggers Minor Container Backlog at Nhava Sheva Customs Yard', 'Heavy precipitation slows truck gate movements, causing slight cargo clearance delay for pharmaceutical precursors.', 'Indian Ocean Cargo', 4],
            ['US', 'trade', 'West Coast Port Labor Negotiation Uncertainty Prompts Shippers to Monitor Schedules', 'Importers evaluate inventory buffers amid tariff policy shifts and moderate port congestion.', 'TransPacific Freight', 6],
            ['BR', 'economy', 'Currency Volatility and Port Terminal Congestion Pressure South American Exports', 'Santos container terminals face vessel queue backlog alongside Brazilian Real depreciation.', 'Americas Trade Review', 8],
            ['ZA', 'logistics', 'Equipment Shortage and High Winds Disrupt Durban Container Berth Productivity', 'Severe weather squalls and crane downtime cause prolonged vessel waiting times and freight disruption.', 'Africa Maritime Gazette', 3],
            ['PH', 'weather', 'Tropical Cyclone Alert Halts Inter-Island Feeder Sailing Near Manila Bay', 'Storm warning prompts temporary port closure and schedule delay across Western Pacific routes.', 'ASEAN Maritime Wire', 2],
            ['TR', 'economy', 'Elevated Inflation and Exchange Rate Volatility Raise Regional Manufacturing Costs', 'High interest rates and currency pressure create margin uncertainty for industrial exporters.', 'Bosphorus Economy', 7],
            ['NG', 'logistics', 'Apapa Port Corridor Congestion and Customs Backlog Delay West African Imports', 'Inland road bottlenecks increase freight dwell times despite ongoing deepwater port expansion.', 'West Africa Logistics', 9],
            ['KR', 'trade', 'Busan Port Digitalization Boosts Semiconductor Cargo Reliability and Trade Growth', 'High-efficiency automated cranes help Korean electronics exporters sustain on-time schedules.', 'Korea Maritime News', 4],
            ['MY', 'shipping', 'Port Klang Expansion Improves Malacca Strait Feeder Connectivity and Stability', 'Additional container capacity supports smooth regional trade flow across ASEAN.', 'Malacca Strait Times', 5],
        ];

        foreach ($newsItems as [$cc, $topic, $title, $desc, $source, $hoursAgo]) {
            $url = 'https://news.cargotrace.local/wire/'.Str::slug($title);
            $analysis = $sentimentService->analyze($title.' '.$desc);

            NewsCache::query()->updateOrCreate(
                ['url_hash' => hash('sha256', $url)],
                [
                    'country_code' => $cc,
                    'topic' => $topic,
                    'title' => $title,
                    'description' => $desc,
                    'url' => $url,
                    'source_name' => $source,
                    'published_at' => now()->subHours($hoursAgo * 3),
                    'sentiment_label' => $analysis['sentiment_label'],
                    'sentiment_score' => $analysis['net_score'],
                    'positive_hits' => $analysis['positive_hits'],
                    'negative_hits' => $analysis['negative_hits'],
                    'fetched_at' => now(),
                ],
            );
        }

        // Compute deterministic Risk Scores for all countries
        $riskService = app(RiskScoringService::class);
        Country::query()->each(function (Country $country) use ($riskService): void {
            $riskService->calculateForCountry($country, true);
        });

        // Admin analytical briefings
        $countriesByIso = Country::query()->pluck('id', 'iso2');

        $articles = [
            [
                'country_id' => $countriesByIso['DE'] ?? null,
                'title' => 'Germany-Indonesia Automotive Corridor: Q4 Capacity & Customs Readiness',
                'category' => 'LOGISTICS',
                'risk_outlook' => 'LOW',
                'summary' => 'Hamburg and Rotterdam outbound sailings maintain 94% schedule integrity despite Suez diversions when buffered by 12-hour threshold alerts.',
                'content' => "Industrial machinery and precision automotive components imported from Munich and Hamburg into Tanjung Priok continue to demonstrate high resilience.\n\nOperational recommendations:\n1. Book Europe-Asia sailings via Hapag-Lloyd or Maersk dual-string services.\n2. Pre-clear HS 8708 automotive parts manifest 72 hours prior to Malacca Strait transit.\n3. Maintain a 12-hour deterministic delay escalation buffer on Cikarang warehouse deliveries.",
            ],
            [
                'country_id' => $countriesByIso['CN'] ?? null,
                'title' => 'East China Sea Monsoon & Tariff Exposure Briefing for Electronics Importers',
                'category' => 'GEOPOLITICS',
                'risk_outlook' => 'MEDIUM',
                'summary' => 'Elevated seasonal wind speeds around Yangshan and Ningbo require multi-hub routing flexibility via Shenzhen or Singapore.',
                'content' => "Electronics and semiconductor consignments originating in Shanghai and Shenzhen face moderate risk (45-52/100) driven by coastal squalls and tariff headlines.\n\nMitigation checklist:\n- Split urgent PCB cargo between Ningbo sea freight and Shenzhen consolidation hubs.\n- Monitor Open-Meteo coastal wind warnings >30 km/h before vessel departure.\n- Hedge USD/CNY invoice exposure against short-term FX drift.",
            ],
            [
                'country_id' => $countriesByIso['AU'] ?? null,
                'title' => 'Australia-Java Cold-Chain Pharmaceutical Corridors: BioPharma Compliance Update',
                'category' => 'MARITIME',
                'risk_outlook' => 'LOW',
                'summary' => 'Port Botany to Tanjung Priok reefer lanes remain low-risk with strict 2°C–8°C thermal monitoring and express quarantine clearance.',
                'content' => "Medical devices and temperature-sensitive reagents shipped from Sydney to Jakarta and Surabaya enjoy predictable transit windows.\n\nKey checks:\n- Verify BPOM import certificates prior to Port Botany gate-in.\n- Prefer dedicated reefer containers with dual-probe telemetry on CMA CGM or DHL Air Express.\n- Track local port clock alignment between AEST/AEDT (+10/+11) and WIB (+7).",
            ],
            [
                'country_id' => $countriesByIso['EG'] ?? null,
                'title' => 'Red Sea & Suez Canal Transit Risk Advisory: Cape Rerouting Impact Analysis',
                'category' => 'GEOPOLITICS',
                'risk_outlook' => 'HIGH',
                'summary' => 'Geopolitical escalation around Bab-el-Mandeb adds 10–14 days for carriers diverting around the Cape of Good Hope.',
                'content' => "Carriers operating Europe-to-Southeast-Asia strings continue to evaluate security advisories across the Red Sea corridor.\n\nSupply chain leaders should build conservative ETA buffers on European machinery orders and monitor real-time tracking checkpoints at Suez North and Bab-el-Mandeb.",
            ],
            [
                'country_id' => $countriesByIso['ID'] ?? null,
                'title' => 'USD/IDR Exchange Rate Volatility & Landed Import Cost Sensitivity',
                'category' => 'CURRENCY',
                'risk_outlook' => 'MEDIUM',
                'summary' => 'A 1.5% USD/IDR appreciation directly impacts CIF landed duties for Indonesian industrial and electronics importers.',
                'content' => "With USD/IDR hovering near Rp 15,780, procurement teams importing raw components should track 30-day Frankfurter FX trends alongside World Bank inflation baselines to optimize customs payment timing.",
            ],
        ];

        if ($admin !== null) {
            foreach ($articles as $articleData) {
                $slug = Str::slug($articleData['title']);
                Article::query()->updateOrCreate(
                    ['slug' => $slug],
                    array_merge($articleData, [
                        'author_id' => $admin->id,
                        'is_published' => true,
                        'published_at' => now()->subDays(rand(1, 10)),
                    ]),
                );
            }
        }

        // Seed favorite watchlists for Customer accounts
        $customers = User::query()->where('role', User::ROLE_CUSTOMER)->get();
        $watchIsos = ['DE', 'CN', 'AU', 'JP', 'SG'];

        foreach ($customers as $customer) {
            foreach ($watchIsos as $iso) {
                if (isset($countriesByIso[$iso])) {
                    Watchlist::query()->updateOrCreate(
                        [
                            'user_id' => $customer->id,
                            'country_id' => $countriesByIso[$iso],
                        ],
                        [
                            'notes' => 'Primary import sourcing corridor',
                            'alert_threshold' => 55,
                        ],
                    );
                }
            }
        }
    }
}
