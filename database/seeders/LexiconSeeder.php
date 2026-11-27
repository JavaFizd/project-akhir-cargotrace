<?php

namespace Database\Seeders;

use App\Models\NegativeWord;
use App\Models\PositiveWord;
use Illuminate\Database\Seeder;

class LexiconSeeder extends Seeder
{
    public function run(): void
    {
        $positiveWords = [
            ['word' => 'growth', 'weight' => 1.5, 'category' => 'economy'],
            ['word' => 'increase', 'weight' => 1.0, 'category' => 'economy'],
            ['word' => 'profit', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'stable', 'weight' => 1.3, 'category' => 'stability'],
            ['word' => 'improve', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'recovery', 'weight' => 1.5, 'category' => 'economy'],
            ['word' => 'expansion', 'weight' => 1.3, 'category' => 'trade'],
            ['word' => 'surge', 'weight' => 1.2, 'category' => 'trade'],
            ['word' => 'boom', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'efficient', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'efficiency', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'resilient', 'weight' => 1.4, 'category' => 'stability'],
            ['word' => 'resilience', 'weight' => 1.4, 'category' => 'stability'],
            ['word' => 'agreement', 'weight' => 1.3, 'category' => 'trade'],
            ['word' => 'cooperation', 'weight' => 1.3, 'category' => 'trade'],
            ['word' => 'modernize', 'weight' => 1.1, 'category' => 'operations'],
            ['word' => 'upgrade', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'fast', 'weight' => 1.0, 'category' => 'operations'],
            ['word' => 'smooth', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'cleared', 'weight' => 1.2, 'category' => 'customs'],
            ['word' => 'on-time', 'weight' => 1.4, 'category' => 'operations'],
            ['word' => 'reliable', 'weight' => 1.3, 'category' => 'operations'],
            ['word' => 'surplus', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'investment', 'weight' => 1.2, 'category' => 'economy'],
            ['word' => 'strengthen', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'digitalization', 'weight' => 1.1, 'category' => 'operations'],
            ['word' => 'automation', 'weight' => 1.1, 'category' => 'operations'],
            ['word' => 'rebound', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'accelerate', 'weight' => 1.2, 'category' => 'trade'],
            ['word' => 'record', 'weight' => 1.0, 'category' => 'trade'],
            ['word' => 'ease', 'weight' => 1.1, 'category' => 'operations'],
            ['word' => 'eased', 'weight' => 1.1, 'category' => 'operations'],
            ['word' => 'benefit', 'weight' => 1.2, 'category' => 'economy'],
            ['word' => 'boost', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'optimistic', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'normal', 'weight' => 1.0, 'category' => 'operations'],
            ['word' => 'normalized', 'weight' => 1.2, 'category' => 'operations'],
            ['word' => 'capacity', 'weight' => 1.0, 'category' => 'operations'],
            ['word' => 'deal', 'weight' => 1.2, 'category' => 'trade'],
            ['word' => 'partnership', 'weight' => 1.3, 'category' => 'trade'],
            ['word' => 'green', 'weight' => 1.0, 'category' => 'sustainability'],
            ['word' => 'sustainable', 'weight' => 1.2, 'category' => 'sustainability'],
        ];

        $negativeWords = [
            ['word' => 'war', 'weight' => 2.0, 'category' => 'geopolitics'],
            ['word' => 'crisis', 'weight' => 1.8, 'category' => 'economy'],
            ['word' => 'inflation', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'delay', 'weight' => 1.5, 'category' => 'operations'],
            ['word' => 'disaster', 'weight' => 2.0, 'category' => 'weather'],
            ['word' => 'decrease', 'weight' => 1.2, 'category' => 'economy'],
            ['word' => 'decline', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'drop', 'weight' => 1.2, 'category' => 'economy'],
            ['word' => 'congestion', 'weight' => 1.6, 'category' => 'operations'],
            ['word' => 'disruption', 'weight' => 1.7, 'category' => 'operations'],
            ['word' => 'disrupt', 'weight' => 1.6, 'category' => 'operations'],
            ['word' => 'strike', 'weight' => 1.7, 'category' => 'labor'],
            ['word' => 'sanction', 'weight' => 1.8, 'category' => 'geopolitics'],
            ['word' => 'tariff', 'weight' => 1.5, 'category' => 'trade'],
            ['word' => 'conflict', 'weight' => 1.9, 'category' => 'geopolitics'],
            ['word' => 'tension', 'weight' => 1.5, 'category' => 'geopolitics'],
            ['word' => 'storm', 'weight' => 1.6, 'category' => 'weather'],
            ['word' => 'typhoon', 'weight' => 1.8, 'category' => 'weather'],
            ['word' => 'cyclone', 'weight' => 1.8, 'category' => 'weather'],
            ['word' => 'flood', 'weight' => 1.6, 'category' => 'weather'],
            ['word' => 'bottleneck', 'weight' => 1.5, 'category' => 'operations'],
            ['word' => 'shortage', 'weight' => 1.6, 'category' => 'supply'],
            ['word' => 'recession', 'weight' => 1.8, 'category' => 'economy'],
            ['word' => 'slump', 'weight' => 1.4, 'category' => 'economy'],
            ['word' => 'volatile', 'weight' => 1.4, 'category' => 'currency'],
            ['word' => 'volatility', 'weight' => 1.4, 'category' => 'currency'],
            ['word' => 'depreciation', 'weight' => 1.4, 'category' => 'currency'],
            ['word' => 'attack', 'weight' => 2.0, 'category' => 'geopolitics'],
            ['word' => 'blockade', 'weight' => 2.0, 'category' => 'geopolitics'],
            ['word' => 'closure', 'weight' => 1.7, 'category' => 'operations'],
            ['word' => 'shutdown', 'weight' => 1.7, 'category' => 'operations'],
            ['word' => 'halt', 'weight' => 1.6, 'category' => 'operations'],
            ['word' => 'suspend', 'weight' => 1.5, 'category' => 'operations'],
            ['word' => 'backlog', 'weight' => 1.4, 'category' => 'operations'],
            ['word' => 'damage', 'weight' => 1.5, 'category' => 'operations'],
            ['word' => 'risk', 'weight' => 1.1, 'category' => 'general'],
            ['word' => 'threat', 'weight' => 1.5, 'category' => 'geopolitics'],
            ['word' => 'restriction', 'weight' => 1.4, 'category' => 'trade'],
            ['word' => 'ban', 'weight' => 1.6, 'category' => 'trade'],
            ['word' => 'slowdown', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'deficit', 'weight' => 1.2, 'category' => 'economy'],
            ['word' => 'uncertainty', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'spike', 'weight' => 1.3, 'category' => 'economy'],
            ['word' => 'reroute', 'weight' => 1.4, 'category' => 'operations'],
        ];

        foreach ($positiveWords as $item) {
            PositiveWord::query()->updateOrCreate(['word' => $item['word']], $item);
        }

        foreach ($negativeWords as $item) {
            NegativeWord::query()->updateOrCreate(['word' => $item['word']], $item);
        }
    }
}
