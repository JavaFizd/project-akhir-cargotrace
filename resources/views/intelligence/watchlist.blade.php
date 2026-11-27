@extends('layouts.app')

@section('title', __('cargotrace.menu_watchlist'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_watchlist') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Personal monitored sourcing countries & trade hubs scoped strictly to your account.</p>
        </div>
    </div>

    {{-- Add Watchlist Form --}}
    <form method="POST" action="{{ route('intelligence.watchlist.store') }}" class="glass-panel rounded-3xl p-5">
        @csrf
        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-4">
            <div>
                <label class="navy-label">Country to Monitor *</label>
                <select name="country_id" required class="navy-input text-xs">
                    @foreach ($allCountries as $c)
                        <option value="{{ $c->id }}">{{ $c->flag_emoji }} {{ $c->name }} (Risk {{ number_format((float) ($c->latestRiskScore?->total_risk ?? 0), 1) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="navy-label">Alert Risk Threshold</label>
                <input type="number" name="alert_threshold" value="60" min="10" max="100" class="navy-input notranslate text-xs">
            </div>
            <div>
                <label class="navy-label">Corridor Notes</label>
                <input type="text" name="notes" placeholder="e.g. Primary Electronics Hub" class="navy-input text-xs">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-electric w-full text-xs">+ Add to Watchlist</button>
            </div>
        </div>
    </form>

    {{-- Monitored Country Cards --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($watchlists as $wl)
            @php
                $country = $wl->country;
                $risk = $country?->latestRiskScore;
            @endphp
            <div class="glass-card glass-card-hover rounded-3xl p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="notranslate text-3xl leading-none">{{ $country?->flag_emoji }}</span>
                        <div>
                            <h3 class="text-base font-bold text-white">{{ $country?->name }}</h3>
                            <p class="text-[11px] text-slate-400">{{ $country?->region }} • Alert >= {{ $wl->alert_threshold }}</p>
                        </div>
                    </div>
                    <x-status-badge :value="$risk?->risk_level ?? 'LOW'" />
                </div>

                <p class="text-xs text-slate-300">{{ $wl->notes }}</p>

                <div class="notranslate grid grid-cols-3 gap-2 rounded-xl bg-ocean-950/65 p-3 text-xs">
                    <div>
                        <span class="block text-[10px] text-slate-400">Risk Score</span>
                        <strong class="text-sky-300">{{ number_format((float) ($risk?->total_risk ?? 0), 1) }}/100</strong>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400">Inflation</span>
                        <strong class="text-white">{{ number_format((float) ($country?->inflation_pct ?? 0), 1) }}%</strong>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400">Local Time</span>
                        <strong class="font-mono text-emerald-300" data-live-tz="{{ $country?->primary_timezone ?? 'UTC' }}">--:--</strong>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <a href="{{ route('intelligence.countries', ['country' => $country?->iso2]) }}" class="text-xs font-semibold text-sky-400 hover:underline">Open Country Profile →</a>
                    <form method="POST" action="{{ route('intelligence.watchlist.destroy', $wl) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-400 hover:underline">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="glass-panel col-span-full rounded-3xl p-10 text-center text-sm text-slate-400">
                Your watchlist is empty. Select a sourcing or transit country above to begin monitoring.
            </div>
        @endforelse
    </div>
@endsection
