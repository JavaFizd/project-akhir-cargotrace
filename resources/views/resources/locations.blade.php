@extends('layouts.app')

@section('title', __('cargotrace.menu_locations'))

@section('content')
    <div>
        <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_locations') }}</h1>
        <p class="mt-1 text-xs text-slate-300">Multimodal origin/destination nodes (WAREHOUSE, SORTING_HUB, PORT, CUSTOMS) and World Port Index directory.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="glass-panel rounded-3xl p-5 lg:col-span-6">
            <h2 class="mb-3 text-base font-bold text-white">Multimodal Network Facilities ({{ $locations->count() }})</h2>
            <div class="max-h-96 overflow-y-auto">
                <table class="table-ocean w-full">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Facility</th>
                            <th>Type</th>
                            <th>City / Country</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locations as $loc)
                            <tr>
                                <td class="notranslate font-mono text-xs font-bold text-sky-300">{{ $loc->code }}</td>
                                <td class="text-xs font-semibold text-white">{{ $loc->name }}</td>
                                <td><span class="notranslate rounded bg-ocean-850 px-2 py-0.5 text-[10px] font-semibold text-slate-200">{{ $loc->type }}</span></td>
                                <td class="text-xs text-slate-300">{{ $loc->city }}, {{ $loc->country_name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-panel rounded-3xl p-5 lg:col-span-6">
            <h2 class="mb-3 text-base font-bold text-white">World Port Index Terminals</h2>
            <div class="max-h-96 overflow-y-auto">
                <table class="table-ocean w-full">
                    <thead>
                        <tr>
                            <th>UN/LOCODE</th>
                            <th>Port</th>
                            <th>Country</th>
                            <th>Congestion</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ports as $port)
                            <tr>
                                <td class="notranslate font-mono text-xs font-bold text-sky-300">{{ $port->unlocode }}</td>
                                <td class="text-xs font-semibold text-white">{{ $port->name }}</td>
                                <td class="text-xs text-slate-300">{{ $port->country_name }}</td>
                                <td><x-status-badge :value="$port->congestion_level" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $ports->links() }}</div>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <form method="POST" action="{{ route('locations.store') }}" class="glass-panel rounded-3xl p-6 space-y-3">
                @csrf
                <h2 class="text-base font-bold text-white">Add Multimodal Location</h2>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="code" required placeholder="Code (e.g. IDJKTWH)" class="navy-input notranslate text-xs">
                    <select name="type" required class="navy-input notranslate text-xs">
                        <option value="WAREHOUSE">WAREHOUSE</option>
                        <option value="SORTING_HUB">SORTING_HUB</option>
                        <option value="PORT">PORT</option>
                        <option value="CUSTOMS">CUSTOMS</option>
                    </select>
                    <input type="text" name="name" required placeholder="Facility Name" class="navy-input col-span-2 text-xs">
                    <input type="text" name="city" required placeholder="City" class="navy-input text-xs">
                    <input type="text" name="country_name" required placeholder="Country Name" class="navy-input text-xs">
                    <input type="text" name="country_code" required maxlength="2" placeholder="ISO2 (e.g. ID)" class="navy-input notranslate text-xs">
                    <input type="text" name="timezone" required value="Asia/Jakarta" class="navy-input notranslate text-xs">
                    <input type="number" step="0.0001" name="latitude" required placeholder="Latitude" class="navy-input notranslate text-xs">
                    <input type="number" step="0.0001" name="longitude" required placeholder="Longitude" class="navy-input notranslate text-xs">
                </div>
                <button type="submit" class="btn-electric text-xs">+ Save Location</button>
            </form>

            <form method="POST" action="{{ route('ports.store') }}" class="glass-panel rounded-3xl p-6 space-y-3">
                @csrf
                <h2 class="text-base font-bold text-white">Add Port to World Port Index</h2>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="unlocode" placeholder="UN/LOCODE (e.g. IDBTH)" class="navy-input notranslate text-xs">
                    <input type="text" name="name" required placeholder="Port Name" class="navy-input text-xs">
                    <input type="text" name="country_code" required maxlength="2" placeholder="ISO2" class="navy-input notranslate text-xs">
                    <input type="text" name="country_name" required placeholder="Country" class="navy-input text-xs">
                    <input type="text" name="region" required value="Southeast Asia" class="navy-input text-xs">
                    <select name="harbor_size" required class="navy-input notranslate text-xs">
                        <option value="LARGE">LARGE</option>
                        <option value="MEDIUM">MEDIUM</option>
                        <option value="SMALL">SMALL</option>
                    </select>
                    <input type="text" name="harbor_type" required value="Coastal Natural" class="navy-input text-xs">
                    <select name="congestion_level" required class="navy-input notranslate text-xs">
                        <option value="LOW">LOW</option>
                        <option value="MODERATE">MODERATE</option>
                        <option value="HIGH">HIGH</option>
                    </select>
                    <input type="number" step="0.0001" name="latitude" required placeholder="Latitude" class="navy-input notranslate text-xs">
                    <input type="number" step="0.0001" name="longitude" required placeholder="Longitude" class="navy-input notranslate text-xs">
                    <input type="text" name="timezone" required value="Asia/Jakarta" class="navy-input notranslate text-xs">
                    <input type="number" step="0.1" name="max_draft_m" value="14.5" class="navy-input notranslate text-xs">
                </div>
                <button type="submit" class="btn-electric text-xs">+ Save Port</button>
            </form>
        </div>
    @endif
@endsection
