/**
 * CargoTrace - World-Class Maritime & Multimodal Map Engine
 * Provides ultra-premium SVG markers, laser-glow corridors, and crystal-clear basemaps.
 */

(function () {
    'use strict';

    // 1. Available High-Quality Tile Basemaps (100% Free & Open, Zero Watermark, No API Key Required)
    window.CargoTraceBasemaps = {
        satelliteHybrid: {
            name: '🛰️ Satelit Nyata + Jalan & Rumah (Esri High-Definition)',
            shortName: '🛰️ Satelit & Rumah',
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 19,
                maxNativeZoom: 19,
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; Esri, Maxar, Earthstar Geographics, USDA, USGS, AeroGRID, IGN, and the GIS User Community',
            },
            overlays: [
                {
                    url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}',
                    options: { maxZoom: 19, maxNativeZoom: 19, opacity: 0.95, errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=' },
                },
                {
                    url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}',
                    options: { maxZoom: 19, maxNativeZoom: 19, opacity: 0.95, errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=' },
                },
            ],
        },
        osm: {
            name: '🏘️ Peta Jalan & Bangunan Nyata (OpenStreetMap Kadastral)',
            shortName: '🏘️ Jalan & Bangunan',
            url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            options: {
                maxZoom: 19,
                maxNativeZoom: 19,
                subdomains: ['a', 'b', 'c'],
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors (Data Nyata Kadastral Jalan & Rumah)',
            },
        },
        esriStreet: {
            name: '🏙️ Peta Tata Kota & Jalan Raya (Esri Street Map)',
            shortName: '🏙️ Peta Kota',
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 19,
                maxNativeZoom: 19,
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; Esri, HERE, Garmin, USGS, Intermap, INCREMENT P, NRCan, Esri Japan, METI, Esri China (Hong Kong), (c) OpenStreetMap contributors, and the GIS User Community',
            },
        },
        esriTopo: {
            name: '⛰️ Kontur Topografi & Pemukiman (Esri Topo Map)',
            shortName: '⛰️ Topografi',
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 19,
                maxNativeZoom: 19,
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; Esri, HERE, Garmin, Intermap, INCREMENT P, GEBCO, USGS, FAO, NPS, NRCAN, GeoBase, IGN, Kadaster NL, Ordnance Survey, Esri Japan, (c) OpenStreetMap contributors',
            },
        },
        esriOcean: {
            name: '🌊 Samudera & Koridor Laut (Esri World Ocean)',
            shortName: '🌊 Samudera',
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 13,
                maxNativeZoom: 13,
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; Esri, GEBCO, NOAA, National Geographic, Garmin, HERE, Geonames.org',
            },
        },
        esriDark: {
            name: '🌑 Kanvas Taktis Gelap (Esri Dark Canvas)',
            shortName: '🌑 Gelap',
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 19,
                maxNativeZoom: 16,
                errorTileUrl: 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=',
                attribution: '&copy; Esri, HERE, Garmin, &copy; OpenStreetMap contributors',
            },
        },
    };

    /**
     * Escape HTML helper
     */
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /**
     * Generate Ultra-Premium Multimodal SVG Marker Icon
     */
    window.createPremiumMultimodalMarker = function (options) {
        options = options || {};
        const mode = (options.mode || 'SEA').toUpperCase();
        const status = (options.status || 'IN_TRANSIT').toUpperCase();
        const isDelayed = Boolean(options.isDelayed || options.is_delayed);
        const delayHours = Number(options.delayHours || options.delay_hours || 0);
        const shipmentNumber = options.shipmentNumber || options.shipment_number || '';
        const vehicleName = options.vehicleName || options.vehicle || '';
        const isBenchmark = Boolean(options.isBenchmark || options.is_demo_benchmark);

        // Determine Theme Palette & SVG Graphic
        let themeColor = '#0ea5e9'; // Ocean Cyan
        let gradientStyle = 'background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);';
        let svgGraphic = '';
        let speedText = '19.4 kn';

        if (mode === 'LAND' || mode === 'TRUCK' || mode === 'SORTING') {
            themeColor = '#f59e0b'; // Amber Gold
            gradientStyle = 'background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);';
            speedText = isDelayed ? '45 km/h' : (status === 'DELIVERED' ? '0 km/h' : '72 km/h');
            // High-detail Heavy Truck Hauler SVG (Articulated Cab + Corrugated 40ft Container)
            svgGraphic = `
                <svg viewBox="0 0 32 32" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="7.5" width="18" height="13" rx="1.2" fill="#f59e0b"/>
                    <line x1="5.5" y1="8" x2="5.5" y2="20" stroke="#d97706" stroke-width="1"/>
                    <line x1="9" y1="8" x2="9" y2="20" stroke="#d97706" stroke-width="1"/>
                    <line x1="12.5" y1="8" x2="12.5" y2="20" stroke="#d97706" stroke-width="1"/>
                    <line x1="16" y1="8" x2="16" y2="20" stroke="#d97706" stroke-width="1"/>
                    <rect x="2.5" y="8" width="1.8" height="1.8" rx="0.3" fill="#ffffff" fill-opacity="0.85"/>
                    <rect x="17.7" y="8" width="1.8" height="1.8" rx="0.3" fill="#ffffff" fill-opacity="0.85"/>
                    <rect x="2" y="20.5" width="18" height="2" fill="#334155"/>
                    <path d="M20 12.5H24L28.5 16V22.5H20V12.5Z" fill="#f8fafc"/>
                    <path d="M24 13.5L27.5 16H24V13.5Z" fill="#0284c7"/>
                    <path d="M20 8.5L23.5 12.5H20V8.5Z" fill="#fbbf24"/>
                    <rect x="28" y="19.5" width="1" height="2.5" rx="0.5" fill="#fef08a"/>
                    <circle cx="5.5" cy="23.5" r="2.5" fill="#0f172a"/>
                    <circle cx="5.5" cy="23.5" r="1.2" fill="#94a3b8"/>
                    <circle cx="11.5" cy="23.5" r="2.5" fill="#0f172a"/>
                    <circle cx="11.5" cy="23.5" r="1.2" fill="#94a3b8"/>
                    <circle cx="25.5" cy="23.5" r="2.5" fill="#0f172a"/>
                    <circle cx="25.5" cy="23.5" r="1.2" fill="#94a3b8"/>
                </svg>`;
        } else if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            themeColor = '#a855f7'; // Purple Violet
            gradientStyle = 'background: linear-gradient(135deg, #c084fc 0%, #7e22ce 100%);';
            speedText = isDelayed ? '410 kts' : (status === 'DELIVERED' ? '0 kts' : '485 kts');
            // High-detail Cargo Aircraft SVG (Widebody Jet Freighter with Turbofans & Winglets)
            svgGraphic = `
                <svg viewBox="0 0 32 32" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 2C15.2 2 14.5 3.5 14.5 6V18L13 20V26L15.2 24.5V28.5L16 29.5L16.8 28.5V24.5L19 26V20L17.5 18V6C17.5 3.5 16.8 2 16 2Z" fill="#ffffff"/>
                    <path d="M15 5C15 4.5 15.5 4 16 4C16.5 4 17 4.5 17 5L17.2 6H14.8L15 5Z" fill="#0284c7"/>
                    <path d="M14.5 12L2 19V22L14.5 17V12Z" fill="#c084fc"/>
                    <path d="M17.5 12L30 19V22L17.5 17V12Z" fill="#a855f7"/>
                    <path d="M2 19L1 17.5V21L2 22V19Z" fill="#f8fafc"/>
                    <path d="M30 19L31 17.5V21L30 22V19Z" fill="#f8fafc"/>
                    <rect x="6.5" y="15.5" width="2.5" height="4.5" rx="1.2" fill="#e2e8f0"/>
                    <circle cx="7.7" cy="16" r="0.9" fill="#38bdf8"/>
                    <rect x="23" y="15.5" width="2.5" height="4.5" rx="1.2" fill="#e2e8f0"/>
                    <circle cx="24.2" cy="16" r="0.9" fill="#38bdf8"/>
                    <path d="M14 25L8 28.5V30.5L14.5 27V25Z" fill="#c084fc"/>
                    <path d="M18 25L24 28.5V30.5L17.5 27V25Z" fill="#7e22ce"/>
                </svg>`;
        } else {
            // Sea Container Vessel (Bulbous Bow, Container Stacks, Bridge Castle, Radar Mast)
            themeColor = '#0ea5e9'; // Ocean Cyan
            gradientStyle = 'background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);';
            speedText = isDelayed ? '14.2 kn' : (status === 'DELIVERED' ? '0.0 kn • BERTH' : '19.4 kn');
            svgGraphic = `
                <svg viewBox="0 0 32 32" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 22C8 23 18 23 26 22.5L25 24.5H6L4 22Z" fill="#f43f5e"/>
                    <path d="M2 18.5C5 20.5 10 21.5 16 21.5C22 21.5 26 20.5 29 18.5L30.5 16H3.5L2 18.5Z" fill="#ffffff"/>
                    <path d="M3.5 16H29.5L28.5 14H5L3.5 16Z" fill="#38bdf8"/>
                    <rect x="6" y="11" width="3.8" height="2.8" rx="0.4" fill="#38bdf8"/>
                    <rect x="10.2" y="11" width="3.8" height="2.8" rx="0.4" fill="#f59e0b"/>
                    <rect x="14.4" y="11" width="3.8" height="2.8" rx="0.4" fill="#10b981"/>
                    <rect x="18.6" y="11" width="3.8" height="2.8" rx="0.4" fill="#6366f1"/>
                    <rect x="8.1" y="8" width="3.8" height="2.8" rx="0.4" fill="#f43f5e"/>
                    <rect x="12.3" y="8" width="3.8" height="2.8" rx="0.4" fill="#0284c7"/>
                    <rect x="16.5" y="8" width="3.8" height="2.8" rx="0.4" fill="#fbbf24"/>
                    <path d="M23 14V8H27.5V14H23Z" fill="#f8fafc"/>
                    <rect x="23.8" y="9.2" width="2.8" height="1.4" rx="0.3" fill="#0284c7"/>
                    <line x1="25.2" y1="8" x2="25.2" y2="5" stroke="#f8fafc" stroke-width="1.2" stroke-linecap="round"/>
                    <circle cx="25.2" cy="4.5" r="1" fill="#38bdf8"/>
                </svg>`;
        }

        // Status Badge & Glow Styling
        let radarClass = 'cargo-radar-pulse';
        let statusBadgeHtml = '';

        if (isDelayed) {
            themeColor = '#f43f5e'; // Warning Red
            gradientStyle = 'background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%);';
            radarClass = 'cargo-radar-pulse delayed';
            statusBadgeHtml = `
                <span class="status-pill" style="background: rgba(225, 29, 72, 0.95); color: #ffe4e6; box-shadow: 0 0 10px rgba(225,29,72,0.65);">
                    ⚠ +${delayHours}h DELAY
                </span>`;
        } else if (status === 'DELIVERED') {
            themeColor = '#10b981'; // Success Green
            gradientStyle = 'background: linear-gradient(135deg, #34d399 0%, #059669 100%);';
            radarClass = 'cargo-radar-pulse delivered';
            statusBadgeHtml = `
                <span class="status-pill" style="background: rgba(5, 150, 105, 0.95); color: #ecfdf5; box-shadow: 0 0 10px rgba(16,185,129,0.5);">
                    ✓ DELIVERED
                </span>`;
        } else {
            statusBadgeHtml = `
                <span class="status-pill" style="background: rgba(15, 23, 42, 0.85); color: #38bdf8; border: 1px solid rgba(56,189,248,0.45);">
                    ● ON TIME
                </span>`;
        }

        // Data origin tag (Benchmark vs Live)
        const benchmarkHtml = isBenchmark
            ? `<span style="font-size: 8px; padding: 0.5px 4px; border-radius: 3px; background: rgba(51, 65, 85, 0.9); color: #94a3b8; font-weight: 800; border: 1px solid rgba(148,163,184,0.3);">UAS</span>`
            : `<span style="font-size: 8px; padding: 0.5px 4px; border-radius: 3px; background: rgba(6, 95, 70, 0.9); color: #6ee7b7; font-weight: 800; border: 1px solid rgba(110,231,183,0.35);">LIVE</span>`;

        const html = `
            <div class="cargo-marker-container notranslate">
                <div class="${radarClass}" style="color: ${themeColor};"></div>
                <div class="cargo-icon-badge" style="${gradientStyle} border-color: #ffffff; box-shadow: 0 0 18px ${themeColor}99, 0 4px 14px rgba(0,0,0,0.8), inset 0 1px 2px rgba(255,255,255,0.7), inset 0 -2px 4px rgba(0,0,0,0.4);">
                    ${svgGraphic}
                </div>
                <div class="cargo-tag-pill" style="border-color: ${themeColor}66;">
                    <div class="ct-pill-header">
                        <span class="ct-live-dot" style="color: ${themeColor}; background: ${themeColor};"></span>
                        <span class="shipment-id" style="color: ${themeColor};">${escapeHtml(shipmentNumber)}</span>
                        <span class="ct-speed-badge">${speedText}</span>
                        ${benchmarkHtml}
                    </div>
                    <div class="ct-pill-body">
                        <span class="vehicle-name" title="${escapeHtml(vehicleName)}">${escapeHtml(vehicleName || shipmentNumber)}</span>
                        ${statusBadgeHtml}
                    </div>
                </div>
            </div>
        `;

        return L.divIcon({
            className: 'cargo-premium-marker',
            html: html,
            iconSize: [38, 38],
            iconAnchor: [19, 19],
            popupAnchor: [0, -24],
        });
    };

    /**
     * Generate Tactical Strategic Port Anchor Beacon Icon
     */
    window.createStrategicPortMarker = function (port, options) {
        options = options || {};
        const congestion = String(port.congestion_level || options.congestion || 'LOW').toUpperCase();
        const isHub = Boolean(port.is_strategic_hub || options.isHub);
        const name = port.name || options.name || '';
        const code = port.unlocode || options.code || '';

        let themeColor = '#10b981'; // Green for normal / low congestion
        let gradientStyle = 'background: linear-gradient(135deg, #34d399 0%, #059669 100%);';

        if (congestion === 'HIGH') {
            themeColor = '#f43f5e'; // Red alert for high congestion
            gradientStyle = 'background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%);';
        } else if (congestion === 'MODERATE' || isHub) {
            themeColor = '#0ea5e9'; // Cyan for strategic ocean hub
            gradientStyle = 'background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);';
        }

        const size = isHub ? 26 : 22;
        const iconSize = isHub ? 13 : 11;

        // Tactical Anchor SVG Vector
        const anchorSvg = `
            <svg viewBox="0 0 24 24" width="${iconSize}" height="${iconSize}" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="5" r="2.2" stroke-width="1.8"/>
                <line x1="12" y1="7.2" x2="12" y2="19"/>
                <line x1="7" y1="10" x2="17" y2="10" stroke-width="1.8"/>
                <path d="M5 14C5 18 8 20 12 20C16 20 19 18 19 14"/>
                <path d="M3.5 13L5 14.2L6.5 13"/>
                <path d="M17.5 13L19 14.2L20.5 13"/>
            </svg>
        `;

        const html = `
            <div class="cargo-port-beacon notranslate" title="${escapeHtml(code)} • ${escapeHtml(name)}">
                <div class="cargo-port-sonar" style="color: ${themeColor};"></div>
                <div class="cargo-port-pin" style="${gradientStyle} width:${size}px; height:${size}px; box-shadow: 0 0 12px ${themeColor}aa, 0 3px 8px rgba(0,0,0,0.7);">
                    ${anchorSvg}
                </div>
            </div>
        `;

        return L.divIcon({
            className: 'cargo-port-divicon',
            html: html,
            iconSize: [size, size],
            iconAnchor: [size / 2, size / 2],
            popupAnchor: [0, -size / 2 - 4],
        });
    };

    /**
     * Upgraded General Beacon Marker (for weather hubs and checkpoints)
     */
    window.cargoMarkerIcon = function (color, pulse, size) {
        color = color || '#38bdf8';
        size = size || 14;
        const ring = pulse
            ? `<span style="position:absolute;inset:-6px;border-radius:9999px;border:2px solid ${color};opacity:0.65;animation:ctPulseRadar 1.8s infinite;"></span>`
            : '';

        return L.divIcon({
            className: 'cargo-custom-marker',
            html: `<div style="position:relative;width:${size}px;height:${size}px;display:flex;align-items:center;justify-content:center;transform:translate(-50%,-50%);">
                ${ring}
                <span style="width:${size}px;height:${size}px;border-radius:9999px;background:linear-gradient(135deg, ${color}dd, ${color});border:1.8px solid #ffffff;box-shadow:0 0 12px ${color}, 0 2px 6px rgba(0,0,0,0.6);display:block;"></span>
            </div>`,
            iconSize: [size, size],
            iconAnchor: [0, 0],
            popupAnchor: [0, -size / 2 - 4],
        });
    };

    /**
     * Generate Dual-Layer Laser-Glow Corridors (Aura Glow + Sharp Core Laser)
     */
    window.createDualLayerPolyline = function (waypoints, options) {
        options = options || {};
        const status = (options.status || 'IN_TRANSIT').toUpperCase();
        const isDelayed = Boolean(options.isDelayed || options.is_delayed);
        const mode = (options.mode || 'SEA').toUpperCase();

        let coreColor = '#38bdf8'; // Ocean Blue
        let glowClass = 'cargotrace-glow-line';
        let isDashed = status !== 'DELIVERED';
        let dashPattern = mode === 'LAND' ? '5, 5' : (mode === 'AIR' ? '12, 6' : '7, 5');

        if (isDelayed) {
            coreColor = '#f43f5e'; // Warning Rose Red
            glowClass = 'cargotrace-glow-delayed';
        } else if (status === 'DELIVERED') {
            coreColor = '#10b981'; // Emerald Green
            glowClass = 'cargotrace-glow-delivered';
            isDashed = false;
        } else if (mode === 'LAND' || mode === 'TRUCK' || mode === 'SORTING') {
            coreColor = '#f59e0b'; // Amber Gold
        } else if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            coreColor = '#c084fc'; // Purple Violet
        }

        // Layer 1: Diffuse Ambient Neon Glow (Thick aura)
        const glowLine = L.polyline(waypoints, {
            color: coreColor,
            weight: isDelayed ? 9 : 7,
            opacity: isDelayed ? 0.38 : 0.28,
            lineCap: 'round',
            lineJoin: 'round',
            className: glowClass,
            interactive: false,
        });

        // Layer 2: Core Razor Laser Beam (Crisp, defined line)
        const coreLine = L.polyline(waypoints, {
            color: coreColor,
            weight: 3,
            opacity: 0.95,
            dashArray: isDashed ? dashPattern : null,
            lineCap: 'round',
            lineJoin: 'round',
            className: 'cargotrace-core-line',
            interactive: true,
        });

        return [glowLine, coreLine];
    };

    /**
     * Create Basemap TileLayer or LayerGroup (handling Satellite + Road/Building Overlays)
     */
    function createBasemapLayer(key) {
        const bm = window.CargoTraceBasemaps[key] || window.CargoTraceBasemaps.satelliteHybrid || window.CargoTraceBasemaps.esriOcean;
        const baseLayer = L.tileLayer(bm.url, bm.options);
        if (Array.isArray(bm.overlays) && bm.overlays.length > 0) {
            const layers = [baseLayer];
            bm.overlays.forEach((ov) => {
                layers.push(L.tileLayer(ov.url, ov.options));
            });
            return L.layerGroup(layers);
        }
        return baseLayer;
    }

    /**
     * Initialize World Map with Clean Multi-Layer Real-World Basemaps & Basemap Selector
     */
    window.initCargoTraceMap = function (containerId, options) {
        options = options || {};
        const center = options.center || [18, 52];
        const zoom = options.zoom || 2;
        const minZoom = options.minZoom || 2;
        const maxZoom = options.maxZoom || 19;
        let defaultBasemapKey = options.defaultBasemap || 'esriOcean';
        if (defaultBasemapKey === 'esriOcean' && document.documentElement.classList.contains('light')) {
            defaultBasemapKey = 'osm';
        }

        window.CargoTraceActiveMaps = window.CargoTraceActiveMaps || [];

        const map = L.map(containerId, {
            center: center,
            zoom: zoom,
            minZoom: minZoom,
            maxZoom: maxZoom,
            worldCopyJump: false,
            zoomControl: false,
            scrollWheelZoom: true,
            wheelPxPerZoomLevel: 100,
            zoomDelta: 0.5,
            zoomSnap: 0.5,
            doubleClickZoom: true,
            boxZoom: true,
            dragging: true,
            touchZoom: true,
            inertia: true,
            inertiaDeceleration: 3000,
            inertiaMaxSpeed: 1600,
            easeLinearity: 0.2,
        });

        let activeBasemapKey = defaultBasemapKey;
        let currentTileLayer = createBasemapLayer(defaultBasemapKey).addTo(map);

        function switchBasemap(key) {
            if (!window.CargoTraceBasemaps[key]) return;
            activeBasemapKey = key;
            if (currentTileLayer) {
                map.removeLayer(currentTileLayer);
            }
            currentTileLayer = createBasemapLayer(key).addTo(map);

            const container = map.getContainer().querySelector('.cargotrace-basemap-control');
            if (container) {
                container.querySelectorAll('.cargotrace-basemap-btn').forEach((b) => {
                    b.classList.toggle('active', b.getAttribute('data-key') === key);
                });
            }
        }

        // Automatic seamless transition: If user zooms past level 12 on Ocean, switch to Satellite Hybrid or OSM
        map.on('zoomend', () => {
            if (activeBasemapKey === 'esriOcean' && map.getZoom() > 12) {
                const preferred = document.documentElement.classList.contains('light') ? 'osm' : 'satelliteHybrid';
                switchBasemap(preferred);
            }
        });

        // Sleek Navigation Toolbar (Top-Left: Zoom In, Zoom Out, Global Reset, Focus Indonesia)
        const NavToolbarControl = L.Control.extend({
            options: { position: 'topleft' },
            onAdd: function () {
                const container = L.DomUtil.create('div', 'cargotrace-nav-toolbar notranslate');
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                container.innerHTML = `
                    <button type="button" class="cargotrace-nav-btn" data-nav="in" title="Perbesar Peta (Zoom In)">➕</button>
                    <button type="button" class="cargotrace-nav-btn" data-nav="out" title="Perkecil Peta (Zoom Out)">➖</button>
                    <button type="button" class="cargotrace-nav-btn" data-nav="reset" title="Tampilan Global Seluruh Bumi">🌐</button>
                    <button type="button" class="cargotrace-nav-btn" data-nav="id" title="Fokuskan ke Kepulauan Indonesia (Selat Malaka & Jawa)">🇮🇩</button>
                `;

                container.querySelector('[data-nav="in"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.zoomIn(0.5);
                });
                container.querySelector('[data-nav="out"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.zoomOut(0.5);
                });
                container.querySelector('[data-nav="reset"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.flyTo(center, zoom, { duration: 1.0 });
                });
                container.querySelector('[data-nav="id"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.flyTo([-2.5, 118], 5, { duration: 1.2 });
                });

                return container;
            },
        });
        new NavToolbarControl().addTo(map);

        // Optional Basemap Switcher Control in top-right
        const BasemapControl = L.Control.extend({
            options: { position: 'topright' },
            onAdd: function () {
                const container = L.DomUtil.create('div', 'cargotrace-basemap-control notranslate');
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                const keys = Object.keys(window.CargoTraceBasemaps);
                keys.forEach((key) => {
                    const bm = window.CargoTraceBasemaps[key];
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.setAttribute('data-key', key);
                    btn.className = 'cargotrace-basemap-btn' + (key === defaultBasemapKey ? ' active' : '');
                    btn.textContent = bm.shortName || bm.name;
                    btn.title = bm.name;

                    btn.addEventListener('click', () => {
                        switchBasemap(key);
                    });

                    container.appendChild(btn);
                });

                return container;
            },
        });

        new BasemapControl().addTo(map);

        // Real-Time Zoom & Cadastral Detail Level Indicator (Bottom-Left)
        const ZoomDetailControl = L.Control.extend({
            options: { position: 'bottomleft' },
            onAdd: function () {
                const container = L.DomUtil.create('div', 'cargotrace-zoom-hud notranslate');
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                function updateHud() {
                    const z = map.getZoom();
                    let desc = 'Tampilan Global / Samudera';
                    let isHighDetail = false;

                    if (z >= 18) {
                        desc = '🏡 DETAIL MAKSIMAL: Tampak Rumah, Gedung, Gang & Dermaga';
                        isHighDetail = true;
                    } else if (z >= 15) {
                        desc = '🛣️ Tampilan Jalan, Gang & Kompleks Pergudangan';
                    } else if (z >= 11) {
                        desc = '🏙️ Tampilan Kota & Area Dermaga Pelabuhan';
                    } else if (z >= 6) {
                        desc = '🗺️ Tampilan Wilayah / Kepulauan';
                    }

                    container.className = 'cargotrace-zoom-hud notranslate' + (isHighDetail ? ' high-detail' : '');
                    container.innerHTML = `
                        <span class="zoom-pill">Zoom ${z.toFixed ? z.toFixed(1) : z}x</span>
                        <span class="zoom-detail-tag">${desc}</span>
                        <button type="button" class="cargotrace-quick-focus-btn" title="Klik untuk terbang ke Pelabuhan Tanjung Priok & lihat detail dermaga serta jalan nyata (Zoom 18x)">
                            📍 Uji Zoom 18x (Priok)
                        </button>
                    `;

                    const btn = container.querySelector('.cargotrace-quick-focus-btn');
                    if (btn) {
                        btn.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            if (activeBasemapKey === 'esriOcean') {
                                switchBasemap('satelliteHybrid');
                            }
                            map.flyTo([-6.1018, 106.8833], 18, { duration: 1.5 });
                        });
                    }
                }

                map.on('zoomend', updateHud);
                updateHud();
                return container;
            },
        });

        new ZoomDetailControl().addTo(map);

        const mapApi = {
            map: map,
            getTileLayer: () => currentTileLayer,
            setBasemap: switchBasemap,
            getActiveBasemap: () => activeBasemapKey,
        };

        window.CargoTraceActiveMaps.push(mapApi);

        return mapApi;
    };

    /**
     * Switch all active map instances to match Dark/Light theme
     */
    window.switchAllMapsTheme = function (theme) {
        if (!Array.isArray(window.CargoTraceActiveMaps)) return;
        window.CargoTraceActiveMaps.forEach((instance) => {
            if (theme === 'light') {
                instance.setBasemap('osm');
            } else {
                instance.setBasemap('esriOcean');
            }
        });
    };
})();
