@extends('layouts.app')

@section('title', __('cargotrace.menu_weather_ports'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_weather_ports') }} & Live Berthing</h1>
            <p class="mt-1 text-xs text-slate-300">Pemantauan aktivitas pelabuhan, dermaga sandar global (berthing activity), cuaca maritim Open-Meteo, dan status kapal kontainer seluruh dunia.</p>
        </div>

        <form method="GET" action="{{ route('intelligence.weather') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Port, UN/LOCODE, Country..." class="navy-input w-56 py-2 text-xs">
            <select name="region" class="navy-input w-44 py-2 text-xs">
                <option value="">All Continents / Regions</option>
                @foreach ($portRegions as $reg)
                    <option value="{{ $reg }}" @selected(request('region') === $reg)>{{ $reg }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-electric py-2 text-xs">Filter</button>
            <a href="{{ route('intelligence.weather', array_merge(request()->only(['search', 'region']), ['sync_hubs' => 1])) }}" class="btn-secondary py-2 text-xs">
                <span class="inline-block h-2 w-2 rounded-full bg-emerald-400"></span>
                <span>Sync Key Hubs Live</span>
            </a>
        </form>
    </div>

    {{-- Global Port & Berthing Summary KPI Strip --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Total Pelabuhan Global</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-white">{{ $globalBerthing['total_ports'] ?? 50 }} <span class="text-xs font-normal text-slate-400">Terminals</span></p>
            <span class="text-[11px] text-sky-400">196 Negara Berdaulat Terintegrasi</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Hub Maritim Strategis</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-sky-300">{{ $globalBerthing['strategic_hubs'] ?? 38 }} <span class="text-xs font-normal text-slate-400">Mega Ports</span></p>
            <span class="text-[11px] text-emerald-400">Tuas, Yangshan, Rotterdam, Priok</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Estimasi Kapal Sandar Global</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-emerald-300">{{ number_format($globalBerthing['est_global_ships_docked'] ?? 390) }} <span class="text-xs font-normal text-slate-400">Kapal</span></p>
            <span class="text-[11px] text-slate-300">ULCV, Neo-Panamax, Feeder</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Rata-rata Utilisasi Dermaga</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-amber-300">{{ $globalBerthing['avg_berth_occupancy'] ?? 74.2 }}%</p>
            <span class="text-[11px] text-slate-400">{{ $globalBerthing['high_congestion_ports'] ?? 4 }} Port Antrean Tinggi</span>
        </div>
    </div>

    {{-- Interactive World Ports + Weather Overlay Map --}}
    <div class="glass-panel rounded-3xl p-5">
        <div class="notranslate overflow-hidden rounded-2xl border border-slate-400/20">
            <div id="ports-weather-map" class="cargotrace-map h-96 w-full"></div>
            <div class="flex items-center justify-between bg-ocean-950/90 px-4 py-2 text-[11px] text-slate-400">
                <span>Klik ikon pelabuhan untuk melihat ringkasan & memantau aktivitas sandar dermaga langsung.</span>
                <span>© OpenStreetMap contributors</span>
            </div>
        </div>
    </div>

    {{-- World Port Index Directory with Live Local Clocks & Berthing Actions --}}
    <div class="glass-panel rounded-3xl p-5">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-white">World Port Index & Live Berthing Directory</h2>
                <p class="text-xs text-slate-400">Klik tombol "Pantau Dermaga" pada pelabuhan untuk melihat kapal yang sedang sandar, status bongkar-muat, dan antrean labuh jangkar.</p>
            </div>
            <span class="notranslate text-xs text-slate-400">Showing {{ $ports->total() }} global terminals</span>
        </div>

        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr class="whitespace-nowrap">
                        <th>UN/LOCODE</th>
                        <th>Port Terminal</th>
                        <th>Country / Region</th>
                        <th>Size &amp; Max Draft</th>
                        <th>Congestion</th>
                        <th>Local Port Time</th>
                        <th class="text-right">Aktivitas Sandar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ports as $port)
                        <tr>
                            <td class="notranslate font-mono text-xs font-bold text-sky-300">{{ $port->unlocode }}</td>
                            <td class="font-semibold text-white">
                                {{ $port->name }}
                                @if ($port->is_strategic_hub)
                                    <span class="ml-1 rounded bg-sky-500/20 px-1.5 py-0.5 text-[10px] text-sky-300">HUB</span>
                                @endif
                            </td>
                            <td class="text-xs text-slate-300">{{ $port->country_name }} <span class="text-slate-500">({{ $port->region }})</span></td>
                            <td class="notranslate text-xs text-slate-300">{{ $port->harbor_size }} • {{ $port->max_draft_m }}m</td>
                            <td><x-status-badge :value="$port->congestion_level" /></td>
                            <td class="notranslate font-mono text-xs text-emerald-300">
                                <span data-live-tz="{{ $port->timezone }}">--:--:--</span>
                                <span class="block text-[10px] text-slate-400">{{ $port->timezone }}</span>
                            </td>
                            <td class="text-right">
                                <button
                                    type="button"
                                    onclick="openPortBerthingModal({{ $port->id }})"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-sky-400/40 bg-sky-500/15 px-3 py-1.5 text-xs font-semibold text-sky-300 shadow-sm transition hover:border-sky-400 hover:bg-sky-500/25"
                                >
                                    <span>⚓</span>
                                    <span>Pantau Dermaga</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $ports->links() }}
        </div>
    </div>

    {{-- Live Open-Meteo Country Weather Strip --}}
    <div class="glass-panel rounded-3xl p-5">
        <h2 class="mb-4 text-base font-bold text-white">Open-Meteo Country Weather Snapshot (Click Sync for Real-Time Refresh)</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($countries->take(12) as $c)
                @php $w = $c->weather_snapshot ?? []; @endphp
                <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/65 p-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-white">{{ $c->flag_emoji }} {{ $c->name }}</span>
                        <a href="{{ route('intelligence.weather', ['sync_weather' => $c->iso2]) }}" class="text-[11px] font-semibold text-sky-400 hover:underline">Sync Live</a>
                    </div>
                    <p class="notranslate mt-1.5 text-lg font-extrabold text-sky-300">{{ $w['temperature_c'] ?? '--' }}°C</p>
                    <p class="text-xs text-slate-300">{{ $w['condition'] ?? 'Nominal' }} • Wind {{ $w['wind_speed_kmh'] ?? '--' }} km/h • Rain {{ $w['precipitation_mm'] ?? 0 }}mm</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Live Port Berthing & Dock Schedule Modal --}}
    <div id="berthing-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/75 p-4 backdrop-blur-md">
        <div class="glass-panel relative flex max-h-[92vh] w-full max-w-6xl flex-col rounded-3xl border border-slate-200 dark:border-white/20 p-6 shadow-2xl">
            {{-- Modal Header --}}
            <div class="mb-4 flex items-start justify-between gap-4 border-b border-slate-200 dark:border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-xl dark:bg-sky-500/20">⚓</span>
                    <div>
                        <h3 id="bm-port-name" class="text-xl font-extrabold text-white">Memuat Data Dermaga...</h3>
                        <p id="bm-port-meta" class="notranslate mt-0.5 text-xs text-slate-300 font-mono"></p>
                    </div>
                </div>
                <button
                    type="button"
                    onclick="closePortBerthingModal()"
                    class="shrink-0 whitespace-nowrap rounded-xl border border-slate-300 bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 dark:border-white/15 dark:bg-white/[0.08] dark:text-slate-200 dark:hover:bg-white/[0.15]"
                >
                    ✕ Tutup
                </button>
            </div>

            {{-- Loading State --}}
            <div id="bm-loading" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="h-10 w-10 animate-spin rounded-full border-4 border-sky-500 border-t-transparent"></div>
                <p class="mt-4 text-sm font-semibold text-slate-200">Mengambil data telemetri dermaga &amp; jadwal kapal sandar...</p>
            </div>

            {{-- Modal Content Area --}}
            <div id="bm-content" class="hidden space-y-5 overflow-y-auto pr-1">
                {{-- 4 KPI Cards --}}
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-sky-200 bg-sky-50/90 p-3.5 dark:border-sky-400/25 dark:bg-sky-950/40">
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400">Okupansi Dermaga</span>
                        <p id="bm-kpi-occupancy" class="notranslate mt-1 text-xl font-black text-sky-700 dark:text-sky-300">--%</p>
                        <span id="bm-kpi-berths" class="notranslate block text-[11px] text-slate-600 dark:text-slate-300">-- / -- Dermaga Terisi</span>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/90 p-3.5 dark:border-emerald-400/25 dark:bg-emerald-950/40">
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400">Kapal Sandar Aktif</span>
                        <p id="bm-kpi-active" class="notranslate mt-1 text-xl font-black text-emerald-700 dark:text-emerald-300">--</p>
                        <span class="block text-[11px] text-slate-600 dark:text-slate-300">Sedang Bongkar-Muat</span>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/90 p-3.5 dark:border-amber-400/25 dark:bg-amber-950/40">
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400">Antrean Labuh Jangkar</span>
                        <p id="bm-kpi-anchorage" class="notranslate mt-1 text-xl font-black text-amber-700 dark:text-amber-300">--</p>
                        <span class="block text-[11px] text-slate-600 dark:text-slate-300">Menunggu Dermaga Kosong</span>
                    </div>
                    <div class="rounded-xl border border-purple-200 bg-purple-50/90 p-3.5 dark:border-purple-400/25 dark:bg-purple-950/40">
                        <span class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400">Crane STS Beroperasi</span>
                        <p id="bm-kpi-cranes" class="notranslate mt-1 text-xl font-black text-purple-700 dark:text-purple-300">-- Crane</p>
                        <span id="bm-kpi-teu" class="notranslate block text-[11px] text-slate-600 dark:text-slate-300">Est. -- TEU / Hari</span>
                    </div>
                </div>

                {{-- Tab Navigation --}}
                <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 dark:border-white/10 pb-3">
                    <button
                        type="button"
                        id="tab-btn-berths"
                        onclick="switchBerthingTab('berths')"
                        class="whitespace-nowrap rounded-lg border border-amber-500 bg-amber-100 px-3.5 py-1.5 text-xs font-bold text-amber-950 dark:border-sky-400 dark:bg-sky-500/20 dark:text-sky-200"
                    >
                        ⚓ Kapal Sandar di Dermaga (<span id="tab-count-berths">0</span>)
                    </button>
                    <button
                        type="button"
                        id="tab-btn-anchorage"
                        onclick="switchBerthingTab('anchorage')"
                        class="whitespace-nowrap rounded-lg border border-slate-300 bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-300 dark:hover:text-white"
                    >
                        ⚓ Antrean Labuh Jangkar (<span id="tab-count-anchorage">0</span>)
                    </button>
                    <button
                        type="button"
                        id="tab-btn-empty"
                        onclick="switchBerthingTab('empty')"
                        class="whitespace-nowrap rounded-lg border border-slate-300 bg-slate-100 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-300 dark:hover:text-white"
                    >
                        Dermaga Siap Sandar (<span id="tab-count-empty">0</span>)
                    </button>
                </div>

                {{-- Tab 1: Active Berthed Vessels Table --}}
                <div id="tab-panel-berths" class="overflow-x-auto rounded-xl border border-slate-200 dark:border-white/10">
                    <table class="table-ocean w-full text-left">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th>Dermaga</th>
                                <th>Nama Kapal / IMO</th>
                                <th>Pelayaran &amp; Tipe</th>
                                <th>Aktivitas Operasi</th>
                                <th>Progress</th>
                                <th>Draft Aktif</th>
                                <th>Waktu Sandar</th>
                                <th>Estimasi Berangkat (ETD)</th>
                                <th>Tujuan Berikutnya</th>
                            </tr>
                        </thead>
                        <tbody id="bm-vessels-tbody">
                            {{-- Populated via JavaScript --}}
                        </tbody>
                    </table>
                </div>

                {{-- Tab 2: Anchorage Queue Table --}}
                <div id="tab-panel-anchorage" class="hidden overflow-x-auto rounded-xl border border-slate-200 dark:border-white/10">
                    <table class="table-ocean w-full text-left">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th>Antrean #</th>
                                <th>Nama Kapal</th>
                                <th>Pelayaran / Operator</th>
                                <th>Tipe Kapal</th>
                                <th>Zona Labuh Jangkar</th>
                                <th>Waktu Menunggu</th>
                                <th>Estimasi Masuk Dermaga (ETB)</th>
                            </tr>
                        </thead>
                        <tbody id="bm-anchorage-tbody">
                            {{-- Populated via JavaScript --}}
                        </tbody>
                    </table>
                </div>

                {{-- Tab 3: Empty Berths Standby --}}
                <div id="tab-panel-empty" class="hidden overflow-x-auto rounded-xl border border-slate-200 dark:border-white/10">
                    <table class="table-ocean w-full text-left">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th>Kode Dermaga</th>
                                <th>Status Dermaga</th>
                                <th>Alokasi Kapal Berikutnya</th>
                            </tr>
                        </thead>
                        <tbody id="bm-empty-tbody">
                            {{-- Populated via JavaScript --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const allPorts = @json($allMapPorts);
    let activeBerthingData = null;

    document.addEventListener('DOMContentLoaded', () => {
        const mapInit = window.initCargoTraceMap('ports-weather-map', {
            center: [15, 45],
            zoom: 2,
            minZoom: 2,
            defaultBasemap: 'esriOcean',
        });
        const map = mapInit.map;

        allPorts.forEach((p) => {
            L.marker([p.latitude, p.longitude], {
                icon: window.createStrategicPortMarker ? window.createStrategicPortMarker(p, { isHub: Boolean(p.is_strategic_hub) }) : window.cargoMarkerIcon('#38bdf8', false, 12),
            })
            .bindPopup(`
                <div class="notranslate text-xs space-y-2 p-1">
                    <strong class="text-white text-sm font-bold">${p.name}</strong>
                    <p class="font-mono text-sky-300">${p.unlocode} • ${p.country_name} (${p.region})</p>
                    <p class="text-slate-300">Ukuran: ${p.harbor_size} • Kongesti: <span class="font-semibold">${p.congestion_level}</span></p>
                    <button
                        type="button"
                        onclick="openPortBerthingModal(${p.id})"
                        class="w-full mt-1.5 rounded bg-sky-500 py-1 px-2 text-center text-xs font-bold text-white hover:bg-sky-400"
                    >
                        ⚓ Pantau Dermaga & Kapal Sandar
                    </button>
                </div>
            `)
            .addTo(map);
        });
    });

    function openPortBerthingModal(portId) {
        const modal = document.getElementById('berthing-modal');
        const loading = document.getElementById('bm-loading');
        const content = document.getElementById('bm-content');
        modal.classList.remove('hidden');
        loading.classList.remove('hidden');
        content.classList.add('hidden');

        fetch(`/intelligence/ports/${portId}/berthing`)
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    renderBerthingModal(res.data);
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('bm-port-name').textContent = 'Gagal memuat data dermaga';
            });
    }

    function closePortBerthingModal() {
        document.getElementById('berthing-modal').classList.add('hidden');
    }

    function renderBerthingModal(data) {
        activeBerthingData = data;
        const loading = document.getElementById('bm-loading');
        const content = document.getElementById('bm-content');

        document.getElementById('bm-port-name').textContent = `${data.port.name}`;
        const mw = data.marine_weather || {};
        const marineParts = [];
        if (mw.temperature_c !== null && mw.temperature_c !== undefined) marineParts.push(`🌡️ ${mw.temperature_c}°C`);
        if (mw.wind_speed_kmh !== null && mw.wind_speed_kmh !== undefined) marineParts.push(`💨 ${mw.wind_speed_kmh} km/h`);
        if (mw.wave_height_m !== null && mw.wave_height_m !== undefined) marineParts.push(`🌊 Ombak ${mw.wave_height_m}m`);
        const marineInfo = marineParts.length ? ` • ${marineParts.join(' · ')} (Open-Meteo Live)` : '';
        document.getElementById('bm-port-meta').textContent = `${data.port.unlocode} • ${data.port.country_name} • Max Draft: ${data.port.max_draft_m}m • Timezone: ${data.port.timezone}${marineInfo}`;

        document.getElementById('bm-kpi-occupancy').textContent = `${data.kpis.occupancy_percent}%`;
        document.getElementById('bm-kpi-berths').textContent = `${data.kpis.occupied_berths} / ${data.kpis.total_berths} Dermaga Terisi`;
        document.getElementById('bm-kpi-active').textContent = `${data.kpis.occupied_berths} Kapal`;
        document.getElementById('bm-kpi-anchorage').textContent = `${data.kpis.anchorage_waiting_count} Kapal`;
        document.getElementById('bm-kpi-cranes').textContent = `${data.kpis.active_sts_cranes} Crane STS`;
        document.getElementById('bm-kpi-teu').textContent = `Est. ${data.kpis.est_teu_handling_today} TEU/Hari`;

        document.getElementById('tab-count-berths').textContent = data.active_vessels.length;
        document.getElementById('tab-count-anchorage').textContent = data.anchorage_queue.length;
        document.getElementById('tab-count-empty').textContent = data.empty_berths.length;

        // Render Active Berthed Vessels
        const tbody = document.getElementById('bm-vessels-tbody');
        tbody.innerHTML = '';
        const badgeStyles = {
            sky: 'border border-sky-300 bg-sky-100 text-sky-800 dark:border-sky-400/30 dark:bg-sky-500/20 dark:text-sky-300',
            emerald: 'border border-emerald-300 bg-emerald-100 text-emerald-800 dark:border-emerald-400/30 dark:bg-emerald-500/20 dark:text-emerald-300',
            amber: 'border border-amber-300 bg-amber-100 text-amber-800 dark:border-amber-400/30 dark:bg-amber-500/20 dark:text-amber-300',
            rose: 'border border-rose-300 bg-rose-100 text-rose-800 dark:border-rose-400/30 dark:bg-rose-500/20 dark:text-rose-300',
            purple: 'border border-purple-300 bg-purple-100 text-purple-800 dark:border-purple-400/30 dark:bg-purple-500/20 dark:text-purple-300',
        };
        data.active_vessels.forEach(v => {
            const tr = document.createElement('tr');
            const badgeCls = badgeStyles[v.badge_color] || badgeStyles.sky;
            let shipmentHtml = '';
            if (v.linked_shipment) {
                shipmentHtml = `
                    <div class="mt-1.5 rounded-lg border border-sky-300 bg-sky-50 p-1.5 text-[10px] dark:border-sky-400/40 dark:bg-sky-500/20">
                        <span class="font-bold text-sky-700 dark:text-sky-300">📦 Kargo:</span>
                        <span class="font-mono font-semibold text-slate-800 dark:text-white">${v.linked_shipment.tracking_number}</span>
                        <p class="mt-0.5 truncate text-slate-600 dark:text-slate-300">${v.linked_shipment.title}</p>
                    </div>
                `;
            }

            tr.innerHTML = `
                <td class="notranslate align-top whitespace-nowrap font-mono text-xs font-bold text-sky-300">${v.berth_code}</td>
                <td class="align-top min-w-[190px]">
                    <div class="flex items-center gap-1.5 whitespace-nowrap font-bold text-white">
                        <span>${v.flag_emoji}</span>
                        <span>${v.vessel_name}</span>
                    </div>
                    <span class="notranslate mt-0.5 block whitespace-nowrap text-[11px] text-slate-400">${v.imo_number} • Call ${v.call_sign}</span>
                    ${shipmentHtml}
                </td>
                <td class="align-top min-w-[160px] text-xs text-slate-200">
                    <span class="block whitespace-nowrap font-semibold text-sky-200">${v.carrier}</span>
                    <span class="mt-0.5 block whitespace-nowrap text-[11px] text-slate-400">${v.vessel_type} (${Number(v.teu_capacity || 0).toLocaleString()} TEU)</span>
                </td>
                <td class="align-top min-w-[155px] text-xs">
                    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${badgeCls}">
                        ${v.operation}
                    </span>
                    <span class="mt-1 block whitespace-nowrap text-[11px] text-slate-400">${v.assigned_cranes} STS Cranes Aktif</span>
                </td>
                <td class="align-top min-w-[110px]">
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-300">
                        <span>${v.progress_percent}%</span>
                    </div>
                    <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700/60">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-500 to-emerald-500" style="width: ${v.progress_percent}%"></div>
                    </div>
                </td>
                <td class="notranslate align-top whitespace-nowrap font-mono text-xs text-slate-300">
                    ${v.current_draft_m}m / ${v.max_draft_m}m
                </td>
                <td class="notranslate align-top whitespace-nowrap text-xs text-slate-300">${v.berthed_at}</td>
                <td class="notranslate align-top whitespace-nowrap text-xs font-semibold text-emerald-300">${v.etd}</td>
                <td class="align-top whitespace-nowrap text-xs text-slate-300">${v.next_port}</td>
            `;
            tbody.appendChild(tr);
        });

        // Render Anchorage
        const anchTbody = document.getElementById('bm-anchorage-tbody');
        anchTbody.innerHTML = '';
        data.anchorage_queue.forEach(q => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="notranslate align-top whitespace-nowrap font-mono text-xs font-bold text-amber-300">#${q.queue_no}</td>
                <td class="align-top whitespace-nowrap">
                    <div class="flex items-center gap-1.5 font-bold text-white">
                        <span>${q.flag_emoji}</span>
                        <span>${q.vessel_name}</span>
                    </div>
                </td>
                <td class="align-top whitespace-nowrap text-xs text-slate-200">${q.carrier}</td>
                <td class="align-top whitespace-nowrap text-xs text-slate-400">${q.vessel_type}</td>
                <td class="align-top whitespace-nowrap text-xs text-slate-300">${q.anchorage_zone}</td>
                <td class="notranslate align-top whitespace-nowrap text-xs font-semibold text-amber-300">${q.waiting_hours} Jam</td>
                <td class="notranslate align-top whitespace-nowrap text-xs font-bold text-emerald-300">${q.estimated_berth_time}</td>
            `;
            anchTbody.appendChild(tr);
        });

        // Render Empty Berths
        const emptyTbody = document.getElementById('bm-empty-tbody');
        emptyTbody.innerHTML = '';
        data.empty_berths.forEach(e => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="notranslate align-top whitespace-nowrap font-mono text-xs font-bold text-emerald-300">${e.berth_code}</td>
                <td class="align-top whitespace-nowrap text-xs font-semibold text-emerald-400">STANDBY - SIAP SANDAR</td>
                <td class="align-top whitespace-nowrap text-xs text-slate-300">Kapal Berikutnya Terjadwal: <span class="font-mono font-semibold text-sky-300">${e.next_expected}</span></td>
            `;
            emptyTbody.appendChild(tr);
        });

        switchBerthingTab('berths');
        loading.classList.add('hidden');
        content.classList.remove('hidden');
    }

    function switchBerthingTab(tab) {
        const panels = ['berths', 'anchorage', 'empty'];
        const activeClasses = ['border-amber-500', 'bg-amber-100', 'font-bold', 'text-amber-950', 'dark:border-sky-400', 'dark:bg-sky-500/20', 'dark:text-sky-200'];
        const inactiveClasses = ['border-slate-300', 'bg-slate-100', 'font-semibold', 'text-slate-700', 'hover:bg-slate-200', 'dark:border-white/10', 'dark:bg-white/[0.04]', 'dark:text-slate-300', 'dark:hover:text-white'];
        panels.forEach(p => {
            const panel = document.getElementById(`tab-panel-${p}`);
            const btn = document.getElementById(`tab-btn-${p}`);
            if (p === tab) {
                panel.classList.remove('hidden');
                btn.classList.add(...activeClasses);
                btn.classList.remove(...inactiveClasses);
            } else {
                panel.classList.add('hidden');
                btn.classList.remove(...activeClasses);
                btn.classList.add(...inactiveClasses);
            }
        });
    }
</script>
@endpush
