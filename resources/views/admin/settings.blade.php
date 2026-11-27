@extends('layouts.app')

@section('title', __('cargotrace.menu_settings'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_settings') }}</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/30 bg-sky-500/15 px-3 py-0.5 text-xs font-semibold text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    System Console
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-300">
                Pusat kendali konfigurasi aturan SLA keterlambatan, manajemen kamus kata sentimen berita (NLP), dan penerbitan artikel analisis risiko rantai pasok.
            </p>
        </div>
    </div>

    {{-- Settings Navigation Tabs --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-700/60 pb-3" id="settings-tab-buttons">
        <button
            type="button"
            onclick="switchSettingsTab('threshold')"
            id="tab-btn-threshold"
            class="settings-tab-btn rounded-xl px-4 py-2 text-xs font-bold transition bg-sky-500 text-white shadow-md shadow-sky-500/20"
        >
            ⏱️ 1. Aturan SLA & Toleransi Delay
        </button>
        <button
            type="button"
            onclick="switchSettingsTab('lexicon')"
            id="tab-btn-lexicon"
            class="settings-tab-btn rounded-xl px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white transition bg-ocean-950/60 border border-slate-700"
        >
            📚 2. Kamus Sentimen Berita Maritim (NLP)
        </button>
        <button
            type="button"
            onclick="switchSettingsTab('articles')"
            id="tab-btn-articles"
            class="settings-tab-btn rounded-xl px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white transition bg-ocean-950/60 border border-slate-700"
        >
            ✍️ 3. Publikasi Artikel Intelijen Rantai Pasok
        </button>
    </div>

    {{-- TAB 1: SLA & Delay Threshold Rules --}}
    <div id="tab-content-threshold" class="settings-tab-content space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-panel rounded-3xl p-6 lg:col-span-7 space-y-5">
                @csrf
                <div class="border-b border-slate-700/60 pb-3">
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <span>⏱️</span> Parameter Evaluasi Keterlambatan Deterministik (SLA Delay Rule)
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Sistem CargoTrace menghitung keterlambatan secara matematis (perbandingan waktu tiba aktual/estimasi terhadap SLA).
                    </p>
                </div>

                <div>
                    <label class="navy-label">Nama Organisasi / Freight Forwarder</label>
                    <input type="text" name="company_name" value="{{ $companyName }}" required class="navy-input text-xs" placeholder="Contoh: Nusantara Global Freight">
                    <p class="mt-1 text-[11px] text-slate-400">Nama ini ditampilkan pada manifest pengiriman dan header laporan customer.</p>
                </div>

                <div>
                    <label class="navy-label">Batas Toleransi Keterlambatan Standar (Default Threshold dalam Jam)</label>
                    <div class="mb-3 flex items-center gap-2">
                        @foreach ([12, 18, 24] as $preset)
                            <button
                                type="button"
                                onclick="applyThresholdPreset({{ $preset }})"
                                class="threshold-preset-btn rounded-xl border border-sky-400/30 bg-sky-500/10 px-3.5 py-1.5 text-xs font-bold text-sky-300 hover:bg-sky-500/25 transition {{ (int)$delayThreshold === $preset ? 'ring-2 ring-sky-400 bg-sky-500/30 text-white' : '' }}"
                                id="preset-btn-{{ $preset }}"
                            >
                                Preset {{ $preset }} Jam
                            </button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-3">
                        <input id="threshold-input" type="number" name="delay_threshold_hours" value="{{ $delayThreshold }}" min="1" max="168" required class="navy-input notranslate w-36 text-base font-extrabold text-sky-300">
                        <span class="text-xs text-slate-300 font-semibold">Jam Keterlambatan</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-sky-400/25 bg-sky-950/40 p-4 space-y-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-sky-300">Formula Klasifikasi Tingkat Keparahan (Severity Rules):</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                        <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-2 text-center">
                            <span class="block font-bold text-emerald-300">LOW SEVERITY</span>
                            <span class="text-[11px] text-slate-300">Keterlambatan 0 – 6 Jam</span>
                        </div>
                        <div class="rounded-lg bg-amber-500/10 border border-amber-500/20 p-2 text-center">
                            <span class="block font-bold text-amber-300">MEDIUM SEVERITY</span>
                            <span class="text-[11px] text-slate-300">Keterlambatan &gt;6 – 24 Jam</span>
                        </div>
                        <div class="rounded-lg bg-rose-500/10 border border-rose-500/20 p-2 text-center">
                            <span class="block font-bold text-rose-300">HIGH SEVERITY</span>
                            <span class="text-[11px] text-slate-300">Keterlambatan &gt;24 Jam</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-300 pt-1">
                        Jika keterlambatan melebihi nilai batas threshold di atas (<strong>{{ $delayThreshold }} Jam</strong>), status otomatis dinyatakan <em>"Threshold Breached"</em> dan peringatan tingkat tinggi dikirimkan ke importir.
                    </p>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-electric py-2 px-5 text-xs">Simpan Konfigurasi Aturan</button>
                </div>
            </form>

            <div class="glass-panel rounded-3xl p-6 lg:col-span-5 space-y-4">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <span>💡</span> Cara Kerja Aturan Deterministik
                </h3>
                <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
                    <p>
                        Pada platform kargo maritim, kalkulasi waktu kedatangan kapal dan kontainer tidak boleh berubah-ubah sembarangan.
                    </p>
                    <div class="rounded-xl border border-slate-700/80 bg-slate-900/60 p-3 space-y-2">
                        <div class="flex items-center gap-2 font-bold text-sky-300">
                            <span>1. Scheduled Arrival (SLA)</span>
                        </div>
                        <p class="text-slate-400">Waktu yang dijanjikan dalam Surat Muatan (Bill of Lading) saat pengiriman dipesan pertama kali.</p>

                        <div class="flex items-center gap-2 font-bold text-amber-300 pt-1">
                            <span>2. Real-Time Telemetry ETA</span>
                        </div>
                        <p class="text-slate-400">Dihitung otomatis berdasarkan posisi navigasi kapal/truk terakhir melalui waypoint maritim (Selat Malaka, Laut Merah, Selat Sunda).</p>

                        <div class="flex items-center gap-2 font-bold text-rose-300 pt-1">
                            <span>3. Exception Trigger</span>
                        </div>
                        <p class="text-slate-400">Ketika badai laut, kongesti pelabuhan, atau red-line bea cukai terjadi, jam keterlambatan akan diakumulasi secara deterministik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: Sentiment Lexicon Dictionary --}}
    <div id="tab-content-lexicon" class="settings-tab-content hidden space-y-6">
        <div class="glass-panel rounded-3xl p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-700/60 pb-3">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <span>📚</span> Kamus Analisis Sentimen Berita Global (Pure-PHP Lexicon Engine)
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Mesin NLP bawaan berbasis PHP murni ini memindai berita geopolitik & pelabuhan dari RSS/GNews tanpa dependensi berbayar.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="rounded-lg bg-emerald-500/20 px-2.5 py-1 font-bold text-emerald-300">
                        {{ $positiveWords->count() }} Kata Positif
                    </span>
                    <span class="rounded-lg bg-rose-500/20 px-2.5 py-1 font-bold text-rose-300">
                        {{ $negativeWords->count() }} Kata Negatif
                    </span>
                </div>
            </div>

            {{-- Form Tambah Kata Baru --}}
            <form method="POST" action="{{ route('admin.lexicon.store') }}" class="rounded-2xl border border-sky-400/20 bg-ocean-950/70 p-4 space-y-3">
                @csrf
                <h3 class="text-xs font-bold uppercase tracking-wider text-sky-300">+ Tambah Kata Kunci Sentimen Baru</h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label class="navy-label">Polaritas Kata *</label>
                        <select name="polarity" required class="navy-input notranslate text-xs">
                            <option value="positive">🟢 Positif (+) — Menurunkan Risiko</option>
                            <option value="negative">🔴 Negatif (-) — Meningkatkan Risiko</option>
                        </select>
                    </div>
                    <div>
                        <label class="navy-label">Kata Kunci (Bahasa Inggris/Indo) *</label>
                        <input type="text" name="word" required placeholder="Contoh: bottleneck, expansion" class="navy-input notranslate text-xs">
                    </div>
                    <div>
                        <label class="navy-label">Bobot Dampak (0.5 - 5.0) *</label>
                        <input type="number" step="0.5" min="0.5" max="5" name="weight" value="1.5" required class="navy-input notranslate text-xs">
                    </div>
                    <div>
                        <label class="navy-label">Kategori Konteks</label>
                        <input type="text" name="category" value="supply_chain" required placeholder="supply_chain, weather, customs..." class="navy-input text-xs">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-electric w-full py-2 text-xs">+ Tambah & Analisis Ulang</button>
                    </div>
                </div>
            </form>

            {{-- Daftar Kata Positif & Negatif --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 pt-2">
                {{-- Positive Lexicon --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                            <span>🟢</span> Kata Kunci Positif (Meredakan Risiko)
                        </h3>
                        <span class="text-[11px] text-slate-400">Klik '×' untuk menghapus</span>
                    </div>
                    <div class="flex max-h-72 flex-wrap gap-2 overflow-y-auto rounded-2xl border border-emerald-400/25 bg-slate-900/60 p-3.5">
                        @forelse ($positiveWords as $pw)
                            <form method="POST" action="{{ route('admin.lexicon.destroy', ['positive', $pw->id]) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    title="Hapus kata '{{ $pw->word }}' dari kamus"
                                    onclick="return confirm('Hapus kata {{ $pw->word }} dari kamus?');"
                                    class="notranslate inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-200 hover:bg-rose-500/25 hover:border-rose-400 hover:text-white transition"
                                >
                                    <span>{{ $pw->word }}</span>
                                    <span class="rounded bg-emerald-950 px-1 text-[10px] text-emerald-300">+{{ $pw->weight }}</span>
                                    <span class="text-slate-400 hover:text-white">×</span>
                                </button>
                            </form>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada kata positif dalam kamus.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Negative Lexicon --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-rose-300 flex items-center gap-1.5">
                            <span>🔴</span> Kata Kunci Negatif (Pemicu Risiko & Delay)
                        </h3>
                        <span class="text-[11px] text-slate-400">Klik '×' untuk menghapus</span>
                    </div>
                    <div class="flex max-h-72 flex-wrap gap-2 overflow-y-auto rounded-2xl border border-rose-400/25 bg-slate-900/60 p-3.5">
                        @forelse ($negativeWords as $nw)
                            <form method="POST" action="{{ route('admin.lexicon.destroy', ['negative', $nw->id]) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    title="Hapus kata '{{ $nw->word }}' dari kamus"
                                    onclick="return confirm('Hapus kata {{ $nw->word }} dari kamus?');"
                                    class="notranslate inline-flex items-center gap-1.5 rounded-lg border border-rose-500/30 bg-rose-500/15 px-2.5 py-1 text-xs font-semibold text-rose-200 hover:bg-rose-500/35 hover:border-rose-400 hover:text-white transition"
                                >
                                    <span>{{ $nw->word }}</span>
                                    <span class="rounded bg-rose-950 px-1 text-[10px] text-rose-300">-{{ $nw->weight }}</span>
                                    <span class="text-slate-400 hover:text-white">×</span>
                                </button>
                            </form>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada kata negatif dalam kamus.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 3: Risk Intelligence Articles Publishing --}}
    <div id="tab-content-articles" class="settings-tab-content hidden space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Form Publikasi --}}
            <form method="POST" action="{{ route('admin.articles.store') }}" class="glass-panel rounded-3xl p-6 lg:col-span-7 space-y-4">
                @csrf
                <div class="border-b border-slate-700/60 pb-3">
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <span>✍️</span> Publikasikan Artikel Analisis Rantai Pasok
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Artikel briefing ini akan tampil di laman Intelijen Risiko Negara dan dapat dibaca oleh staf logistik maupun mitra importir.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <label class="navy-label">Wilayah / Negara Terkait</label>
                        <select name="country_id" class="navy-input text-xs">
                            <option value="">🌐 Global / Lintas Koridor</option>
                            @foreach ($countries as $c)
                                <option value="{{ $c->id }}">{{ $c->flag_emoji }} {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="navy-label">Kategori Analisis *</label>
                        <select name="category" required class="navy-input notranslate text-xs">
                            <option value="LOGISTICS">🚢 LOGISTICS & MARITIME</option>
                            <option value="CUSTOMS">📋 CUSTOMS & REGULATORY</option>
                            <option value="MACRO">📊 MACRO ECONOMICS</option>
                            <option value="GEOPOLITICS">🌍 GEOPOLITICS</option>
                            <option value="CURRENCY">💵 CURRENCY EXPOSURE</option>
                        </select>
                    </div>
                    <div>
                        <label class="navy-label">Prospek Risiko (Outlook) *</label>
                        <select name="risk_outlook" required class="navy-input notranslate text-xs">
                            <option value="LOW">🟢 LOW (Kondisi Stabil)</option>
                            <option value="MEDIUM" selected>🟡 MEDIUM (Waspada)</option>
                            <option value="HIGH">🔴 HIGH (Risiko Tinggi)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="navy-label">Judul Utama Artikel (Headline) *</label>
                    <input type="text" name="title" required placeholder="Contoh: Evaluasi Kepadatan Sandar Dermaga Tuas dan Dampaknya Terhadap Jalur Selat Malaka" class="navy-input text-xs">
                </div>

                <div>
                    <label class="navy-label">Ringkasan Eksekutif (1-2 Kalimat) *</label>
                    <input type="text" name="summary" required placeholder="Ringkasan poin penting untuk preview kartu dashboard..." class="navy-input text-xs">
                </div>

                <div>
                    <label class="navy-label">Isi Lengkap Analisis & Rekomendasi Sourcing *</label>
                    <textarea name="content" rows="4" required placeholder="Tuliskan ulasan mendalam, data pendukung, serta langkah mitigasi alternatif yang disarankan..." class="navy-input text-xs"></textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-electric py-2 px-5 text-xs">+ Publikasikan Artikel Intelijen</button>
                </div>
            </form>

            {{-- Riwayat Artikel --}}
            <div class="glass-panel rounded-3xl p-6 lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-700/60 pb-3">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <span>📰</span> Artikel yang Telah Terbit ({{ $articles->count() }})
                    </h3>
                </div>

                <div class="space-y-3 max-h-[500px] overflow-y-auto pr-1">
                    @forelse ($articles as $art)
                        <div class="rounded-2xl border border-slate-700 bg-slate-900/60 p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded bg-sky-500/20 px-2 py-0.5 text-[10px] font-bold text-sky-300">
                                    {{ $art->category }}
                                </span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $art->risk_outlook === 'HIGH' ? 'bg-rose-500/20 text-rose-300' : ($art->risk_outlook === 'MEDIUM' ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                                    {{ $art->risk_outlook }} OUTLOOK
                                </span>
                            </div>
                            <h4 class="font-bold text-white text-xs leading-snug">{{ $art->title }}</h4>
                            <p class="text-[11px] text-slate-300 line-clamp-2">{{ $art->summary }}</p>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-slate-800">
                                <span>Penulis: {{ $art->author?->name ?? 'Admin Analyst' }}</span>
                                <span>{{ $art->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-xs text-slate-400">
                            Belum ada artikel yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchSettingsTab(tabName) {
        document.querySelectorAll('.settings-tab-btn').forEach(btn => {
            btn.classList.remove('bg-sky-500', 'text-white', 'shadow-md', 'shadow-sky-500/20');
            btn.classList.add('bg-ocean-950/60', 'text-slate-300');
        });

        const activeBtn = document.getElementById(`tab-btn-${tabName}`);
        if (activeBtn) {
            activeBtn.classList.add('bg-sky-500', 'text-white', 'shadow-md', 'shadow-sky-500/20');
            activeBtn.classList.remove('bg-ocean-950/60', 'text-slate-300');
        }

        document.querySelectorAll('.settings-tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        const targetContent = document.getElementById(`tab-content-${tabName}`);
        if (targetContent) {
            targetContent.classList.remove('hidden');
        }
    }

    function applyThresholdPreset(hours) {
        const input = document.getElementById('threshold-input');
        if (input) {
            input.value = hours;
        }

        document.querySelectorAll('.threshold-preset-btn').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-sky-400', 'bg-sky-500/30', 'text-white');
        });

        const activePreset = document.getElementById(`preset-btn-${hours}`);
        if (activePreset) {
            activePreset.classList.add('ring-2', 'ring-sky-400', 'bg-sky-500/30', 'text-white');
        }
    }
</script>
@endpush
