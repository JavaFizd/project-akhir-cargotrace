<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\StorePortRequest;
use App\Models\Article;
use App\Models\Country;
use App\Models\NewsCache;
use App\Models\Port;
use App\Models\Watchlist;
use App\Services\AuditLogService;
use App\Services\External\CurrencyService;
use App\Services\External\NewsIntelligenceService;
use App\Services\External\OpenMeteoService;
use App\Services\External\RestCountriesService;
use App\Services\External\WorldBankService;
use App\Services\LexiconSentimentService;
use App\Services\RiskScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RiskIntelligenceApiController extends Controller
{
    public function __construct(
        private readonly OpenMeteoService $openMeteoService,
        private readonly WorldBankService $worldBankService,
        private readonly RestCountriesService $restCountriesService,
        private readonly CurrencyService $currencyService,
        private readonly NewsIntelligenceService $newsService,
        private readonly LexiconSentimentService $sentimentService,
        private readonly RiskScoringService $riskScoringService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function countries(Request $request): JsonResponse
    {
        $query = Country::query()->with('latestRiskScore')->orderBy('name');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(static function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('iso2', 'like', "%{$search}%")
                    ->orWhere('iso3', 'like', "%{$search}%")
                    ->orWhere('capital', 'like', "%{$search}%");
            });
        }

        if ($region = $request->query('region')) {
            $query->where('region', (string) $region);
        }

        if ($riskLevel = $request->query('risk_level')) {
            $query->whereHas('latestRiskScore', static fn ($q) => $q->where('risk_level', strtoupper((string) $riskLevel)));
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ], 200);
    }

    public function countryDetail(Request $request, string $iso2): JsonResponse
    {
        $country = Country::query()
            ->where('iso2', strtoupper($iso2))
            ->with(['latestRiskScore', 'ports'])
            ->firstOrFail();

        if ($request->boolean('refresh')) {
            $this->restCountriesService->syncCountryProfile($country);
            $this->worldBankService->syncCountryIndicators($country, true);
            $this->openMeteoService->syncCountryWeather($country, true);
            $this->riskScoringService->calculateForCountry($country, true);
            $country->load('latestRiskScore');
        }

        $newsPayload = $this->newsService->getNewsWithSentiment(null, $country->iso2);
        $currency = $this->currencyService->getLatestRates()
            ->firstWhere('target_currency', $country->currency_code);

        return response()->json([
            'success' => true,
            'data' => [
                'country' => $country,
                'currency' => $currency,
                'news' => $newsPayload['articles']->take(8)->values(),
                'sentiment_summary' => $newsPayload['sentiment_summary'],
            ],
        ], 200);
    }

    public function compareCountries(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first' => ['required', 'string', 'size:2'],
            'second' => ['required', 'string', 'size:2'],
        ]);

        $first = Country::query()->where('iso2', strtoupper($validated['first']))->with('latestRiskScore')->firstOrFail();
        $second = Country::query()->where('iso2', strtoupper($validated['second']))->with('latestRiskScore')->firstOrFail();

        $rates = $this->currencyService->getLatestRates()->keyBy('target_currency');

        return response()->json([
            'success' => true,
            'data' => [
                'first' => [
                    'country' => $first,
                    'currency' => $rates->get($first->currency_code),
                ],
                'second' => [
                    'country' => $second,
                    'currency' => $rates->get($second->currency_code),
                ],
            ],
        ], 200);
    }

    public function riskIndex(Request $request): JsonResponse
    {
        $countries = Country::query()->with('latestRiskScore')->orderBy('name')->get();

        if ($level = $request->query('risk_level')) {
            $target = strtoupper((string) $level);
            $countries = $countries->filter(
                static fn (Country $c): bool => $c->latestRiskScore?->risk_level === $target
            )->values();
        }

        return response()->json([
            'success' => true,
            'data' => $countries->map(static fn (Country $c): array => [
                'iso2' => $c->iso2,
                'name' => $c->name,
                'region' => $c->region,
                'flag_emoji' => $c->flag_emoji,
                'weather_risk' => $c->latestRiskScore?->weather_risk,
                'inflation_risk' => $c->latestRiskScore?->inflation_risk,
                'political_news_risk' => $c->latestRiskScore?->political_news_risk,
                'currency_risk' => $c->latestRiskScore?->currency_risk,
                'total_risk' => $c->latestRiskScore?->total_risk,
                'risk_level' => $c->latestRiskScore?->risk_level,
                'breakdown' => $c->latestRiskScore?->breakdown,
            ]),
            'meta' => [
                'weights' => config('cargotrace.risk_weights'),
            ],
        ], 200);
    }

    public function recalculateRisk(Request $request, string $iso2): JsonResponse
    {
        $country = Country::query()->where('iso2', strtoupper($iso2))->firstOrFail();

        $this->openMeteoService->syncCountryWeather($country, true);
        $score = $this->riskScoringService->calculateForCountry($country->fresh(), true);

        return response()->json([
            'success' => true,
            'message' => "Recalculated risk score for {$country->name}.",
            'data' => $score,
        ], 200);
    }

    public function ports(Request $request): JsonResponse
    {
        $query = Port::query()->where('is_active', true)->orderByDesc('is_strategic_hub')->orderBy('name');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(static function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('unlocode', 'like', "%{$search}%")
                    ->orWhere('country_name', 'like', "%{$search}%");
            });
        }

        if ($country = $request->query('country_code')) {
            $query->where('country_code', strtoupper((string) $country));
        }

        if ($region = $request->query('region')) {
            $query->where('region', (string) $region);
        }

        if ($request->boolean('all')) {
            return response()->json([
                'success' => true,
                'data' => $query->get(),
            ], 200);
        }

        $paginator = $query->paginate(min(100, max(10, (int) $request->query('per_page', 25))));

        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
            ],
        ], 200);
    }

    public function storePort(StorePortRequest $request): JsonResponse
    {
        $port = Port::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'PORT_CREATED',
            entityType: 'Port',
            entityId: $port->id,
            description: "Added port {$port->name} ({$port->unlocode}) to World Port Index.",
            newValues: $port->toArray(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Port added successfully.',
            'data' => $port,
        ], 201);
    }

    public function weather(Request $request): JsonResponse
    {
        $countries = Country::query()->with('latestRiskScore')->get();

        if ($iso2 = $request->query('country_code')) {
            $country = $countries->firstWhere('iso2', strtoupper((string) $iso2));

            if ($country === null) {
                return response()->json(['success' => false, 'message' => 'Country not found.'], 404);
            }

            $weather = $this->openMeteoService->syncCountryWeather($country, $request->boolean('refresh'));

            return response()->json([
                'success' => true,
                'data' => [
                    'iso2' => $country->iso2,
                    'name' => $country->name,
                    'latitude' => $country->latitude,
                    'longitude' => $country->longitude,
                    'weather' => $weather,
                ],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'data' => $countries->map(static fn (Country $c): array => [
                'iso2' => $c->iso2,
                'name' => $c->name,
                'region' => $c->region,
                'flag_emoji' => $c->flag_emoji,
                'latitude' => $c->latitude,
                'longitude' => $c->longitude,
                'timezone' => $c->primary_timezone,
                'weather' => $c->weather_snapshot,
                'risk_level' => $c->latestRiskScore?->risk_level ?? 'LOW',
                'total_risk' => $c->latestRiskScore?->total_risk ?? 20,
            ]),
        ], 200);
    }

    public function currency(Request $request): JsonResponse
    {
        $rates = $this->currencyService->getLatestRates($request->boolean('refresh'));

        return response()->json([
            'success' => true,
            'data' => $rates,
            'meta' => [
                'base_currency' => 'USD',
                'count' => $rates->count(),
            ],
        ], 200);
    }

    public function news(Request $request): JsonResponse
    {
        $payload = $this->newsService->getNewsWithSentiment(
            $request->query('topic'),
            $request->query('country_code'),
            $request->boolean('refresh'),
        );

        return response()->json([
            'success' => true,
            'data' => $payload['articles'],
            'meta' => [
                'sentiment_summary' => $payload['sentiment_summary'],
                'api_mode' => $payload['api_mode'],
            ],
        ], 200);
    }

    public function analyzeSentiment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->analyze($validated['text']),
        ], 200);
    }

    public function watchlists(Request $request): JsonResponse
    {
        $items = $request->user()
            ->watchlists()
            ->with(['country.latestRiskScore', 'country.ports'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ], 200);
    }

    public function storeWatchlist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'notes' => ['nullable', 'string', 'max:255'],
            'alert_threshold' => ['nullable', 'integer', 'min:10', 'max:100'],
        ]);

        $watchlist = Watchlist::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'country_id' => $validated['country_id'],
            ],
            [
                'notes' => $validated['notes'] ?? null,
                'alert_threshold' => $validated['alert_threshold'] ?? 60,
            ],
        );

        return response()->json([
            'success' => true,
            'message' => 'Country added to watchlist.',
            'data' => $watchlist->load('country.latestRiskScore'),
        ], 201);
    }

    public function destroyWatchlist(Watchlist $watchlist): JsonResponse
    {
        $this->authorize('delete', $watchlist);

        $watchlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Removed from watchlist.',
        ], 200);
    }

    public function articles(Request $request): JsonResponse
    {
        $articles = Article::query()
            ->with(['author:id,name,role', 'country:id,iso2,name,flag_emoji'])
            ->where('is_published', true)
            ->latest('published_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $articles,
        ], 200);
    }

    public function storeArticle(StoreArticleRequest $request): JsonResponse
    {
        $data = $request->validated();
        $article = Article::query()->create([
            'author_id' => $request->user()->id,
            'country_id' => $data['country_id'] ?? null,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'category' => $data['category'],
            'risk_outlook' => $data['risk_outlook'],
            'summary' => $data['summary'],
            'content' => $data['content'],
            'is_published' => $data['is_published'] ?? true,
            'published_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Analysis article published.',
            'data' => $article,
        ], 201);
    }
}
