<?php

namespace App\Services\External;

use App\Models\Country;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class RestCountriesService
{
    public function syncCountryProfile(Country $country): Country
    {
        $cacheKey = "rest_country_{$country->iso2}";

        $data = Cache::remember($cacheKey, 86400, function () use ($country): ?array {
            $baseUrl = rtrim((string) config('services.rest_countries.base_url', 'https://restcountries.com/v3.1'), '/');
            $timeout = (int) config('services.rest_countries.timeout', 8);

            try {
                $response = Http::timeout($timeout)
                    ->acceptJson()
                    ->get("{$baseUrl}/alpha/{$country->iso2}");

                if ($response->successful()) {
                    $json = $response->json();

                    if (is_array($json) && isset($json[0]) && is_array($json[0])) {
                        return $json[0];
                    }
                }
            } catch (Throwable) {
                return null;
            }

            return null;
        });

        if (is_array($data)) {
            $currencies = $data['currencies'] ?? [];
            $firstCurrencyCode = is_array($currencies) ? array_key_first($currencies) : null;

            $country->official_name = $data['name']['official'] ?? $country->official_name;
            $country->region = $data['region'] ?? $country->region;
            $country->subregion = $data['subregion'] ?? $country->subregion;
            $country->capital = $data['capital'][0] ?? $country->capital;
            $country->population = isset($data['population']) ? (int) $data['population'] : $country->population;
            $country->flag_svg_url = $data['flags']['svg'] ?? $country->flag_svg_url;
            $country->languages = isset($data['languages']) && is_array($data['languages'])
                ? array_values($data['languages'])
                : $country->languages;
            $country->timezones = $data['timezones'] ?? $country->timezones;

            if ($firstCurrencyCode !== null) {
                $country->currency_code = $firstCurrencyCode;
                $country->currency_name = $currencies[$firstCurrencyCode]['name'] ?? $country->currency_name;
                $country->currency_symbol = $currencies[$firstCurrencyCode]['symbol'] ?? $country->currency_symbol;
            }

            $country->last_synced_at = now();
            $country->save();
        }

        return $country;
    }
}
