<?php

namespace App\Services\External;

use App\Models\Country;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WorldBankService
{
    /**
     * World Bank indicator codes.
     */
    private const INDICATORS = [
        'gdp_usd' => 'NY.GDP.MKTP.CD',
        'inflation_pct' => 'FP.CPI.TOTL.ZG',
        'population' => 'SP.POP.TOTL',
        'exports_usd' => 'NE.EXP.GNFS.CD',
        'imports_usd' => 'NE.IMP.GNFS.CD',
        'interest_rate_pct' => 'FR.INR.RINR',
    ];

    public function syncCountryIndicators(Country $country, bool $forceRefresh = false): Country
    {
        $cacheKey = "world_bank_macro_{$country->iso3}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $fetched = Cache::remember($cacheKey, 86400, function () use ($country): array {
            $baseUrl = rtrim((string) config('services.world_bank.base_url', 'https://api.worldbank.org/v2'), '/');
            $timeout = (int) config('services.world_bank.timeout', 8);

            $latestValues = [];
            $yearlySeries = [];

            foreach (self::INDICATORS as $field => $indicatorCode) {
                try {
                    $response = Http::timeout($timeout)
                        ->acceptJson()
                        ->get("{$baseUrl}/country/{$country->iso3}/indicator/{$indicatorCode}", [
                            'format' => 'json',
                            'per_page' => 8,
                        ]);

                    if (! $response->successful()) {
                        continue;
                    }

                    $payload = $response->json();
                    $rows = is_array($payload) && isset($payload[1]) && is_array($payload[1]) ? $payload[1] : [];

                    foreach ($rows as $row) {
                        if (! is_array($row) || $row['value'] === null) {
                            continue;
                        }

                        $year = (string) ($row['date'] ?? '');
                        $val = (float) $row['value'];

                        if (! isset($latestValues[$field])) {
                            $latestValues[$field] = $val;
                        }

                        if ($year !== '') {
                            $yearlySeries[$year][$field] = $val;
                        }
                    }
                } catch (Throwable) {
                    // Preserve existing DB fallback values on timeout/network failure
                }
            }

            return [
                'latest' => $latestValues,
                'series' => $yearlySeries,
            ];
        });

        if (! empty($fetched['latest'])) {
            foreach ($fetched['latest'] as $field => $value) {
                if ($field === 'population') {
                    $country->population = (int) $value;
                } else {
                    $country->{$field} = round((float) $value, 3);
                }
            }

            if (! empty($fetched['series'])) {
                ksort($fetched['series']);
                $country->macro_history = array_values(array_map(
                    static fn (string $year, array $metrics): array => array_merge(['year' => $year], $metrics),
                    array_keys($fetched['series']),
                    array_values($fetched['series']),
                ));
            }

            $country->last_synced_at = now();
            $country->save();
        }

        return $country;
    }
}
