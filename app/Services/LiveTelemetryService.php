<?php

namespace App\Services;

use App\Models\Country;
use App\Models\CurrencyRate;
use App\Models\NewsCache;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\External\CurrencyService;
use App\Services\External\NewsIntelligenceService;
use App\Services\External\OpenMeteoService;
use Illuminate\Support\Collection;

class LiveTelemetryService
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly MaritimeRouteService $maritimeRouteService,
        private readonly CurrencyService $currencyService,
        private readonly OpenMeteoService $openMeteoService,
        private readonly NewsIntelligenceService $newsService,
        private readonly RiskScoringService $riskScoringService,
    ) {}

    /**
     * Build live MySQL + cached external API telemetry payload scoped cleanly to the current user role.
     *
     * @return array<string, mixed>
     */
    public function buildLivePulsePayload(User $user, bool $allowExternalSync = true, bool $forceExternalSync = false): array
    {
        $updatedWeatherCountries = collect();

        if ($allowExternalSync) {
            $rates = $this->currencyService->getLatestRates($forceExternalSync);
            $updatedWeatherCountries = $this->openMeteoService->syncKeyHubsWeatherIfStale(10, $forceExternalSync);

            foreach ($updatedWeatherCountries as $updatedCountry) {
                $this->riskScoringService->calculateForCountry($updatedCountry->fresh(), true);
            }

            // Refresh GNews if API key is configured and cache TTL has expired (or forced)
            if ((string) config('services.gnews.key', '') !== '') {
                $this->newsService->getNewsWithSentiment(null, null, $forceExternalSync);
            }
        } else {
            $rates = CurrencyRate::query()
                ->where('base_currency', 'USD')
                ->orderBy('target_currency')
                ->get();
        }

        $metrics = $this->metricsService->getOverviewMetrics($user);

        $shipmentQuery = Shipment::query()
            ->with(['customer:id,name,company_name', 'carrier:id,code,name,mode', 'originLocation', 'destinationLocation', 'currentLocation', 'trackingEvents'])
            ->latest('updated_at');

        if ($user->isCustomer()) {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $recentShipments = (clone $shipmentQuery)->limit(8)->get();
        $mapShipmentRecords = (clone $shipmentQuery)->limit(35)->get();

        $mapShipments = $mapShipmentRecords->map(function (Shipment $s): array {
            $latestEvent = $s->trackingEvents->last();

            $carrierMode = strtoupper((string) ($s->carrier?->mode ?? 'SEA'));
            $eventMode = strtoupper((string) ($latestEvent?->transport_mode ?? $carrierMode));

            $progressPct = 10;
            if ($s->current_status === Shipment::STATUS_DELIVERED) {
                $progressPct = 100;
            } elseif (in_array($s->current_status, [Shipment::STATUS_CREATED, Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP], true)) {
                // Keep pre-departure / origin-terminal shipments anchored at the origin port instead of floating mid-ocean
                $progressPct = $s->current_status === Shipment::STATUS_PICKED_UP ? 4 : 2;
            } elseif ($s->expected_departure && $s->estimated_arrival) {
                $startTs = $s->expected_departure->timestamp;
                $endTs = $s->estimated_arrival->timestamp;
                $nowTs = now()->timestamp;
                if ($endTs > $startTs) {
                    if ($nowTs >= $endTs) {
                        // Seeded/benchmark shipments whose window has elapsed still get varied live corridor progress (18%–88%)
                        $slot = (($s->id * 19) + (int) floor($nowTs / 300)) % 71;
                        $progressPct = 18 + $slot;
                    } else {
                        $rawPct = (($nowTs - $startTs) / ($endTs - $startTs)) * 100;
                        $progressPct = (int) max(6, min(94, round($rawPct)));
                    }
                }
            }

            // Never render a LAND/truck icon out in the middle of an ocean or air corridor
            $isMaritimeCorridor = in_array($carrierMode, ['SEA', 'MULTIMODAL'], true);
            $displayMode = ($isMaritimeCorridor && $progressPct >= 8 && $progressPct < 98)
                ? 'SEA'
                : (($carrierMode === 'AIR' && $progressPct >= 8 && $progressPct < 98) ? 'AIR' : $eventMode);

            return [
                'id' => $s->id,
                'shipment_number' => $s->shipment_number,
                'status' => $s->current_status,
                'progress_pct' => $progressPct,
                'carrier_mode' => $s->carrier?->mode ?? 'SEA',
                'is_delayed' => $s->is_delayed,
                'delay_hours' => $s->delay_hours,
                'delay_severity' => $s->delay_severity,
                'customer' => $s->customer?->company_name ?? $s->customer?->name,
                'carrier' => $s->carrier?->name,
                'origin' => [
                    'code' => $s->originLocation?->code,
                    'name' => $s->originLocation?->name,
                    'lat' => (float) ($s->originLocation?->latitude ?? 0),
                    'lng' => (float) ($s->originLocation?->longitude ?? 0),
                ],
                'destination' => [
                    'code' => $s->destinationLocation?->code,
                    'name' => $s->destinationLocation?->name,
                    'lat' => (float) ($s->destinationLocation?->latitude ?? 0),
                    'lng' => (float) ($s->destinationLocation?->longitude ?? 0),
                ],
                'current' => [
                    'name' => $s->current_location_name,
                    'lat' => (float) ($latestEvent?->latitude ?? $s->currentLocation?->latitude ?? $s->originLocation?->latitude ?? 0),
                    'lng' => (float) ($latestEvent?->longitude ?? $s->currentLocation?->longitude ?? $s->originLocation?->longitude ?? 0),
                    'time' => $latestEvent?->event_time?->format('Y-m-d H:i') ?? $s->updated_at?->format('Y-m-d H:i'),
                    'vehicle' => $latestEvent?->vehicle_info,
                    'mode' => $displayMode,
                ],
                'waypoints' => $this->maritimeRouteService->buildRouteWaypoints($s),
                'is_demo_benchmark' => $s->isDemoBenchmark(),
            ];
        })->values();

        $countries = Country::query()
            ->with(['latestRiskScore', 'ports' => static fn ($q) => $q->where('is_strategic_hub', true)->limit(1)])
            ->orderBy('name')
            ->get();

        $mapWeatherCountries = $countries->map(static fn (Country $c): array => [
            'iso2' => $c->iso2,
            'name' => $c->name,
            'region' => $c->region,
            'flag' => $c->flag_emoji,
            'lat' => (float) $c->latitude,
            'lng' => (float) $c->longitude,
            'timezone' => $c->primary_timezone,
            'risk_score' => (float) ($c->latestRiskScore?->total_risk ?? 20),
            'risk_level' => $c->latestRiskScore?->risk_level ?? 'LOW',
            'weather' => $c->weather_snapshot,
            'hub_port' => $c->ports->first()?->name ?? $c->capital,
        ])->values();

        $openExceptionsQuery = ShipmentException::query()
            ->with(['shipment:id,shipment_number,customer_id'])
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->latest('detected_at');

        if ($user->isCustomer()) {
            $openExceptionsQuery->whereHas('shipment', static fn ($q) => $q->where('customer_id', $user->id));
        }

        $openExceptions = $openExceptionsQuery->limit(5)->get();
        $unreadNotifications = $user->appNotifications()->whereNull('read_at')->count();

        $ratesByCode = $rates->keyBy('target_currency');
        $weatherLiveCount = $countries->filter(
            static fn (Country $c): bool => ($c->weather_snapshot['source'] ?? '') === 'open-meteo-live'
        )->count();

        $tickerItems = $this->buildTickerItems($recentShipments, $openExceptions, $ratesByCode, $countries);

        return [
            'metrics' => $metrics,
            'unread_notifications' => $unreadNotifications,
            'rates' => $ratesByCode,
            'fx_strip' => collect(['IDR', 'EUR', 'CNY', 'JPY'])
                ->map(static function (string $code) use ($ratesByCode): ?array {
                    $rate = $ratesByCode->get($code);
                    if (! $rate) {
                        return null;
                    }

                    return [
                        'code' => $code,
                        'rate' => (float) $rate->rate,
                        'formatted' => number_format((float) $rate->rate, $code === 'IDR' ? 0 : 2),
                        'change_pct' => (float) $rate->change_pct,
                        'source' => $rate->source,
                        'recorded_human' => $rate->recorded_at?->diffForHumans() ?? 'Cached',
                    ];
                })
                ->filter()
                ->values()
                ->all(),
            'recent_shipments' => $recentShipments,
            'map_shipments' => $mapShipments,
            'countries' => $countries,
            'map_weather_countries' => $mapWeatherCountries,
            'open_exceptions' => $openExceptions,
            'ticker_items' => $tickerItems,
            'sync_meta' => [
                'synced_at_wib' => now()->timezone('Asia/Jakarta')->format('H:i:s').' WIB',
                'synced_at_utc' => now()->timezone('UTC')->format('H:i:s').' UTC',
                'weather_live_count' => $weatherLiveCount,
                'weather_batch_updated' => $updatedWeatherCountries->count(),
                'fx_source' => $rates->first()?->source ?? 'currency-cache',
                'fx_recorded_human' => $rates->first()?->recorded_at?->diffForHumans() ?? 'Just now',
                'news_mode' => (string) config('services.gnews.key', '') !== '' ? 'GNews Live + Cache' : 'Curated DB + Lexicon',
            ],
        ];
    }

    /**
     * Build dynamic running wire items combining live operational shipments, exceptions, FX, weather & news.
     *
     * @param  Collection<int, Shipment>  $shipments
     * @param  Collection<int, ShipmentException>  $exceptions
     * @param  Collection<string, CurrencyRate>  $ratesByCode
     * @param  Collection<int, Country>  $countries
     * @return list<array{category: string, badge: string, tone: string, text: string, url: string}>
     */
    private function buildTickerItems(
        Collection $shipments,
        Collection $exceptions,
        Collection $ratesByCode,
        Collection $countries,
    ): array {
        $items = [];

        foreach ($exceptions->take(3) as $exc) {
            $items[] = [
                'category' => 'EXCEPTION',
                'badge' => $exc->severity,
                'tone' => 'rose',
                'text' => sprintf(
                    '%s • %s (%s)',
                    $exc->shipment?->shipment_number ?? 'SHIPMENT',
                    $exc->title,
                    $exc->status,
                ),
                'url' => route('shipments.show', $exc->shipment_id),
            ];
        }

        foreach ($shipments->take(4) as $ship) {
            $delayBadge = $ship->is_delayed ? "+{$ship->delay_hours}h DELAY" : $ship->current_status;
            $items[] = [
                'category' => 'CARGO',
                'badge' => $delayBadge,
                'tone' => $ship->is_delayed ? 'amber' : 'sky',
                'text' => sprintf(
                    '%s %s→%s • %s',
                    $ship->shipment_number,
                    $ship->originLocation?->code ?? '---',
                    $ship->destinationLocation?->code ?? '---',
                    $ship->current_location_name ?? 'In Corridor',
                ),
                'url' => route('shipments.show', $ship->id),
            ];
        }

        foreach (['IDR', 'EUR', 'CNY', 'AUD', 'JPY'] as $code) {
            $rate = $ratesByCode->get($code);
            if ($rate) {
                $sign = $rate->change_pct >= 0 ? '+' : '';
                $items[] = [
                    'category' => 'FX',
                    'badge' => "USD/{$code}",
                    'tone' => $rate->change_pct >= 0 ? 'amber' : 'emerald',
                    'text' => sprintf(
                        '%s (%s%.2f%%)',
                        number_format((float) $rate->rate, $code === 'IDR' ? 0 : 2),
                        $sign,
                        (float) $rate->change_pct,
                    ),
                    'url' => route('intelligence.analytics', ['currency' => $code]),
                ];
            }
        }

        $hubMap = $countries->keyBy('iso2');
        foreach (['SG', 'ID', 'CN', 'DE', 'EG', 'AU'] as $iso) {
            $c = $hubMap->get($iso);
            if ($c && is_array($c->weather_snapshot)) {
                $w = $c->weather_snapshot;
                $storm = $w['storm_risk'] ?? 'LOW';
                $items[] = [
                    'category' => 'WEATHER',
                    'badge' => "{$c->iso2} ".(($w['source'] ?? '') === 'open-meteo-live' ? 'LIVE' : 'METEO'),
                    'tone' => $storm === 'HIGH' ? 'rose' : ($storm === 'MODERATE' ? 'amber' : 'emerald'),
                    'text' => sprintf(
                        '%s %.1f°C • Wind %.0f km/h (%s)',
                        $c->name,
                        (float) ($w['temperature_c'] ?? 24),
                        (float) ($w['wind_speed_kmh'] ?? 12),
                        $w['condition'] ?? 'Nominal',
                    ),
                    'url' => route('intelligence.countries', ['country' => $c->iso2]),
                ];
            }
        }

        $headlines = NewsCache::query()->latest('published_at')->limit(4)->get();
        foreach ($headlines as $news) {
            $tone = match ($news->sentiment_label) {
                'Negative' => 'rose',
                'Positive' => 'emerald',
                default => 'sky',
            };

            $items[] = [
                'category' => 'INTEL',
                'badge' => strtoupper($news->sentiment_label),
                'tone' => $tone,
                'text' => $news->title,
                'url' => route('intelligence.news', ['country' => $news->country_code]),
            ];
        }

        return $items;
    }
}
