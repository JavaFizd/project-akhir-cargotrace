<?php

namespace Tests\Unit;

use App\Models\Country;
use App\Models\CurrencyRate;
use App\Models\NewsCache;
use App\Services\LexiconSentimentService;
use App\Services\RiskScoringService;
use Database\Seeders\LexiconSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LexiconAndRiskServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pure_php_lexicon_sentiment_classifies_supply_chain_headlines(): void
    {
        $this->seed(LexiconSeeder::class);

        $service = app(LexiconSentimentService::class);

        $negative = $service->analyze('Inflation increases while exports decrease due to war.');
        $this->assertSame('Negative', $negative['sentiment_label']);
        $this->assertContains('increase', $negative['positive_hits']);
        $this->assertContains('inflation', $negative['negative_hits']);
        $this->assertContains('decrease', $negative['negative_hits']);
        $this->assertContains('war', $negative['negative_hits']);
        $this->assertGreaterThan($negative['positive_score'], $negative['negative_score']);

        $positive = $service->analyze('Port productivity improves with strong container capacity growth.');
        $this->assertSame('Positive', $positive['sentiment_label']);
        $this->assertGreaterThan(0, $positive['net_score']);

        $neutral = $service->analyze('Vessel schedule published for next Tuesday.');
        $this->assertSame('Neutral', $neutral['sentiment_label']);
    }

    public function test_weighted_risk_scoring_engine_computes_accurate_formula_and_levels(): void
    {
        $country = Country::query()->create([
            'iso2' => 'EG',
            'iso3' => 'EGY',
            'name' => 'Egypt',
            'region' => 'Africa',
            'currency_code' => 'EGP',
            'latitude' => 31.26,
            'longitude' => 32.30,
            'inflation_pct' => 20.0, // high inflation component (capped at 100)
            'weather_snapshot' => [
                'weather_risk_score' => 60.0,
                'condition' => 'Strong Coastal Winds',
            ],
        ]);

        CurrencyRate::query()->create([
            'base_currency' => 'USD',
            'target_currency' => 'EGP',
            'rate' => 48.5,
            'previous_rate' => 45.0,
            'change_pct' => 7.7, // high FX move -> capped near 100
            'recorded_at' => now(),
        ]);

        NewsCache::query()->create([
            'country_code' => 'EG',
            'topic' => 'geopolitics',
            'title' => 'Red Sea maritime disruption creates delay risk',
            'url' => 'https://example.com/egypt-news-1',
            'url_hash' => hash('sha256', 'https://example.com/egypt-news-1'),
            'sentiment_label' => 'Negative',
            'sentiment_score' => -3,
            'published_at' => now(),
            'fetched_at' => now(),
        ]);

        $riskService = app(RiskScoringService::class);
        $score = $riskService->calculateForCountry($country, true);

        // Weather 60*0.30 (18) + Inflation 100*0.20 (20) + News 100*0.40 (40) + FX 100*0.10 (10) = 88.00
        $this->assertEquals(88.0, $score->total_risk);
        $this->assertSame('HIGH', $score->risk_level);
        $this->assertSame('LOW', $riskService->classifyRiskLevel(24.0));
        $this->assertSame('MEDIUM', $riskService->classifyRiskLevel(48.0));
        $this->assertSame('HIGH', $riskService->classifyRiskLevel(75.0));
    }
}
