@extends('layouts.app')

@section('title', __('cargotrace.menu_shipments'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_shipments') }}</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/30 bg-sky-500/10 px-3 py-0.5 text-xs font-semibold text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Multimodal Registry
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-300">
                Data pelacakan pengiriman multimodal global (Laut 🚢, Darat 🚛, Udara ✈️) dengan pemisahan skenario benchmark UAS dan uji coba live.
            </p>
        </div>
        @if (auth()->user()->isAdmin() || auth()->user()->isOperator())
            <a href="{{ route('shipments.create') }}" class="btn-electric">+ {{ __('cargotrace.new_shipment') }}</a>
        @endif
    </div>

    {{-- Data Category Filter Tabs: Benchmark UAS vs Live Test --}}
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-700/60 pb-3">
        <a href="{{ route('shipments.index', array_merge(request()->except(['data_type', 'page']), [])) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition {{ !request('data_type') ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 ring-1 ring-sky-400' : 'bg-ocean-950/70 text-slate-300 hover:bg-ocean-900 hover:text-white border border-slate-700/60' }}">
            <span>🌐 Semua Pengiriman</span>
            <span class="rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-extrabold text-white">{{ $counts['all'] ?? 0 }}</span>
        </a>

        <a href="{{ route('shipments.index', array_merge(request()->except(['data_type', 'page']), ['data_type' => 'benchmark'])) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition {{ request('data_type') === 'benchmark' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 ring-1 ring-sky-400' : 'bg-ocean-950/70 text-slate-300 hover:bg-ocean-900 hover:text-white border border-slate-700/60' }}">
            <span>📦 Skenario Bawaan (UAS Benchmark)</span>
            <span class="rounded-full bg-slate-800 border border-sky-400/40 px-2 py-0.5 text-[10px] font-extrabold text-sky-300">{{ $counts['benchmark'] ?? 0 }}</span>
        </a>

        <a href="{{ route('shipments.index', array_merge(request()->except(['data_type', 'page']), ['data_type' => 'live'])) }}"
           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold transition {{ request('data_type') === 'live' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/25 ring-1 ring-emerald-400' : 'bg-ocean-950/70 text-slate-300 hover:bg-ocean-900 hover:text-white border border-slate-700/60' }}">
            <span>✨ Hasil Uji Coba Baru (Live Input)</span>
            <span class="rounded-full bg-slate-800 border border-emerald-400/40 px-2 py-0.5 text-[10px] font-extrabold text-emerald-300">{{ $counts['live'] ?? 0 }}</span>
        </a>
    </div>

    {{-- Multi-Filter & Search Bar --}}
    <form method="GET" action="{{ route('shipments.index') }}" class="glass-panel rounded-3xl p-5">
        @if (request('data_type'))
            <input type="hidden" name="data_type" value="{{ request('data_type') }}">
        @endif

        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
            <div class="sm:col-span-2">
                <label class="navy-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Pengiriman, Customer, Carrier, Kota..." class="navy-input text-xs">
            </div>

            <div>
                <label class="navy-label">Moda Transport</label>
                <select name="mode" class="navy-input text-xs">
                    <option value="">Semua Moda (Laut, Darat, Udara)</option>
                    <option value="SEA" @selected(strtoupper(request('mode')) === 'SEA')>🚢 Kapal Laut (Sea)</option>
                    <option value="LAND" @selected(strtoupper(request('mode')) === 'LAND')>🚛 Truk Box (Land)</option>
                    <option value="AIR" @selected(strtoupper(request('mode')) === 'AIR')>✈️ Pesawat Kargo (Air)</option>
                </select>
            </div>

            <div>
                <label class="navy-label">Status</label>
                <select name="status" class="navy-input text-xs">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Carrier</label>
                <select name="carrier_id" class="navy-input text-xs">
                    <option value="">All Carriers</option>
                    @foreach ($carriers as $carrier)
                        <option value="{{ $carrier->id }}" @selected((string) request('carrier_id') === (string) $carrier->id)>{{ $carrier->name }} ({{ $carrier->mode }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Origin Hub</label>
                <select name="origin_id" class="navy-input text-xs">
                    <option value="">Any Origin</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" @selected((string) request('origin_id') === (string) $loc->id)>{{ $loc->code }} — {{ $loc->country_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Destination</label>
                <select name="destination_id" class="navy-input text-xs">
                    <option value="">Any Destination</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" @selected((string) request('destination_id') === (string) $loc->id)>{{ $loc->code }} — {{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Schedule Health</label>
                <select name="delayed" class="navy-input text-xs">
                    <option value="">All Schedules</option>
                    <option value="1" @selected(request('delayed') === '1')>Delayed Only</option>
                    <option value="0" @selected(request('delayed') === '0')>On-Time Only</option>
                </select>
            </div>

            <div>
                <label class="navy-label">ETA From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="navy-input text-xs">
            </div>

            <div>
                <label class="navy-label">ETA To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="navy-input text-xs">
            </div>

            <div>
                <label class="navy-label">Sort By</label>
                <select name="sort_by" class="navy-input text-xs">
                    <option value="created_at" @selected(request('sort_by', 'created_at') === 'created_at')>Latest Created</option>
                    <option value="expected_arrival" @selected(request('sort_by') === 'expected_arrival')>Expected Arrival</option>
                    <option value="estimated_arrival" @selected(request('sort_by') === 'estimated_arrival')>Estimated Arrival</option>
                    <option value="delay_hours" @selected(request('sort_by') === 'delay_hours')>Delay Hours</option>
                    <option value="shipment_number" @selected(request('sort_by') === 'shipment_number')>Shipment No.</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-electric w-full py-2 text-xs">Apply Filters</button>
                <a href="{{ route('shipments.index') }}" class="btn-secondary py-2 text-xs">Reset</a>
            </div>
        </div>
    </form>

    {{-- Shipments Table --}}
    <div class="glass-panel rounded-3xl p-5">
        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr>
                        <th>Shipment No. & Data Tag</th>
                        <th>Importer / Cargo</th>
                        <th>Carrier & Armada Aktif</th>
                        <th>Origin → Destination</th>
                        <th>Current Location</th>
                        <th>Status</th>
                        <th>ETA / Delay Rule</th>
                        <th>Exc.</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shipments as $ship)
                        @php
                            $isBenchmark = $ship->isDemoBenchmark();
                            $latestEvent = $ship->latestTrackingEvent;
                            $mode = strtoupper($latestEvent?->transport_mode ?? $ship->carrier?->mode ?? 'SEA');
                            $vehicle = $latestEvent?->vehicle_info ?? ($ship->carrier?->name . ' Fleet');
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="notranslate font-mono text-xs font-bold text-sky-300">
                                <div class="flex flex-col gap-1">
                                    <a href="{{ route('shipments.show', $ship) }}" class="text-sm font-extrabold text-sky-300 hover:underline">
                                        {{ $ship->shipment_number }}
                                    </a>
                                    <div class="flex items-center gap-1.5">
                                        @if ($isBenchmark)
                                            <span class="inline-flex items-center gap-1 rounded border border-sky-400/30 bg-sky-500/10 px-2 py-0.5 text-[9.5px] font-bold text-sky-300">
                                                📦 UAS Benchmark
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded border border-emerald-400/40 bg-emerald-500/20 px-2 py-0.5 text-[9.5px] font-bold text-emerald-300">
                                                ✨ Live Test Input
                                            </span>
                                        @endif
                                    </div>
                                    @if ($ship->reference_number)
                                        <p class="text-[10px] font-normal text-slate-400">{{ $ship->reference_number }}</p>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <p class="font-semibold text-white">{{ $ship->customer?->company_name ?? $ship->customer?->name }}</p>
                                <p class="text-[11px] text-slate-300">{{ $ship->cargo_type }}</p>
                                <span class="rounded bg-slate-800/80 px-1.5 py-0.2 text-[9.5px] text-slate-400">{{ $ship->incoterms }}</span>
                            </td>
                            <td class="text-xs">
                                <div class="flex items-start gap-2">
                                    <div class="mt-0.5 text-base shrink-0">
                                        @if (in_array($mode, ['LAND', 'SORTING', 'TRUCK']))
                                            <span title="Darat / Truk Box">🚛</span>
                                        @elseif (in_array($mode, ['AIR', 'PLANE', 'FLIGHT']))
                                            <span title="Udara / Pesawat Kargo">✈️</span>
                                        @else
                                            <span title="Laut / Kapal Kontainer">🚢</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">{{ $vehicle }}</p>
                                        <p class="text-[11px] text-slate-300">{{ $ship->carrier?->name }}</p>
                                        <span class="text-[10px] font-semibold text-sky-400">
                                            @if (in_array($mode, ['LAND', 'SORTING', 'TRUCK']))
                                                Jalur Darat (Truck Freight)
                                            @elseif (in_array($mode, ['AIR', 'PLANE', 'FLIGHT']))
                                                Jalur Udara (Air Cargo)
                                            @else
                                                Jalur Laut (Ocean Vessel)
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="notranslate text-xs">
                                <span class="font-semibold text-white">{{ $ship->originLocation?->code }}</span>
                                <span class="text-sky-400"> → </span>
                                <span class="font-semibold text-white">{{ $ship->destinationLocation?->code }}</span>
                                <p class="text-[10px] text-slate-400">{{ $ship->originLocation?->country_name }} → {{ $ship->destinationLocation?->country_name }}</p>
                            </td>
                            <td class="text-xs text-slate-200">
                                <div class="font-medium text-slate-100">{{ $ship->current_location_name ?? 'Origin Staging' }}</div>
                                @if ($latestEvent)
                                    <p class="text-[10px] text-slate-400 truncate max-w-[160px]">{{ $latestEvent->description }}</p>
                                @endif
                            </td>
                            <td><x-status-badge :value="$ship->current_status" /></td>
                            <td class="notranslate text-xs">
                                @if ($ship->is_delayed)
                                    <span class="font-bold text-rose-300">+{{ $ship->delay_hours }}h ({{ $ship->delay_severity }})</span>
                                @else
                                    <span class="font-semibold text-emerald-300">On Schedule</span>
                                @endif
                                <p class="text-[10px] text-slate-400">Exp: {{ $ship->expected_arrival?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="notranslate text-xs">
                                @if ($ship->open_exceptions_count > 0)
                                    <span class="rounded-full bg-rose-500/20 px-2 py-0.5 font-bold text-rose-300">{{ $ship->open_exceptions_count }}</span>
                                @else
                                    <span class="text-slate-500">0</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('shipments.show', $ship) }}" class="btn-secondary px-3 py-1.5 text-xs">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-sm text-slate-400">
                                Tidak ada pengiriman yang cocok dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $shipments->links() }}
        </div>
    </div>
@endsection
