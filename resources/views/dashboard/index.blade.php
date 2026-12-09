@extends('layouts.app')

@section('title', __('cargotrace.menu_dashboard'))

@section('content')
@if (auth()->user()?->isCustomer())
    {{-- =====================================================================
         DEDICATED CUSTOMER PORTAL VIEW (Strictly Scoped to Customer's Own Cargo)
         ===================================================================== --}}
    <div class="space-y-6">
        <div class="glass-panel rounded-3xl p-4 sm:p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#DFD4C1]/60 pb-3.5">
                <div>
                    <div class="mb-1 inline-flex items-center gap-2 rounded-full border border-[#C69E68]/60 bg-[#FAF7F0] px-3 py-0.5 text-[11px] font-bold text-[#3E3C3A]">
                        <span class="h-2 w-2 rounded-full bg-[#C69E68]"></span>
                        <span>PORTAL PELANGGAN</span>
                        <span class="text-[#C69E68]">•</span>
                        <span>{{ auth()->user()->company_name ?? auth()->user()->name }}</span>
                    </div>
                    <h1 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">Ringkasan Pengiriman Saya</h1>
                    <p class="mt-0.5 text-xs text-slate-300">
                        Pantau status terbaru, estimasi tiba (ETA), serta peta rute khusus untuk pengiriman milik perusahaan Anda.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="document.getElementById('customer-booking-modal').classList.remove('hidden')" class="btn-electric text-xs">
                        Pesan Kargo (Web &amp; Email)
                    </button>
                    <a href="{{ route('shipments.index') }}" class="btn-secondary text-xs">
                        Semua Pengiriman Saya →
                    </a>
                    <a href="{{ route('tracking.history') }}" class="btn-secondary text-xs">
                        Riwayat Perjalanan
                    </a>
                </div>
            </div>

            {{-- Customer Asymmetric KPI Strip: 1 Charcoal-Gold Card + 3 Compact Cards --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5 rounded-2xl border border-[#C69E68]/70 bg-[#3E3C3A] p-4 text-[#FAF7F0] shadow-md">
                    <p class="text-[10.5px] font-bold uppercase tracking-widest text-[#DFC59D]">Total Pengiriman Saya</p>
                    <p class="notranslate mt-1 text-3xl font-extrabold text-white" style="color: #FFFFFF !important;">{{ $metrics['total_shipments'] }}</p>
                    <p class="mt-1 text-[11px] text-[#E6DDD0]">Terpantau aktif untuk {{ auth()->user()->company_name ?? auth()->user()->name }}</p>
                </div>
                <div class="sm:col-span-2 glass-card rounded-2xl p-3.5">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Dalam Perjalanan</p>
                    <p class="notranslate mt-1.5 text-2xl font-extrabold text-sky-400">{{ $metrics['in_transit_count'] }}</p>
                </div>
                <div class="sm:col-span-2 glass-card rounded-2xl p-3.5">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-emerald-300">Sudah Sampai</p>
                    <p class="notranslate mt-1.5 text-2xl font-extrabold text-emerald-400">{{ $metrics['delivered_count'] }}</p>
                </div>
                <div class="sm:col-span-3 glass-card rounded-2xl p-3.5">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-rose-300">Terlambat / Kendala</p>
                    <p class="notranslate mt-1.5 text-2xl font-extrabold text-rose-400">{{ $metrics['delayed_count'] }}</p>
                </div>
            </div>

            {{-- Customer Live Tracking Map (Map-First) --}}
            <div class="space-y-3 pt-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-white">Peta Pantau Pengiriman Perusahaan Anda</h2>
                        <p class="text-xs text-slate-400">Menampilkan posisi terkini dan jalur pengiriman khusus milik {{ auth()->user()->company_name ?? auth()->user()->name }}.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="filterCustomerMapMode('ALL')" data-cust-mode="ALL" class="cust-mode-btn rounded-lg bg-[#464340] border border-[#C69E68] px-3 py-1 text-[11px] font-bold text-white transition" style="color: #FFFFFF !important;">Semua ({{ count($mapShipments) }})</button>
                        <button type="button" onclick="filterCustomerMapMode('SEA')" data-cust-mode="SEA" class="cust-mode-btn rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-[11px] font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">Kapal Laut</button>
                        <button type="button" onclick="filterCustomerMapMode('AIR')" data-cust-mode="AIR" class="cust-mode-btn rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-[11px] font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">Pesawat</button>
                        <button type="button" onclick="filterCustomerMapMode('LAND')" data-cust-mode="LAND" class="cust-mode-btn rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-[11px] font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">Truk Darat</button>
                    </div>
                </div>
                <div class="notranslate overflow-hidden rounded-2xl border border-[#DFD4C1] shadow-xl">
                    <div id="customer-dashboard-map" class="cargotrace-map h-[440px] w-full"></div>
                </div>
            </div>
        </div>

        {{-- Simulated Email Sent Preview Card --}}
        @if ($emailPreview = session('booking_email_preview'))
            <div class="glass-panel rounded-3xl border border-emerald-400/35 bg-emerald-500/10 p-5">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-emerald-400/20 pb-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300">
                            ✓ SIMULASI EMAIL TERKIRIM ({{ $emailPreview['ref'] }})
                        </span>
                        <h3 class="mt-1.5 text-sm font-bold text-white">{{ $emailPreview['subject'] }}</h3>
                    </div>
                    <button type="button" onclick="this.closest('.glass-panel').remove()" class="text-xs font-semibold text-zinc-400 hover:text-white">✕ Tutup</button>
                </div>
                <div class="mt-3 grid grid-cols-1 gap-1 text-xs text-zinc-300 sm:grid-cols-2">
                    <p><span class="text-zinc-400">Dari:</span> <span class="notranslate font-medium text-white">{{ $emailPreview['from'] }}</span></p>
                    <p><span class="text-zinc-400">Kepada:</span> <span class="notranslate font-medium text-emerald-300">{{ $emailPreview['to'] }}</span></p>
                    <p><span class="text-zinc-400">CC:</span> <span class="notranslate font-medium text-sky-300">{{ $emailPreview['cc'] }}</span></p>
                    <p><span class="text-zinc-400">Waktu:</span> <span class="notranslate">{{ $emailPreview['sent_at'] }}</span></p>
                </div>
                <pre class="mt-3 whitespace-pre-wrap rounded-xl border border-white/10 bg-black/35 p-3.5 font-sans text-xs leading-relaxed text-zinc-200">{{ $emailPreview['body'] }}</pre>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Customer Own Shipments List --}}
            <div class="glass-panel rounded-3xl p-5 lg:col-span-8">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-white">Daftar Pengiriman Perusahaan Anda</h2>
                        <p class="text-xs text-slate-400">Klik "Lacak & Peta" untuk melihat rute dan timeline lengkap tiap paket.</p>
                    </div>
                    <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">Lihat Semua →</a>
                </div>

                <div class="space-y-3">
                    @forelse ($recentShipments as $ship)
                        <div class="glass-card flex flex-wrap items-center justify-between gap-4 rounded-2xl p-4">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="notranslate font-mono text-sm font-bold text-sky-300">{{ $ship->shipment_number }}</span>
                                    <span class="rounded-full border border-slate-400/20 bg-slate-800/70 px-2.5 py-0.5 text-[10px] font-bold text-slate-200">
                                        {{ $ship->status }}
                                    </span>
                                    @if ($ship->is_delayed)
                                        <span class="rounded-full border border-rose-400/35 bg-rose-500/20 px-2.5 py-0.5 text-[10px] font-bold text-rose-300">
                                            ⚠ Terlambat {{ $ship->delay_hours }}j
                                        </span>
                                    @else
                                        <span class="rounded-full border border-emerald-400/35 bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">
                                            ● Tepat Waktu
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs font-medium text-white">{{ $ship->cargo_type }}</p>
                                <p class="text-[11px] text-slate-400">
                                    {{ $ship->originLocation?->name ?? '-' }} → {{ $ship->destinationLocation?->name ?? '-' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <div class="text-right">
                                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Estimasi Tiba (ETA)</p>
                                    <p class="notranslate text-xs font-semibold text-slate-200">
                                        {{ $ship->estimated_arrival?->format('d M Y, H:i') ?? 'Menunggu Update' }}
                                    </p>
                                </div>
                                <a href="{{ route('shipments.show', $ship) }}" class="btn-electric shrink-0 px-3 py-2 text-xs">
                                    Lacak & Peta →
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/50 p-8 text-center text-sm text-slate-400">
                            Belum ada pengiriman terdaftar untuk akun Anda.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Customer Exceptions & Help --}}
            <div class="space-y-4 lg:col-span-4">
                <div class="glass-panel rounded-3xl p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-base font-bold text-white">Kendala Pengiriman Aktif</h2>
                        <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">Semua →</a>
                    </div>
                    <div class="space-y-2.5">
                        @forelse ($openExceptions as $exc)
                            <div class="rounded-xl border border-rose-400/25 bg-rose-500/10 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="notranslate text-xs font-bold text-rose-300">{{ $exc->shipment?->shipment_number }}</span>
                                    <span class="rounded bg-rose-500/20 px-2 py-0.5 text-[10px] font-bold text-rose-200">{{ $exc->severity }}</span>
                                </div>
                                <p class="mt-1 text-xs font-semibold text-white">{{ $exc->type }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-300">{{ \Illuminate\Support\Str::limit($exc->description, 90) }}</p>
                            </div>
                        @empty
                            <div class="rounded-xl border border-emerald-400/20 bg-emerald-500/10 p-4 text-center text-xs text-emerald-300">
                                ✓ Semua pengiriman Anda berjalan lancar tanpa kendala terbuka.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="glass-panel rounded-3xl p-5">
                    <h3 class="text-sm font-bold text-white">ℹ️ Informasi Layanan Pelanggan</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-300">
                        Akun pelanggan hanya menampilkan pengiriman milik perusahaan Anda. Klik tombol <strong>Pesan Kargo (Web & Email)</strong> di atas untuk mengajukan pengiriman baru ke tim <strong>Fizd Company</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Online Booking Request & Email Simulation Modal --}}
    <div id="customer-booking-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
        <div class="glass-panel w-full max-w-xl rounded-3xl p-6 max-h-[92vh] overflow-y-auto">
            <div class="mb-4 flex items-center justify-between border-b border-white/10 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white">✉️ Ajukan Pesanan Kargo (Web & Email)</h3>
                    <p class="text-xs text-zinc-400">Pesanan dikirim langsung ke sistem Staff & konfirmasi dikirim ke email Anda.</p>
                </div>
                <button type="button" onclick="document.getElementById('customer-booking-modal').classList.add('hidden')" class="rounded-lg px-2 py-1 text-zinc-400 hover:bg-white/10 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('booking-requests.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="navy-label">Jenis Muatan / Barang *</label>
                        <input type="text" name="cargo_type" required placeholder="Contoh: Mesin Produksi CNC / Elektronik 40ft" class="navy-input text-xs">
                    </div>

                    <div>
                        <label class="navy-label">Lokasi / Pelabuhan Asal *</label>
                        <select name="origin_location_id" required class="navy-input text-xs">
                            <option value="">-- Pilih Asal --</option>
                            @foreach (($bookingLocations ?? collect()) as $loc)
                                <option value="{{ $loc->id }}">[{{ $loc->code }}] {{ $loc->name }} ({{ $loc->country_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="navy-label">Lokasi / Pelabuhan Tujuan *</label>
                        <select name="destination_location_id" required class="navy-input text-xs">
                            <option value="">-- Pilih Tujuan --</option>
                            @foreach (($bookingLocations ?? collect()) as $loc)
                                <option value="{{ $loc->id }}">[{{ $loc->code }}] {{ $loc->name }} ({{ $loc->country_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="navy-label">Moda Pengiriman *</label>
                        <select name="preferred_mode" required class="navy-input text-xs">
                            <option value="SEA">🚢 Kapal Kontainer (Laut)</option>
                            <option value="AIR">✈️ Pesawat Kargo (Udara)</option>
                            <option value="LAND">🚛 Truk Kontainer (Darat)</option>
                        </select>
                    </div>

                    <div>
                        <label class="navy-label">Estimasi Berat (kg) *</label>
                        <input type="number" name="weight_kg" required min="1" value="12000" class="navy-input text-xs">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="navy-label">Email Konfirmasi Pelanggan *</label>
                        <input type="email" name="contact_email" required value="{{ auth()->user()->email }}" class="navy-input notranslate text-xs">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="navy-label">Catatan / Instruksi Khusus</label>
                        <textarea name="notes" rows="2" placeholder="Contoh: Butuh kontainer berpendingin (-18°C) atau penjemputan dari gudang." class="navy-input text-xs"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="document.getElementById('customer-booking-modal').classList.add('hidden')" class="btn-secondary text-xs">Batal</button>
                    <button type="submit" class="btn-electric text-xs">Kirim Pesanan & Simulasi Email →</button>
                </div>
            </form>
        </div>
    </div>
@else
    {{-- LIVE Running Intelligence Ticker (Deep Ocean Glassmorphism) --}}
    <div class="glass-panel flex items-center gap-3 rounded-2xl border-sky-400/20 px-3.5 py-2.5">
        <div class="notranslate flex shrink-0 items-center gap-2 rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-2.5 py-1 text-[11px] font-extrabold tracking-wider text-emerald-300">
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
            </span>
            <span>{{ __('cargotrace.live_wire') }}</span>
        </div>

        <div class="cargo-ticker-viewport flex-1">
            <div id="live-ticker-track" class="cargo-ticker-track items-center text-xs">
                @foreach ([0, 1] as $loopCopy)
                    @foreach ($tickerItems as $item)
                        @php
                            $toneClasses = match ($item['tone']) {
                                'rose' => 'border-rose-400/35 bg-rose-500/15 text-rose-300',
                                'amber' => 'border-amber-400/35 bg-amber-500/15 text-amber-300',
                                'emerald' => 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300',
                                default => 'border-sky-400/35 bg-sky-500/15 text-sky-300',
                            };
                        @endphp
                        <a href="{{ $item['url'] }}" class="notranslate inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-400/10 bg-ocean-950/60 px-2.5 py-1 text-slate-200 transition hover:border-sky-400/40 hover:text-white">
                            <span class="rounded border px-1.5 py-0.5 text-[10px] font-bold {{ $toneClasses }}">{{ $item['badge'] }}</span>
                            <span class="whitespace-nowrap">{{ $item['text'] }}</span>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>

        <div class="notranslate hidden shrink-0 items-center gap-2 text-[11px] text-slate-400 lg:flex">
            <span id="live-sync-status">Synced {{ $syncMeta['synced_at_wib'] ?? '--:--:--' }}</span>
        </div>
    </div>

    {{-- =====================================================================
         MAP-FIRST WORKSPACE: Asymmetric Charcoal-Gold Command Strip + Full-Width Live Map
         ===================================================================== --}}
    <div class="glass-panel rounded-3xl p-4 sm:p-5 space-y-4">
        {{-- Top Command Header + Live FX + Actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#DFD4C1]/60 pb-3.5">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-[#C69E68]"></span>
                    <h1 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">{{ __('cargotrace.menu_dashboard') }}</h1>
                </div>
                <p class="mt-0.5 text-xs text-slate-300">
                    Global Map-First Command across {{ $countries->count() }} countries &amp; {{ $mapPorts->count() }} ports
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div id="live-fx-strip" class="notranslate hidden items-center gap-3 rounded-xl border border-[#DFD4C1]/60 bg-ocean-950/65 px-3 py-1.5 text-xs xl:flex">
                    @foreach (['IDR', 'EUR', 'CNY', 'JPY'] as $fxCode)
                        @if ($fxRate = $rates->get($fxCode))
                            <div class="flex items-center gap-1.5">
                                <span class="font-semibold text-slate-400">USD/{{ $fxCode }}</span>
                                <span class="font-mono font-bold text-slate-100">{{ number_format((float) $fxRate->rate, $fxCode === 'IDR' ? 0 : 2) }}</span>
                                <span class="text-[10px] {{ $fxRate->change_pct >= 0 ? 'text-amber-300' : 'text-emerald-400' }}">
                                    {{ $fxRate->change_pct >= 0 ? '+' : '' }}{{ number_format((float) $fxRate->change_pct, 2) }}%
                                </span>
                            </div>
                            @if (!$loop->last)
                                <span class="text-[#C69E68]/50">•</span>
                            @endif
                        @endif
                    @endforeach
                </div>

                <button type="button" id="force-sync-btn" onclick="triggerManualLiveSync()" class="btn-secondary py-1.5 text-xs">
                    <svg id="force-sync-icon" class="h-3.5 w-3.5 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                    <span>{{ __('cargotrace.sync_live_now') }}</span>
                </button>

                @if (auth()->user()->isAdmin() || auth()->user()->isOperator())
                    <a href="{{ route('shipments.create') }}" class="btn-electric py-1.5 text-xs">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        <span>{{ __('cargotrace.new_shipment') }}</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Asymmetric KPI Strip: 1 Featured Charcoal-Gold Hero Card + 5 Compact Translucent Metrics --}}
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-12">
            {{-- Featured Executive Hero Card (Charcoal Gray + Champagne Gold Accent) --}}
            <div class="col-span-2 lg:col-span-4 rounded-2xl border border-[#C69E68]/70 bg-[#3E3C3A] p-4 text-[#FAF7F0] shadow-md">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[10.5px] font-bold uppercase tracking-widest text-[#DFC59D]">{{ __('cargotrace.total_shipments') }}</p>
                        <div class="mt-1 flex items-baseline gap-3">
                            <span id="kpi-total-shipments" class="notranslate text-3xl font-extrabold text-white" style="color: #FFFFFF !important;">{{ $metrics['total_shipments'] }}</span>
                            <span class="text-xs font-semibold text-[#DFC59D]">On-Time <b id="kpi-on-time-rate" class="notranslate">{{ $metrics['on_time_rate'] }}%</b></span>
                        </div>
                    </div>
                    <div class="rounded-xl border border-[#C69E68]/40 bg-[#4A4744] px-2.5 py-1.5 text-right">
                        <p class="text-[9.5px] uppercase tracking-wider text-[#DFC59D]">{{ __('cargotrace.global_avg_risk') }}</p>
                        <p class="notranslate text-sm font-extrabold text-white" style="color: #FFFFFF !important;"><span id="kpi-global-risk">{{ $metrics['global_avg_risk'] }}</span>/100</p>
                    </div>
                </div>
                <p class="mt-2 text-[11px] text-[#E6DDD0]">
                    Created: <span id="kpi-created-count" class="notranslate font-semibold text-white" style="color: #FFFFFF !important;">{{ $metrics['created_count'] }}</span>
                    <span class="mx-1.5 text-[#C69E68]">•</span>
                    Booked: <span id="kpi-booked-count" class="notranslate font-semibold text-white" style="color: #FFFFFF !important;">{{ $metrics['booked_count'] }}</span>
                </p>
            </div>

            {{-- Compact Metric Cards --}}
            <div class="lg:col-span-2 glass-card rounded-2xl p-3.5">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">{{ __('cargotrace.in_transit') }}</p>
                <p id="kpi-in-transit" class="notranslate mt-1.5 text-2xl font-extrabold text-sky-400">{{ $metrics['in_transit_count'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Picked Up: <span id="kpi-picked-up" class="notranslate font-semibold text-slate-200">{{ $metrics['picked_up_count'] }}</span></p>
            </div>

            <div class="lg:col-span-2 glass-card rounded-2xl p-3.5">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-emerald-300">{{ __('cargotrace.delivered') }}</p>
                <p id="kpi-delivered" class="notranslate mt-1.5 text-2xl font-extrabold text-emerald-400">{{ $metrics['delivered_count'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Terminal completed</p>
            </div>

            <div class="lg:col-span-2 glass-card rounded-2xl p-3.5">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-amber-300">{{ __('cargotrace.delayed_shipments') }}</p>
                <p id="kpi-delayed" class="notranslate mt-1.5 text-2xl font-extrabold {{ $metrics['delayed_count'] > 0 ? 'text-amber-400' : 'text-emerald-400' }}">{{ $metrics['delayed_count'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Avg Delay: <span id="kpi-avg-delay" class="notranslate font-semibold text-amber-200">{{ $metrics['avg_delay_hours'] }}h</span></p>
            </div>

            <div class="lg:col-span-2 glass-card rounded-2xl p-3.5">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-rose-300">{{ __('cargotrace.open_exceptions') }}</p>
                <p id="kpi-open-exceptions" class="notranslate mt-1.5 text-2xl font-extrabold {{ $metrics['open_exceptions_count'] > 0 ? 'text-rose-400' : 'text-emerald-400' }}">{{ $metrics['open_exceptions_count'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Rate: <span id="kpi-exception-rate" class="notranslate font-semibold text-slate-200">{{ $metrics['exception_rate'] }}%</span></p>
            </div>
        </div>

        {{-- Map Controls & Thin-Stroke SVG Mode Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-sm font-bold text-white">{{ __('cargotrace.map_title') }}</h2>
                <span class="text-xs text-slate-400 hidden md:inline">—</span>
                <p id="map-mode-subtitle" class="text-xs text-slate-300 hidden md:inline">{{ __('cargotrace.map_subtitle') }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                {{-- 2D Flat Map vs 3D Interactive Earth Globe Switcher (Clean Thin-Stroke SVG Icons) --}}
                <div class="inline-flex rounded-xl border border-[#DFD4C1] bg-ocean-950/90 p-1 shadow-sm">
                    <button type="button" onclick="setDashboardViewType('2D')" id="view-toggle-2d" class="rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
                        <span>Peta 2D</span>
                    </button>
                    <button type="button" onclick="setDashboardViewType('3D')" id="view-toggle-3d" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zM3.6 9h16.8M3.6 15h16.8M12 3a14.5 14.5 0 010 18M12 3a14.5 14.5 0 000 18" /></svg>
                        <span>Globe 3D</span>
                    </button>
                </div>

                <div class="h-5 w-px bg-[#DFD4C1] hidden sm:block"></div>

                <button type="button" onclick="switchDashboardMapMode('monitor')" id="mode-btn-monitor" class="rounded-xl border border-sky-400 bg-electric-500 px-3 py-1.5 text-xs font-semibold text-white transition">
                    {{ __('cargotrace.mode_monitor') }}
                </button>
                <button type="button" onclick="switchDashboardMapMode('weather')" id="mode-btn-weather" class="rounded-xl border border-slate-400/20 bg-ocean-850/80 px-3 py-1.5 text-xs font-semibold text-slate-300 transition">
                    {{ __('cargotrace.mode_weather') }}
                </button>
                <button type="button" onclick="switchDashboardMapMode('ports')" id="mode-btn-ports" class="rounded-xl border border-slate-400/20 bg-ocean-850/80 px-3 py-1.5 text-xs font-semibold text-slate-300 transition">
                    {{ __('cargotrace.mode_ports') }}
                </button>
                <button type="button" onclick="resetDashboardMapView()" class="btn-secondary px-3 py-1.5 text-xs">
                    Reset View
                </button>
            </div>
        </div>

        {{-- Admin / Staff Transport Mode Filter Strip (Clean Thin-Stroke SVG Icons) --}}
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 mr-1">Filter Armada:</span>
                <button type="button" onclick="filterDashTransportMode('ALL')" data-dash-mode="ALL" class="dash-mode-btn rounded-lg bg-[#464340] border border-[#C69E68] px-3 py-1 text-xs font-bold text-white transition" style="color: #FFFFFF !important;">Semua</button>
                <button type="button" onclick="filterDashTransportMode('SEA')" data-dash-mode="SEA" class="dash-mode-btn inline-flex items-center gap-1.5 rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-xs font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">
                    <svg class="h-3.5 w-3.5 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.8-6.3A2 2 0 016.7 9.3h10.6a2 2 0 011.9 1.4L21 17M4 17h16M7 9.3V5h10v4.3" /></svg>
                    <span>Kapal Laut</span>
                </button>
                <button type="button" onclick="filterDashTransportMode('AIR')" data-dash-mode="AIR" class="dash-mode-btn inline-flex items-center gap-1.5 rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-xs font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">
                    <svg class="h-3.5 w-3.5 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                    <span>Pesawat Kargo</span>
                </button>
                <button type="button" onclick="filterDashTransportMode('LAND')" data-dash-mode="LAND" class="dash-mode-btn inline-flex items-center gap-1.5 rounded-lg border border-[#DFD4C1] bg-[#FAF7F0] px-3 py-1 text-xs font-semibold text-[#3E3C3A] hover:border-[#C69E68] transition">
                    <svg class="h-3.5 w-3.5 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1" /></svg>
                    <span>Truk Darat</span>
                </button>
            </div>
            <span id="dash-active-route-count" class="text-[11px] font-semibold text-slate-400">Menampilkan semua rute aktif</span>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            {{-- Map & 3D Globe Container (Expanded Map-First Height) --}}
            <div class="lg:col-span-8 xl:col-span-9">
                <div class="notranslate relative overflow-hidden rounded-2xl border border-[#DFD4C1] shadow-xl">
                    {{-- 2D Leaflet World Map Container --}}
                    <div id="dashboard-map" class="cargotrace-map h-[540px] w-full"></div>

                    {{-- 3D Interactive World Globe WebGL Container --}}
                    <div id="dashboard-globe-wrapper" class="cargotrace-globe-wrapper h-[540px] w-full hidden">
                        {{-- Floating Telemetry Stats Strip (Top-Left) --}}
                        <div class="cargotrace-globe-hud-pill">
                            <span class="globe-hud-live-tag">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                3D LIVE RADAR
                            </span>
                            <span class="globe-hud-stat">🚢 <b id="globe-sea-count">0</b> Laut</span>
                            <span class="globe-hud-stat">✈️ <b id="globe-air-count">0</b> Udara</span>
                            <span class="globe-hud-stat">🚛 <b id="globe-land-count">0</b> Darat</span>
                        </div>

                        {{-- Floating Interactive Toolbar (Top-Right) --}}
                        <div class="cargotrace-globe-toolbar">
                            <button type="button" class="globe-tool-btn" onclick="toggleGlobeDayNight()" id="globe-daynight-btn" title="Ganti Tekstur Siang / Malam">
                                <span>☀️/🌌 <b id="globe-daynight-label" class="text-sky-300">Malam</b></span>
                            </button>
                            <button type="button" class="globe-tool-btn" onclick="toggleGlobeRotate()" id="globe-rotate-btn" title="Nyalakan / Matikan Putaran Otomatis">
                                <span>🔄 Putar: <b id="globe-rotate-label" class="text-sky-300">ON</b></span>
                            </button>
                            <button type="button" class="globe-tool-btn" onclick="focusGlobeIndonesia()" title="Fokuskan ke Selat Malaka & Hub Indonesia">
                                <span>🎯 Hub Indonesia</span>
                            </button>
                            <button type="button" class="globe-tool-btn" onclick="resetGlobeView()" title="Tampilan Global Seluruh Bumi">
                                <span>🌐 Reset Globe</span>
                            </button>
                        </div>

                        {{-- Globe.gl Mount Container --}}
                        <div id="dashboard-globe" class="cargotrace-globe h-full w-full"></div>
                    </div>

                    <div class="cargotrace-legend-bar">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="cargotrace-legend-item" title="Pengiriman telah berhasil diserahterimakan di tujuan">
                                <span class="cargotrace-legend-dot bg-emerald-400 text-emerald-400"></span>
                                <span class="font-bold text-emerald-300">🟢 Hijau: Selesai Sampai (Delivered)</span>
                            </span>
                            <span class="cargotrace-legend-item" title="Pengiriman mengalami keterlambatan atau kendala cuaca/bea cukai">
                                <span class="cargotrace-legend-dot bg-rose-500 text-rose-500 animate-ping"></span>
                                <span class="font-bold text-rose-400">🔴 Merah: Terkendala / Terlambat (Delay)</span>
                            </span>
                            <span class="cargotrace-legend-item" title="Kapal kontainer laut berlayar tepat waktu">
                                <span class="cargotrace-legend-dot bg-sky-400 text-sky-400"></span>
                                <span class="font-medium text-sky-300">🔵 Cyan: Kapal Laut Lancar</span>
                            </span>
                            <span class="cargotrace-legend-item" title="Truk kargo darat">
                                <span class="cargotrace-legend-dot bg-amber-400 text-amber-400"></span>
                                <span class="font-medium text-amber-300">🟡 Amber: Truk Box (Darat)</span>
                            </span>
                            <span class="cargotrace-legend-item" title="Pesawat kargo udara express">
                                <span class="cargotrace-legend-dot bg-purple-400 text-purple-400"></span>
                                <span class="font-medium text-purple-300">🟣 Ungu: Pesawat Kargo (Udara)</span>
                            </span>
                        </div>
                        <div id="map-legend-text" class="text-[10px] text-slate-400">
                            Pilih tampilan benua / maritim di tombol sudut kanan atas peta.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side Country Search & Risk Profile Panel --}}
            <div class="glass-card flex h-[465px] flex-col rounded-2xl p-4 lg:col-span-4 xl:col-span-3">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-sky-300">Global Risk & Country Panel</h3>
                    <span class="notranslate text-[10px] text-slate-400">{{ $countries->count() }} Nations</span>
                </div>

                <input
                    type="text"
                    id="country-panel-search"
                    oninput="filterCountrySidePanel(this.value)"
                    placeholder="{{ __('cargotrace.search_country') }}"
                    class="navy-input mb-3 py-2 text-xs"
                >

                <div id="country-panel-list" class="flex-1 space-y-2 overflow-y-auto pr-1">
                    @foreach ($countries as $country)
                        @php
                            $risk = $country->latestRiskScore?->total_risk ?? 20;
                            $riskLevel = $country->latestRiskScore?->risk_level ?? 'LOW';
                            $hub = $country->ports->first()?->name ?? $country->capital;
                        @endphp
                        <div
                            data-country-item
                            data-search-text="{{ strtolower($country->name.' '.$country->iso2.' '.$country->region.' '.$hub) }}"
                            onclick="focusCountryOnMap('{{ $country->iso2 }}')"
                            class="cursor-pointer rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3 transition hover:border-sky-400/45 hover:bg-ocean-850/85"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="notranslate text-lg leading-none">{{ $country->flag_emoji }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-white">{{ $country->name }}</p>
                                        <p class="truncate text-[10px] text-slate-400">Hub: {{ $hub }}</p>
                                    </div>
                                </div>
                                <x-status-badge :value="$riskLevel" />
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
                                <span class="notranslate">Risk: <strong class="text-slate-200">{{ number_format((float) $risk, 1) }}/100</strong></span>
                                <a href="{{ route('intelligence.countries', ['country' => $country->iso2]) }}" onclick="event.stopPropagation()" class="font-semibold text-sky-400 hover:underline">
                                    Profile →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Charts & Open Exceptions Row --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- 10-Day Shipment & Delay Trend Chart --}}
        <div class="glass-panel rounded-3xl p-5 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-white">10-Day Shipment & Delay Volume</h3>
                    <p class="text-[11px] text-slate-400">Clean horizontal axis cadence</p>
                </div>
                <span class="notranslate rounded-lg border border-sky-400/25 bg-sky-500/10 px-2.5 py-1 text-[11px] font-semibold text-sky-300">Live MySQL</span>
            </div>
            <div class="notranslate h-60">
                <canvas id="dailyTrendChart"></canvas>
            </div>
        </div>

        {{-- Status Breakdown Doughnut --}}
        <div class="glass-panel rounded-3xl p-5 lg:col-span-3">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-white">Lifecycle Distribution</h3>
                <p class="text-[11px] text-slate-400">FSM state machine totals</p>
            </div>
            <div class="notranslate h-60">
                <canvas id="statusDoughnutChart"></canvas>
            </div>
        </div>

        {{-- Active Exceptions Queue --}}
        <div class="glass-panel rounded-3xl p-5 lg:col-span-4 flex flex-col">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-white">Active Exceptions Queue</h3>
                    <p class="text-[11px] text-slate-400">Unresolved customs, weather, & port delays</p>
                </div>
                <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">View All</a>
            </div>

            <div class="flex-1 space-y-2.5">
                @forelse ($openExceptions as $exc)
                    <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="block rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3 transition hover:border-sky-400/45">
                        <div class="flex items-center justify-between gap-2">
                            <span class="notranslate text-xs font-bold text-sky-300">{{ $exc->shipment?->shipment_number }}</span>
                            <div class="flex items-center gap-1.5">
                                <x-status-badge :value="$exc->severity" />
                                <x-status-badge :value="$exc->status" />
                            </div>
                        </div>
                        <p class="mt-1 text-xs font-semibold text-white">{{ $exc->title }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">{{ $exc->exception_type }} • Detected {{ $exc->detected_at?->diffForHumans() }}</p>
                    </a>
                @empty
                    <div class="flex h-44 items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-500/5 text-xs text-emerald-300">
                        All corridors clear — zero unresolved exceptions.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Shipments Table + Carrier KPI Efficiency Snapshot --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="glass-panel rounded-3xl p-5 xl:col-span-8">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Recent Global Shipments</h3>
                    <p class="text-xs text-slate-400">Append-only live milestone location & deterministic ETA checks</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="btn-secondary py-1.5 text-xs">Explore All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-ocean w-full">
                    <thead>
                        <tr>
                            <th>Shipment No.</th>
                            <th>Customer / Cargo</th>
                            <th>Carrier & Armada</th>
                            <th>Route</th>
                            <th>Status</th>
                            <th>ETA & Delay Rule</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentShipments as $ship)
                            @php
                                $isBenchmark = $ship->isDemoBenchmark();
                                $latestEvent = $ship->trackingEvents?->last();
                                $mode = strtoupper($latestEvent?->transport_mode ?? $ship->carrier?->mode ?? 'SEA');
                                $vehicle = $latestEvent?->vehicle_info ?? ($ship->carrier?->name . ' Fleet');
                            @endphp
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="notranslate font-mono text-xs font-bold text-sky-300">
                                    <div class="flex flex-col gap-1">
                                        <a href="{{ route('shipments.show', $ship) }}" class="font-extrabold text-sky-300 hover:underline">
                                            {{ $ship->shipment_number }}
                                        </a>
                                        <div>
                                            @if ($isBenchmark)
                                                <span class="inline-flex items-center gap-1 rounded border border-sky-400/30 bg-sky-500/10 px-1.5 py-0.5 text-[9px] font-bold text-sky-300">
                                                    📦 UAS Seed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 rounded border border-emerald-400/40 bg-emerald-500/20 px-1.5 py-0.5 text-[9px] font-bold text-emerald-300">
                                                    ✨ Live Test
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="font-semibold text-white">{{ $ship->customer?->company_name ?? $ship->customer?->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $ship->cargo_type }}</p>
                                </td>
                                <td class="text-xs">
                                    <div class="flex items-center gap-1.5">
                                        @if (in_array($mode, ['LAND', 'SORTING', 'TRUCK']))
                                            <span class="text-base text-amber-400" title="Truk Box (Darat)">🚛</span>
                                        @elseif (in_array($mode, ['AIR', 'PLANE', 'FLIGHT']))
                                            <span class="text-base text-purple-400" title="Pesawat Kargo (Udara)">✈️</span>
                                        @else
                                            <span class="text-base text-sky-400" title="Kapal Kontainer (Laut)">🚢</span>
                                        @endif
                                        <span class="font-semibold text-slate-200">{{ $vehicle }}</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400">{{ $ship->carrier?->name }}</p>
                                </td>
                                <td class="notranslate text-xs">
                                    <span class="font-semibold text-slate-200">{{ $ship->originLocation?->code }}</span>
                                    <span class="text-sky-400"> → </span>
                                    <span class="font-semibold text-slate-200">{{ $ship->destinationLocation?->code }}</span>
                                    <p class="text-[10px] text-slate-400">{{ $ship->current_location_name }}</p>
                                </td>
                                <td><x-status-badge :value="$ship->current_status" /></td>
                                <td class="notranslate text-xs">
                                    @if ($ship->is_delayed)
                                        <span class="font-bold text-rose-300">+{{ $ship->delay_hours }}h ({{ $ship->delay_severity }})</span>
                                    @else
                                        <span class="font-semibold text-emerald-300">On Schedule</span>
                                    @endif
                                    <p class="text-[10px] text-slate-400">ETA {{ $ship->estimated_arrival?->format('d M H:i') }}</p>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('shipments.show', $ship) }}" class="text-xs font-semibold text-sky-400 hover:underline">Inspect →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-xs text-slate-400">No shipments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-panel rounded-3xl p-5 xl:col-span-4">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Carrier Efficiency KPIs</h3>
                    <p class="text-xs text-slate-400">Computed from live MySQL shipments</p>
                </div>
                <a href="{{ route('carriers.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">Full Table</a>
            </div>

            <div class="space-y-3">
                @foreach ($metrics['carrier_kpis']->where('total_shipments', '>', 0)->take(5) as $kpi)
                    <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-white">{{ $kpi['name'] }}</span>
                            <span class="notranslate rounded bg-sky-500/15 px-2 py-0.5 font-mono text-[10px] text-sky-300">{{ $kpi['total_shipments'] }} ship.</span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-emerald-400" style="width: {{ $kpi['on_time_rate'] }}%"></div>
                        </div>
                        <div class="notranslate mt-1.5 flex items-center justify-between text-[11px] text-slate-400">
                            <span>On-Time: <strong class="text-emerald-300">{{ $kpi['on_time_rate'] }}%</strong></span>
                            <span>Avg Delay: <strong class="text-amber-300">{{ $kpi['avg_delay_hours'] }}h</strong></span>
                            <span>Exc: <strong class="text-rose-300">{{ $kpi['exception_rate'] }}%</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection

@if (auth()->user()?->isCustomer())
@push('scripts')
<script>
    let custMap = null;
    let custLayerGroup = null;
    const customerShipments = @json($mapShipments);
    const SHIPMENT_BASE_URL = @json(url('/shipments'));

    function renderCustomerMapRoutes(filterMode = 'ALL') {
        if (!custMap || !custLayerGroup) return;
        custLayerGroup.clearLayers();

        customerShipments.forEach((ship) => {
            const mode = (ship.current?.mode || ship.carrier_mode || 'SEA').toUpperCase();
            if (filterMode !== 'ALL') {
                if (filterMode === 'LAND' && !['LAND', 'TRUCK', 'SORTING'].includes(mode)) return;
                if (filterMode === 'SEA' && ['LAND', 'TRUCK', 'SORTING', 'AIR', 'PLANE', 'FLIGHT'].includes(mode)) return;
                if (filterMode === 'AIR' && !['AIR', 'PLANE', 'FLIGHT'].includes(mode)) return;
            }

            const isDelayed = Boolean(ship.is_delayed);
            const status = ship.status || 'IN_TRANSIT';

            if (Array.isArray(ship.waypoints) && ship.waypoints.length >= 2) {
                const [glowLine, coreLine] = window.createDualLayerPolyline(ship.waypoints, {
                    status: status,
                    isDelayed: isDelayed,
                    mode: mode,
                });
                glowLine.addTo(custLayerGroup);
                coreLine.addTo(custLayerGroup);
            }

            if (ship.current && ship.current.lat && ship.current.lng) {
                const marker = L.marker([ship.current.lat, ship.current.lng], {
                    icon: window.createPremiumMultimodalMarker({
                        mode: mode,
                        status: status,
                        isDelayed: isDelayed,
                        shipmentNumber: ship.shipment_number,
                        progressPct: ship.progress_pct,
                    }),
                }).addTo(custLayerGroup);

                marker.bindPopup(`
                    <div class="notranslate text-xs space-y-1.5 min-w-[200px]">
                        <div class="font-bold text-amber-400">${ship.shipment_number}</div>
                        <div class="text-white font-semibold">${ship.current.name || '-'}</div>
                        <div class="text-slate-300">${ship.origin?.code || ''} → ${ship.destination?.code || ''}</div>
                        <div class="text-[11px] ${isDelayed ? 'text-rose-400 font-bold' : 'text-emerald-400 font-semibold'}">
                            ${isDelayed ? '⚠ Terlambat ' + (ship.delay_hours || 0) + ' jam' : '● ' + status} (${ship.progress_pct ?? 0}%)
                        </div>
                        <a href="${SHIPMENT_BASE_URL}/${ship.id}" class="inline-block pt-1 text-amber-400 font-bold hover:underline">Lihat Detail & Timeline →</a>
                    </div>
                `);

                if (typeof window.animateCargoMarker === 'function' && Array.isArray(ship.waypoints)) {
                    window.animateCargoMarker(custMap, marker, ship.waypoints, {
                        status: status,
                        mode: mode,
                        isDelayed: isDelayed,
                        seed: ship.id,
                        progressPct: ship.progress_pct,
                    });
                }
            }
        });
    }

    function filterCustomerMapMode(mode) {
        document.querySelectorAll('.cust-mode-btn').forEach((btn) => {
            const active = btn.getAttribute('data-cust-mode') === mode;
            btn.className = active
                ? 'cust-mode-btn rounded-lg bg-zinc-100 px-2.5 py-1 text-[11px] font-bold text-zinc-950 transition'
                : 'cust-mode-btn rounded-lg border border-zinc-700 bg-zinc-800/70 px-2.5 py-1 text-[11px] font-semibold text-zinc-300 hover:text-white transition';
        });
        renderCustomerMapRoutes(mode);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const mapInit = window.initCargoTraceMap('customer-dashboard-map', {
            center: [12, 70],
            zoom: 2,
            minZoom: 2,
        });
        if (!mapInit) return;

        custMap = mapInit.map;
        custLayerGroup = L.layerGroup().addTo(custMap);
        renderCustomerMapRoutes('ALL');
    });
</script>
@endpush
@else
@push('scripts')
<script>
    let mapShipments = @json($mapShipments);
    let mapWeatherCountries = @json($mapWeatherCountries);
    const mapPorts = @json($mapPorts);
    const trendData = @json($metrics['daily_trend']);
    const statusBreakdown = @json($metrics['status_breakdown']);
    const LIVE_PULSE_URL = @json(route('dashboard.live-pulse'));
    const SHIPMENT_BASE_URL = @json(url('/shipments'));
    const COUNTRY_INTEL_BASE_URL = @json(url('/intelligence/countries'));

    let dashMap;
    let activeLayerGroup;
    let currentMapMode = 'monitor';
    let currentTransportFilter = 'ALL';
    let currentViewType = '2D';
    let globeManager = null;
    let isPulseInFlight = false;

    function setDashboardViewType(type) {
        currentViewType = type;
        const btn2d = document.getElementById('view-toggle-2d');
        const btn3d = document.getElementById('view-toggle-3d');
        const map2d = document.getElementById('dashboard-map');
        const globeWrap = document.getElementById('dashboard-globe-wrapper');

        if (type === '3D') {
            btn3d.className = 'rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5';
            btn2d.className = 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5';
            map2d.classList.add('hidden');
            globeWrap.classList.remove('hidden');

            if (!globeManager && window.CargoTraceGlobeEngine) {
                globeManager = window.CargoTraceGlobeEngine.init('dashboard-globe', {
                    height: 540,
                    onShipmentClick: function(s) {
                        if (s.id) window.location.href = `${SHIPMENT_BASE_URL}/${s.id}`;
                    }
                });
            }
            if (globeManager) {
                globeManager.updateShipments(mapShipments);
                globeManager.updatePorts(mapPorts);
                requestAnimationFrame(() => {
                    const globeEl = document.getElementById('dashboard-globe');
                    if (globeManager.rawGlobe && globeEl) {
                        globeManager.rawGlobe.width(globeEl.clientWidth || 920).height(globeEl.clientHeight || 540);
                    }
                });
            }
            const legendEl = document.getElementById('map-legend-text');
            if (legendEl) legendEl.textContent = 'Mode: 3D Interactive Earth Globe — Bola Dunia 3D Real-time Multi-Modal Tracking';
        } else {
            btn2d.className = 'rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5';
            btn3d.className = 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5';
            globeWrap.classList.add('hidden');
            map2d.classList.remove('hidden');
            if (dashMap) dashMap.invalidateSize();
            if (currentMapMode === 'monitor') renderMonitorMode();
        }
    }

    function toggleGlobeDayNight() {
        if (globeManager) {
            const isDay = globeManager.toggleEarthDayNight();
            const lbl = document.getElementById('globe-daynight-label');
            if (lbl) lbl.textContent = isDay ? 'Siang' : 'Malam';
        }
    }

    function toggleGlobeRotate() {
        if (globeManager) {
            const isRotating = globeManager.toggleAutoRotate();
            const lbl = document.getElementById('globe-rotate-label');
            if (lbl) lbl.textContent = isRotating ? 'ON' : 'OFF';
        }
    }

    function focusGlobeIndonesia() {
        if (globeManager) globeManager.focusIndonesia();
    }

    function resetGlobeView() {
        if (globeManager) globeManager.resetOverview();
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Leaflet World Map with Crystal-Clear Esri Ocean Basemap + Switcher
        const mapInit = window.initCargoTraceMap('dashboard-map', {
            center: [18, 52],
            zoom: 2,
            minZoom: 2,
            defaultBasemap: 'esriOcean',
        });
        dashMap = mapInit.map;

        activeLayerGroup = L.layerGroup().addTo(dashMap);
        renderMonitorMode();

        // Non-blocking background live API + MySQL telemetry sync immediately after initial paint
        setTimeout(() => pollDashboardLivePulse(true, false), 600);

        // Fast real-time polling every 10s while tab is visible (syncs FX, News RSS & Weather)
        setInterval(() => {
            if (!document.hidden) {
                pollDashboardLivePulse(true, false);
            }
        }, 10000);

        // 1-second live WIB clock tick on sync status badge
        setInterval(() => {
            const syncEl = document.getElementById('live-sync-status');
            if (syncEl && !document.hidden) {
                const nowWib = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }).format(new Date());
                syncEl.textContent = `LIVE • ${nowWib} WIB`;
            }
        }, 1000);

        // Initialize Clean 10-Day Trend Chart (Zero Overlapping Date Labels)
        const trendCanvas = document.getElementById('dailyTrendChart');
        if (trendCanvas) {
            new Chart(trendCanvas, {
                type: 'line',
                data: {
                    labels: trendData.map((d) => d.label),
                    datasets: [
                        {
                            label: 'Shipments Created',
                            data: trendData.map((d) => d.total),
                            borderColor: '#38bdf8',
                            backgroundColor: 'rgba(56, 189, 248, 0.16)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                        },
                        {
                            label: 'Delayed Flagged',
                            data: trendData.map((d) => d.delayed),
                            borderColor: '#f59e0b',
                            backgroundColor: 'rgba(245, 158, 11, 0.15)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } },
                    },
                    scales: {
                        x: {
                            ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 6 },
                            grid: { display: false },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                        },
                    },
                },
            });
        }

        // Lifecycle Status Doughnut Chart
        const statusCanvas = document.getElementById('statusDoughnutChart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusBreakdown),
                    datasets: [{
                        data: Object.values(statusBreakdown),
                        backgroundColor: ['#64748b', '#3b82f6', '#f59e0b', '#38bdf8', '#10b981'],
                        borderColor: '#071226',
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, padding: 10, font: { size: 10 } } },
                    },
                },
            });
        }
    });

    async function pollDashboardLivePulse(syncExternal = false, forceExternal = false) {
        if (isPulseInFlight) {
            return;
        }
        isPulseInFlight = true;

        const syncIcon = document.getElementById('force-sync-icon');
        if (forceExternal && syncIcon) {
            syncIcon.classList.add('animate-spin');
        }

        try {
            const params = new URLSearchParams();
            if (syncExternal) params.set('sync', '1');
            if (forceExternal) params.set('force', '1');

            const queryStr = params.toString();
            const res = await fetch(queryStr ? `${LIVE_PULSE_URL}?${queryStr}` : LIVE_PULSE_URL, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!res.ok) {
                return;
            }

            const json = await res.json();
            if (!json?.success || !json.data) {
                return;
            }

            applyLivePulsePayload(json.data);
        } catch {
            // Silently keep existing dashboard state if temporary network glitch occurs
        } finally {
            isPulseInFlight = false;
            if (syncIcon) {
                syncIcon.classList.remove('animate-spin');
            }
        }
    }

    function triggerManualLiveSync() {
        const statusEl = document.getElementById('live-sync-status');
        if (statusEl) {
            statusEl.textContent = 'Syncing Live APIs...';
        }
        pollDashboardLivePulse(true, true);
    }

    function applyLivePulsePayload(data) {
        const m = data.metrics || {};
        const setTxt = (id, val) => {
            const el = document.getElementById(id);
            if (el && val !== undefined && val !== null) {
                el.textContent = val;
            }
        };

        setTxt('kpi-total-shipments', m.total_shipments);
        setTxt('kpi-created-count', m.created_count);
        setTxt('kpi-booked-count', m.booked_count);
        setTxt('kpi-in-transit', m.in_transit_count);
        setTxt('kpi-picked-up', m.picked_up_count);
        setTxt('kpi-delivered', m.delivered_count);
        setTxt('kpi-delayed', m.delayed_count);
        setTxt('kpi-avg-delay', `${m.avg_delay_hours ?? 0}h`);
        setTxt('kpi-open-exceptions', m.open_exceptions_count);
        setTxt('kpi-exception-rate', `${m.exception_rate ?? 0}%`);
        setTxt('kpi-on-time-rate', `${m.on_time_rate ?? 100}%`);
        setTxt('kpi-global-risk', m.global_avg_risk);

        // Update Topbar Notification Badge & Sidebar Exceptions Badge
        const notifBadge = document.getElementById('topbar-notif-badge');
        if (notifBadge && typeof data.unread_notifications === 'number') {
            notifBadge.textContent = data.unread_notifications;
            notifBadge.classList.toggle('hidden', data.unread_notifications <= 0);
        }

        const excBadge = document.getElementById('sidebar-exc-badge');
        if (excBadge && typeof m.open_exceptions_count === 'number') {
            excBadge.textContent = m.open_exceptions_count;
            excBadge.classList.toggle('hidden', m.open_exceptions_count <= 0);
        }

        // Update FX Strip
        const fxStrip = document.getElementById('live-fx-strip');
        if (fxStrip && Array.isArray(data.fx_strip) && data.fx_strip.length > 0) {
            fxStrip.innerHTML = data.fx_strip.map((fx, idx) => {
                const sign = fx.change_pct >= 0 ? '+' : '';
                const tone = fx.change_pct >= 0 ? 'text-amber-300' : 'text-emerald-400';
                const sep = idx < data.fx_strip.length - 1 ? '<span class="text-slate-700">•</span>' : '';
                return `
                    <div class="flex items-center gap-1.5">
                        <span class="font-semibold text-slate-400">USD/${escapeHtml(fx.code)}</span>
                        <span class="font-mono font-bold text-slate-100">${escapeHtml(fx.formatted)}</span>
                        <span class="text-[10px] ${tone}">${sign}${Number(fx.change_pct).toFixed(2)}%</span>
                    </div>
                    ${sep}
                `;
            }).join('');
        }

        // Update Running LIVE Ticker Track
        const tickerTrack = document.getElementById('live-ticker-track');
        if (tickerTrack && Array.isArray(data.ticker_items) && data.ticker_items.length > 0) {
            const toneMap = {
                rose: 'border-rose-400/35 bg-rose-500/15 text-rose-300',
                amber: 'border-amber-400/35 bg-amber-500/15 text-amber-300',
                emerald: 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300',
                sky: 'border-sky-400/35 bg-sky-500/15 text-sky-300',
            };

            const renderItems = data.ticker_items.map((item) => {
                const toneCls = toneMap[item.tone] || toneMap.sky;
                return `
                    <a href="${escapeHtml(item.url)}" class="notranslate inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-400/10 bg-ocean-950/60 px-2.5 py-1 text-slate-200 transition hover:border-sky-400/40 hover:text-white">
                        <span class="rounded border px-1.5 py-0.5 text-[10px] font-bold ${toneCls}">${escapeHtml(item.badge)}</span>
                        <span class="whitespace-nowrap">${escapeHtml(item.text)}</span>
                    </a>
                `;
            }).join('');

            tickerTrack.innerHTML = renderItems + renderItems;
        }

        // Update Sync Meta Stamp
        const syncEl = document.getElementById('live-sync-status');
        if (syncEl && data.sync_meta) {
            const liveCount = Number(data.sync_meta.weather_live_count || 0);
            syncEl.textContent = liveCount > 0
                ? `Synced ${data.sync_meta.synced_at_wib} (${liveCount} Open-Meteo Live)`
                : `Synced ${data.sync_meta.synced_at_wib}`;
        }

        // Update Live Map Layers without disturbing open Ports static overlay
        if (Array.isArray(data.map_shipments)) {
            mapShipments = data.map_shipments;
            if (globeManager) {
                globeManager.updateShipments(mapShipments);
            }
        }
        if (Array.isArray(data.map_weather_countries)) {
            mapWeatherCountries = data.map_weather_countries;
        }
        if (activeLayerGroup && (currentMapMode === 'monitor' || currentMapMode === 'weather')) {
            activeLayerGroup.clearLayers();
            if (currentMapMode === 'monitor') renderMonitorMode();
            if (currentMapMode === 'weather') renderWeatherMode();
        }
    }

    function switchDashboardMapMode(mode) {
        currentMapMode = mode;
        ['monitor', 'weather', 'ports'].forEach((m) => {
            const btn = document.getElementById(`mode-btn-${m}`);
            if (m === mode) {
                btn.className = 'rounded-xl border border-sky-400 bg-electric-500 px-3.5 py-2 text-xs font-semibold text-white shadow shadow-blue-600/30 transition';
            } else {
                btn.className = 'rounded-xl border border-slate-400/20 bg-ocean-850/80 px-3.5 py-2 text-xs font-semibold text-slate-300 hover:border-sky-400/45 hover:text-white transition';
            }
        });

        activeLayerGroup.clearLayers();
        if (mode === 'monitor') renderMonitorMode();
        if (mode === 'weather') renderWeatherMode();
        if (mode === 'ports') renderPortsMode();
    }

    function filterDashTransportMode(mode) {
        currentTransportFilter = mode;
        document.querySelectorAll('.dash-mode-btn').forEach((btn) => {
            const active = btn.getAttribute('data-dash-mode') === mode;
            btn.className = active
                ? 'dash-mode-btn rounded-lg bg-zinc-100 px-3 py-1 text-xs font-bold text-zinc-950 transition'
                : 'dash-mode-btn rounded-lg border border-zinc-700 bg-zinc-800/70 px-3 py-1 text-xs font-semibold text-zinc-300 hover:text-white transition';
        });
        if (currentMapMode === 'monitor' && activeLayerGroup) {
            activeLayerGroup.clearLayers();
            renderMonitorMode();
        }
    }

    function renderMonitorMode() {
        const legendEl = document.getElementById('map-legend-text');
        if (legendEl) {
            legendEl.textContent = 'Sea-lane maritime waypoints active (Malacca, Suez, Gibraltar, Torres Strait) • Blue = On Track • Amber/Rose = Delayed';
        }

        let visibleCount = 0;
        mapShipments.forEach((ship) => {
            const mode = (ship.current?.mode || ship.carrier_mode || 'SEA').toUpperCase();
            if (currentTransportFilter !== 'ALL') {
                if (currentTransportFilter === 'LAND' && !['LAND', 'TRUCK', 'SORTING'].includes(mode)) return;
                if (currentTransportFilter === 'SEA' && ['LAND', 'TRUCK', 'SORTING', 'AIR', 'PLANE', 'FLIGHT'].includes(mode)) return;
                if (currentTransportFilter === 'AIR' && !['AIR', 'PLANE', 'FLIGHT'].includes(mode)) return;
            }
            visibleCount++;
            const isDelayed = Boolean(ship.is_delayed);
            const status = ship.status || 'IN_TRANSIT';

            // 1. Dual-Layer Laser-Glow Corridors (Aura Glow + Sharp Core Line)
            if (Array.isArray(ship.waypoints) && ship.waypoints.length >= 2) {
                const [glowLine, coreLine] = window.createDualLayerPolyline(ship.waypoints, {
                    status: status,
                    isDelayed: isDelayed,
                    mode: mode,
                });
                glowLine.addTo(activeLayerGroup);
                coreLine.addTo(activeLayerGroup);
            }

            // 2. Ultra-Premium Multimodal 3D Marker Badge with Radar Pulse
            if (ship.current && ship.current.lat && ship.current.lng) {
                const marker = L.marker([ship.current.lat, ship.current.lng], {
                    icon: window.createPremiumMultimodalMarker({
                        mode: mode,
                        status: status,
                        isDelayed: isDelayed,
                        delayHours: ship.delay_hours || 0,
                        shipmentNumber: ship.shipment_number,
                        vehicleName: ship.current.vehicle || ship.carrier,
                        isBenchmark: Boolean(ship.is_demo_benchmark),
                        progressPct: ship.progress_pct,
                    }),
                }).addTo(activeLayerGroup);

                if (typeof window.animateCargoMarker === 'function' && Array.isArray(ship.waypoints)) {
                    window.animateCargoMarker(dashMap, marker, ship.waypoints, {
                        status: status,
                        mode: mode,
                        isDelayed: isDelayed,
                        seed: ship.id,
                        progressPct: ship.progress_pct,
                    });
                }

                marker.bindPopup(`
                    <div class="notranslate space-y-2 p-1 min-w-[245px]">
                        <div class="flex items-center justify-between border-b border-slate-700/60 pb-1.5">
                            <strong class="text-sky-300 font-mono text-xs">${escapeHtml(ship.shipment_number)}</strong>
                            <span class="text-[10px] px-2 py-0.5 rounded-full ${isDelayed ? 'bg-rose-500/25 text-rose-300 font-bold' : (status === 'DELIVERED' ? 'bg-emerald-500/25 text-emerald-300 font-bold' : 'bg-slate-800 text-slate-200')}">
                                ${isDelayed ? '⚠ DELAYED' : escapeHtml(status)}
                            </span>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 font-bold text-white text-xs">
                                <span>${mode === 'LAND' ? '🚛' : (mode === 'AIR' ? '✈️' : '🚢')}</span>
                                <span>${escapeHtml(ship.current.vehicle || ship.carrier || 'Kargo')}</span>
                            </div>
                            <p class="text-[11px] text-slate-400">${escapeHtml(ship.customer || '')} • ${escapeHtml(ship.carrier || '')}</p>
                        </div>
                        <div class="rounded-lg bg-slate-900/90 p-2 text-[11px] space-y-1">
                            <div class="flex justify-between text-slate-300">
                                <span>Rute:</span>
                                <span class="font-semibold text-white">${escapeHtml(ship.origin?.code || '')} ➔ ${escapeHtml(ship.destination?.code || '')}</span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Lokasi Terkini:</span>
                                <span class="font-medium text-sky-300">${escapeHtml(ship.current.name || 'In Transit')}</span>
                            </div>
                            ${isDelayed ? `
                                <div class="flex justify-between text-rose-300 font-bold">
                                    <span>Keterlambatan:</span>
                                    <span>+${Number(ship.delay_hours)} Jam (${escapeHtml(ship.delay_severity || 'SLA Breached')})</span>
                                </div>` : ''}
                        </div>
                        <a href="${SHIPMENT_BASE_URL}/${Number(ship.id)}" class="inline-block pt-1 text-xs font-semibold text-sky-400 hover:underline">Buka Timeline Multimodal Lengkap →</a>
                    </div>
                `);
            }
        });

        const countEl = document.getElementById('dash-active-route-count');
        if (countEl) {
            const labelMap = { ALL: 'Semua Armada', SEA: 'Kapal Laut', AIR: 'Pesawat Kargo', LAND: 'Truk Darat' };
            countEl.textContent = `Menampilkan ${visibleCount} rute (${labelMap[currentTransportFilter] || currentTransportFilter})`;
        }
    }

    function renderWeatherMode() {
        const legendEl = document.getElementById('map-legend-text');
        if (legendEl) legendEl.textContent = 'Mode: Live Weather — Open-Meteo marine & port weather risk evaluation across tracked countries';
        mapWeatherCountries.forEach((c) => {
            if (!c.lat && !c.lng) return;
            const color = c.risk_level === 'HIGH' ? '#f43f5e' : (c.risk_level === 'MEDIUM' ? '#f59e0b' : '#10b981');
            const temp = c.weather?.temperature_c ?? '--';
            const wind = c.weather?.wind_speed_kmh ?? '--';
            const cond = c.weather?.condition ?? 'Nominal';
            const srcBadge = c.weather?.source === 'open-meteo-live' ? 'LIVE' : 'CACHED';

            const marker = L.marker([c.lat, c.lng], {
                icon: window.cargoMarkerIcon(color, c.risk_level === 'HIGH', 14),
            }).addTo(activeLayerGroup);

            marker.bindPopup(`
                <div class="notranslate space-y-1.5 min-w-[210px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-white">${escapeHtml(c.flag)} ${escapeHtml(c.name)}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" style="background:${color}25;color:${color}">${escapeHtml(c.risk_level)} (${Math.round(c.risk_score)}/100)</span>
                    </div>
                    <p class="text-[11px] text-slate-300">Hub: ${escapeHtml(c.hub_port)} • <span class="text-emerald-300">${srcBadge}</span></p>
                    <p class="text-xs text-sky-300 font-semibold">${escapeHtml(temp)}°C • Wind ${escapeHtml(wind)} km/h • ${escapeHtml(cond)}</p>
                    <a href="${COUNTRY_INTEL_BASE_URL}?country=${encodeURIComponent(c.iso2)}" class="inline-block pt-1 text-xs font-semibold text-sky-400 hover:underline">View Full Profile →</a>
                </div>
            `);
        });
    }

    function renderPortsMode() {
        const legendEl = document.getElementById('map-legend-text');
        if (legendEl) legendEl.textContent = `Mode: Port Distribution — ${mapPorts.length} Global World Port Index hubs across all continents`;
        mapPorts.forEach((p) => {
            const marker = L.marker([p.latitude, p.longitude], {
                icon: window.createStrategicPortMarker ? window.createStrategicPortMarker(p, { isHub: Boolean(p.is_strategic_hub) }) : window.cargoMarkerIcon('#38bdf8', false, 12),
            }).addTo(activeLayerGroup);

            marker.bindPopup(`
                <div class="notranslate space-y-1.5 min-w-[220px] p-1">
                    <p class="text-xs font-bold text-white">${escapeHtml(p.name)}</p>
                    <p class="text-[11px] text-sky-300 font-mono">${escapeHtml(p.unlocode)} • ${escapeHtml(p.country_name)}</p>
                    <p class="text-[11px] text-slate-300">Size: ${escapeHtml(p.harbor_size)} • Congestion: <span class="font-semibold">${escapeHtml(p.congestion_level)}</span></p>
                    <p class="text-[10px] text-slate-400">Timezone: ${escapeHtml(p.timezone)}</p>
                    <a href="/intelligence/weather?search=${encodeURIComponent(p.unlocode)}" class="mt-2 block w-full rounded bg-sky-500 py-1 text-center text-xs font-bold text-white hover:bg-sky-400">
                        ⚓ Pantau Dermaga & Kapal Sandar
                    </a>
                </div>
            `);
        });
    }

    function resetDashboardMapView() {
        dashMap.setView([18, 52], 2);
    }

    function focusCountryOnMap(iso2) {
        const target = mapWeatherCountries.find((c) => c.iso2 === iso2);
        if (!target) return;
        if (currentMapMode !== 'weather') {
            switchDashboardMapMode('weather');
        }
        dashMap.flyTo([target.lat, target.lng], 5, { duration: 0.9 });
        const color = target.risk_level === 'HIGH' ? '#f43f5e' : (target.risk_level === 'MEDIUM' ? '#f59e0b' : '#10b981');
        L.popup()
            .setLatLng([target.lat, target.lng])
            .setContent(`
                <div class="notranslate space-y-1.5 min-w-[210px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-white">${escapeHtml(target.flag)} ${escapeHtml(target.name)}</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" style="background:${color}25;color:${color}">${escapeHtml(target.risk_level)} (${Math.round(target.risk_score)}/100)</span>
                    </div>
                    <p class="text-[11px] text-slate-300">Hub: ${escapeHtml(target.hub_port)}</p>
                    <p class="text-xs text-sky-300 font-semibold">${escapeHtml(target.weather?.temperature_c ?? '--')}°C • ${escapeHtml(target.weather?.condition ?? 'Nominal')}</p>
                    <a href="${COUNTRY_INTEL_BASE_URL}?country=${encodeURIComponent(target.iso2)}" class="inline-block pt-1 text-xs font-semibold text-sky-400 hover:underline">View Full Profile →</a>
                </div>
            `)
            .openOn(dashMap);
    }

    function filterCountrySidePanel(term) {
        const needle = term.trim().toLowerCase();
        document.querySelectorAll('[data-country-item]').forEach((item) => {
            const haystack = item.getAttribute('data-search-text') || '';
            item.classList.toggle('hidden', needle !== '' && !haystack.includes(needle));
        });
    }
</script>
@endpush
@endif
