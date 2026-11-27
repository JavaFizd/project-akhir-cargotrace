<?php

namespace App\Services;

use App\Models\NegativeWord;
use App\Models\PositiveWord;
use Illuminate\Support\Collection;

class LexiconSentimentService
{
    /**
     * Analyze text using pure PHP Lexicon-Based Sentiment Analysis against DB dictionaries.
     *
     * @return array{
     *     positive_score: float,
     *     negative_score: float,
     *     net_score: int,
     *     positive_hits: list<string>,
     *     negative_hits: list<string>,
     *     sentiment_label: string
     * }
     */
    public function analyze(string $text): array
    {
        $positiveLexicon = $this->loadPositiveLexicon();
        $negativeLexicon = $this->loadNegativeLexicon();

        $tokens = $this->tokenize($text);

        $positiveScore = 0.0;
        $negativeScore = 0.0;
        $positiveHits = [];
        $negativeHits = [];

        foreach ($tokens as $token) {
            $matchedPos = $this->matchWord($token, $positiveLexicon);

            if ($matchedPos !== null) {
                $positiveScore += $matchedPos['weight'];
                $positiveHits[] = $matchedPos['word'];
            }

            $matchedNeg = $this->matchWord($token, $negativeLexicon);

            if ($matchedNeg !== null) {
                $negativeScore += $matchedNeg['weight'];
                $negativeHits[] = $matchedNeg['word'];
            }
        }

        $positiveHits = array_values(array_unique($positiveHits));
        $negativeHits = array_values(array_unique($negativeHits));

        $netScore = (int) round($positiveScore - $negativeScore);

        $label = 'Neutral';

        if ($positiveScore > $negativeScore) {
            $label = 'Positive';
        } elseif ($negativeScore > $positiveScore) {
            $label = 'Negative';
        }

        return [
            'positive_score' => round($positiveScore, 2),
            'negative_score' => round($negativeScore, 2),
            'net_score' => $netScore,
            'positive_hits' => $positiveHits,
            'negative_hits' => $negativeHits,
            'sentiment_label' => $label,
        ];
    }

    /**
     * Compute Positive / Neutral / Negative percentage breakdown over a collection of analyzed articles.
     *
     * @param  iterable<int, object{sentiment_label: string}>  $items
     * @return array{
     *     total: int,
     *     positive_count: int,
     *     neutral_count: int,
     *     negative_count: int,
     *     positive_pct: float,
     *     neutral_pct: float,
     *     negative_pct: float
     * }
     */
    public function summarizeDistribution(iterable $items): array
    {
        $collection = $items instanceof Collection ? $items : collect($items);
        $total = $collection->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'positive_count' => 0,
                'neutral_count' => 0,
                'negative_count' => 0,
                'positive_pct' => 0.0,
                'neutral_pct' => 0.0,
                'negative_pct' => 0.0,
            ];
        }

        $positive = $collection->where('sentiment_label', 'Positive')->count();
        $neutral = $collection->where('sentiment_label', 'Neutral')->count();
        $negative = $collection->where('sentiment_label', 'Negative')->count();

        return [
            'total' => $total,
            'positive_count' => $positive,
            'neutral_count' => $neutral,
            'negative_count' => $negative,
            'positive_pct' => round(($positive / $total) * 100, 1),
            'neutral_pct' => round(($neutral / $total) * 100, 1),
            'negative_pct' => round(($negative / $total) * 100, 1),
        ];
    }

    /**
     * @return list<string>
     */
    private function tokenize(string $text): array
    {
        $normalized = strtolower(strip_tags($text));
        $normalized = preg_replace('/[^a-z0-9\s-]/', ' ', $normalized) ?? '';
        $parts = preg_split('/\s+/', trim($normalized)) ?: [];

        return array_values(array_filter($parts, static fn (string $token): bool => $token !== ''));
    }

    /**
     * @param  array<string, float>  $lexicon
     * @return array{word: string, weight: float}|null
     */
    private function matchWord(string $token, array $lexicon): ?array
    {
        if (isset($lexicon[$token])) {
            return ['word' => $token, 'weight' => $lexicon[$token]];
        }

        // Normalize common English plural/tense inflections (e.g., "increases" -> "increase", "delayed" -> "delay")
        foreach (['ies' => 'y', 'es' => '', 's' => '', 'ed' => '', 'ing' => ''] as $suffix => $replacement) {
            if (strlen($token) > strlen($suffix) + 2 && str_ends_with($token, $suffix)) {
                $stem = substr($token, 0, -strlen($suffix)).$replacement;

                if (isset($lexicon[$stem])) {
                    return ['word' => $stem, 'weight' => $lexicon[$stem]];
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, float>
     */
    private function loadPositiveLexicon(): array
    {
        return PositiveWord::query()
            ->pluck('weight', 'word')
            ->mapWithKeys(static fn (mixed $weight, string $word): array => [strtolower($word) => (float) $weight])
            ->all();
    }

    /**
     * @return array<string, float>
     */
    private function loadNegativeLexicon(): array
    {
        return NegativeWord::query()
            ->pluck('weight', 'word')
            ->mapWithKeys(static fn (mixed $weight, string $word): array => [strtolower($word) => (float) $weight])
            ->all();
    }
}
