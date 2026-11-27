@extends('layouts.app')

@section('title', __('cargotrace.menu_compare'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_compare') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Side-by-side macro economy, Open-Meteo marine weather, FX stability, and Weighted Risk comparison (e.g. Germany vs Australia).</p>
        </div>

        <form method="GET" action="{{ route('intelligence.compare') }}" class="flex flex-wrap items-center gap-2">
            <select name="first" class="navy-input w-52 py-2 text-xs">
                @foreach ($countries as $c)
                    <option value="{{ $c->iso2 }}" @selected($first?->iso2 === $c->iso2)>{{ $c->flag_emoji }} {{ $c->name }}</option>
                @endforeach
            </select>
            <span class="font-bold text-sky-400">VS</span>
            <select name="second" class="navy-input w-52 py-2 text-xs">
                @foreach ($countries as $c)
                    <option value="{{ $c->iso2 }}" @selected($second?->iso2 === $c->iso2)>{{ $c->flag_emoji }} {{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-electric py-2 text-xs">Compare</button>
        </form>
    </div>

    @if ($first && $second)
        @php
            $r1 = $first->latestRiskScore;
            $r2 = $second->latestRiskScore;
            $w1 = $first->weather_snapshot ?? [];
            $w2 = $second->weather_snapshot ?? [];
        @endphp

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="glass-panel rounded-3xl p-6 lg:col-span-7">
                <div class="overflow-x-auto">
                    <table class="table-ocean w-full">
                        <thead>
                            <tr>
                                <th>Supply Chain Metric</th>
                                <th class="text-sky-300">{{ $first->flag_emoji }} {{ $first->name }}</th>
                                <th class="text-emerald-300">{{ $second->flag_emoji }} {{ $second->name }}</th>
                            </tr>
                        </thead>
                        <tbody class="notranslate">
                            <tr>
                                <td class="text-slate-300">Overall Risk Score</td>
                                <td><strong class="text-lg text-white">{{ number_format((float) ($r1?->total_risk ?? 0), 1) }}/100</strong> <x-status-badge :value="$r1?->risk_level ?? 'LOW'" /></td>
                                <td><strong class="text-lg text-white">{{ number_format((float) ($r2?->total_risk ?? 0), 1) }}/100</strong> <x-status-badge :value="$r2?->risk_level ?? 'LOW'" /></td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Weather Risk (30%)</td>
                                <td>{{ number_format((float) ($r1?->weather_risk ?? 0), 1) }} ({{ $w1['condition'] ?? 'Nominal' }}, {{ $w1['temperature_c'] ?? '--' }}°C)</td>
                                <td>{{ number_format((float) ($r2?->weather_risk ?? 0), 1) }} ({{ $w2['condition'] ?? 'Nominal' }}, {{ $w2['temperature_c'] ?? '--' }}°C)</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Inflation Rate (World Bank)</td>
                                <td>{{ number_format((float) ($first->inflation_pct ?? 0), 2) }}%</td>
                                <td>{{ number_format((float) ($second->inflation_pct ?? 0), 2) }}%</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Political News Risk (40%)</td>
                                <td>{{ number_format((float) ($r1?->political_news_risk ?? 0), 1) }}/100</td>
                                <td>{{ number_format((float) ($r2?->political_news_risk ?? 0), 1) }}/100</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">GDP (USD)</td>
                                <td>${{ number_format(($first->gdp_usd ?? 0) / 1e12, 2) }} Trillion</td>
                                <td>${{ number_format(($second->gdp_usd ?? 0) / 1e12, 2) }} Trillion</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Merchandise Exports</td>
                                <td>${{ number_format(($first->exports_usd ?? 0) / 1e9, 1) }} Billion</td>
                                <td>${{ number_format(($second->exports_usd ?? 0) / 1e9, 1) }} Billion</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Currency & USD Exchange</td>
                                <td>1 USD = {{ $firstCurrency ? number_format($firstCurrency->rate, 2).' '.$first->currency_code : $first->currency_code }}</td>
                                <td>1 USD = {{ $secondCurrency ? number_format($secondCurrency->rate, 2).' '.$second->currency_code : $second->currency_code }}</td>
                            </tr>
                            <tr>
                                <td class="text-slate-300">Local Timezone Clock</td>
                                <td><span data-live-tz="{{ $first->primary_timezone }}">--:--:--</span> ({{ $first->primary_timezone }})</td>
                                <td><span data-live-tz="{{ $second->primary_timezone }}">--:--:--</span> ({{ $second->primary_timezone }})</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="glass-panel rounded-3xl p-6 lg:col-span-5">
                <h3 class="mb-4 text-base font-bold text-white">Risk Factor Comparison Chart</h3>
                <div class="notranslate h-80">
                    <canvas id="compareRiskChart"></canvas>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('compareRiskChart');
        if (!canvas) return;
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: ['Weather (30%)', 'Inflation (20%)', 'News Risk (40%)', 'Currency (10%)', 'Total Risk'],
                datasets: [
                    {
                        label: '{{ $first?->name }}',
                        data: [
                            {{ (float) ($first?->latestRiskScore?->weather_risk ?? 0) }},
                            {{ (float) ($first?->latestRiskScore?->inflation_risk ?? 0) }},
                            {{ (float) ($first?->latestRiskScore?->political_news_risk ?? 0) }},
                            {{ (float) ($first?->latestRiskScore?->currency_risk ?? 0) }},
                            {{ (float) ($first?->latestRiskScore?->total_risk ?? 0) }},
                        ],
                        backgroundColor: 'rgba(56, 189, 248, 0.7)',
                        borderColor: '#38bdf8',
                        borderWidth: 1,
                    },
                    {
                        label: '{{ $second?->name }}',
                        data: [
                            {{ (float) ($second?->latestRiskScore?->weather_risk ?? 0) }},
                            {{ (float) ($second?->latestRiskScore?->inflation_risk ?? 0) }},
                            {{ (float) ($second?->latestRiskScore?->political_news_risk ?? 0) }},
                            {{ (float) ($second?->latestRiskScore?->currency_risk ?? 0) }},
                            {{ (float) ($second?->latestRiskScore?->total_risk ?? 0) }},
                        ],
                        backgroundColor: 'rgba(16, 185, 129, 0.65)',
                        borderColor: '#10b981',
                        borderWidth: 1,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, max: 100 } },
            },
        });
    });
</script>
@endpush
