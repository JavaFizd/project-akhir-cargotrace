@extends('layouts.app')

@section('title', __('cargotrace.menu_news'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_news') }}</h1>
            <p class="mt-1 text-xs text-slate-300">GNews cached intelligence + Pure PHP Lexicon-Based Sentiment Engine (MySQL dictionaries, zero external AI required).</p>
        </div>

        <form method="GET" action="{{ route('intelligence.news') }}" class="flex flex-wrap items-center gap-2">
            <select name="topic" class="navy-input w-40 py-2 text-xs">
                <option value="all" @selected(request('topic', 'all') === 'all')>All Topics</option>
                @foreach (['logistics', 'shipping', 'trade', 'economy', 'geopolitics'] as $tp)
                    <option value="{{ $tp }}" @selected(request('topic') === $tp)>{{ ucfirst($tp) }}</option>
                @endforeach
            </select>
            <select name="country" class="navy-input w-44 py-2 text-xs">
                <option value="">All Countries</option>
                @foreach ($countries as $c)
                    <option value="{{ $c->iso2 }}" @selected(request('country') === $c->iso2)>{{ $c->flag_emoji }} {{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-electric py-2 text-xs">Filter Wire</button>
            <a href="{{ route('intelligence.news', ['topic' => request('topic', 'all'), 'country' => request('country'), 'refresh' => 1]) }}" class="btn-secondary py-2 text-xs">Sync GNews</a>
        </form>
    </div>

    {{-- Sentiment Distribution Chart + Interactive Pure-PHP Lexicon Tester --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="glass-panel rounded-3xl p-6 lg:col-span-5">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">News Sentiment Breakdown</h2>
                    <p class="text-[11px] text-slate-400">Mode: <span class="notranslate text-sky-300">{{ $apiMode }}</span> ({{ $sentimentSummary['total'] ?? 0 }} articles)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-4 sm:grid-cols-2">
                <div class="notranslate h-48">
                    <canvas id="sentimentDoughnut"></canvas>
                </div>
                <div class="notranslate space-y-2.5 text-xs">
                    <div class="flex items-center justify-between rounded-xl border border-emerald-400/25 bg-emerald-500/10 px-3 py-2">
                        <span class="text-emerald-200">Positive</span>
                        <strong class="font-mono text-emerald-300">{{ $sentimentSummary['positive_pct'] ?? 0 }}% ({{ $sentimentSummary['positive_count'] ?? 0 }})</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-sky-400/25 bg-sky-500/10 px-3 py-2">
                        <span class="text-sky-200">Neutral</span>
                        <strong class="font-mono text-sky-300">{{ $sentimentSummary['neutral_pct'] ?? 0 }}% ({{ $sentimentSummary['neutral_count'] ?? 0 }})</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-rose-400/25 bg-rose-500/10 px-3 py-2">
                        <span class="text-rose-200">Negative</span>
                        <strong class="font-mono text-rose-300">{{ $sentimentSummary['negative_pct'] ?? 0 }}% ({{ $sentimentSummary['negative_count'] ?? 0 }})</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel rounded-3xl p-6 lg:col-span-7 space-y-4">
            <div>
                <h2 class="text-base font-bold text-white">Pure-PHP Lexicon Sentiment Analyzer</h2>
                <p class="text-xs text-slate-400">Tokenizes text and scores against MySQL <code>positive_words</code> & <code>negative_words</code> tables with inflection matching.</p>
            </div>

            <form method="GET" action="{{ route('intelligence.news') }}" class="flex flex-col gap-3 sm:flex-row">
                <input
                    type="text"
                    name="analyze_text"
                    value="{{ $sampleText ?: 'Inflation increases while exports decrease due to war.' }}"
                    class="navy-input flex-1 text-sm"
                    placeholder="Enter any logistics headline or trade sentence..."
                >
                <button type="submit" class="btn-electric shrink-0">Analyze Sentiment</button>
            </form>

            @if ($sampleAnalysis)
                <div class="rounded-2xl border border-sky-400/30 bg-ocean-950/75 p-4 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-400">Classified Output:</span>
                            <x-status-badge :value="$sampleAnalysis['sentiment_label']" />
                        </div>
                        <span class="notranslate font-mono text-xs text-slate-300">
                            Pos: <strong class="text-emerald-300">+{{ $sampleAnalysis['positive_score'] }}</strong> •
                            Neg: <strong class="text-rose-300">-{{ $sampleAnalysis['negative_score'] }}</strong> •
                            Net Score: <strong class="text-white">{{ $sampleAnalysis['net_score'] }}</strong>
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px]">
                        <span class="text-slate-400">Positive Matches:</span>
                        @forelse ($sampleAnalysis['positive_hits'] as $w)
                            <span class="notranslate rounded bg-emerald-500/20 px-2 py-0.5 text-emerald-300">{{ $w }}</span>
                        @empty
                            <span class="text-slate-500">None</span>
                        @endforelse
                        <span class="ml-3 text-slate-400">Negative Matches:</span>
                        @forelse ($sampleAnalysis['negative_hits'] as $w)
                            <span class="notranslate rounded bg-rose-500/20 px-2 py-0.5 text-rose-300">{{ $w }}</span>
                        @empty
                            <span class="text-slate-500">None</span>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- News Wire Feed + Admin Analysis Articles --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="glass-panel rounded-3xl p-6 lg:col-span-7 space-y-4">
            <h2 class="text-base font-bold text-white">Cached Global Supply Chain Headlines</h2>
            <div class="space-y-3">
                @forelse ($newsItems as $item)
                    <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/60 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="notranslate text-[11px] font-semibold uppercase text-sky-300">
                                {{ $item->source_name }} • {{ $item->topic }} @if($item->country_code) • {{ $item->country_code }} @endif
                            </span>
                            <div class="flex items-center gap-2">
                                <span class="notranslate font-mono text-[11px] text-slate-400">Score: {{ $item->sentiment_score }}</span>
                                <x-status-badge :value="$item->sentiment_label" />
                            </div>
                        </div>
                        <h3 class="mt-1.5 text-sm font-bold text-white">{{ $item->title }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-300">{{ $item->description }}</p>
                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach (($item->positive_hits ?? []) as $pw)
                                    <span class="notranslate rounded bg-emerald-500/15 px-1.5 py-0.5 text-emerald-300">+{{ $pw }}</span>
                                @endforeach
                                @foreach (($item->negative_hits ?? []) as $nw)
                                    <span class="notranslate rounded bg-rose-500/15 px-1.5 py-0.5 text-rose-300">-{{ $nw }}</span>
                                @endforeach
                            </div>
                            <span class="notranslate text-slate-400">{{ $item->published_at?->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No news headlines match your selected filters.</p>
                @endforelse
            </div>
        </div>

        <div class="glass-panel rounded-3xl p-6 lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">Analyst Briefings & Articles</h2>
                    <p class="text-xs text-slate-400">Curated market risk advisories published by Administrators</p>
                </div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.settings') }}#publish-article" class="text-xs font-semibold text-sky-400 hover:underline">+ Publish</a>
                @endif
            </div>

            <div class="space-y-3">
                @foreach ($articles as $art)
                    <article class="rounded-2xl border border-slate-400/15 bg-ocean-950/65 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="notranslate text-[10px] font-bold uppercase text-sky-300">{{ $art->category }} @if($art->country) • {{ $art->country->flag_emoji }} {{ $art->country->name }} @endif</span>
                            <x-status-badge :value="$art->risk_outlook" />
                        </div>
                        <h3 class="mt-1.5 text-sm font-bold text-white">{{ $art->title }}</h3>
                        <p class="mt-1 text-xs font-medium text-slate-300">{{ $art->summary }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-400">{{ $art->content }}</p>
                        <p class="mt-2.5 text-[10px] text-slate-500">By {{ $art->author?->name ?? 'CargoTrace Research' }} • {{ $art->published_at?->format('d M Y') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('sentimentDoughnut');
        if (!canvas) return;
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Positive', 'Neutral', 'Negative'],
                datasets: [{
                    data: [
                        {{ (float) ($sentimentSummary['positive_pct'] ?? 0) }},
                        {{ (float) ($sentimentSummary['neutral_pct'] ?? 0) }},
                        {{ (float) ($sentimentSummary['negative_pct'] ?? 0) }},
                    ],
                    backgroundColor: ['#10b981', '#38bdf8', '#f43f5e'],
                    borderColor: '#071226',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { display: false } },
            },
        });
    });
</script>
@endpush
