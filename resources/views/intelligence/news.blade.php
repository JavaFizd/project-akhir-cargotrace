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
            <a href="{{ route('intelligence.news', ['topic' => request('topic', 'all'), 'country' => request('country'), 'refresh' => 1]) }}" class="btn-secondary py-2 text-xs">🔄 Refresh Berita Live</a>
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
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">Portal Berita Logistik & Perdagangan Real-Time</h2>
                    <p class="text-xs text-slate-400">Klik kartu berita mana saja untuk membaca detail lengkap atau membuka sumber aslinya.</p>
                </div>
                <span class="rounded-full border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">LIVE FEED</span>
            </div>
            <div class="space-y-3.5">
                @php
                    $fallbackPhotos = [
                        'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1524522173746-f628baad3644?auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=800&q=80',
                    ];
                @endphp
                @forelse ($newsItems as $idx => $item)
                    @php
                        $thumbUrl = $item->image_url ?: $fallbackPhotos[$idx % count($fallbackPhotos)];
                        $pubText = $item->published_at?->format('d M Y, H:i') ?? 'Terbaru';
                    @endphp
                    <div
                        role="button"
                        tabindex="0"
                        onclick="openNewsModal(this)"
                        data-title="{{ $item->title }}"
                        data-source="{{ $item->source_name }}"
                        data-topic="{{ strtoupper($item->topic) }}"
                        data-date="{{ $pubText }}"
                        data-image="{{ $thumbUrl }}"
                        data-description="{{ $item->description }}"
                        data-url="{{ $item->url }}"
                        data-sentiment="{{ $item->sentiment_label }}"
                        data-score="{{ $item->sentiment_score }}"
                        class="glass-card group cursor-pointer overflow-hidden rounded-2xl p-3.5 transition hover:border-sky-400/45 hover:shadow-lg"
                    >
                        <div class="flex flex-col gap-3.5 sm:flex-row">
                            <div class="h-36 w-full shrink-0 overflow-hidden rounded-xl bg-zinc-800 sm:h-28 sm:w-40">
                                <img
                                    src="{{ $thumbUrl }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/hero-port.jpg') }}';"
                                    alt="{{ $item->title }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    loading="lazy"
                                >
                            </div>
                            <div class="flex min-w-0 flex-1 flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="notranslate text-[11px] font-bold uppercase text-sky-400">
                                            {{ $item->source_name }} • {{ $item->topic }} @if($item->country_code) • {{ $item->country_code }} @endif
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <span class="notranslate font-mono text-[11px] text-slate-400">Score: {{ $item->sentiment_score }}</span>
                                            <x-status-badge :value="$item->sentiment_label" />
                                        </div>
                                    </div>
                                    <h3 class="mt-1 text-sm font-bold leading-snug text-white group-hover:underline">{{ $item->title }}</h3>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-300">{{ $item->description }}</p>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                    <span class="notranslate text-slate-400">{{ $item->published_at?->diffForHumans() }}</span>
                                    <span class="font-bold text-sky-400 group-hover:underline">Baca Berita →</span>
                                </div>
                            </div>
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
                        <p class="mt-2.5 text-[10px] text-slate-500">By {{ $art->author?->name ?? 'FizdTrack Research' }} • {{ $art->published_at?->format('d M Y') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
    {{-- Interactive News Article Reader Modal --}}
    <div id="news-reader-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
        <div class="glass-panel w-full max-w-2xl overflow-hidden rounded-3xl shadow-2xl max-h-[90vh] flex flex-col">
            <div class="relative h-56 w-full shrink-0 bg-zinc-900">
                <img id="news-modal-img" src="{{ asset('images/hero-port.jpg') }}" onerror="this.onerror=null;this.src='{{ asset('images/hero-port.jpg') }}';" alt="News Photo" class="h-full w-full object-cover">
                <button type="button" onclick="closeNewsModal()" class="absolute right-3 top-3 rounded-full bg-black/65 px-3 py-1 text-xs font-bold text-white hover:bg-black">✕ Tutup</button>
            </div>
            <div class="overflow-y-auto p-6 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span id="news-modal-meta" class="notranslate font-bold uppercase text-sky-400">SOURCE • TOPIC</span>
                    <span id="news-modal-date" class="notranslate text-slate-400">-</span>
                </div>
                <h2 id="news-modal-title" class="text-xl font-extrabold leading-snug text-white">Headline</h2>
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-slate-400">Sentimen:</span>
                    <span id="news-modal-sentiment" class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 font-bold text-emerald-300">NEUTRAL</span>
                    <span id="news-modal-score" class="notranslate font-mono text-slate-400">(Score: 0)</span>
                </div>
                <p id="news-modal-desc" class="text-sm leading-relaxed text-slate-200"></p>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-400/15 pt-4">
                    <button type="button" onclick="closeNewsModal()" class="btn-secondary text-xs">Tutup</button>
                    <a id="news-modal-link" href="#" target="_blank" rel="noopener noreferrer" class="btn-electric text-xs">
                        Buka Berita Asli di Sumbernya ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openNewsModal(el) {
        const modal = document.getElementById('news-reader-modal');
        if (!modal) return;

        document.getElementById('news-modal-img').src = el.getAttribute('data-image') || '';
        document.getElementById('news-modal-meta').textContent = `${el.getAttribute('data-source')} • ${el.getAttribute('data-topic')}`;
        document.getElementById('news-modal-date').textContent = el.getAttribute('data-date') || '';
        document.getElementById('news-modal-title').textContent = el.getAttribute('data-title') || '';
        document.getElementById('news-modal-desc').textContent = el.getAttribute('data-description') || '';
        document.getElementById('news-modal-sentiment').textContent = el.getAttribute('data-sentiment') || 'NEUTRAL';
        document.getElementById('news-modal-score').textContent = `(Score: ${el.getAttribute('data-score') || '0'})`;

        const linkEl = document.getElementById('news-modal-link');
        const url = el.getAttribute('data-url') || '#';
        linkEl.href = url;
        linkEl.classList.toggle('hidden', url === '#' || url.includes('cargotrace.local'));

        modal.classList.remove('hidden');
    }

    function closeNewsModal() {
        const modal = document.getElementById('news-reader-modal');
        if (modal) modal.classList.add('hidden');
    }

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
