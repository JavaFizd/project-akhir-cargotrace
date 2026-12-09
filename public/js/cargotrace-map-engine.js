/**
 * CargoTrace - Clean & Professional Maritime & Multimodal Map Engine
 * Minimalist vector icons, reliable high-DPI basemaps, external footer controls, and Fullscreen side-panel.
 */

(function () {
    'use strict';

    const EMPTY_TILE = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';

    // 1. High-Reliability Global Tile Basemaps (Verified Google Maps + Esri Ocean, Zero Watermark)
    window.CargoTraceBasemaps = {
        esriDark: {
            name: 'Dark Tactical (Google Maps Dark)',
            shortName: '🌑 Gelap',
            darkFilter: true,
            url: 'https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',
            options: {
                subdomains: ['0', '1', '2', '3'],
                maxZoom: 20,
                maxNativeZoom: 20,
                keepBuffer: 6,
                updateWhenZooming: true,
                errorTileUrl: EMPTY_TILE,
                attribution: '&copy; Google Maps',
            },
        },
        esriStreet: {
            name: 'Peta Jalan & Tata Kota (Google Maps)',
            shortName: '🗺️ Terang',
            darkFilter: false,
            url: 'https://mt{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',
            options: {
                subdomains: ['0', '1', '2', '3'],
                maxZoom: 20,
                maxNativeZoom: 20,
                keepBuffer: 6,
                updateWhenZooming: true,
                errorTileUrl: EMPTY_TILE,
                attribution: '&copy; Google Maps',
            },
        },
        satelliteHybrid: {
            name: 'Satelit HD + Jalan & Rumah (Google Satellite Hybrid)',
            shortName: '🛰️ Satelit',
            darkFilter: false,
            url: 'https://mt{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',
            options: {
                subdomains: ['0', '1', '2', '3'],
                maxZoom: 20,
                maxNativeZoom: 20,
                keepBuffer: 6,
                updateWhenZooming: true,
                errorTileUrl: EMPTY_TILE,
                attribution: '&copy; Google Maps Satellite',
            },
        },
        esriOcean: {
            name: 'Samudera & Jalur Laut (Esri World Ocean)',
            shortName: '🌊 Laut',
            darkFilter: false,
            url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}',
            options: {
                maxZoom: 19,
                maxNativeZoom: 10,
                keepBuffer: 4,
                updateWhenZooming: false,
                errorTileUrl: EMPTY_TILE,
                attribution: '&copy; Esri, GEBCO, NOAA, National Geographic',
            },
            overlays: [
                {
                    url: 'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Reference/MapServer/tile/{z}/{y}/{x}',
                    options: { maxZoom: 19, maxNativeZoom: 10, opacity: 0.85, errorTileUrl: EMPTY_TILE },
                },
            ],
        },
        osm: {
            name: 'Peta Kontur & Wilayah (Google Terrain)',
            shortName: '⛰️ Terrain',
            darkFilter: false,
            url: 'https://mt{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}',
            options: {
                subdomains: ['0', '1', '2', '3'],
                maxZoom: 20,
                maxNativeZoom: 20,
                keepBuffer: 6,
                updateWhenZooming: true,
                errorTileUrl: EMPTY_TILE,
                attribution: '&copy; Google Maps Terrain',
            },
        },
    };

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /**
     * Clean, Simple & Professional Multimodal SVG Pin Marker (Zero visual clutter)
     */
    window.createPremiumMultimodalMarker = function (options) {
        options = options || {};
        const mode = (options.mode || 'SEA').toUpperCase();
        const status = (options.status || 'IN_TRANSIT').toUpperCase();
        const isDelayed = Boolean(options.isDelayed || options.is_delayed);
        const shipmentNumber = options.shipmentNumber || options.shipment_number || '';
        const progressPct = options.progressPct !== undefined && options.progressPct !== null ? Math.round(Number(options.progressPct)) : null;

        let bgColor = '#0284c7'; // Sea Blue
        let svgIcon = '';

        if (mode === 'LAND' || mode === 'TRUCK' || mode === 'SORTING') {
            bgColor = 'linear-gradient(135deg, #D97706 0%, #B45309 100%)'; // Warm Amber Freight Truck
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="5" width="12" height="10" rx="1.5" fill="#FEF3C7" fill-opacity="0.28" stroke="#FFFFFF" stroke-width="1.8"/>
                    <path d="M14 9h4.2l2.3 2.8V15H14V9z" fill="#FDE68A" fill-opacity="0.45" stroke="#FFFFFF" stroke-width="1.8" stroke-linejoin="round"/>
                    <circle cx="7" cy="17.5" r="2.2" fill="#FFFFFF"/>
                    <circle cx="17.5" cy="17.5" r="2.2" fill="#FFFFFF"/>
                </svg>`;
        } else if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            bgColor = 'linear-gradient(135deg, #7C3AED 0%, #5B21B6 100%)'; // Royal Violet Cargo Jet
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="#FFFFFF" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 15.5v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0v5l-8 5v2l8-2.5v5.5l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>`;
        } else {
            bgColor = 'linear-gradient(135deg, #0284C7 0%, #0369A1 100%)'; // Maritime Container Vessel
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12V6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5V12" fill="#BAE6FD" fill-opacity="0.32" stroke="#FFFFFF" stroke-width="1.75"/>
                    <path d="M9 5V2.5h6V5M3 13l9-3 9 3-1.8 6.2A2 2 0 0 1 17.3 20.5H6.7a2 2 0 0 1-1.9-1.3L3 13z" fill="#FFFFFF" fill-opacity="0.22" stroke="#FFFFFF" stroke-width="1.75" stroke-linejoin="round"/>
                    <path d="M12 10v7" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round"/>
                </svg>`;
        }

        if (isDelayed) {
            bgColor = 'linear-gradient(135deg, #E11D48 0%, #9F1239 100%)'; // Alert Crimson
        } else if (status === 'DELIVERED') {
            bgColor = 'linear-gradient(135deg, #059669 0%, #047857 100%)'; // Delivered Emerald
        }

        const pctHtml = progressPct !== null
            ? `<span class="ct-pin-pct">${progressPct}%</span>`
            : '';

        const html = `
            <div class="ct-pin-wrap notranslate" title="${escapeHtml(shipmentNumber)}">
                ${pctHtml}
                <div class="ct-clean-pin" style="background: ${bgColor}; border: 2px solid #E6D2B2; box-shadow: 0 4px 12px rgba(35,37,42,0.34);">
                    ${svgIcon}
                    ${isDelayed ? '<span class="ct-pin-alert-dot"></span>' : ''}
                </div>
            </div>
        `;

        return L.divIcon({
            className: 'cargo-clean-marker',
            html: html,
            iconSize: [34, 42],
            iconAnchor: [17, 28],
            popupAnchor: [0, -28],
        });
    };

    /**
     * Clean Strategic Port Marker
     */
    window.createStrategicPortMarker = function (port, options) {
        options = options || {};
        const isHub = Boolean(options.isHub || port.is_strategic_hub);
        const color = isHub ? '#38bdf8' : '#94a3b8';
        const size = isHub ? 12 : 9;

        return L.divIcon({
            className: 'cargo-port-marker',
            html: `<div class="ct-port-dot notranslate" style="width:${size}px;height:${size}px;background:${color};"></div>`,
            iconSize: [size, size],
            iconAnchor: [size / 2, size / 2],
            popupAnchor: [0, -10],
        });
    };

    const WORLD_BOUNDS = [[-85.0511, -180], [85.0511, 180]];

    function normalizeLng(lng) {
        let n = Number(lng);
        if (!Number.isFinite(n)) return 0;
        while (n > 180) n -= 360;
        while (n < -180) n += 360;
        return n;
    }

    function splitAntimeridianSegments(waypoints) {
        if (!Array.isArray(waypoints) || waypoints.length === 0) return [];
        const pts = waypoints.map((w) => {
            const lat = Array.isArray(w) ? Number(w[0]) : Number(w.lat);
            const lng = normalizeLng(Array.isArray(w) ? w[1] : w.lng);
            return [lat, lng];
        });
        const segments = [[pts[0]]];
        for (let i = 1; i < pts.length; i++) {
            const prev = pts[i - 1];
            const curr = pts[i];
            const diff = curr[1] - prev[1];
            if (Math.abs(diff) > 180) {
                const edgePrev = diff > 0 ? -180 : 180;
                const edgeCurr = diff > 0 ? 180 : -180;
                const span = diff > 0 ? (prev[1] + 180) + (180 - curr[1]) : (180 - prev[1]) + (curr[1] + 180);
                const t = span > 0 ? Math.abs(edgePrev - prev[1]) / span : 0.5;
                const crossLat = prev[0] + (curr[0] - prev[0]) * t;
                segments[segments.length - 1].push([crossLat, edgePrev]);
                segments.push([[crossLat, edgeCurr], curr]);
            } else {
                segments[segments.length - 1].push(curr);
            }
        }
        return segments;
    }

    /**
     * Clean Dual-Layer Route Polyline (Subtle outer line + crisp core path)
     */
    window.createDualLayerPolyline = function (waypoints, options) {
        options = options || {};
        const status = (options.status || 'IN_TRANSIT').toUpperCase();
        const isDelayed = Boolean(options.isDelayed || options.is_delayed);
        const mode = (options.mode || 'SEA').toUpperCase();

        let coreColor = '#38bdf8';
        let isDashed = status !== 'DELIVERED';
        let dashPattern = mode === 'LAND' ? '4, 5' : (mode === 'AIR' ? '8, 6' : '6, 5');

        if (isDelayed) {
            coreColor = '#f43f5e';
        } else if (status === 'DELIVERED') {
            coreColor = '#10b981';
            isDashed = false;
        } else if (mode === 'LAND' || mode === 'TRUCK' || mode === 'SORTING') {
            coreColor = '#f59e0b';
        } else if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            coreColor = '#a855f7';
        }

        const routeSegments = splitAntimeridianSegments(waypoints);

        const glowLine = L.polyline(routeSegments, {
            color: coreColor,
            weight: isDelayed ? 4 : 3,
            opacity: isDelayed ? 0.14 : 0.08,
            lineCap: 'round',
            lineJoin: 'round',
            interactive: false,
        });

        const coreLine = L.polyline(routeSegments, {
            color: coreColor,
            weight: isDelayed ? 2.0 : 1.6,
            opacity: isDelayed ? 0.78 : 0.55,
            dashArray: isDashed ? dashPattern : null,
            lineCap: 'round',
            lineJoin: 'round',
            className: 'cargotrace-core-line',
            interactive: true,
        });

        coreLine.on('mouseover', function () {
            this.setStyle({ weight: 3.4, opacity: 1.0 });
        });
        coreLine.on('mouseout', function () {
            this.setStyle({ weight: isDelayed ? 2.0 : 1.6, opacity: isDelayed ? 0.78 : 0.55 });
        });

        return [glowLine, coreLine];
    };

    function createBasemapLayer(key) {
        const bm = window.CargoTraceBasemaps[key] || window.CargoTraceBasemaps.esriDark;
        const baseOpts = Object.assign({}, bm.options, { noWrap: true, bounds: WORLD_BOUNDS });
        const baseLayer = L.tileLayer(bm.url, baseOpts);
        if (Array.isArray(bm.overlays) && bm.overlays.length > 0) {
            const layers = [baseLayer];
            bm.overlays.forEach((ov) => {
                const ovOpts = Object.assign({}, ov.options, { noWrap: true, bounds: WORLD_BOUNDS });
                layers.push(L.tileLayer(ov.url, ovOpts));
            });
            return L.layerGroup(layers);
        }
        return baseLayer;
    }

    /**
     * Initialize World Map with:
     * - Clean unobstructed canvas (only minimal +/- & Fullscreen button inside)
     * - External Footer Control Bar BELOW the map (basemap switcher, zoom info, focus buttons)
     * - Fullscreen Mode with sleek Side Panel for changing maps & navigating while in fullscreen
     */
    window.initCargoTraceMap = function (containerId, options) {
        options = options || {};
        const center = options.center || [15, 70];
        const maxZoom = options.maxZoom || 19;

        const isLightTheme = document.documentElement.classList.contains('light');
        let defaultBasemapKey = options.defaultBasemap || (isLightTheme ? 'esriStreet' : 'esriDark');
        if (defaultBasemapKey === 'esriOcean' || defaultBasemapKey === 'cartoDark' || defaultBasemapKey === 'cartoVoyager' || defaultBasemapKey === 'esriDark' || defaultBasemapKey === 'esriStreet') {
            defaultBasemapKey = isLightTheme ? 'esriStreet' : 'esriDark';
        }

        window.CargoTraceActiveMaps = window.CargoTraceActiveMaps || [];

        const mapEl = document.getElementById(containerId);
        if (!mapEl) return null;

        const containerWidth = mapEl.clientWidth || mapEl.parentElement?.clientWidth || 1024;
        const fitMinZoom = Math.max(2, Math.ceil(Math.log2(Math.max(containerWidth, 512) / 256) * 4) / 4);
        const minZoom = Math.max(options.minZoom || 2, fitMinZoom);
        const zoom = Math.max(options.zoom || 2, minZoom);

        // Wrap map container cleanly so Fullscreen + Footer Bar work everywhere
        const originalParent = mapEl.parentElement;
        const stageWrapper = document.createElement('div');
        stageWrapper.className = 'cargotrace-map-stage notranslate';
        originalParent.insertBefore(stageWrapper, mapEl);
        stageWrapper.appendChild(mapEl);

        const map = L.map(containerId, {
            center: center,
            zoom: zoom,
            minZoom: minZoom,
            maxZoom: maxZoom,
            maxBounds: [[-85, -180], [85, 180]],
            maxBoundsViscosity: 1.0,
            worldCopyJump: false,
            zoomControl: false,
            scrollWheelZoom: true,
            wheelPxPerZoomLevel: 55,
            wheelDebounceTime: 10,
            zoomDelta: 0.75,
            zoomSnap: 0.25,
            zoomAnimation: true,
            zoomAnimationThreshold: 8,
            fadeAnimation: true,
            markerZoomAnimation: true,
            doubleClickZoom: true,
            boxZoom: true,
            dragging: true,
            touchZoom: true,
            inertia: true,
            inertiaDeceleration: 2200,
            inertiaMaxSpeed: 2200,
            easeLinearity: 0.2,
        });

        let activeBasemapKey = defaultBasemapKey;
        let currentTileLayer = createBasemapLayer(defaultBasemapKey).addTo(map);
        let isFullscreen = false;

        function applyBasemapFilterClass(key) {
            const bm = window.CargoTraceBasemaps[key];
            mapEl.classList.toggle('ct-map-dark-tiles', Boolean(bm && bm.darkFilter));
        }
        applyBasemapFilterClass(defaultBasemapKey);

        // Minimalist Inside-Map Control (Top-Left: Zoom +/- and Fullscreen toggle ONLY)
        const MinimalCornerControl = L.Control.extend({
            options: { position: 'topleft' },
            onAdd: function () {
                const box = L.DomUtil.create('div', 'ct-minimal-corner-ctrl notranslate');
                L.DomEvent.disableClickPropagation(box);
                L.DomEvent.disableScrollPropagation(box);
                box.innerHTML = `
                    <button type="button" class="ct-corner-btn" data-act="in" title="Perbesar (Zoom In)">+</button>
                    <button type="button" class="ct-corner-btn" data-act="out" title="Perkecil (Zoom Out)">−</button>
                    <button type="button" class="ct-corner-btn ct-fs-btn" data-act="fs" title="Tampilan Layar Penuh (Fullscreen)">⛶</button>
                `;
                box.querySelector('[data-act="in"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.setZoom(Math.min(maxZoom, map.getZoom() + 1), { animate: true });
                });
                box.querySelector('[data-act="out"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    map.setZoom(Math.max(minZoom, map.getZoom() - 1), { animate: true });
                });
                box.querySelector('[data-act="fs"]').addEventListener('click', (e) => {
                    e.preventDefault();
                    toggleFullscreen();
                });
                return box;
            },
        });
        new MinimalCornerControl().addTo(map);

        // Build External Footer Control Bar BELOW the map (visible in normal mode)
        const footerBar = document.createElement('div');
        footerBar.className = 'ct-map-footer-bar notranslate';

        // Build Fullscreen Side Panel (visible ONLY when map is in fullscreen mode)
        const fsSidePanel = document.createElement('div');
        fsSidePanel.className = 'ct-fs-side-panel hidden notranslate';

        const basemapKeys = Object.keys(window.CargoTraceBasemaps);

        function buildControlsHtml(isSide) {
            const bmButtons = basemapKeys
                .map((key) => {
                    const bm = window.CargoTraceBasemaps[key];
                    const activeCls = key === activeBasemapKey ? ' active' : '';
                    return `<button type="button" class="ct-bar-btn ct-bm-btn${activeCls}" data-bm="${key}" title="${bm.name}">${bm.shortName}</button>`;
                })
                .join('');

            if (isSide) {
                return `
                    <div class="ct-fs-panel-header">
                        <span>🗺️ Kontrol Peta</span>
                        <button type="button" class="ct-fs-close-btn" data-act="exit-fs" title="Keluar Layar Penuh">✕ Tutup</button>
                    </div>
                    <div class="ct-fs-section-title">Pilih Tampilan Peta</div>
                    <div class="ct-fs-btn-grid">${bmButtons}</div>
                    <div class="ct-fs-section-title">Navigasi Cepat</div>
                    <div class="ct-fs-btn-grid">
                        <button type="button" class="ct-bar-btn" data-nav="reset">🌐 Global</button>
                        <button type="button" class="ct-bar-btn" data-nav="id">🇮🇩 Indonesia</button>
                        <button type="button" class="ct-bar-btn" data-nav="priok">📍 Zoom Priok 18x</button>
                    </div>
                    <div class="ct-fs-zoom-readout">Zoom: <strong class="ct-zoom-val">${map.getZoom().toFixed(1)}x</strong></div>
                `;
            }

            return `
                <div class="ct-footer-group">
                    <span class="ct-footer-label">Peta:</span>
                    ${bmButtons}
                </div>
                <div class="ct-footer-group">
                    <button type="button" class="ct-bar-btn" data-nav="reset" title="Tampilan Global">🌐 Global</button>
                    <button type="button" class="ct-bar-btn" data-nav="id" title="Fokus Indonesia">🇮🇩 Indonesia</button>
                    <button type="button" class="ct-bar-btn" data-nav="priok" title="Uji Zoom Detail Rumah & Dermaga di Tanjung Priok">📍 Detail 18x</button>
                    <button type="button" class="ct-bar-btn ct-bar-btn-accent" data-act="enter-fs" title="Buka Layar Penuh">⛶ Fullscreen</button>
                    <span class="ct-zoom-pill">Zoom <b class="ct-zoom-val">${map.getZoom().toFixed(1)}x</b></span>
                </div>
            `;
        }

        footerBar.innerHTML = buildControlsHtml(false);
        fsSidePanel.innerHTML = buildControlsHtml(true);

        stageWrapper.appendChild(fsSidePanel);
        stageWrapper.appendChild(footerBar);

        function bindControlEvents(rootEl) {
            rootEl.querySelectorAll('[data-bm]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    switchBasemap(btn.getAttribute('data-bm'));
                });
            });
            const resetBtn = rootEl.querySelector('[data-nav="reset"]');
            if (resetBtn) {
                resetBtn.addEventListener('click', () => map.flyTo(center, zoom, { duration: 0.9 }));
            }
            const idBtn = rootEl.querySelector('[data-nav="id"]');
            if (idBtn) {
                idBtn.addEventListener('click', () => map.flyTo([-2.5, 118], 5, { duration: 1.0 }));
            }
            const priokBtn = rootEl.querySelector('[data-nav="priok"]');
            if (priokBtn) {
                priokBtn.addEventListener('click', () => {
                    switchBasemap('satelliteHybrid');
                    map.flyTo([-6.1018, 106.8833], 18, { duration: 1.3 });
                });
            }
            const enterFs = rootEl.querySelector('[data-act="enter-fs"]');
            if (enterFs) enterFs.addEventListener('click', () => toggleFullscreen(true));
            const exitFs = rootEl.querySelector('[data-act="exit-fs"]');
            if (exitFs) exitFs.addEventListener('click', () => toggleFullscreen(false));
        }

        bindControlEvents(footerBar);
        bindControlEvents(fsSidePanel);

        function syncActiveButtons() {
            [footerBar, fsSidePanel].forEach((panel) => {
                panel.querySelectorAll('[data-bm]').forEach((b) => {
                    b.classList.toggle('active', b.getAttribute('data-bm') === activeBasemapKey);
                });
                const zv = panel.querySelector('.ct-zoom-val');
                if (zv) zv.textContent = `${map.getZoom().toFixed(1)}x`;
            });
        }

        function switchBasemap(key) {
            if (!window.CargoTraceBasemaps[key]) return;
            activeBasemapKey = key;
            if (currentTileLayer) {
                map.removeLayer(currentTileLayer);
            }
            currentTileLayer = createBasemapLayer(key).addTo(map);
            applyBasemapFilterClass(key);
            syncActiveButtons();
        }

        const fsPlaceholder = document.createComment('ct-map-fullscreen-placeholder');

        function toggleFullscreen(forceState) {
            isFullscreen = typeof forceState === 'boolean' ? forceState : !isFullscreen;

            if (isFullscreen) {
                if (stageWrapper.parentElement !== document.body) {
                    stageWrapper.parentElement.insertBefore(fsPlaceholder, stageWrapper);
                    document.body.appendChild(stageWrapper);
                }
            } else {
                if (fsPlaceholder.parentElement) {
                    fsPlaceholder.parentElement.insertBefore(stageWrapper, fsPlaceholder);
                    fsPlaceholder.remove();
                }
            }

            stageWrapper.classList.toggle('ct-is-fullscreen', isFullscreen);
            fsSidePanel.classList.toggle('hidden', !isFullscreen);
            footerBar.classList.toggle('hidden', isFullscreen);

            const cornerFsBtn = mapEl.querySelector('.ct-fs-btn');
            if (cornerFsBtn) {
                cornerFsBtn.textContent = isFullscreen ? '✕' : '⛶';
                cornerFsBtn.title = isFullscreen ? 'Keluar Layar Penuh' : 'Tampilan Layar Penuh';
            }

            document.body.style.overflow = isFullscreen ? 'hidden' : '';

            setTimeout(() => {
                map.invalidateSize();
            }, 120);
        }

        // Escape key exits fullscreen
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isFullscreen) {
                toggleFullscreen(false);
            }
        });

        map.on('zoomend', syncActiveButtons);

        const mapApi = {
            map: map,
            getTileLayer: () => currentTileLayer,
            setBasemap: switchBasemap,
            getActiveBasemap: () => activeBasemapKey,
            toggleFullscreen: toggleFullscreen,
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
                instance.setBasemap('esriStreet');
            } else {
                instance.setBasemap('esriDark');
            }
        });
    };

    /**
     * Smoothly animate a cargo marker along its route waypoints in real-time.
     * Pauses automatically if popup is open or marker is removed from map.
     */
    window.animateCargoMarker = function (map, marker, waypoints, options) {
        if (!map || !marker || !Array.isArray(waypoints) || waypoints.length < 2) return;
        options = options || {};
        const status = (options.status || 'IN_TRANSIT').toUpperCase();
        if (status === 'DELIVERED') return;

        const mode = (options.mode || 'SEA').toUpperCase();
        const isDelayed = Boolean(options.isDelayed);
        const seed = Number(options.seed || 1);

        // Precompute cumulative segment lengths for constant-speed interpolation (respecting antimeridian)
        const pts = waypoints.map((w) => [Number(w.lat), normalizeLng(w.lng)]);
        const segLens = [];
        let totalLen = 0;
        for (let i = 0; i < pts.length - 1; i++) {
            const dLat = pts[i + 1][0] - pts[i][0];
            let dLng = pts[i + 1][1] - pts[i][1];
            if (dLng > 180) dLng -= 360;
            if (dLng < -180) dLng += 360;
            const len = Math.sqrt(dLat * dLat + dLng * dLng);
            segLens.push(len);
            totalLen += len;
        }
        if (totalLen <= 0.0001) return;

        // True real-time telemetry pace (ships/trucks take days; planes take hours)
        let speedPerSec = 0.000018; // Sea vessel true real-time crawl
        if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            speedPerSec = 0.00014; // Air cargo faster real-time crawl
        } else if (mode === 'LAND' || mode === 'TRUCK') {
            speedPerSec = 0.000045; // Highway truck steady real-time crawl
        }
        if (isDelayed) {
            speedPerSec *= 0.35;
        }

        // Position marker at exact real-time schedule progress percentage
        const initialPct = options.progressPct !== undefined && options.progressPct !== null
            ? Math.max(0.02, Math.min(0.98, Number(options.progressPct) / 100))
            : (((seed * 0.23) % 0.78) + 0.08);
        let progress = initialPct;
        let lastTime = performance.now();

        function positionAtProgress(p) {
            const targetDist = p * totalLen;
            let acc = 0;
            for (let i = 0; i < segLens.length; i++) {
                const seg = segLens[i];
                if (acc + seg >= targetDist || i === segLens.length - 1) {
                    const localT = seg > 0 ? Math.max(0, Math.min(1, (targetDist - acc) / seg)) : 0;
                    const lat = pts[i][0] + (pts[i + 1][0] - pts[i][0]) * localT;
                    let dLng = pts[i + 1][1] - pts[i][1];
                    if (dLng > 180) dLng -= 360;
                    if (dLng < -180) dLng += 360;
                    const lng = normalizeLng(pts[i][1] + dLng * localT);
                    marker.setLatLng([lat, lng]);
                    break;
                }
                acc += seg;
            }
            const el = marker.getElement();
            if (el) {
                const pctSpan = el.querySelector('.ct-pin-pct');
                if (pctSpan) pctSpan.textContent = `${Math.round(p * 100)}%`;
            }
        }

        positionAtProgress(progress);

        function step(now) {
            if (!map.hasLayer(marker)) return;

            const dt = Math.min(0.25, (now - lastTime) / 1000);
            lastTime = now;

            if (!marker.isPopupOpen()) {
                progress += speedPerSec * dt;
                if (progress > 0.98) progress = 0.02;
                positionAtProgress(progress);
            }

            requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    };
})();
