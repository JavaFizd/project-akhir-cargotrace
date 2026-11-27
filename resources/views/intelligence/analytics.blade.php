@extends('layouts.app')

@section('title', __('cargotrace.menu_analytics'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_analytics') }}</h1>
            <p class="mt-1 text-xs text-slate-300">ExchangeRate API + Frankfurter 30-day FX history impact alongside World Bank macroeconomic benchmarks.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('intelligence.analytics') }}" class="flex items-center gap-2">
                <select name="currency" onchange="this.form.submit()" class="navy-input w-44 py-2 text-xs notranslate">
                    @foreach ($rates as $r)
                        <option value="{{ $r->target_currency }}" @selected($selectedRate?->target_currency === $r->target_currency)>
                            USD / {{ $r->target_currency }} ({{ number_format((float) $r->rate, 2) }})
                        </option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('intelligence.analytics', ['currency' => $selectedRate?->target_currency ?? 'IDR', 'refresh' => 1]) }}" class="btn-electric py-2 text-xs">
                Refresh Live FX
            </a>
        </div>
    </div>

    {{-- Currency Trend Chart + FX Table --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="glass-panel rounded-3xl p-6 lg:col-span-7">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="notranslate text-base font-bold text-white">USD / {{ $selectedRate?->target_currency ?? 'IDR' }} — 30-Day Exchange History</h2>
                    <p class="text-xs text-slate-400">Source: {{ $selectedRate?->source ?? 'Frankfurter / ExchangeRate API' }}</p>
                </div>
                @if ($selectedRate)
                    <div class="notranslate text-right">
                        <span class="font-mono text-2xl font-extrabold text-sky-300">{{ number_format((float) $selectedRate->rate, $selectedRate->target_currency === 'IDR' ? 0 : 4) }}</span>
                        <span class="block text-xs font-semibold {{ $selectedRate->change_pct >= 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                            30d Move: {{ $selectedRate->change_pct >= 0 ? '+' : '' }}{{ number_format((float) $selectedRate->change_pct, 2) }}%
                        </span>
                    </div>
                @endif
            </div>
            <div class="notranslate h-72">
                <canvas id="fxHistoryChart"></canvas>
            </div>
        </div>

        <div class="glass-panel rounded-3xl p-6 lg:col-span-5">
            <h2 class="mb-3 text-base font-bold text-white">Global Trade Currency Matrix (Base USD)</h2>
            <div class="max-h-80 overflow-y-auto pr-1">
                <table class="table-ocean w-full">
                    <thead>
                        <tr>
                            <th>Pair</th>
                            <th>Spot Rate</th>
                            <th>Change</th>
                        </tr>
                    </thead>
                    <tbody class="notranslate">
                        @foreach ($rates as $r)
                            <tr class="cursor-pointer {{ $selectedRate?->target_currency === $r->target_currency ? 'bg-sky-500/15' : '' }}" onclick="window.location='{{ route('intelligence.analytics', ['currency' => $r->target_currency]) }}'">
                                <td class="font-mono text-xs font-bold text-sky-300">USD / {{ $r->target_currency }}</td>
                                <td class="font-mono text-xs font-semibold text-white">{{ number_format((float) $r->rate, in_array($r->target_currency, ['IDR', 'KRW'], true) ? 0 : 4) }}</td>
                                <td class="font-mono text-xs {{ $r->change_pct >= 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                                    {{ $r->change_pct >= 0 ? '+' : '' }}{{ number_format((float) $r->change_pct, 2) }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Economies World Bank GDP vs Risk Bar Chart --}}
    <div class="glass-panel rounded-3xl p-6">
        <div class="mb-4">
            <h2 class="text-base font-bold text-white">Top 10 Global Trade Economies: Inflation vs Total Supply Chain Risk</h2>
            <p class="text-xs text-slate-400">Synchronized World Bank CPI indicators & CargoTrace Weighted Risk Index</p>
        </div>
        <div class="notranslate h-72">
            <canvas id="macroRiskChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
@php
    $fxSeriesPayload = $selectedRate?->history_30d ?? [];
    $topEconomiesPayload = $topEconomies->map(static fn ($c): array => [
        'name' => $c->iso2.' ('.$c->name.')',
        'inflation' => (float) ($c->inflation_pct ?? 0),
        'risk' => (float) ($c->latestRiskScore?->total_risk ?? 0),
    ])->values();
@endphp
<script>
    const fxSeries = @json($fxSeriesPayload);
    const topEconomies = @json($topEconomiesPayload);

    document.addEventListener('DOMContentLoaded', () => {
        const fxCanvas = document.getElementById('fxHistoryChart');
        if (fxCanvas && Array.isArray(fxSeries) && fxSeries.length > 0) {
            new Chart(fxCanvas, {
                type: 'line',
                data: {
                    labels: fxSeries.map((pt) => pt.date),
                    datasets: [{
                        label: 'USD / {{ $selectedRate?->target_currency ?? "IDR" }}',
                        data: fxSeries.map((pt) => pt.rate),
                        borderColor: '#38bdf8',
                        backgroundColor: 'rgba(56, 189, 248, 0.16)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 7 } },
                    },
                },
            });
        }

        const macroCanvas = document.getElementById('macroRiskChart');
        if (macroCanvas) {
            new Chart(macroCanvas, {
                type: 'bar',
                data: {
                    labels: topEconomies.map((e) => e.name),
                    datasets: [
                        {
                            label: 'Total Risk Score (0-100)',
                            data: topEconomies.map((e) => e.risk),
                            backgroundColor: 'rgba(56, 189, 248, 0.65)',
                            borderColor: '#38bdf8',
                            borderWidth: 1,
                        },
                        {
                            label: 'Inflation (%)',
                            data: topEconomies.map((e) => e.inflation),
                            backgroundColor: 'rgba(245, 158, 11, 0.65)',
                            borderColor: '#f59e0b',
                            borderWidth: 1,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } },
                },
            });
        }
    });
</script>
@endpush
