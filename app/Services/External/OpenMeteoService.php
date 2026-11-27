<?php

namespace App\Services\External;

use App\Models\Country;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class OpenMeteoService
{
    /**
     * Strategic maritime corridors prioritized for background/hub batch live weather synchronization.
     *
     * @var list<string>
     */
    public const STRATEGIC_HUB_ISOS = [
        'ID', 'SG', 'CN', 'DE', 'AU', 'EG', 'JP', 'US', 'NL', 'IN', 'GB', 'AE',
    ];

    /**
     * Fetch current marine/city weather from Open-Meteo API with 30-min cache and graceful fallback.
     *
     * @return array{
     *     temperature_c: float,
     *     precipitation_mm: float,
     *     wind_speed_kmh: float,
     *     weather_code: int,
     *     condition: string,
     *     storm_risk: string,
     *     weather_risk_score: float,
     *     source: string,
     *     updated_at: string
     * }
     */
    public function getWeatherForCoordinates(float $lat, float $lng, ?array $fallbackSnapshot = null): array
    {
        $cacheKey = sprintf('open_meteo_%.2f_%.2f', $lat, $lng);

        return Cache::remember($cacheKey, 1800, function () use ($lat, $lng, $fallbackSnapshot): array {
            $baseUrl = rtrim((string) config('services.open_meteo.base_url', 'https://api.open-meteo.com/v1'), '/');
            $timeout = (int) config('services.open_meteo.timeout', 6);

            try {
                $response = Http::timeout($timeout)
                    ->acceptJson()
                    ->get("{$baseUrl}/forecast", [
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'current' => 'temperature_2m,precipitation,rain,weather_code,wind_speed_10m',
                        'timezone' => 'UTC',
                    ]);

                if ($response->successful()) {
                    $current = $response->json('current');

                    if (is_array($current) && isset($current['temperature_2m'])) {
                        $temp = (float) ($current['temperature_2m'] ?? 24.0);
                        $precip = (float) ($current['precipitation'] ?? $current['rain'] ?? 0.0);
                        $wind = (float) ($current['wind_speed_10m'] ?? 12.0);
                        $code = (int) ($current['weather_code'] ?? 0);

                        return $this->formatSnapshot($temp, $precip, $wind, $code, 'open-meteo-live');
                    }
                }
            } catch (Throwable) {
                // Fall back to stored or deterministic baseline snapshot below
            }

            if (is_array($fallbackSnapshot) && isset($fallbackSnapshot['temperature_c'])) {
                $fallbackSnapshot['source'] = $fallbackSnapshot['source'] ?? 'cached-snapshot';

                return $fallbackSnapshot;
            }

            return $this->formatSnapshot(26.5, 0.4, 14.5, 2, 'fallback-baseline');
        });
    }

    public function syncCountryWeather(Country $country, bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(sprintf('open_meteo_%.2f_%.2f', (float) $country->latitude, (float) $country->longitude));
        }

        $weather = $this->getWeatherForCoordinates(
            (float) $country->latitude,
            (float) $country->longitude,
            $country->weather_snapshot,
        );

        $country->weather_snapshot = $weather;
        $country->last_synced_at = now();
        $country->save();

        return $weather;
    }

    /**
     * Concurrently synchronize strategic maritime hub countries via Open-Meteo when 30-min batch cache expires.
     *
     * @return Collection<int, Country>
     */
    public function syncKeyHubsWeatherIfStale(int $limit = 10, bool $forceRefresh = false): Collection
    {
        $batchKey = 'cargotrace_open_meteo_hubs_synced';

        if ($forceRefresh) {
            Cache::forget($batchKey);
        }

        if (Cache::has($batchKey)) {
            return collect();
        }

        $targetIsos = array_slice(self::STRATEGIC_HUB_ISOS, 0, max(1, min(12, $limit)));
        $countries = Country::query()
            ->whereIn('iso2', $targetIsos)
            ->get()
            ->keyBy('iso2');

        if ($countries->isEmpty()) {
            return collect();
        }

        $baseUrl = rtrim((string) config('services.open_meteo.base_url', 'https://api.open-meteo.com/v1'), '/');
        $timeout = min(5, max(2, (int) config('services.open_meteo.timeout', 6)));

        $updated = collect();

        try {
            $responses = Http::pool(function (Pool $pool) use ($countries, $baseUrl, $timeout): array {
                $requests = [];

                foreach ($countries as $iso2 => $country) {
                    $requests[] = $pool
                        ->as($iso2)
                        ->timeout($timeout)
                        ->acceptJson()
                        ->get("{$baseUrl}/forecast", [
                            'latitude' => (float) $country->latitude,
                            'longitude' => (float) $country->longitude,
                            'current' => 'temperature_2m,precipitation,rain,weather_code,wind_speed_10m',
                            'timezone' => 'UTC',
                        ]);
                }

                return $requests;
            });

            foreach ($countries as $iso2 => $country) {
                $response = $responses[$iso2] ?? null;

                if (! $response instanceof Response || ! $response->successful()) {
                    continue;
                }

                $current = $response->json('current');

                if (! is_array($current) || ! isset($current['temperature_2m'])) {
                    continue;
                }

                $snapshot = $this->formatSnapshot(
                    (float) ($current['temperature_2m'] ?? 24.0),
                    (float) ($current['precipitation'] ?? $current['rain'] ?? 0.0),
                    (float) ($current['wind_speed_10m'] ?? 12.0),
                    (int) ($current['weather_code'] ?? 0),
                    'open-meteo-live',
                );

                Cache::put(
                    sprintf('open_meteo_%.2f_%.2f', (float) $country->latitude, (float) $country->longitude),
                    $snapshot,
                    1800,
                );

                $country->weather_snapshot = $snapshot;
                $country->last_synced_at = now();
                $country->save();

                $updated->push($country);
            }
        } catch (Throwable) {
            // Preserve stored/cached snapshots cleanly on timeout or blocked outbound curl
        }

        // Full 30-min cache when upstream succeeds; short 3-min cooldown if network unreachable
        Cache::put($batchKey, now()->toIso8601String(), $updated->isNotEmpty() ? 1800 : 180);

        return $updated;
    }

    /**
     * @return array{
     *     temperature_c: float,
     *     precipitation_mm: float,
     *     wind_speed_kmh: float,
     *     weather_code: int,
     *     condition: string,
     *     storm_risk: string,
     *     weather_risk_score: float,
     *     source: string,
     *     updated_at: string
     * }
     */
    public function formatSnapshot(float $temp, float $precip, float $wind, int $code, string $source): array
    {
        $condition = $this->describeWeatherCode($code);
        $riskScore = $this->calculateWeatherRiskScore($precip, $wind, $code);

        $stormRisk = 'LOW';
        if ($riskScore >= 65) {
            $stormRisk = 'HIGH';
        } elseif ($riskScore >= 35) {
            $stormRisk = 'MODERATE';
        }

        return [
            'temperature_c' => round($temp, 1),
            'precipitation_mm' => round($precip, 1),
            'wind_speed_kmh' => round($wind, 1),
            'weather_code' => $code,
            'condition' => $condition,
            'storm_risk' => $stormRisk,
            'weather_risk_score' => round($riskScore, 1),
            'source' => $source,
            'updated_at' => now()->toIso8601String(),
        ];
    }

    public function calculateWeatherRiskScore(float $precipMm, float $windKmh, int $code): float
    {
        $score = 8.0;

        // Wind component (km/h)
        $score += min(45.0, max(0.0, ($windKmh - 10.0) * 0.9));

        // Precipitation component (mm/hr)
        $score += min(30.0, max(0.0, $precipMm * 3.5));

        // Severe WMO weather codes (rain/snow/thunderstorm)
        if ($code >= 95) {
            $score += 32.0;
        } elseif ($code >= 80) {
            $score += 20.0;
        } elseif ($code >= 61) {
            $score += 12.0;
        } elseif ($code >= 51) {
            $score += 6.0;
        }

        return min(100.0, max(5.0, $score));
    }

    private function describeWeatherCode(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear Sky',
            in_array($code, [1, 2, 3], true) => 'Partly Cloudy',
            in_array($code, [45, 48], true) => 'Coastal Fog',
            $code >= 51 && $code <= 57 => 'Light Drizzle',
            $code >= 61 && $code <= 67 => 'Moderate to Heavy Rain',
            $code >= 71 && $code <= 77 => 'Snowfall',
            $code >= 80 && $code <= 82 => 'Heavy Squalls',
            $code >= 95 => 'Thunderstorm / Storm Alert',
            default => 'Maritime Fair',
        };
    }
}
