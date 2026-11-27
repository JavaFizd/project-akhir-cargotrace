@extends('layouts.app')

@section('title', __('cargotrace.menu_carriers'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_carriers') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Shipping lines & trucking fleets with real database on-time rate, average delay, and exception rate KPIs.</p>
        </div>
    </div>

    <div class="glass-panel rounded-3xl p-5">
        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Carrier Name</th>
                        <th>Mode & Tier</th>
                        <th>Country</th>
                        <th>Total Shipments</th>
                        <th>Delayed</th>
                        <th>On-Time Rate</th>
                        <th>Avg Delay</th>
                        <th>Exception Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carriers as $carrier)
                        @php $kpi = $carrierKpis->get($carrier->id); @endphp
                        <tr>
                            <td class="notranslate font-mono text-xs font-bold text-sky-300">{{ $carrier->code }}</td>
                            <td>
                                <p class="font-bold text-white">{{ $carrier->name }}</p>
                                <p class="notranslate text-[10px] text-slate-400">{{ $carrier->contact_email }}</p>
                            </td>
                            <td class="text-xs">
                                <span class="mr-1">
                                    @if ($carrier->mode === 'LAND')
                                        <span title="Darat (Truk)">🚛</span>
                                    @elseif ($carrier->mode === 'AIR')
                                        <span title="Udara (Pesawat)">✈️</span>
                                    @else
                                        <span title="Laut (Kapal)">🚢</span>
                                    @endif
                                </span>
                                <span class="notranslate rounded bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-300">{{ $carrier->mode }}</span>
                                <span class="ml-1 text-slate-300">{{ $carrier->service_level }}</span>
                            </td>
                            <td class="text-xs text-slate-300">{{ $carrier->country_name }}</td>
                            <td class="notranslate font-mono text-xs font-bold text-white">{{ $kpi['total_shipments'] ?? 0 }}</td>
                            <td class="notranslate font-mono text-xs text-amber-300">{{ $kpi['delayed_shipments'] ?? 0 }}</td>
                            <td class="notranslate font-mono text-xs font-bold text-emerald-300">{{ number_format((float) ($kpi['on_time_rate'] ?? 100), 1) }}%</td>
                            <td class="notranslate font-mono text-xs text-slate-200">{{ number_format((float) ($kpi['avg_delay_hours'] ?? 0), 1) }}h</td>
                            <td class="notranslate font-mono text-xs text-rose-300">{{ number_format((float) ($kpi['exception_rate'] ?? 0), 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
        <form method="POST" action="{{ route('carriers.store') }}" class="glass-panel rounded-3xl p-6 space-y-4">
            @csrf
            <h2 class="text-base font-bold text-white">Add Master Carrier (Administrator Only)</h2>
            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="navy-label">SCAC / Code *</label>
                    <input type="text" name="code" required placeholder="e.g. COSCO" class="navy-input notranslate text-xs">
                </div>
                <div>
                    <label class="navy-label">Carrier Name *</label>
                    <input type="text" name="name" required placeholder="e.g. COSCO Shipping Lines" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Primary Mode *</label>
                    <select name="mode" required class="navy-input notranslate text-xs">
                        <option value="SEA">SEA</option>
                        <option value="LAND">LAND</option>
                        <option value="AIR">AIR</option>
                        <option value="MULTIMODAL">MULTIMODAL</option>
                    </select>
                </div>
                <div>
                    <label class="navy-label">Service Level *</label>
                    <input type="text" name="service_level" required value="Ocean Freight Express" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">HQ Country *</label>
                    <input type="text" name="country_name" required placeholder="China" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Contact Email</label>
                    <input type="email" name="contact_email" placeholder="ops@carrier.com" class="navy-input text-xs">
                </div>
                <div>
                    <label class="navy-label">Contact Phone</label>
                    <input type="text" name="contact_phone" placeholder="+62..." class="navy-input text-xs">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-electric w-full text-xs">+ Save Carrier</button>
                </div>
            </div>
        </form>
    @endif
@endsection
