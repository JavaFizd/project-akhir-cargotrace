<?php

namespace Database\Seeders;

use App\Models\CurrencyRate;
use Illuminate\Database\Seeder;

class CurrencyRateSeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['target_currency' => 'IDR', 'rate' => 15780.00, 'previous_rate' => 15640.00, 'drift' => 0.0045],
            ['target_currency' => 'EUR', 'rate' => 0.9240, 'previous_rate' => 0.9210, 'drift' => 0.0018],
            ['target_currency' => 'CNY', 'rate' => 7.2150, 'previous_rate' => 7.1680, 'drift' => 0.0032],
            ['target_currency' => 'AUD', 'rate' => 1.5180, 'previous_rate' => 1.5090, 'drift' => 0.0028],
            ['target_currency' => 'JPY', 'rate' => 153.40, 'previous_rate' => 151.90, 'drift' => 0.0052],
            ['target_currency' => 'SGD', 'rate' => 1.3340, 'previous_rate' => 1.3310, 'drift' => 0.0011],
            ['target_currency' => 'GBP', 'rate' => 0.7850, 'previous_rate' => 0.7830, 'drift' => 0.0015],
            ['target_currency' => 'INR', 'rate' => 84.35, 'previous_rate' => 84.05, 'drift' => 0.0020],
            ['target_currency' => 'KRW', 'rate' => 1388.50, 'previous_rate' => 1372.00, 'drift' => 0.0048],
            ['target_currency' => 'MYR', 'rate' => 4.4120, 'previous_rate' => 4.3950, 'drift' => 0.0024],
            ['target_currency' => 'THB', 'rate' => 34.4500, 'previous_rate' => 34.2000, 'drift' => 0.0030],
            ['target_currency' => 'AED', 'rate' => 3.6725, 'previous_rate' => 3.6725, 'drift' => 0.0000],
            ['target_currency' => 'SAR', 'rate' => 3.7500, 'previous_rate' => 3.7500, 'drift' => 0.0000],
            ['target_currency' => 'CAD', 'rate' => 1.3910, 'previous_rate' => 1.3840, 'drift' => 0.0025],
            ['target_currency' => 'BRL', 'rate' => 5.7450, 'previous_rate' => 5.6300, 'drift' => 0.0062],
        ];

        foreach ($currencies as $index => $item) {
            $history = [];
            $base = $item['previous_rate'];
            $end = $item['rate'];

            for ($i = 14; $i >= 0; $i--) {
                $progress = (14 - $i) / 14;
                $wave = sin(($i + $index) * 0.7) * ($item['drift'] * $end * 0.6);
                $val = $base + (($end - $base) * $progress) + $wave;
                $history[] = [
                    'date' => now()->subDays($i)->format('Y-m-d'),
                    'rate' => round($val, $end > 50 ? 2 : 4),
                ];
            }

            $changePct = $item['previous_rate'] > 0
                ? (($item['rate'] - $item['previous_rate']) / $item['previous_rate']) * 100
                : 0.0;

            CurrencyRate::query()->updateOrCreate(
                [
                    'base_currency' => 'USD',
                    'target_currency' => $item['target_currency'],
                ],
                [
                    'rate' => $item['rate'],
                    'previous_rate' => $item['previous_rate'],
                    'change_pct' => round($changePct, 4),
                    'source' => 'exchangerate-api + frankfurter',
                    'history_30d' => $history,
                    'recorded_at' => now(),
                ],
            );
        }
    }
}
