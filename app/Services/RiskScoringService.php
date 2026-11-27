<?php

namespace App\Services;

use App\Models\Country;
use App\Models\CurrencyRate;
use App\Models\NewsCache;
use App\Models\RiskScore;

class RiskScoringService
{
    /**
     * Weighted Supply Chain Risk Scoring Engine:
     * Total Risk = Weather (30%) + Inflation (20%) + Political News (40%) + Currency (10%).
     */
    public function calculateForCountry(Country $country, bool $persist = true): RiskScore
    {
        $weights = config('cargotrace.risk_weights', [
            'weather' => 0.30,
            'inflation' => 0.20,
            'political_news' => 0.40,
            'currency' => 0.10,
        ]);

        $weatherRisk = $this->computeWeatherComponent($country);
        $inflationRisk = $this->computeInflationComponent($country);
        $newsRisk = $this->computeNewsSentimentComponent($country);
        $currencyRisk = $this->computeCurrencyComponent($country);

        $totalRisk = round(
            ($weatherRisk * (float) $weights['weather']) +
            ($inflationRisk * (float) $weights['inflation']) +
            ($newsRisk * (float) $weights['political_news']) +
            ($currencyRisk * (float) $weights['currency']),
            2,
        );

        $totalRisk = min(100.0, max(0.0, $totalRisk));
        $riskLevel = $this->classifyRiskLevel($totalRisk);

        $breakdown = [
            'weights' => $weights,
            'formula' => sprintf(
                '(%.1f * 0.30) + (%.1f * 0.20) + (%.1f * 0.40) + (%.1f * 0.10) = %.2f',
                $weatherRisk,
                $inflationRisk,
                $newsRisk,
                $currencyRisk,
                $totalRisk,
            ),
            'inputs' => [
                'inflation_pct' => $country->inflation_pct,
                'currency_code' => $country->currency_code,
                'weather_condition' => $country->weather_snapshot['condition'] ?? 'Nominal',
            ],
        ];

        $attributes = [
            'country_id' => $country->id,
            'weather_risk' => round($weatherRisk, 2),
            'inflation_risk' => round($inflationRisk, 2),
            'political_news_risk' => round($newsRisk, 2),
            'currency_risk' => round($currencyRisk, 2),
            'total_risk' => $totalRisk,
            'risk_level' => $riskLevel,
            'breakdown' => $breakdown,
            'calculated_at' => now(),
        ];

        if ($persist) {
            return RiskScore::query()->create($attributes);
        }

        return new RiskScore($attributes);
    }

    public function classifyRiskLevel(float $totalRisk): string
    {
        $lowMax = (float) config('cargotrace.risk_levels.low_max', 33.99);
        $mediumMax = (float) config('cargotrace.risk_levels.medium_max', 66.99);

        if ($totalRisk <= $lowMax) {
            return 'LOW';
        }

        if ($totalRisk <= $mediumMax) {
            return 'MEDIUM';
        }

        return 'HIGH';
    }

    private function computeWeatherComponent(Country $country): float
    {
        $snapshot = $country->weather_snapshot;

        if (is_array($snapshot) && isset($snapshot['weather_risk_score'])) {
            return min(100.0, max(0.0, (float) $snapshot['weather_risk_score']));
        }

        return 18.0;
    }

    private function computeInflationComponent(Country $country): float
    {
        $inflation = (float) ($country->inflation_pct ?? 2.5);

        if ($inflation <= 0) {
            return 12.0;
        }

        // 2% baseline ~ 18 risk, 5% ~ 45 risk, 10%+ ~ 85-100 risk
        return min(100.0, max(8.0, $inflation * 8.5));
    }

    private function computeNewsSentimentComponent(Country $country): float
    {
        $articles = NewsCache::query()
            ->where('country_code', $country->iso2)
            ->latest('published_at')
            ->limit(10)
            ->get();

        if ($articles->isEmpty()) {
            return 25.0;
        }

        $total = $articles->count();
        $negative = $articles->where('sentiment_label', 'Negative')->count();
        $neutral = $articles->where('sentiment_label', 'Neutral')->count();

        $raw = (($negative * 1.0) + ($neutral * 0.35)) / $total * 100.0;

        return min(100.0, max(10.0, $raw));
    }

    private function computeCurrencyComponent(Country $country): float
    {
        if ($country->currency_code === 'USD') {
            return 10.0;
        }

        $rate = CurrencyRate::query()
            ->where('base_currency', 'USD')
            ->where('target_currency', $country->currency_code)
            ->first();

        if ($rate === null) {
            return 22.0;
        }

        $volatility = abs((float) $rate->change_pct);

        // 0.5% move -> ~15, 2% move -> ~40, 5%+ move -> ~85
        return min(100.0, max(10.0, 10.0 + ($volatility * 15.0)));
    }
}
