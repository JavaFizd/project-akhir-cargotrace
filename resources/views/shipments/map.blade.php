@extends('layouts.app')

@section('title', __('cargotrace.menu_map'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_map') }}</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/30 bg-sky-500/15 px-3 py-0.5 text-xs font-semibold text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live Multi-Modal Tracking
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-300">
                Pemantauan rute multimodal dunia: Kapal Kontainer (Laut), Truk Box (Darat & Hub Sortir), dan Pesawat Kargo (Udara) via waypoint laut strategis.
            </p>
        </div>

        {{-- Filter Mode Switcher & 2D/3D Globe View Controls --}}
        <div class="flex flex-wrap items-center gap-2">
            {{-- 2D Flat Map vs 3D Interactive Globe Switcher --}}
            <div class="inline-flex rounded-xl border border-sky-400/30 bg-ocean-950/90 p-1 shadow-lg">
                <button type="button" onclick="setCorridorViewType('2D')" id="corridor-toggle-2d" class="rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5">
                    <span>🗺️</span> <span>Peta 2D</span>
                </button>
                <button type="button" onclick="setCorridorViewType('3D')" id="corridor-toggle-3d" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5">
                    <span>🌐</span> <span>Globe 3D</span>
                </button>
            </div>

            <div class="inline-flex rounded-xl border border-slate-400/20 bg-ocean-950/80 p-1 shadow-inner" id="mode-filters">
                <button type="button" onclick="setModeFilter('ALL')" id="filter-btn-ALL" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition bg-sky-500 text-white shadow-sm">
                    🌐 Semua Armada
                </button>
                <button type="button" onclick="setModeFilter('SEA')" id="filter-btn-SEA" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:text-white">
                    🚢 Kapal Laut
                </button>
                <button type="button" onclick="setModeFilter('LAND')" id="filter-btn-LAND" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:text-white">
                    🚛 Truk Box (Darat)
                </button>
                <button type="button" onclick="setModeFilter('AIR')" id="filter-btn-AIR" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:text-white">
                    ✈️ Pesawat Kargo
                </button>
            </div>
            <button type="button" onclick="fitAllRoutes()" class="btn-secondary text-xs">Fit All Corridors</button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="glass-panel rounded-3xl p-4 lg:col-span-9">
            <div class="notranslate overflow-hidden rounded-2xl border border-slate-400/20 shadow-2xl">
                {{-- 2D Leaflet World Map Container --}}
                <div id="corridor-map" class="cargotrace-map h-[560px] w-full"></div>

                {{-- 3D Interactive World Globe WebGL Container --}}
                <div id="corridor-globe-wrapper" class="cargotrace-globe-wrapper h-[560px] w-full hidden">
                    {{-- Floating Telemetry Stats Strip (Top-Left) --}}
                    <div class="cargotrace-globe-hud-pill">
                        <span class="globe-hud-live-tag">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            3D CORRIDOR RADAR
                        </span>
                        <span class="globe-hud-stat">🚢 <b id="globe-corridor-sea">{{ count($shipments) }}</b> Total</span>
                        <span class="globe-hud-stat">⚓ <b id="globe-corridor-ports">{{ count($strategicPorts) }}</b> Pelabuhan</span>
                    </div>

                    {{-- Floating Interactive Toolbar (Top-Right) --}}
                    <div class="cargotrace-globe-toolbar">
                        <button type="button" class="globe-tool-btn" onclick="toggleCorridorGlobeDayNight()" id="corridor-globe-daynight-btn" title="Ganti Tekstur Siang / Malam">
                            <span>☀️/🌌 <b id="corridor-globe-daynight-label" class="text-sky-300">Malam</b></span>
                        </button>
                        <button type="button" class="globe-tool-btn" onclick="toggleCorridorGlobeRotate()">
                            <span>🔄 Putar: <b id="corridor-globe-rotate-label" class="text-sky-300">ON</b></span>
                        </button>
                        <button type="button" class="globe-tool-btn" onclick="focusCorridorGlobeIndonesia()">
                            <span>🎯 Hub Indonesia</span>
                        </button>
                        <button type="button" class="globe-tool-btn" onclick="resetCorridorGlobeView()">
                            <span>🌐 Reset Globe</span>
                        </button>
                    </div>

                    {{-- Globe.gl Mount Container --}}
                    <div id="corridor-globe" class="cargotrace-globe h-full w-full"></div>
                </div>
                <div class="cargotrace-legend-bar">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="cargotrace-legend-item" title="Pengiriman selesai sampai tujuan">
                            <span class="cargotrace-legend-dot bg-emerald-400 text-emerald-400"></span>
                            <span class="font-bold text-emerald-300">🟢 Hijau: Selesai Sampai (Delivered)</span>
                        </span>
                        <span class="cargotrace-legend-item" title="Pengiriman mengalami keterlambatan atau kendala">
                            <span class="cargotrace-legend-dot bg-rose-500 text-rose-500 animate-ping"></span>
                            <span class="font-bold text-rose-400">🔴 Merah: Terkendala / Terlambat (Delay)</span>
                        </span>
                        <span class="cargotrace-legend-item" title="Kapal kontainer laut tepat waktu">
                            <span class="cargotrace-legend-dot bg-sky-400 text-sky-400"></span>
                            <span class="font-medium text-sky-300">🔵 Cyan: Kapal Laut (Sea)</span>
                        </span>
                        <span class="cargotrace-legend-item" title="Truk box darat">
                            <span class="cargotrace-legend-dot bg-amber-400 text-amber-400"></span>
                            <span class="font-medium text-amber-300">🟡 Amber: Truk Box (Darat)</span>
                        </span>
                        <span class="cargotrace-legend-item" title="Pesawat kargo udara express">
                            <span class="cargotrace-legend-dot bg-purple-400 text-purple-400"></span>
                            <span class="font-medium text-purple-300">🟣 Ungu: Pesawat Kargo (Udara)</span>
                        </span>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        Klik tombol sudut kanan atas peta untuk mengganti layer benua / satelit.
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel flex h-[618px] flex-col rounded-3xl p-4 lg:col-span-3">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-sky-300">
                    Armada Aktif (<span id="route-count">{{ count($mapRoutes) }}</span>)
                </h2>
                <span class="rounded bg-sky-500/20 px-2 py-0.5 text-[10px] font-semibold text-sky-300">Live Telemetry</span>
            </div>

            <div class="flex-1 space-y-2.5 overflow-y-auto pr-1" id="routes-sidebar-list">
                @foreach ($mapRoutes as $route)
                    @php
                        $latestEvent = !empty($route['events']) ? end($route['events']) : null;
                        $displayMode = strtoupper($latestEvent['mode'] ?? $route['carrier_mode'] ?? 'SEA');
                        $isBenchmark = !empty($route['is_demo_benchmark']);
                    @endphp
                    <div
                        data-route-id="{{ $route['id'] }}"
                        data-route-mode="{{ $displayMode }}"
                        onclick="focusRoute({{ $route['id'] }})"
                        class="route-sidebar-card cursor-pointer rounded-xl border border-slate-400/15 bg-ocean-950/65 p-3 transition hover:border-sky-400/45 hover:bg-ocean-950/90"
                    >
                        <div class="flex items-center justify-between gap-1.5">
                            <span class="notranslate font-mono text-xs font-bold text-sky-300">{{ $route['shipment_number'] }}</span>
                            @if ($isBenchmark)
                                <span class="rounded border border-slate-500/30 bg-slate-800/80 px-1.5 py-0.5 text-[9.5px] font-semibold text-slate-300">📦 UAS Seed</span>
                            @else
                                <span class="rounded border border-emerald-400/40 bg-emerald-500/20 px-1.5 py-0.5 text-[9.5px] font-bold text-emerald-300">✨ Live Test</span>
                            @endif
                        </div>

                        <div class="mt-1 flex items-center gap-1.5">
                            @if (in_array($displayMode, ['LAND', 'SORTING', 'TRUCK']))
                                <span class="text-amber-400">🚛</span>
                            @elseif (in_array($displayMode, ['AIR', 'PLANE']))
                                <span class="text-purple-400">✈️</span>
                            @else
                                <span class="text-sky-400">🚢</span>
                            @endif
                            <p class="truncate text-xs font-semibold text-white">{{ $latestEvent['vehicle'] ?? $route['carrier'] }}</p>
                        </div>

                        <p class="text-[11px] text-slate-400">{{ $route['carrier'] }} • <span class="text-slate-300">{{ $route['cargo_type'] }}</span></p>

                        <div class="mt-1.5 flex items-center justify-between text-[10.5px] text-slate-300">
                            <span class="truncate">{{ $route['origin'] }} ➔ {{ $route['destination'] }}</span>
                            <x-status-badge :value="$route['status']" />
                        </div>

                        @if ($route['is_delayed'])
                            <div class="mt-1 text-[10px] font-bold text-rose-400">
                                ⚠ Terlambat +{{ $route['delay_hours'] }} Jam
                            </div>
                        @endif

                        <a href="{{ route('shipments.show', $route['id']) }}" onclick="event.stopPropagation()" class="mt-1.5 inline-block text-[11px] font-semibold text-sky-400 hover:underline">Detail Pelacakan →</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const corridorRoutes = @json($mapRoutes);
    const strategicPorts = @json($strategicPorts);
    let corridorMap;
    const routeBoundsMap = {};
    const routeLayers = {};
    let currentModeFilter = 'ALL';

    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Map with Crystal-Clear Esri Ocean Basemap + Basemap Switcher
        const mapInit = window.initCargoTraceMap('corridor-map', {
            center: [15, 60],
            zoom: 2,
            minZoom: 2,
            defaultBasemap: 'esriOcean',
        });
        corridorMap = mapInit.map;

        // Render World Ports with Tactical Anchor Beacons & Sonar Glow
        strategicPorts.forEach((p) => {
            const portMarker = L.marker([p.latitude, p.longitude], {
                icon: window.createStrategicPortMarker ? window.createStrategicPortMarker(p, { isHub: true }) : window.cargoMarkerIcon('#38bdf8', false, 12),
            })
            .bindPopup(`
                <div class="notranslate text-xs space-y-1">
                    <div class="flex items-center gap-1.5 font-bold text-sky-400">
                        <span>⚓</span> <span>${p.name}</span>
                    </div>
                    <p class="text-slate-300">${p.unlocode} • ${p.country_name}</p>
                    <p class="text-[11px] text-slate-400">Kepadatan Sandar: <strong class="text-white">${p.congestion_level}</strong></p>
                    <p class="text-[11px] text-amber-300">Cuaca Maritim: ${p.weather_summary || 'Normal'}</p>
                </div>
            `)
            .addTo(corridorMap);
        });

        // Render Active Multi-Modal Corridors with Dual-Layer Glow & Premium 3D Markers
        corridorRoutes.forEach((route) => {
            const latest = Array.isArray(route.events) && route.events.length > 0 ? route.events[route.events.length - 1] : null;
            const mode = (latest?.mode || route.carrier_mode || 'SEA').toUpperCase();
            const isDelayed = Boolean(route.is_delayed);
            const status = route.status || 'IN_TRANSIT';
            const vehicleName = latest?.vehicle || route.carrier || 'Kargo';
            const isBenchmark = Boolean(route.is_demo_benchmark);

            const elements = [];

            // 1. Dual-Layer Laser Glow Polyline Corridor
            if (Array.isArray(route.waypoints) && route.waypoints.length >= 2) {
                const [glowLine, coreLine] = window.createDualLayerPolyline(route.waypoints, {
                    status: status,
                    isDelayed: isDelayed,
                    mode: mode,
                });
                glowLine.addTo(corridorMap);
                coreLine.addTo(corridorMap);
                routeBoundsMap[route.id] = coreLine.getBounds();
                elements.push(glowLine, coreLine);
            }

            // 2. Active Ultra-Premium 3D Multimodal Marker
            if (latest && latest.lat && latest.lng) {
                const marker = L.marker([latest.lat, latest.lng], {
                    icon: window.createPremiumMultimodalMarker({
                        mode: mode,
                        status: status,
                        isDelayed: isDelayed,
                        delayHours: route.delay_hours || 0,
                        shipmentNumber: route.shipment_number,
                        vehicleName: vehicleName,
                        isBenchmark: isBenchmark,
                    }),
                })
                .bindPopup(`
                    <div class="notranslate text-xs space-y-2 p-1" style="min-width:245px;">
                        <div class="flex items-center justify-between border-b border-slate-700/60 pb-1.5">
                            <span class="font-mono font-bold text-sky-400">${route.shipment_number}</span>
                            <span style="font-size:10px;padding:1px 6px;border-radius:4px;font-weight:700;background:${isBenchmark ? '#334155' : '#065f46'};color:${isBenchmark ? '#cbd5e1' : '#6ee7b7'};">
                                ${isBenchmark ? '📦 UAS Benchmark' : '✨ Live Test Input'}
                            </span>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 font-bold text-white text-[13px]">
                                <span>${mode === 'LAND' ? '🚛' : (mode === 'AIR' ? '✈️' : '🚢')}</span>
                                <span>${vehicleName}</span>
                            </div>
                            <p class="text-[11px] text-slate-300">${route.carrier} • <span class="text-sky-300 font-medium">${mode === 'LAND' ? 'Armada Truk Darat' : (mode === 'AIR' ? 'Pesawat Kargo' : 'Kapal Kontainer')}</span></p>
                        </div>
                        <div class="rounded-lg bg-slate-900/80 p-2 text-[11px] space-y-1">
                            <p class="text-slate-400">Muatan: <strong class="text-slate-200">${route.cargo_type}</strong></p>
                            <p class="text-slate-400">Rute: <strong class="text-emerald-400">${route.origin}</strong> ➔ <strong class="text-sky-400">${route.destination}</strong></p>
                            <p class="text-slate-400">Posisi: <span class="text-slate-200">${latest ? latest.location : 'In Transit'}</span></p>
                            <p class="text-slate-400">Estimasi Tiba: <span class="text-slate-200">${route.estimated_arrival || '-'}</span></p>
                            ${isDelayed ? `<p class="font-bold text-rose-400">⚠ Keterlambatan: +${route.delay_hours} Jam</p>` : (status === 'DELIVERED' ? '<p class="font-bold text-emerald-400">✓ Selesai Terkirim (Delivered)</p>' : '<p class="font-semibold text-sky-400">✓ On-Schedule (Tepat Waktu)</p>')}
                        </div>
                        <div class="pt-1 flex justify-between items-center text-[11px]">
                            <span class="text-slate-400">Status: <strong class="text-white">${route.status}</strong></span>
                            <a href="/shipments/${route.id}" class="text-sky-400 font-semibold hover:underline">Kelola & Detail →</a>
                        </div>
                    </div>
                `)
                .addTo(corridorMap);
                elements.push(marker);

                if (typeof window.animateCargoMarker === 'function' && Array.isArray(route.waypoints)) {
                    window.animateCargoMarker(corridorMap, marker, route.waypoints, {
                        status: status,
                        mode: mode,
                        isDelayed: isDelayed,
                        seed: route.id,
                    });
                }
            }

            routeLayers[route.id] = {
                mode: mode,
                elements: elements,
            };
        });
    });

    // Switch between Sea, Land, Air, and All Modes
    function setModeFilter(selectedMode) {
        currentModeFilter = selectedMode;

        // Update button styles
        ['ALL', 'SEA', 'LAND', 'AIR'].forEach((m) => {
            const btn = document.getElementById('filter-btn-' + m);
            if (!btn) return;
            if (m === selectedMode) {
                btn.className = 'rounded-lg px-3 py-1.5 text-xs font-semibold transition bg-sky-500 text-white shadow-sm';
            } else {
                btn.className = 'rounded-lg px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:text-white';
            }
        });

        // Sync with 3D Globe if active
        if (corridorGlobeManager && currentCorridorView === '3D') {
            const filtered = selectedMode === 'ALL'
                ? corridorRoutes
                : corridorRoutes.filter(r => (r.carrier_mode || 'SEA').toUpperCase() === selectedMode);
            corridorGlobeManager.updateShipments(filtered);
        }

        // Filter map layers
        let visibleCount = 0;
        Object.keys(routeLayers).forEach((id) => {
            const data = routeLayers[id];
            const isMatch = (selectedMode === 'ALL') || 
                            (selectedMode === 'SEA' && (data.mode === 'SEA' || data.mode === 'MULTIMODAL')) ||
                            (selectedMode === 'LAND' && (data.mode === 'LAND' || data.mode === 'SORTING' || data.mode === 'TRUCK')) ||
                            (selectedMode === 'AIR' && (data.mode === 'AIR' || data.mode === 'PLANE'));

            data.elements.forEach((el) => {
                if (isMatch) {
                    if (!corridorMap.hasLayer(el)) corridorMap.addLayer(el);
                } else {
                    if (corridorMap.hasLayer(el)) corridorMap.removeLayer(el);
                }
            });

            // Filter sidebar list
            const card = document.querySelector(`.route-sidebar-card[data-route-id="${id}"]`);
            if (card) {
                if (isMatch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            }
        });

        const countEl = document.getElementById('route-count');
        if (countEl) countEl.innerText = visibleCount;
    }

    function focusRoute(id) {
        if (routeBoundsMap[id]) {
            corridorMap.fitBounds(routeBoundsMap[id], { padding: [40, 40], maxZoom: 6 });
        }
    }

    function fitAllRoutes() {
        corridorMap.setView([15, 60], 2);
    }

    // 3D Interactive World Globe Corridors Logic
    let currentCorridorView = '2D';
    let corridorGlobeManager = null;

    function setCorridorViewType(type) {
        currentCorridorView = type;
        const btn2d = document.getElementById('corridor-toggle-2d');
        const btn3d = document.getElementById('corridor-toggle-3d');
        const map2d = document.getElementById('corridor-map');
        const globeWrap = document.getElementById('corridor-globe-wrapper');

        if (type === '3D') {
            btn3d.className = 'rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5';
            btn2d.className = 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5';
            map2d.classList.add('hidden');
            globeWrap.classList.remove('hidden');

            if (!corridorGlobeManager && window.CargoTraceGlobeEngine) {
                corridorGlobeManager = window.CargoTraceGlobeEngine.init('corridor-globe', {
                    height: 560,
                    onShipmentClick: function(s) {
                        if (s.id) window.location.href = `/shipments/${s.id}`;
                    }
                });
            }
            if (corridorGlobeManager) {
                const filtered = currentModeFilter === 'ALL'
                    ? corridorRoutes
                    : corridorRoutes.filter(r => (r.carrier_mode || 'SEA').toUpperCase() === currentModeFilter);
                corridorGlobeManager.updateShipments(filtered);
                corridorGlobeManager.updatePorts(strategicPorts);
            }
        } else {
            btn2d.className = 'rounded-lg px-3 py-1.5 text-xs font-bold transition bg-sky-500 text-white shadow-sm flex items-center gap-1.5';
            btn3d.className = 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:text-white flex items-center gap-1.5';
            globeWrap.classList.add('hidden');
            map2d.classList.remove('hidden');
            if (corridorMap) corridorMap.invalidateSize();
        }
    }

    function toggleCorridorGlobeDayNight() {
        if (corridorGlobeManager) {
            const isDay = corridorGlobeManager.toggleEarthDayNight();
            const lbl = document.getElementById('corridor-globe-daynight-label');
            if (lbl) lbl.textContent = isDay ? 'Siang' : 'Malam';
        }
    }

    function toggleCorridorGlobeRotate() {
        if (corridorGlobeManager) {
            const isRotating = corridorGlobeManager.toggleAutoRotate();
            const lbl = document.getElementById('corridor-globe-rotate-label');
            if (lbl) lbl.textContent = isRotating ? 'ON' : 'OFF';
        }
    }

    function focusCorridorGlobeIndonesia() {
        if (corridorGlobeManager) corridorGlobeManager.focusIndonesia();
    }

    function resetCorridorGlobeView() {
        if (corridorGlobeManager) corridorGlobeManager.resetOverview();
    }
</script>
@endpush
