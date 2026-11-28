@extends('layouts.app')

@section('title', $shipment->shipment_number)

@section('content')
    @php
        $canManage = auth()->user()->isAdmin() || auth()->user()->isOperator();
        $steps = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
        $currentIndex = array_search($shipment->current_status, $steps, true);
    @endphp

    {{-- Top Header & Lifecycle Stepper --}}
    <div class="glass-panel rounded-3xl p-6 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="notranslate font-mono text-2xl font-extrabold text-white sm:text-3xl">{{ $shipment->shipment_number }}</h1>
                    @if ($shipment->isDemoBenchmark())
                        <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/40 bg-sky-500/15 px-3 py-1 text-xs font-bold text-sky-300">
                            📦 Skenario UAS Benchmark
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full border border-emerald-400/40 bg-emerald-500/20 px-3 py-1 text-xs font-bold text-emerald-300">
                            ✨ Live Test Input (Hasil Uji Coba)
                        </span>
                    @endif
                    <x-status-badge :value="$shipment->current_status" />
                    @if ($shipment->is_delayed)
                        <x-status-badge value="DELAYED" />
                    @endif
                </div>
                <p class="mt-1.5 text-sm text-slate-300">
                    Importer: <strong class="text-white">{{ $shipment->customer?->company_name ?? $shipment->customer?->name }}</strong>
                    • Carrier: <strong class="text-sky-300">{{ $shipment->carrier?->name }}</strong>
                    • Ref: <span class="notranslate font-mono text-slate-200">{{ $shipment->reference_number ?? 'N/A' }}</span>
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('shipments.index') }}" class="btn-secondary text-xs">← Back</a>
                @if ($canManage)
                    <form method="POST" action="{{ route('shipments.destroy', $shipment) }}" onsubmit="return confirm('Archive this shipment record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger text-xs">Archive</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- 5-Stage Lifecycle Stepper --}}
        <div class="notranslate grid grid-cols-5 gap-2 pt-2">
            @foreach ($steps as $idx => $stepName)
                @php
                    $completed = $currentIndex !== false && $idx <= $currentIndex;
                @endphp
                <div class="rounded-xl border px-3 py-2 text-center text-[11px] font-bold {{ $completed ? 'border-sky-400/50 bg-sky-500/20 text-sky-200' : 'border-slate-400/15 bg-ocean-950/60 text-slate-500' }}">
                    {{ $idx + 1 }}. {{ $stepName }}
                </div>
            @endforeach
        </div>
    </div>

    {{-- Deterministic ETA Rule Engine + Sea-Lane Route Map --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Deterministic ETA & Delay Card --}}
        <div class="glass-panel rounded-3xl p-6 lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Deterministic ETA & Delay Evaluation</h2>
                @if ($etaEvaluation['delay_severity'])
                    <x-status-badge :value="$etaEvaluation['delay_severity'].' DELAY'" />
                @else
                    <x-status-badge value="ON TIME" />
                @endif
            </div>

            <div class="notranslate grid grid-cols-2 gap-3 text-xs">
                <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3">
                    <p class="text-[10px] uppercase text-slate-400">Expected Arrival (SLA)</p>
                    <p class="mt-1 font-mono font-bold text-white">{{ $shipment->expected_arrival?->format('d M Y H:i') }} UTC</p>
                </div>
                <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3">
                    <p class="text-[10px] uppercase text-slate-400">{{ $etaEvaluation['comparison_label'] }}</p>
                    <p class="mt-1 font-mono font-bold {{ $etaEvaluation['is_delayed'] ? 'text-amber-300' : 'text-emerald-300' }}">
                        {{ \Carbon\Carbon::parse($etaEvaluation['compared_arrival'])->format('d M Y H:i') }} UTC
                    </p>
                </div>
                <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3">
                    <p class="text-[10px] uppercase text-slate-400">Computed Delay</p>
                    <p class="mt-1 text-lg font-extrabold {{ $etaEvaluation['delay_hours'] > 0 ? 'text-rose-300' : 'text-emerald-300' }}">
                        {{ $etaEvaluation['delay_hours'] }} hours
                    </p>
                </div>
                <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3">
                    <p class="text-[10px] uppercase text-slate-400">Active Threshold</p>
                    <p class="mt-1 text-lg font-extrabold text-sky-300">
                        {{ $etaEvaluation['threshold_hours'] }} hours
                        <span class="block text-[10px] font-medium {{ $etaEvaluation['exceeds_threshold'] ? 'text-rose-300' : 'text-slate-400' }}">
                            {{ $etaEvaluation['exceeds_threshold'] ? 'Threshold Breached' : 'Within Threshold' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-sky-400/20 bg-sky-500/10 p-3.5 text-xs leading-relaxed text-slate-200">
                <p class="mb-1 text-[10px] font-bold uppercase tracking-wider text-sky-300">Rule Explanation</p>
                {{ $etaEvaluation['delay_reason'] }}
            </div>

            {{-- Shipment Key Specs --}}
            <div class="notranslate grid grid-cols-3 gap-2 pt-1 text-xs">
                <div class="rounded-xl bg-ocean-950/60 p-2.5">
                    <span class="block text-[10px] text-slate-400">Weight</span>
                    <strong class="text-white">{{ number_format($shipment->weight_kg, 1) }} kg</strong>
                </div>
                <div class="rounded-xl bg-ocean-950/60 p-2.5">
                    <span class="block text-[10px] text-slate-400">Volume</span>
                    <strong class="text-white">{{ number_format($shipment->volume_cbm, 2) }} CBM</strong>
                </div>
                <div class="rounded-xl bg-ocean-950/60 p-2.5">
                    <span class="block text-[10px] text-slate-400">Declared USD</span>
                    <strong class="text-white">${{ number_format($shipment->declared_value_usd, 0) }}</strong>
                </div>
            </div>
        </div>

        {{-- Maritime Sea-Lane Leaflet Route Map --}}
        <div class="glass-panel rounded-3xl p-5 lg:col-span-7 flex flex-col">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-white">Maritime Sea-Lane & Checkpoint Map</h2>
                    <p class="notranslate text-xs text-slate-400">
                        {{ $shipment->originLocation?->code }} ({{ $shipment->originLocation?->name }}) → {{ $shipment->destinationLocation?->code }} ({{ $shipment->destinationLocation?->name }})
                    </p>
                </div>
                <span class="notranslate rounded-lg bg-ocean-950/75 px-2.5 py-1 text-[11px] font-semibold text-sky-300">
                    Current: {{ $shipment->current_location_name }}
                </span>
            </div>
            <div class="notranslate flex-1 overflow-hidden rounded-2xl border border-slate-400/20">
                <div id="shipment-detail-map" class="cargotrace-map h-80 w-full"></div>
            </div>
        </div>
    </div>

    {{-- Admin / Operator Action Panels (Hidden from Customer on UI & Enforced 403 on Backend) --}}
    @if ($canManage)
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- 1. FSM Status Transition --}}
            <div class="glass-panel rounded-3xl p-5">
                <h3 class="mb-3 text-sm font-bold text-white">Advance Lifecycle State (FSM)</h3>
                @if (! empty($allowedNextStatuses))
                    <form method="POST" action="{{ route('shipments.status', $shipment) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="navy-label">Next Allowed Transition</label>
                            <select name="status" class="navy-input text-xs notranslate">
                                @foreach ($allowedNextStatuses as $next)
                                    <option value="{{ $next }}">{{ $shipment->current_status }} → {{ $next }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="navy-label">Mode</label>
                                <select name="transport_mode" class="navy-input text-xs notranslate">
                                    <option value="SEA">SEA</option>
                                    <option value="LAND">LAND</option>
                                    <option value="SORTING">SORTING</option>
                                    <option value="AIR">AIR</option>
                                </select>
                            </div>
                            <div>
                                <label class="navy-label">Vehicle / Vessel</label>
                                <input type="text" name="vehicle_info" placeholder="MV Ever Ace / Truck B-991" class="navy-input text-xs">
                            </div>
                        </div>
                        <div>
                            <label class="navy-label">Milestone Location</label>
                            <select name="location_id" class="navy-input text-xs">
                                <option value="">-- Current / Default --</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">[{{ $loc->code }}] {{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="navy-label">Event Description</label>
                            <input type="text" name="description" placeholder="Gate departure / vessel berth confirmed" class="navy-input text-xs">
                        </div>
                        <button type="submit" class="btn-electric w-full text-xs">Advance Lifecycle Status</button>
                    </form>
                @else
                    <div class="rounded-xl border border-emerald-400/25 bg-emerald-500/10 p-4 text-xs text-emerald-200">
                        Shipment has reached terminal state <strong>DELIVERED</strong>. Lifecycle transitions are locked by FSM integrity rules.
                    </div>
                @endif

                {{-- Update ETA Schedule --}}
                <form method="POST" action="{{ route('shipments.update', $shipment) }}" class="mt-5 space-y-3 border-t border-slate-400/15 pt-4">
                    @csrf
                    @method('PUT')
                    <h4 class="text-xs font-bold uppercase tracking-wider text-sky-300">Update ETA & Threshold</h4>
                    <div>
                        <label class="navy-label">Revised Estimated Arrival</label>
                        <input type="datetime-local" name="estimated_arrival" value="{{ $shipment->estimated_arrival?->format('Y-m-d\TH:i') }}" class="navy-input notranslate text-xs">
                    </div>
                    <div>
                        <label class="navy-label">Delay Threshold (Hours)</label>
                        <input type="number" name="delay_threshold_hours" value="{{ $shipment->delay_threshold_hours }}" min="1" max="168" class="navy-input notranslate text-xs">
                    </div>
                    <button type="submit" class="btn-secondary w-full text-xs">Recalculate ETA Rules</button>
                </form>
            </div>

            {{-- 2. Append-Only Chronological Tracking Event --}}
            <div class="glass-panel rounded-3xl p-5">
                <h3 class="mb-3 text-sm font-bold text-white">Append Multimodal Tracking Event</h3>
                <form method="POST" action="{{ route('shipments.tracking.store', $shipment) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="navy-label">Facility / Port Location *</label>
                        <select name="location_id" class="navy-input text-xs">
                            <option value="">-- Custom Waypoint Below --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}">[{{ $loc->code }}] {{ $loc->name }} ({{ $loc->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="navy-label">Location Name (Required if Custom)</label>
                        <input type="text" name="location_name" placeholder="e.g. Malacca Strait Transit Sector" class="navy-input text-xs">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="navy-label">Transport Mode *</label>
                            <select name="transport_mode" required class="navy-input notranslate text-xs">
                                <option value="LAND">LAND (Trucking)</option>
                                <option value="SORTING">SORTING Hub</option>
                                <option value="SEA" selected>SEA (Vessel)</option>
                                <option value="AIR">AIR Freight</option>
                            </select>
                        </div>
                        <div>
                            <label class="navy-label">Event Time *</label>
                            <input type="datetime-local" name="event_time" value="{{ now()->format('Y-m-d\TH:i') }}" required class="navy-input notranslate text-xs">
                        </div>
                    </div>
                    <div>
                        <label class="navy-label">Vehicle / Voyage Info</label>
                        <input type="text" name="vehicle_info" placeholder="e.g. MV Maersk Honam V.412E" class="navy-input text-xs">
                    </div>
                    <div>
                        <label class="navy-label">Checkpoint Description *</label>
                        <textarea name="description" rows="2" required placeholder="Container cleared outbound sorting / vessel departed anchorage..." class="navy-input text-xs"></textarea>
                    </div>
                    <button type="submit" class="btn-electric w-full text-xs">Append Chronological Event</button>
                </form>
            </div>

            {{-- 3. Report Supply Chain Exception --}}
            <div class="glass-panel rounded-3xl p-5">
                <h3 class="mb-3 text-sm font-bold text-white">Report Supply Chain Exception</h3>
                <form method="POST" action="{{ route('shipments.exceptions.store', $shipment) }}" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="navy-label">Exception Type *</label>
                            <select name="exception_type" required class="navy-input notranslate text-xs">
                                @foreach ($exceptionTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="navy-label">Severity *</label>
                            <select name="severity" required class="navy-input notranslate text-xs">
                                <option value="LOW">LOW</option>
                                <option value="MEDIUM" selected>MEDIUM</option>
                                <option value="HIGH">HIGH</option>
                                <option value="CRITICAL">CRITICAL</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="navy-label">Alert Title *</label>
                        <input type="text" name="title" required placeholder="e.g. Red Line Customs Physical Inspection" class="navy-input text-xs">
                    </div>
                    <div>
                        <label class="navy-label">Detailed Cause *</label>
                        <textarea name="description" rows="2" required placeholder="Explain root cause, affected BL/documents, or port congestion..." class="navy-input text-xs"></textarea>
                    </div>
                    <div>
                        <label class="navy-label">Revised ETA (Optional)</label>
                        <input type="datetime-local" name="revised_estimated_arrival" class="navy-input notranslate text-xs">
                    </div>
                    <button type="submit" class="btn-danger w-full text-xs">Log Exception & Notify Customer</button>
                </form>
            </div>
        </div>
    @endif

    {{-- Append-Only Tracking Timeline + Cargo Manifest & Exceptions --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Chronological Multimodal Timeline --}}
        <div class="glass-panel rounded-3xl p-6 lg:col-span-7">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">Append-Only Multimodal Tracking Timeline</h2>
                    <p class="text-xs text-slate-400">Immutable chronological progression (Land → Sorting → Sea → Customs → Delivery)</p>
                </div>
                <span class="notranslate rounded-lg bg-ocean-950/75 px-2.5 py-1 text-xs font-semibold text-slate-300">{{ $shipment->trackingEvents->count() }} Events</span>
            </div>

            <div class="relative space-y-4 border-l-2 border-sky-500/30 pl-5">
                @forelse ($shipment->trackingEvents->reverse() as $ev)
                    <div class="relative rounded-2xl border p-4 {{ $ev->is_exception ? 'border-rose-400/40 bg-rose-500/10' : 'border-slate-400/15 bg-ocean-950/60' }}">
                        <span class="absolute -left-[27px] top-5 h-3.5 w-3.5 rounded-full border-2 border-ocean-950 {{ $ev->is_exception ? 'bg-rose-400' : 'bg-sky-400' }}"></span>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                @php
                                    $evMode = strtoupper($ev->transport_mode ?? 'SEA');
                                @endphp
                                @if (in_array($evMode, ['LAND', 'TRUCK']))
                                    <span class="inline-flex items-center gap-1 rounded bg-amber-500/20 border border-amber-400/40 px-2 py-0.5 text-[10px] font-bold text-amber-300">
                                        <span>🚛</span> <span>DARAT (Truk)</span>
                                    </span>
                                @elseif (in_array($evMode, ['AIR', 'PLANE', 'FLIGHT']))
                                    <span class="inline-flex items-center gap-1 rounded bg-purple-500/20 border border-purple-400/40 px-2 py-0.5 text-[10px] font-bold text-purple-300">
                                        <span>✈️</span> <span>UDARA (Pesawat)</span>
                                    </span>
                                @elseif ($evMode === 'SORTING')
                                    <span class="inline-flex items-center gap-1 rounded bg-blue-500/20 border border-blue-400/40 px-2 py-0.5 text-[10px] font-bold text-blue-300">
                                        <span>🏢</span> <span>HUB SORTIR</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded bg-sky-500/20 border border-sky-400/40 px-2 py-0.5 text-[10px] font-bold text-sky-300">
                                        <span>🚢</span> <span>LAUT (Kapal)</span>
                                    </span>
                                @endif
                                <x-status-badge :value="$ev->status_snapshot" />
                                @if ($ev->is_exception)
                                    <span class="rounded bg-rose-500/25 px-2 py-0.5 text-[10px] font-bold text-rose-200">EXCEPTION</span>
                                @endif
                            </div>
                            <span class="notranslate font-mono text-[11px] text-slate-400">{{ $ev->event_time?->format('Y-m-d H:i') }} UTC</span>
                        </div>

                        <p class="mt-2 text-sm font-bold text-white">{{ $ev->location_name }}</p>
                        @if ($ev->vehicle_info)
                            <div class="mt-1 inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-ocean-950/80 px-2.5 py-1 text-xs font-semibold text-slate-200">
                                <span class="text-sky-400">
                                    @if (in_array($evMode, ['LAND', 'TRUCK'])) 🚛 @elseif (in_array($evMode, ['AIR', 'PLANE', 'FLIGHT'])) ✈️ @else 🚢 @endif
                                </span>
                                <span>Armada/Kendaraan: <strong class="text-white">{{ $ev->vehicle_info }}</strong></span>
                            </div>
                        @endif
                        <p class="mt-1 text-xs leading-relaxed text-slate-300">{{ $ev->description }}</p>
                        <p class="mt-2 text-[10px] text-slate-500">Recorded by {{ $ev->recorder?->name ?? 'System' }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No tracking events logged yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Exceptions History & Cargo Manifest Items --}}
        <div class="space-y-6 lg:col-span-5">
            {{-- Exceptions Panel --}}
            <div class="glass-panel rounded-3xl p-6">
                <h2 class="mb-4 text-base font-bold text-white">Shipment Exceptions ({{ $shipment->exceptions->count() }})</h2>
                <div class="space-y-3">
                    @forelse ($shipment->exceptions as $exc)
                        <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/65 p-4 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="notranslate text-xs font-bold text-amber-300">{{ $exc->exception_type }}</span>
                                <div class="flex items-center gap-1.5">
                                    <x-status-badge :value="$exc->severity" />
                                    <x-status-badge :value="$exc->status" />
                                </div>
                            </div>
                            <p class="text-sm font-bold text-white">{{ $exc->title }}</p>
                            <p class="text-xs text-slate-300">{{ $exc->description }}</p>
                            @if ($exc->resolution_notes)
                                <p class="rounded-lg bg-emerald-500/10 p-2 text-xs text-emerald-200">Resolution: {{ $exc->resolution_notes }}</p>
                            @endif
                            <p class="notranslate text-[10px] text-slate-400">
                                Detected: {{ $exc->detected_at?->format('Y-m-d H:i') }}
                                @if ($exc->resolved_at)
                                    • Resolved: {{ $exc->resolved_at->format('Y-m-d H:i') }}
                                @endif
                            </p>

                            @if ($canManage && $exc->status !== 'RESOLVED')
                                <form method="POST" action="{{ route('exceptions.update', $exc) }}" class="mt-2 space-y-2 border-t border-slate-400/15 pt-2.5">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex gap-2">
                                        <select name="status" class="navy-input py-1.5 text-xs notranslate">
                                            @if ($exc->status === 'OPEN')
                                                <option value="INVESTIGATING">INVESTIGATING</option>
                                                <option value="RESOLVED">RESOLVED</option>
                                            @else
                                                <option value="RESOLVED">RESOLVED</option>
                                            @endif
                                        </select>
                                        <button type="submit" class="btn-electric px-3 py-1.5 text-xs">Update</button>
                                    </div>
                                    <input type="text" name="resolution_notes" placeholder="Resolution / clearance notes..." class="navy-input py-1.5 text-xs">
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No exceptions recorded for this shipment.</p>
                    @endforelse
                </div>
            </div>

            {{-- Cargo Manifest Line Items --}}
            <div class="glass-panel rounded-3xl p-6">
                <h2 class="mb-4 text-base font-bold text-white">Cargo Manifest Items ({{ $shipment->items->count() }})</h2>
                <div class="space-y-2.5">
                    @forelse ($shipment->items as $item)
                        <div class="rounded-xl border border-slate-400/15 bg-ocean-950/60 p-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-white">{{ $item->name }}</p>
                                <p class="notranslate text-[10px] text-slate-400">
                                    SKU: {{ $item->sku ?? '-' }} • HS: {{ $item->hs_code ?? '-' }}
                                </p>
                            </div>
                            <div class="notranslate text-right text-xs">
                                <strong class="text-sky-300">{{ number_format($item->quantity) }} {{ $item->unit }}</strong>
                                <p class="text-[10px] text-slate-400">${{ number_format($item->unit_value_usd, 0) }}/unit</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No itemized manifest rows added.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@php
    $trackingMarkerPayload = $shipment->trackingEvents->map(static fn ($ev): array => [
        'lat' => $ev->latitude,
        'lng' => $ev->longitude,
        'name' => $ev->location_name,
        'mode' => $ev->transport_mode,
        'vehicle' => $ev->vehicle_info,
        'time' => $ev->event_time?->format('d M Y H:i'),
        'is_exception' => $ev->is_exception,
    ])->values();
@endphp
<script>
    const shipmentWaypoints = @json($waypoints);
    const trackingMarkers = @json($trackingMarkerPayload);

    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Map with High-Definition Satellite + Street/House Overlay
        const mapInit = window.initCargoTraceMap('shipment-detail-map', {
            defaultBasemap: 'satelliteHybrid',
        });
        const map = mapInit.map;

        const boundsPoints = [];

        // Dual-Layer Laser-Glow Corridor
        if (Array.isArray(shipmentWaypoints) && shipmentWaypoints.length >= 2) {
            const [glowLine, coreLine] = window.createDualLayerPolyline(shipmentWaypoints, {
                status: '{{ $shipment->current_status }}',
                isDelayed: {{ $shipment->is_delayed ? 'true' : 'false' }},
                mode: '{{ $shipment->carrier?->mode ?? "SEA" }}',
            });
            glowLine.addTo(map);
            coreLine.addTo(map);
            shipmentWaypoints.forEach((pt) => boundsPoints.push(pt));
        }

        trackingMarkers.forEach((m, index) => {
            if (!m.lat && !m.lng) return;
            const isLatest = index === trackingMarkers.length - 1;
            
            let marker;
            if (isLatest) {
                marker = L.marker([m.lat, m.lng], {
                    icon: window.createPremiumMultimodalMarker({
                        mode: m.mode || 'SEA',
                        status: '{{ $shipment->current_status }}',
                        isDelayed: Boolean(m.is_exception || {{ $shipment->is_delayed ? 'true' : 'false' }}),
                        delayHours: {{ $shipment->delay_hours ?? 0 }},
                        shipmentNumber: '{{ $shipment->shipment_number }}',
                        vehicleName: m.vehicle || '{{ $shipment->carrier?->name }}',
                        isBenchmark: {{ $shipment->isDemoBenchmark() ? 'true' : 'false' }},
                    }),
                }).addTo(map);
            } else {
                const color = m.is_exception ? '#f43f5e' : '#10b981';
                marker = L.marker([m.lat, m.lng], {
                    icon: L.divIcon({
                        className: 'cargo-milestone-marker',
                        html: `<div style="width:12px;height:12px;border-radius:9999px;background:${color};border:2px solid #ffffff;box-shadow:0 0 8px ${color};"></div>`,
                        iconSize: [12, 12],
                        iconAnchor: [6, 6],
                    }),
                }).addTo(map);
            }

            marker.bindPopup(`
                <div class="notranslate text-xs space-y-1.5 p-1 min-w-[210px]">
                    <div class="flex items-center justify-between">
                        <strong class="text-white">${escapeHtml(m.name)}</strong>
                        ${isLatest ? '<span class="text-[9px] px-1.5 py-0.5 rounded bg-sky-500/20 text-sky-300 font-bold">POSISI KINI</span>' : ''}
                    </div>
                    <p class="text-sky-300 font-medium">${escapeHtml(m.mode)} ${m.vehicle ? '• ' + escapeHtml(m.vehicle) : ''}</p>
                    <p class="text-slate-400 text-[11px]">${escapeHtml(m.time)}</p>
                </div>
            `);
            boundsPoints.push([m.lat, m.lng]);
        });

        if (boundsPoints.length > 0) {
            map.fitBounds(boundsPoints, { padding: [32, 32], maxZoom: 7 });
        } else {
            map.setView([0, 60], 2);
        }
    });
</script>
@endpush
