<?php

namespace App\Services\External;

use App\Models\CurrencyRate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class CurrencyService
{
    /**
     * Key global trade currencies tracked relative to USD.
     *
     * @var list<string>
     */
    public const TRACKED_CURRENCIES = [
        'IDR', 'EUR', 'CNY', 'AUD', 'JPY', 'SGD', 'GBP', 'INR', 'KRW', 'MYR', 'THB', 'AED', 'SAR', 'CAD', 'BRL',
    ];

    /**
     * Return latest currency rates (syncing from ExchangeRate API + Frankfurter 30d history when cache expires).
     *
     * @return Collection<int, CurrencyRate>
     */
    public function getLatestRates(bool $forceRefresh = false): Collection
    {
        $cacheKey = 'cargotrace_currency_rates_synced';

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        if (! Cache::has($cacheKey)) {
            $this->syncFromExternalApis();
            Cache::put($cacheKey, true, 3600);
        }

        return CurrencyRate::query()
            ->where('base_currency', 'USD')
            ->orderBy('target_currency')
            ->get();
    }

    public function syncFromExternalApis(): void
    {
        $erBase = rtrim((string) config('services.currency.exchange_rate_url', 'https://open.er-api.com/v6'), '/');
        $frankfurterBase = rtrim((string) config('services.currency.frankfurter_url', 'https://api.frankfurter.app'), '/');
        $timeout = (int) config('services.currency.timeout', 6);

        $liveRates = [];
        $historicalSeries = [];

        try {
            $erResponse = Http::timeout($timeout)->acceptJson()->get("{$erBase}/latest/USD");

            if ($erResponse->successful()) {
                $rates = $erResponse->json('rates');

                if (is_array($rates)) {
                    $liveRates = $rates;
                }
            }
        } catch (Throwable) {
            // Keep existing DB snapshot if API unreachable
        }

        try {
            $end = now()->format('Y-m-d');
            $start = now()->subDays(30)->format('Y-m-d');
            $frankfurterTargets = implode(',', array_intersect(self::TRACKED_CURRENCIES, ['IDR', 'EUR', 'CNY', 'AUD', 'JPY', 'SGD', 'GBP', 'INR', 'KRW', 'MYR', 'THB', 'CAD', 'BRL']));

            $histResponse = Http::timeout($timeout)
                ->acceptJson()
                ->get("{$frankfurterBase}/{$start}..{$end}", [
                    'from' => 'USD',
                    'to' => $frankfurterTargets,
                ]);

            if ($histResponse->successful()) {
                $ratesByDate = $histResponse->json('rates');

                if (is_array($ratesByDate)) {
                    ksort($ratesByDate);
                    foreach ($ratesByDate as $date => $dayRates) {
                        if (! is_array($dayRates)) {
                            continue;
                        }
                        foreach ($dayRates as $code => $val) {
                            $historicalSeries[$code][] = [
                                'date' => $date,
                                'rate' => (float) $val,
                            ];
                        }
                    }
                }
            }
        } catch (Throwable) {
            // Keep stored 30d history if Frankfurter is unavailable
        }

        if (empty($liveRates)) {
            return;
        }

        foreach (self::TRACKED_CURRENCIES as $code) {
            if (! isset($liveRates[$code])) {
                continue;
            }

            $existing = CurrencyRate::query()
                ->where('base_currency', 'USD')
                ->where('target_currency', $code)
                ->first();

            $newRate = (float) $liveRates[$code];
            $series = $historicalSeries[$code] ?? ($existing?->history_30d ?? []);
            $previousRate = $existing?->rate ?? ($newRate * 0.996);

            if (is_array($series) && count($series) >= 2) {
                $firstPoint = $series[0]['rate'] ?? $previousRate;
                $previousRate = (float) $firstPoint;
            }

            $changePct = $previousRate > 0 ? (($newRate - $previousRate) / $previousRate) * 100 : 0.0;

            CurrencyRate::query()->updateOrCreate(
                [
                    'base_currency' => 'USD',
                    'target_currency' => $code,
                ],
                [
                    'rate' => $newRate,
                    'previous_rate' => $previousRate,
                    'change_pct' => round($changePct, 4),
                    'source' => 'exchangerate-api + frankfurter',
                    'history_30d' => $series,
                    'recorded_at' => now(),
                ],
            );
        }
    }
}
