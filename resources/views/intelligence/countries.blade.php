@extends('layouts.app')

@section('title', __('cargotrace.menu_countries'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_countries') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Global Country Dashboard combining REST Countries, World Bank macro indicators, Open-Meteo marine weather & Weighted Risk Scoring.</p>
        </div>

        <form method="GET" action="{{ route('intelligence.countries') }}" class="flex flex-wrap items-center gap-2">
            <select name="country" onchange="this.form.submit()" class="navy-input w-60 py-2 text-xs">
                @foreach ($countries as $c)
                    <option value="{{ $c->iso2 }}" @selected($selectedCountry?->iso2 === $c->iso2)>
                        {{ $c->flag_emoji }} {{ $c->name }} ({{ $c->region }})
                    </option>
                @endforeach
            </select>
            @if ($selectedCountry)
                <a href="{{ route('intelligence.countries', ['country' => $selectedCountry->iso2, 'sync' => 1]) }}" class="btn-electric py-2 text-xs">
                    Sync Live APIs
                </a>
                <a href="{{ route('intelligence.compare', ['first' => $selectedCountry->iso2, 'second' => $selectedCountry->iso2 === 'DE' ? 'AU' : 'DE']) }}" class="btn-secondary py-2 text-xs">
                    Compare
                </a>
            @endif
        </form>
    </div>

    @if ($selectedCountry)
        @php
            $risk = $selectedCountry->latestRiskScore;
            $weather = $selectedCountry->weather_snapshot ?? [];
        @endphp

        {{-- Country Header Profile Card --}}
        <div class="glass-panel rounded-3xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="notranslate text-5xl leading-none">{{ $selectedCountry->flag_emoji }}</span>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-2xl font-extrabold text-white">{{ $selectedCountry->name }}</h2>
                            <span class="notranslate rounded-lg bg-ocean-850 px-2.5 py-0.5 font-mono text-xs font-bold text-sky-300">{{ $selectedCountry->iso2 }} / {{ $selectedCountry->iso3 }}</span>
                            @if ($risk)
                                <x-status-badge :value="$risk->risk_level.' RISK ('.number_format($risk->total_risk, 1).'/100)'" />
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-300">
                            {{ $selectedCountry->official_name }} • Capital: <strong>{{ $selectedCountry->capital }}</strong> • Region: <strong>{{ $selectedCountry->subregion }}</strong>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="notranslate rounded-2xl border border-sky-400/25 bg-ocean-950/75 px-4 py-2 text-right">
                        <p class="text-[10px] uppercase tracking-wider text-slate-400">Local Port Clock ({{ $selectedCountry->primary_timezone }})</p>
                        <p class="font-mono text-lg font-bold text-sky-300" data-live-tz="{{ $selectedCountry->primary_timezone }}" data-show-date="1">--:--:--</p>
                    </div>

                    <form method="POST" action="{{ route('intelligence.watchlist.store') }}">
                        @csrf
                        <input type="hidden" name="country_id" value="{{ $selectedCountry->id }}">
                        <button type="submit" class="btn-secondary text-xs">
                            {{ $isWatched ? '★ In My Watchlist' : '+ Add to Watchlist' }}
                        </button>
                    </form>
                </div>
            </div>

            {{-- Macro Indicators KPI Row --}}
            <div class="notranslate mt-6 grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-6">
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">GDP (World Bank)</p>
                    <p class="mt-1 text-lg font-extrabold text-white">${{ number_format(($selectedCountry->gdp_usd ?? 0) / 1e12, 2) }}T</p>
                </div>
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">Inflation Rate</p>
                    <p class="mt-1 text-lg font-extrabold {{ ($selectedCountry->inflation_pct ?? 0) > 5 ? 'text-amber-300' : 'text-emerald-300' }}">
                        {{ number_format((float) ($selectedCountry->inflation_pct ?? 0), 2) }}%
                    </p>
                </div>
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">Exports</p>
                    <p class="mt-1 text-lg font-extrabold text-sky-300">${{ number_format(($selectedCountry->exports_usd ?? 0) / 1e9, 1) }}B</p>
                </div>
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">Imports</p>
                    <p class="mt-1 text-lg font-extrabold text-slate-100">${{ number_format(($selectedCountry->imports_usd ?? 0) / 1e9, 1) }}B</p>
                </div>
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">Currency & FX</p>
                    <p class="mt-1 text-lg font-extrabold text-white">
                        {{ $selectedCountry->currency_code }}
                        <span class="block text-[11px] font-mono text-sky-300">
                            1 USD = {{ $countryCurrency ? number_format((float) $countryCurrency->rate, 2) : 'N/A' }}
                        </span>
                    </p>
                </div>
                <div class="glass-card rounded-2xl p-3.5">
                    <p class="text-[10px] uppercase text-slate-400">Open-Meteo Marine</p>
                    <p class="mt-1 text-lg font-extrabold text-white">{{ $weather['temperature_c'] ?? '--' }}°C</p>
                    <p class="text-[10px] text-slate-300">{{ $weather['condition'] ?? 'Nominal' }} • {{ $weather['wind_speed_kmh'] ?? '--' }} km/h</p>
                </div>
            </div>
        </div>

        {{-- Weighted Risk Engine Breakdown + Macro Chart --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="glass-panel rounded-3xl p-6 lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-white">Weighted Supply Chain Risk Engine</h3>
                    <span class="notranslate text-2xl font-extrabold text-sky-400">{{ number_format((float) ($risk?->total_risk ?? 0), 1) }}</span>
                </div>
                <p class="text-xs text-slate-400">Formula: Weather (30%) + Inflation (20%) + Political News Sentiment (40%) + Currency Volatility (10%)</p>

                @if ($risk)
                    <div class="space-y-3 pt-1">
                        @foreach ([
                            ['Weather Risk (30%)', $risk->weather_risk, 'bg-sky-400'],
                            ['Inflation Risk (20%)', $risk->inflation_risk, 'bg-amber-400'],
                            ['Political News Risk (40%)', $risk->political_news_risk, 'bg-rose-400'],
                            ['Currency Volatility (10%)', $risk->currency_risk, 'bg-emerald-400'],
                        ] as [$label, $val, $barColor])
                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-slate-300">{{ $label }}</span>
                                    <span class="notranslate font-mono font-bold text-white">{{ number_format((float) $val, 1) }} / 100</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-800">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, (float) $val) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (isset($risk->breakdown['formula']))
                        <div class="notranslate rounded-xl border border-slate-400/15 bg-ocean-950/70 p-3 font-mono text-[11px] text-sky-300">
                            {{ $risk->breakdown['formula'] }}
                        </div>
                    @endif
                @endif
            </div>

            <div class="glass-panel rounded-3xl p-6 lg:col-span-7">
                <h3 class="mb-3 text-base font-bold text-white">World Bank 5-Year Trade & Inflation Trend</h3>
                <div class="notranslate h-64">
                    <canvas id="countryMacroChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Strategic Ports & Country News --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="glass-panel rounded-3xl p-6 lg:col-span-6">
                <h3 class="mb-4 text-base font-bold text-white">Ports in {{ $selectedCountry->name }} ({{ $selectedCountry->ports->count() }})</h3>
                <div class="space-y-2.5">
                    @forelse ($selectedCountry->ports as $port)
                        <div class="flex items-center justify-between rounded-2xl border border-slate-400/15 bg-ocean-950/60 p-3.5">
                            <div>
                                <p class="text-sm font-bold text-white">{{ $port->name }}</p>
                                <p class="notranslate text-[11px] font-mono text-sky-300">
                                    {{ $port->unlocode }} • Size: {{ $port->harbor_size }} • Draft: {{ $port->max_draft_m }}m
                                </p>
                            </div>
                            <div class="text-right space-y-1">
                                <x-status-badge :value="$port->congestion_level" />
                                <p class="notranslate font-mono text-[10px] text-slate-400" data-live-tz="{{ $port->timezone }}">--:--:--</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No maritime ports indexed for this country yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="glass-panel rounded-3xl p-6 lg:col-span-6">
                <h3 class="mb-4 text-base font-bold text-white">Corridor News & Lexicon Sentiment</h3>
                <div class="space-y-3">
                    @forelse ($countryNews as $news)
                        <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/60 p-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="notranslate text-[10px] font-semibold uppercase text-sky-300">{{ $news->source_name }} • {{ $news->topic }}</span>
                                <x-status-badge :value="$news->sentiment_label" />
                            </div>
                            <p class="mt-1 text-sm font-bold text-white">{{ $news->title }}</p>
                            <p class="mt-1 text-xs text-slate-300">{{ $news->description }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No localized news cached for {{ $selectedCountry->iso2 }}. Visit News Intelligence to refresh global headlines.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    const macroHistory = @json($selectedCountry?->macro_history ?? []);
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('countryMacroChart');
        if (!canvas || !Array.isArray(macroHistory) || macroHistory.length === 0) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: macroHistory.map((r) => r.year),
                datasets: [
                    {
                        label: 'Exports (USD Billion)',
                        data: macroHistory.map((r) => Number(((r.exports_usd || 0) / 1e9).toFixed(1))),
                        backgroundColor: 'rgba(56, 189, 248, 0.55)',
                        borderColor: '#38bdf8',
                        borderWidth: 1,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Inflation (%)',
                        type: 'line',
                        data: macroHistory.map((r) => r.inflation_pct || 0),
                        borderColor: '#f59e0b',
                        backgroundColor: '#f59e0b',
                        tension: 0.35,
                        yAxisID: 'y1',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { position: 'left', title: { display: true, text: 'Exports ($B)' } },
                    y1: { position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Inflation (%)' } },
                },
            },
        });
    });
</script>
@endpush
