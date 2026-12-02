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
            bgColor = '#d97706'; // Amber Truck
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 17h4V5H2v12h3"/>
                    <path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5"/>
                    <path d="M14 17h1"/>
                    <circle cx="7.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="17.5" r="2.5"/>
                </svg>`;
        } else if (mode === 'AIR' || mode === 'PLANE' || mode === 'FLIGHT') {
            bgColor = '#7c3aed'; // Violet Plane
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="#ffffff" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>`;
        } else {
            bgColor = '#0284c7'; // Ocean Ship
            svgIcon = `
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                    <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                    <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                    <path d="M12 10v4"/>
                    <path d="M12 2v3"/>
                </svg>`;
        }

        if (isDelayed) {
            bgColor = '#e11d48'; // Alert Rose
        } else if (status === 'DELIVERED') {
            bgColor = '#059669'; // Delivered Emerald
        }

        const pctHtml = progressPct !== null
            ? `<span class="ct-pin-pct">${progressPct}%</span>`
            : '';

        const html = `
            <div class="ct-pin-wrap notranslate" title="${escapeHtml(shipmentNumber)}">
                ${pctHtml}
                <div class="ct-clean-pin" style="background: ${bgColor};">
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

        const glowLine = L.polyline(waypoints, {
            color: coreColor,
            weight: isDelayed ? 4 : 3,
            opacity: isDelayed ? 0.14 : 0.08,
            lineCap: 'round',
            lineJoin: 'round',
            interactive: false,
        });

        const coreLine = L.polyline(waypoints, {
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
     * Initialize World Map with:
     * - Clean unobstructed canvas (only minimal +/- & Fullscreen button inside)
     * - External Footer Control Bar BELOW the map (basemap switcher, zoom info, focus buttons)
     * - Fullscreen Mode with sleek Side Panel for changing maps & navigating while in fullscreen
     */
    window.initCargoTraceMap = function (containerId, options) {
        options = options || {};
        const center = options.center || [15, 70];
        const zoom = options.zoom || 2;
        const minZoom = options.minZoom || 2;
        const maxZoom = options.maxZoom || 19;

        const isLightTheme = document.documentElement.classList.contains('light');
        let defaultBasemapKey = options.defaultBasemap || (isLightTheme ? 'esriStreet' : 'esriDark');
        if (defaultBasemapKey === 'esriOcean' || defaultBasemapKey === 'cartoDark' || defaultBasemapKey === 'cartoVoyager' || defaultBasemapKey === 'esriDark' || defaultBasemapKey === 'esriStreet') {
            defaultBasemapKey = isLightTheme ? 'esriStreet' : 'esriDark';
        }

        window.CargoTraceActiveMaps = window.CargoTraceActiveMaps || [];

        const mapEl = document.getElementById(containerId);
        if (!mapEl) return null;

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

        // Precompute cumulative segment lengths for constant-speed interpolation
        const pts = waypoints.map((w) => [Number(w.lat), Number(w.lng)]);
        const segLens = [];
        let totalLen = 0;
        for (let i = 0; i < pts.length - 1; i++) {
            const dLat = pts[i + 1][0] - pts[i][0];
            const dLng = pts[i + 1][1] - pts[i][1];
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
                    const lng = pts[i][1] + (pts[i + 1][1] - pts[i][1]) * localT;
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
