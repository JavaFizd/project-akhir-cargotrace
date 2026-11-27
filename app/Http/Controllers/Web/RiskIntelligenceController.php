<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Country;
use App\Models\Port;
use App\Models\Watchlist;
use App\Services\External\CurrencyService;
use App\Services\External\NewsIntelligenceService;
use App\Services\External\OpenMeteoService;
use App\Services\External\RestCountriesService;
use App\Services\External\WorldBankService;
use App\Services\LexiconSentimentService;
use App\Services\PortBerthingService;
use App\Services\RiskScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiskIntelligenceController extends Controller
{
    public function __construct(
        private readonly OpenMeteoService $openMeteoService,
        private readonly WorldBankService $worldBankService,
        private readonly RestCountriesService $restCountriesService,
        private readonly CurrencyService $currencyService,
        private readonly NewsIntelligenceService $newsService,
        private readonly LexiconSentimentService $sentimentService,
        private readonly RiskScoringService $riskScoringService,
        private readonly PortBerthingService $portBerthingService,
    ) {}

    public function countries(Request $request): View
    {
        $countries = Country::query()->with('latestRiskScore')->orderBy('name')->get();
        $selectedIso = strtoupper((string) $request->query('country', 'DE'));
        $selectedCountry = $countries->firstWhere('iso2', $selectedIso) ?? $countries->first();

        if ($selectedCountry !== null && $request->boolean('sync')) {
            $this->restCountriesService->syncCountryProfile($selectedCountry);
            $this->worldBankService->syncCountryIndicators($selectedCountry, true);
            $this->openMeteoService->syncCountryWeather($selectedCountry, true);
            $this->riskScoringService->calculateForCountry($selectedCountry->fresh(), true);
            $selectedCountry = Country::query()->where('id', $selectedCountry->id)->with(['latestRiskScore', 'ports'])->first();
        } elseif ($selectedCountry !== null) {
            $selectedCountry->load('ports');
        }

        $rates = $this->currencyService->getLatestRates()->keyBy('target_currency');
        $countryCurrency = $selectedCountry ? $rates->get($selectedCountry->currency_code) : null;
        $newsPayload = $selectedCountry
            ? $this->newsService->getNewsWithSentiment(null, $selectedCountry->iso2)
            : ['articles' => collect(), 'sentiment_summary' => []];

        $isWatched = $selectedCountry !== null && Watchlist::query()
            ->where('user_id', $request->user()->id)
            ->where('country_id', $selectedCountry->id)
            ->exists();

        return view('intelligence.countries', [
            'countries' => $countries,
            'selectedCountry' => $selectedCountry,
            'countryCurrency' => $countryCurrency,
            'countryNews' => $newsPayload['articles']->take(6),
            'isWatched' => $isWatched,
            'regions' => $countries->pluck('region')->unique()->sort()->values(),
        ]);
    }

    public function compare(Request $request): View
    {
        $countries = Country::query()->with('latestRiskScore')->orderBy('name')->get();
        $firstIso = strtoupper((string) $request->query('first', 'DE'));
        $secondIso = strtoupper((string) $request->query('second', 'AU'));

        $first = $countries->firstWhere('iso2', $firstIso) ?? $countries->first();
        $second = $countries->firstWhere('iso2', $secondIso) ?? $countries->skip(1)->first() ?? $first;

        $rates = $this->currencyService->getLatestRates()->keyBy('target_currency');

        return view('intelligence.compare', [
            'countries' => $countries,
            'first' => $first,
            'second' => $second,
            'firstCurrency' => $first ? $rates->get($first->currency_code) : null,
            'secondCurrency' => $second ? $rates->get($second->currency_code) : null,
        ]);
    }

    public function weatherAndPorts(Request $request): View
    {
        if ($request->boolean('sync_hubs')) {
            $updatedHubs = $this->openMeteoService->syncKeyHubsWeatherIfStale(12, true);
            foreach ($updatedHubs as $hubCountry) {
                $this->riskScoringService->calculateForCountry($hubCountry->fresh(), true);
            }
        }

        $countries = Country::query()->with('latestRiskScore')->orderBy('name')->get();

        if ($syncIso = $request->query('sync_weather')) {
            $target = $countries->firstWhere('iso2', strtoupper((string) $syncIso));
            if ($target !== null) {
                $this->openMeteoService->syncCountryWeather($target, true);
                $this->riskScoringService->calculateForCountry($target->fresh(), true);
                $countries = Country::query()->with('latestRiskScore')->orderBy('name')->get();
            }
        }

        $portQuery = Port::query()->where('is_active', true)->orderByDesc('is_strategic_hub')->orderBy('name');

        if ($search = trim((string) $request->query('search', ''))) {
            $portQuery->where(static function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('unlocode', 'like', "%{$search}%")
                    ->orWhere('country_name', 'like', "%{$search}%");
            });
        }

        if ($region = $request->query('region')) {
            $portQuery->where('region', (string) $region);
        }

        $ports = $portQuery->paginate(18)->withQueryString();
        $allMapPorts = Port::query()->where('is_active', true)->get(['id', 'unlocode', 'name', 'country_code', 'country_name', 'region', 'harbor_size', 'latitude', 'longitude', 'timezone', 'congestion_level', 'is_strategic_hub']);

        return view('intelligence.weather-ports', [
            'countries' => $countries,
            'ports' => $ports,
            'allMapPorts' => $allMapPorts,
            'portRegions' => Port::query()->distinct()->orderBy('region')->pluck('region'),
            'globalBerthing' => $this->portBerthingService->getGlobalBerthingSummary(),
        ]);
    }

    public function portBerthing(Port $port): \Illuminate\Http\JsonResponse
    {
        $data = $this->portBerthingService->getBerthingActivity($port);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function analytics(Request $request): View
    {
        $rates = $this->currencyService->getLatestRates($request->boolean('refresh'));
        $selectedCurrencyCode = strtoupper((string) $request->query('currency', 'IDR'));
        $selectedRate = $rates->firstWhere('target_currency', $selectedCurrencyCode) ?? $rates->first();

        $countries = Country::query()->with('latestRiskScore')->orderByDesc('gdp_usd')->get();
        $topEconomies = $countries->take(10);

        return view('intelligence.analytics', [
            'rates' => $rates,
            'selectedRate' => $selectedRate,
            'countries' => $countries,
            'topEconomies' => $topEconomies,
        ]);
    }

    public function news(Request $request): View
    {
        $topic = $request->query('topic', 'all');
        $countryCode = $request->query('country');

        $payload = $this->newsService->getNewsWithSentiment(
            $topic === 'all' ? null : (string) $topic,
            $countryCode ? (string) $countryCode : null,
            $request->boolean('refresh'),
        );

        $sampleAnalysis = null;
        $sampleText = trim((string) $request->query('analyze_text', ''));
        if ($sampleText !== '') {
            $sampleAnalysis = $this->sentimentService->analyze($sampleText);
        }

        $articles = Article::query()
            ->with(['author:id,name,role', 'country:id,iso2,name,flag_emoji'])
            ->where('is_published', true)
            ->latest('published_at')
            ->get();

        return view('intelligence.news', [
            'newsItems' => $payload['articles'],
            'sentimentSummary' => $payload['sentiment_summary'],
            'apiMode' => $payload['api_mode'],
            'sampleText' => $sampleText,
            'sampleAnalysis' => $sampleAnalysis,
            'articles' => $articles,
            'countries' => Country::query()->orderBy('name')->get(['id', 'iso2', 'name', 'flag_emoji']),
        ]);
    }

    public function watchlist(Request $request): View
    {
        $watchlists = $request->user()
            ->watchlists()
            ->with(['country.latestRiskScore', 'country.ports'])
            ->latest()
            ->get();

        $allCountries = Country::query()->with('latestRiskScore')->orderBy('name')->get();

        return view('intelligence.watchlist', [
            'watchlists' => $watchlists,
            'allCountries' => $allCountries,
        ]);
    }

    public function storeWatchlist(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'alert_threshold' => ['nullable', 'integer', 'min:10', 'max:100'],
        ]);

        Watchlist::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'country_id' => $validated['country_id'],
            ],
            [
                'notes' => $validated['notes'] ?? 'Monitored trade corridor',
                'alert_threshold' => $validated['alert_threshold'] ?? 60,
            ],
        );

        return back()->with('status', 'Country added to your monitoring watchlist.');
    }

    public function destroyWatchlist(Watchlist $watchlist): RedirectResponse
    {
        $this->authorize('delete', $watchlist);

        $watchlist->delete();

        return back()->with('status', 'Country removed from watchlist.');
    }
}
