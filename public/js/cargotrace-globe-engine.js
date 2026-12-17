/**
 * CargoTrace - Ultra-High-Definition (HD) 3D Interactive World Globe Engine
 * Enterprise-Grade Satellite & Maritime Telemetry Visualization (Globe.gl + Three.js WebGL)
 */

(function () {
    'use strict';

    // High-Definition Texture CDN Endpoints
    const TEXTURES = {
        earthNight: 'https://unpkg.com/three-globe/example/img/earth-night.jpg',
        earthDay: 'https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg',
        topology: 'https://unpkg.com/three-globe/example/img/earth-topology.png',
        water: 'https://unpkg.com/three-globe/example/img/earth-water.png',
        space: 'https://unpkg.com/three-globe/example/img/night-sky.png',
    };

    window.CargoTraceGlobeEngine = {
        instances: {},

        /**
         * Initialize an Ultra-HD 3D Interactive Earth Globe
         */
        init: function (containerId, options) {
            options = options || {};
            const container = document.getElementById(containerId);
            if (!container) return null;

            const height = options.height || container.clientHeight || 540;
            const width = options.width || container.clientWidth || container.parentElement?.clientWidth || container.closest('.glass-panel')?.clientWidth || 920;
            const onShipmentClick = options.onShipmentClick || null;

            let globeInstance = null;
            let isDayMode = false;
            let autoRotate = true;

            if (typeof window.Globe === 'function') {
                try {
                    let factory = null;
                    try {
                        factory = window.Globe();
                    } catch (ctorErr) {
                        factory = null;
                    }
                    globeInstance = (typeof factory === 'function')
                        ? factory(container)
                        : new window.Globe(container);

                    globeInstance
                        .width(width)
                        .height(height)
                        .globeImageUrl(TEXTURES.earthDay)
                        .bumpImageUrl(TEXTURES.topology)
                        .backgroundImageUrl(TEXTURES.space)
                        .showGraticules(true)
                        .atmosphereColor('#38bdf8')
                        .atmosphereAltitude(0.22)
                        .showAtmosphere(true);

                    isDayMode = true;

                    // Configure Ultra-HD Ocean Specular Reflection & Terrain Relief
                    if (window.THREE && typeof globeInstance.globeMaterial === 'function') {
                        const globeMat = globeInstance.globeMaterial();
                        if (globeMat) {
                            globeMat.bumpScale = 8;
                            globeMat.shininess = 16;
                            globeMat.specular = new window.THREE.Color('#475569');
                            new window.THREE.TextureLoader().load(TEXTURES.water, (waterTex) => {
                                globeMat.specularMap = waterTex;
                                globeMat.needsUpdate = true;
                            });
                        }
                    }

                    // Configure Retina High-DPI & Film-Grade Tone Mapping
                    const renderer = globeInstance.renderer();
                    if (renderer) {
                        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2.5));
                        renderer.antialias = true;
                        if (window.THREE) {
                            renderer.toneMapping = window.THREE.ACESFilmicToneMapping;
                            renderer.toneMappingExposure = 1.25;
                        }
                    }

                    // Enhance Celestial, Ambient & Horizon Rim Lighting
                    const scene = globeInstance.scene();
                    if (scene && window.THREE) {
                        const ambient = new window.THREE.AmbientLight(0xdbeafe, 0.75);
                        scene.add(ambient);

                        const rimLight = new window.THREE.DirectionalLight(0x38bdf8, 0.95);
                        rimLight.position.set(-1.5, 0.8, -1.2);
                        scene.add(rimLight);

                        const sunLight = new window.THREE.DirectionalLight(0xfff8ee, 1.55);
                        sunLight.position.set(1.6, 0.8, 1.3);
                        scene.add(sunLight);
                    }

                    // Initial Camera View: Centered over Indian Ocean / Maritime Corridor
                    globeInstance.pointOfView({ lat: 12, lng: 85, altitude: 2.3 }, 1200);

                    // Smooth Damped Orbital Controls
                    const controls = globeInstance.controls();
                    if (controls) {
                        controls.autoRotate = true;
                        controls.autoRotateSpeed = 0.55;
                        controls.enableDamping = true;
                        controls.dampingFactor = 0.08;
                        controls.minDistance = 110;
                        controls.maxDistance = 650;
                    }

                    // Resize Observer for flawless fluid scaling
                    const resizeObserver = new ResizeObserver(() => {
                        if (container && globeInstance) {
                            const newWidth = container.clientWidth || container.parentElement?.clientWidth || width;
                            const newHeight = container.clientHeight || height;
                            globeInstance.width(newWidth);
                            globeInstance.height(newHeight);
                        }
                    });
                    resizeObserver.observe(container);
                } catch (e) {
                    console.warn('WebGL Globe initialization fallback:', e);
                    globeInstance = null;
                }
            }

            if (!globeInstance) {
                container.innerHTML = `
                    <div class="flex h-full w-full flex-col items-center justify-center p-6 text-center text-slate-300">
                        <div class="mb-2 text-3xl">🌐</div>
                        <p class="text-sm font-bold text-white">Mode Globe 3D tidak dapat dimuat</p>
                        <p class="mt-1 max-w-md text-xs text-slate-400">Pastikan koneksi internet aktif untuk memuat library WebGL 3D Globe dan akselerasi perangkat keras browser aktif.</p>
                    </div>
                `;
            }

            const manager = {
                containerId: containerId,
                rawGlobe: globeInstance,
                isAutoRotate: autoRotate,
                isDayMode: isDayMode,
                shipmentsData: [],
                portsData: [],

                /**
                 * Update 3D Great-Circle Laser Corridors and Multimodal Fleet Markers
                 */
                updateShipments: function (shipments) {
                    this.shipmentsData = shipments || [];
                    if (!this.rawGlobe) return;

                    const arcs = [];
                    const htmlMarkers = [];
                    const routeBeacons = [];
                    let seaCount = 0;
                    let airCount = 0;
                    let landCount = 0;

                    this.shipmentsData.forEach((s) => {
                        const mode = (s.current?.mode || s.carrier_mode || 'SEA').toUpperCase();
                        const isDelayed = Boolean(s.is_delayed);
                        const status = (s.status || s.current_status || 'IN_TRANSIT').toUpperCase();

                        if (mode === 'AIR') airCount++;
                        else if (mode === 'LAND' || mode === 'TRUCK') landCount++;
                        else seaCount++;

                        // Hyper-Luminescent Futuristic Gradient Arc Palettes (crisp 2-stop corridors)
                        let arcColors = ['#00f2fe', '#0284c7'];
                        let themeColor = '#0ea5e9';
                        let gradientStyle = 'background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);';
                        let speedText = '19.4 kn';
                        let altitude = 0.14;
                        let stroke = 1.05;
                        let animTime = 2600;

                        if (mode === 'AIR') {
                            arcColors = ['#c084fc', '#38bdf8'];
                            themeColor = '#a855f7';
                            gradientStyle = 'background: linear-gradient(135deg, #c084fc 0%, #7e22ce 100%);';
                            speedText = isDelayed ? '410 kts' : (status === 'DELIVERED' ? '0 kts' : '485 kts');
                            altitude = 0.28;
                            stroke = 1.15;
                            animTime = 1600;
                        } else if (mode === 'LAND' || mode === 'TRUCK') {
                            arcColors = ['#fde047', '#f97316'];
                            themeColor = '#f59e0b';
                            gradientStyle = 'background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);';
                            speedText = isDelayed ? '45 km/h' : (status === 'DELIVERED' ? '0 km/h' : '72 km/h');
                            altitude = 0.06;
                            stroke = 0.95;
                            animTime = 2100;
                        } else {
                            speedText = isDelayed ? '14.2 kn' : (status === 'DELIVERED' ? '0.0 kn' : '19.4 kn');
                            altitude = 0.14;
                            stroke = 1.05;
                            animTime = 2600;
                        }

                        if (isDelayed) {
                            arcColors = ['#ff0844', '#ff758c'];
                            themeColor = '#f43f5e';
                            gradientStyle = 'background: linear-gradient(135deg, #fb7185 0%, #e11d48 100%);';
                            stroke = 1.35;
                            animTime = 1300;
                        } else if (status === 'DELIVERED') {
                            arcColors = ['#10b981', '#059669'];
                            themeColor = '#10b981';
                            gradientStyle = 'background: linear-gradient(135deg, #34d399 0%, #059669 100%);';
                        }

                        // Coordinates for 3D Arcs
                        const originLat = Number(s.origin?.lat ?? (Array.isArray(s.waypoints) && s.waypoints[0]?.[0]));
                        const originLng = Number(s.origin?.lng ?? (Array.isArray(s.waypoints) && s.waypoints[0]?.[1]));
                        const destLat = Number(s.destination?.lat ?? (Array.isArray(s.waypoints) && s.waypoints[s.waypoints.length - 1]?.[0]));
                        const destLng = Number(s.destination?.lng ?? (Array.isArray(s.waypoints) && s.waypoints[s.waypoints.length - 1]?.[1]));

                        if (Number.isFinite(originLat) && Number.isFinite(originLng) && Number.isFinite(destLat) && Number.isFinite(destLng) && (originLat !== destLat || originLng !== destLng)) {
                            arcs.push({
                                startLat: originLat,
                                startLng: originLng,
                                endLat: destLat,
                                endLng: destLng,
                                color: arcColors,
                                altitude: altitude,
                                stroke: stroke,
                                animTime: animTime,
                                mode: mode,
                                isDelayed: isDelayed,
                                shipment: s,
                            });

                            // Origin Departure Pulsing Beacon Ring
                            routeBeacons.push({
                                lat: originLat,
                                lng: originLng,
                                color: '#10b981',
                                maxR: 1.1,
                                propSpeed: 1.0,
                                repeatPeriod: 2000,
                            });

                            // Destination Target Pulsing Beacon Ring
                            routeBeacons.push({
                                lat: destLat,
                                lng: destLng,
                                color: mode === 'AIR' ? '#c084fc' : '#38bdf8',
                                maxR: 1.3,
                                propSpeed: 1.2,
                                repeatPeriod: 2200,
                            });
                        }

                        // Current Position for 3D Markers
                        const currentLat = Number(s.current?.lat || s.lat || originLat);
                        const currentLng = Number(s.current?.lng || s.lng || originLng);

                        if (currentLat && currentLng) {
                            let svgIcon = '';
                            if (mode === 'AIR') {
                                svgIcon = `
                                    <svg viewBox="0 0 32 32" width="20" height="20" fill="none" shape-rendering="geometricPrecision">
                                        <path d="M16 2C15.2 2 14.5 3.5 14.5 6V18L13 20V26L15.2 24.5V28.5L16 29.5L16.8 28.5V24.5L19 26V20L17.5 18V6C17.5 3.5 16.8 2 16 2Z" fill="#ffffff"/>
                                        <path d="M15 5C15 4.5 15.5 4 16 4C16.5 4 17 4.5 17 5L17.2 6H14.8L15 5Z" fill="#0284c7"/>
                                        <path d="M14.5 12L2 19V22L14.5 17V12Z" fill="#c084fc"/>
                                        <path d="M17.5 12L30 19V22L17.5 17V12Z" fill="#a855f7"/>
                                        <rect x="6.5" y="15.5" width="2.5" height="4.5" rx="1.2" fill="#e2e8f0"/>
                                        <circle cx="7.7" cy="16" r="0.9" fill="#38bdf8"/>
                                        <rect x="23" y="15.5" width="2.5" height="4.5" rx="1.2" fill="#e2e8f0"/>
                                        <circle cx="24.2" cy="16" r="0.9" fill="#38bdf8"/>
                                        <path d="M14 25L8 28.5V30.5L14.5 27V25Z" fill="#c084fc"/>
                                        <path d="M18 25L24 28.5V30.5L17.5 27V25Z" fill="#7e22ce"/>
                                    </svg>`;
                            } else if (mode === 'LAND' || mode === 'TRUCK') {
                                svgIcon = `
                                    <svg viewBox="0 0 32 32" width="20" height="20" fill="none" shape-rendering="geometricPrecision">
                                        <rect x="2" y="7.5" width="18" height="13" rx="1.2" fill="#f59e0b"/>
                                        <line x1="5.5" y1="8" x2="5.5" y2="20" stroke="#d97706" stroke-width="1"/>
                                        <line x1="9" y1="8" x2="9" y2="20" stroke="#d97706" stroke-width="1"/>
                                        <line x1="12.5" y1="8" x2="12.5" y2="20" stroke="#d97706" stroke-width="1"/>
                                        <line x1="16" y1="8" x2="16" y2="20" stroke="#d97706" stroke-width="1"/>
                                        <rect x="2" y="20.5" width="18" height="2" fill="#334155"/>
                                        <path d="M20 12.5H24L28.5 16V22.5H20V12.5Z" fill="#f8fafc"/>
                                        <path d="M24 13.5L27.5 16H24V13.5Z" fill="#0284c7"/>
                                        <circle cx="5.5" cy="23.5" r="2.5" fill="#0f172a"/>
                                        <circle cx="11.5" cy="23.5" r="2.5" fill="#0f172a"/>
                                        <circle cx="25.5" cy="23.5" r="2.5" fill="#0f172a"/>
                                    </svg>`;
                            } else {
                                svgIcon = `
                                    <svg viewBox="0 0 32 32" width="20" height="20" fill="none" shape-rendering="geometricPrecision">
                                        <path d="M4 22C8 23 18 23 26 22.5L25 24.5H6L4 22Z" fill="#f43f5e"/>
                                        <path d="M2 18.5C5 20.5 10 21.5 16 21.5C22 21.5 26 20.5 29 18.5L30.5 16H3.5L2 18.5Z" fill="#ffffff"/>
                                        <path d="M3.5 16H29.5L28.5 14H5L3.5 16Z" fill="#38bdf8"/>
                                        <rect x="7" y="11" width="3.5" height="2.5" rx="0.4" fill="#38bdf8"/>
                                        <rect x="11.5" y="11" width="3.5" height="2.5" rx="0.4" fill="#f59e0b"/>
                                        <rect x="16" y="11" width="3.5" height="2.5" rx="0.4" fill="#10b981"/>
                                        <path d="M23 14V8H27.5V14H23Z" fill="#f8fafc"/>
                                        <rect x="23.8" y="9.2" width="2.8" height="1.4" rx="0.3" fill="#0284c7"/>
                                        <line x1="25.2" y1="8" x2="25.2" y2="5" stroke="#f8fafc" stroke-width="1.2" stroke-linecap="round"/>
                                    </svg>`;
                            }

                            htmlMarkers.push({
                                lat: currentLat,
                                lng: currentLng,
                                mode: mode,
                                shipment: s,
                                themeColor: themeColor,
                                gradientStyle: gradientStyle,
                                svgIcon: svgIcon,
                                speedText: speedText,
                            });
                        }
                    });

                    this.routeBeacons = routeBeacons;

                    // Update 3D Laser Corridors
                    this.rawGlobe
                        .arcsData(arcs)
                        .arcStartLat((d) => d.startLat)
                        .arcStartLng((d) => d.startLng)
                        .arcEndLat((d) => d.endLat)
                        .arcEndLng((d) => d.endLng)
                        .arcColor((d) => d.color)
                        .arcAltitude((d) => d.altitude)
                        .arcStroke((d) => d.stroke)
                        .arcDashLength(0.55)
                        .arcDashGap(0.25)
                        .arcDashAnimateTime((d) => d.animTime || 2200);

                    // Refresh Combined Rings (Strategic Hubs + Corridor Beacons)
                    this.refreshRings();

                    // Update 3D Multimodal Fleet Markers
                    this.rawGlobe
                        .htmlElementsData(htmlMarkers)
                        .htmlLat((d) => d.lat)
                        .htmlLng((d) => d.lng)
                        .htmlAltitude(0.012)
                        .htmlElement((d) => {
                            const el = document.createElement('div');
                            el.className = 'cargotrace-globe-marker notranslate';
                            el.style.color = d.themeColor;

                            const s = d.shipment;
                            const shipNum = s.shipment_number || s.shipmentNumber || '';
                            const vName = s.current?.vehicle || s.vehicle || s.carrier || shipNum;
                            const statusStr = (s.status || s.current_status || 'IN_TRANSIT').toUpperCase();
                            const isDelay = Boolean(s.is_delayed);

                            el.innerHTML = `
                                <div class="globe-marker-sonar" style="border-color: ${d.themeColor};"></div>
                                <div class="globe-marker-badge" style="${d.gradientStyle} box-shadow: 0 0 16px ${d.themeColor};">
                                    ${d.svgIcon}
                                </div>
                                <div class="globe-marker-hud" style="border-color: ${d.themeColor}aa;">
                                    <div class="globe-hud-top">
                                        <span class="globe-hud-dot" style="background:${d.themeColor};"></span>
                                        <span class="globe-hud-id">${shipNum}</span>
                                        <span class="globe-hud-speed">${d.speedText}</span>
                                    </div>
                                    <div class="globe-hud-name" title="${vName}">• ${vName}</div>
                                </div>
                            `;

                            el.addEventListener('click', () => {
                                if (typeof onShipmentClick === 'function') {
                                    onShipmentClick(s);
                                } else {
                                    manager.focusCoordinates(d.lat, d.lng, 1.45);
                                }
                            });

                            return el;
                        });

                    // Sync HUD Counts
                    const seaEl = document.getElementById('globe-sea-count') || document.getElementById('globe-corridor-sea');
                    const airEl = document.getElementById('globe-air-count') || document.getElementById('globe-corridor-air');
                    const landEl = document.getElementById('globe-land-count') || document.getElementById('globe-corridor-land');
                    if (seaEl) seaEl.textContent = seaCount;
                    if (airEl) airEl.textContent = airCount;
                    if (landEl) landEl.textContent = landCount;
                },

                /**
                 * Update Strategic World Ports with Animated Radar Rings
                 */
                updatePorts: function (ports) {
                    this.portsData = ports || [];
                    if (!this.rawGlobe) return;

                    const hubRings = [];
                    const portPoints = [];

                    this.portsData.forEach((p) => {
                        const isHub = Boolean(p.is_strategic_hub);
                        const congestion = String(p.congestion_level || 'LOW').toUpperCase();
                        let color = '#38bdf8';
                        if (congestion === 'HIGH') color = '#f43f5e';
                        else if (!isHub) color = '#10b981';

                        const lat = Number(p.latitude || p.lat || 0);
                        const lng = Number(p.longitude || p.lng || 0);
                        if (!lat && !lng) return;

                        portPoints.push({
                            lat: lat,
                            lng: lng,
                            color: color,
                            radius: isHub ? 0.55 : 0.35,
                            altitude: isHub ? 0.045 : 0.02,
                            label: `<div style="padding:6px 10px;font-size:11px;background:rgba(3,10,26,0.96);border:1px solid #38bdf8;border-radius:8px;color:#fff;box-shadow:0 6px 20px rgba(0,0,0,0.85);backdrop-filter:blur(8px);">
                                <strong style="font-size:12px;color:#38bdf8;">⚓ ${p.name}</strong> (${p.unlocode})<br>
                                <span style="color:#94a3b8;">Negara: <b style="color:#fff;">${p.country_name || p.country_code}</b></span><br>
                                <span style="color:#94a3b8;">Kepadatan Sandar: <b style="color:${color}">${congestion}</b></span>
                            </div>`,
                        });

                        // Add expanding sonar rings for strategic hubs
                        if (isHub) {
                            hubRings.push({
                                lat: lat,
                                lng: lng,
                                color: color,
                                maxR: congestion === 'HIGH' ? 2.2 : 1.8,
                                propSpeed: congestion === 'HIGH' ? 1.8 : 1.2,
                                repeatPeriod: 2200,
                            });
                        }
                    });

                    // 1. Port Points
                    this.rawGlobe
                        .pointsData(portPoints)
                        .pointLat((d) => d.lat)
                        .pointLng((d) => d.lng)
                        .pointColor((d) => d.color)
                        .pointAltitude((d) => d.altitude)
                        .pointRadius((d) => d.radius)
                        .pointLabel((d) => d.label);

                    // 2. Animated Strategic Sonar Rings & Corridor Beacons
                    this.hubRings = hubRings;
                    this.refreshRings();
                },

                /**
                 * Combined Radar Rings (Strategic Hubs + Corridor Beacons)
                 */
                refreshRings: function () {
                    if (!this.rawGlobe || typeof this.rawGlobe.ringsData !== 'function') return;
                    const combined = [...(this.hubRings || []), ...(this.routeBeacons || [])];
                    this.rawGlobe
                        .ringsData(combined)
                        .ringLat((d) => d.lat)
                        .ringLng((d) => d.lng)
                        .ringColor((d) => (t) => {
                            const alpha = Math.max(0, 1 - Math.pow(t, 0.65));
                            if (d.color === '#f43f5e' || d.color === '#ff0844') return `rgba(244, 63, 94, ${alpha})`;
                            if (d.color === '#10b981') return `rgba(16, 185, 129, ${alpha})`;
                            if (d.color === '#c084fc' || d.color === '#a855f7') return `rgba(192, 132, 252, ${alpha})`;
                            return `rgba(56, 189, 248, ${alpha})`;
                        })
                        .ringMaxRadius((d) => d.maxR || 1.6)
                        .ringPropagationSpeed((d) => d.propSpeed || 1.2)
                        .ringRepeatPeriod((d) => d.repeatPeriod || 2200);
                },

                /**
                 * Toggle between Earth Night City Lights and Earth Day Blue Marble
                 */
                toggleEarthDayNight: function () {
                    if (!this.rawGlobe) return false;
                    this.isDayMode = !this.isDayMode;
                    this.rawGlobe.globeImageUrl(this.isDayMode ? TEXTURES.earthDay : TEXTURES.earthNight);
                    return this.isDayMode;
                },

                /**
                 * Explicitly set Day or Night mode
                 */
                setDayMode: function (isDay) {
                    if (!this.rawGlobe) return false;
                    this.isDayMode = Boolean(isDay);
                    this.rawGlobe.globeImageUrl(this.isDayMode ? TEXTURES.earthDay : TEXTURES.earthNight);
                    const label = document.getElementById('globe-daynight-label');
                    if (label) {
                        label.textContent = this.isDayMode ? 'Siang' : 'Malam';
                    }
                    return this.isDayMode;
                },

                /**
                 * Toggle Auto-Rotation
                 */
                toggleAutoRotate: function () {
                    if (!this.rawGlobe) return false;
                    const controls = this.rawGlobe.controls();
                    if (!controls) return false;
                    this.isAutoRotate = !this.isAutoRotate;
                    controls.autoRotate = this.isAutoRotate;
                    return this.isAutoRotate;
                },

                /**
                 * Smooth Camera Transition
                 */
                focusCoordinates: function (lat, lng, altitude, durationMs) {
                    if (!this.rawGlobe) return;
                    this.rawGlobe.pointOfView({ lat: lat, lng: lng, altitude: altitude || 1.85 }, durationMs || 1200);
                },

                /**
                 * Focus Camera on Indonesia Strategic Hub
                 */
                focusIndonesia: function () {
                    this.focusCoordinates(-2, 108, 1.8, 1400);
                },

                /**
                 * Reset Global Planetary View
                 */
                resetOverview: function () {
                    this.focusCoordinates(12, 85, 2.3, 1200);
                },
            };

            window.CargoTraceGlobeEngine.instances[containerId] = manager;
            return manager;
        },

        get: function (containerId) {
            return window.CargoTraceGlobeEngine.instances[containerId] || null;
        },
    };
})();
