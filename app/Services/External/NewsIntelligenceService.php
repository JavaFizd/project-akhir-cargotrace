<?php

namespace App\Services\External;

use App\Models\NewsCache;
use App\Services\LexiconSentimentService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class NewsIntelligenceService
{
    public function __construct(
        private readonly LexiconSentimentService $sentimentService,
    ) {}

    /**
     * Fetch supply-chain/trade/geopolitical news via GNews API (cached in DB to respect 100 req/day)
     * with structured fallback if GNEWS_API_KEY is unset or quota exceeded.
     *
     * @return array{
     *     articles: Collection<int, NewsCache>,
     *     sentiment_summary: array<string, int|float>,
     *     api_mode: string
     * }
     */
    public function getNewsWithSentiment(?string $topic = null, ?string $countryCode = null, bool $forceRefresh = false): array
    {
        $normalizedTopic = $topic ? strtolower($topic) : 'all';
        $normalizedCountry = $countryCode ? strtoupper($countryCode) : null;
        $cacheKey = "gnews_sync_{$normalizedTopic}_".($normalizedCountry ?? 'GLOBAL');

        $apiKey = (string) config('services.gnews.key', '');
        $apiMode = $apiKey !== '' ? 'gnews-live-cached' : 'google-news-rss-live';

        if ($apiKey !== '' && ($forceRefresh || ! Cache::has($cacheKey))) {
            $this->syncFromGNews($apiKey, $normalizedTopic === 'all' ? 'shipping supply chain trade' : $normalizedTopic, $normalizedCountry);
            Cache::put($cacheKey, true, 3600);
        } elseif ($apiKey === '' && ($forceRefresh || ! Cache::has($cacheKey))) {
            $rssSynced = $this->syncFromGoogleNewsRss(
                $normalizedTopic === 'all' ? 'shipping supply chain port logistics' : $normalizedTopic,
                $normalizedCountry
            );
            if (! $rssSynced) {
                $apiMode = 'curated-lexicon-cache';
            }
            Cache::put($cacheKey, true, 1800);
        }

        $query = NewsCache::query()->latest('published_at');

        if ($topic !== null && $topic !== '' && $normalizedTopic !== 'all') {
            $query->where('topic', $normalizedTopic);
        }

        if ($normalizedCountry !== null) {
            $query->where(static function ($sub) use ($normalizedCountry): void {
                $sub->where('country_code', $normalizedCountry)
                    ->orWhereNull('country_code');
            });
        }

        $articles = $query->limit(40)->get();

        // Ensure every cached article has up-to-date sentiment computed against current DB lexicon
        foreach ($articles as $article) {
            $text = trim($article->title.' '.($article->description ?? ''));
            $analysis = $this->sentimentService->analyze($text);

            if ($article->sentiment_label !== $analysis['sentiment_label'] || $article->sentiment_score !== $analysis['net_score']) {
                $article->sentiment_label = $analysis['sentiment_label'];
                $article->sentiment_score = $analysis['net_score'];
                $article->positive_hits = $analysis['positive_hits'];
                $article->negative_hits = $analysis['negative_hits'];
                $article->save();
            }
        }

        return [
            'articles' => $articles,
            'sentiment_summary' => $this->sentimentService->summarizeDistribution($articles),
            'api_mode' => $apiMode,
        ];
    }

    public function reanalyzeAllCachedNews(): int
    {
        $count = 0;

        NewsCache::query()->chunkById(50, function (Collection $chunk) use (&$count): void {
            foreach ($chunk as $article) {
                $analysis = $this->sentimentService->analyze(trim($article->title.' '.($article->description ?? '')));
                $article->update([
                    'sentiment_label' => $analysis['sentiment_label'],
                    'sentiment_score' => $analysis['net_score'],
                    'positive_hits' => $analysis['positive_hits'],
                    'negative_hits' => $analysis['negative_hits'],
                ]);
                $count++;
            }
        });

        return $count;
    }

    private function syncFromGNews(string $apiKey, string $queryText, ?string $countryCode): void
    {
        $baseUrl = rtrim((string) config('services.gnews.base_url', 'https://gnews.io/api/v4'), '/');
        $timeout = (int) config('services.gnews.timeout', 6);

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->get("{$baseUrl}/search", [
                    'q' => $queryText,
                    'lang' => 'en',
                    'max' => 10,
                    'apikey' => $apiKey,
                ]);

            if (! $response->successful()) {
                return;
            }

            $articles = $response->json('articles');

            if (! is_array($articles)) {
                return;
            }

            foreach ($articles as $item) {
                if (empty($item['url']) || empty($item['title'])) {
                    continue;
                }

                $url = (string) $item['url'];
                $hash = hash('sha256', $url);
                $text = trim(($item['title'] ?? '').' '.($item['description'] ?? ''));
                $analysis = $this->sentimentService->analyze($text);

                NewsCache::query()->updateOrCreate(
                    ['url_hash' => $hash],
                    [
                        'country_code' => $countryCode,
                        'topic' => in_array(strtolower($queryText), ['logistics', 'trade', 'shipping', 'economy', 'geopolitics'], true)
                            ? strtolower($queryText)
                            : 'logistics',
                        'title' => mb_substr((string) $item['title'], 0, 290),
                        'description' => $item['description'] ?? null,
                        'url' => mb_substr($url, 0, 490),
                        'source_name' => $item['source']['name'] ?? 'GNews Wire',
                        'image_url' => isset($item['image']) ? mb_substr((string) $item['image'], 0, 490) : null,
                        'published_at' => ! empty($item['publishedAt']) ? Carbon::parse($item['publishedAt']) : now(),
                        'sentiment_label' => $analysis['sentiment_label'],
                        'sentiment_score' => $analysis['net_score'],
                        'positive_hits' => $analysis['positive_hits'],
                        'negative_hits' => $analysis['negative_hits'],
                        'fetched_at' => now(),
                    ],
                );
            }
        } catch (Throwable) {
            // Gracefully serve existing DB news_cache on timeout or quota exhaustion
        }
    }

    /**
     * Free, real-time Google News RSS sync (zero API key required) so live logistics news works out of the box.
     */
    private function syncFromGoogleNewsRss(string $queryText, ?string $countryCode): bool
    {
        try {
            $q = $queryText;
            if ($countryCode === 'ID') {
                $q .= ' Indonesia';
            }

            $response = Http::timeout(5)
                ->withHeaders(['User-Agent' => 'FizdTrace/1.0'])
                ->get('https://news.google.com/rss/search', [
                    'q' => $q,
                    'hl' => $countryCode === 'ID' ? 'id' : 'en-US',
                    'gl' => $countryCode === 'ID' ? 'ID' : 'US',
                    'ceid' => $countryCode === 'ID' ? 'ID:id' : 'US:en',
                ]);

            if (! $response->successful()) {
                return false;
            }

            $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
            if ($xml === false || ! isset($xml->channel->item)) {
                return false;
            }

            $synced = 0;
            foreach ($xml->channel->item as $item) {
                if ($synced >= 10) {
                    break;
                }

                $title = trim((string) $item->title);
                $url = trim((string) $item->link);
                if ($title === '' || $url === '') {
                    continue;
                }

                $sourceName = trim((string) ($item->source ?? 'Google News Live'));
                $desc = trim(strip_tags((string) ($item->description ?? '')));
                $pubDate = trim((string) ($item->pubDate ?? ''));

                $hash = hash('sha256', $url);
                $analysis = $this->sentimentService->analyze($title.' '.$desc);

                NewsCache::query()->updateOrCreate(
                    ['url_hash' => $hash],
                    [
                        'country_code' => $countryCode,
                        'topic' => in_array(strtolower($queryText), ['logistics', 'trade', 'shipping', 'economy', 'geopolitics'], true)
                            ? strtolower($queryText)
                            : 'logistics',
                        'title' => mb_substr($title, 0, 290),
                        'description' => $desc !== '' ? mb_substr($desc, 0, 500) : $title,
                        'url' => mb_substr($url, 0, 490),
                        'source_name' => $sourceName !== '' ? mb_substr($sourceName, 0, 120) : 'Google News Live',
                        'image_url' => null,
                        'published_at' => $pubDate !== '' ? Carbon::parse($pubDate) : now(),
                        'sentiment_label' => $analysis['sentiment_label'],
                        'sentiment_score' => $analysis['net_score'],
                        'positive_hits' => $analysis['positive_hits'],
                        'negative_hits' => $analysis['negative_hits'],
                        'fetched_at' => now(),
                    ],
                );
                $synced++;
            }

            return $synced > 0;
        } catch (Throwable) {
            return false;
        }
    }
}
