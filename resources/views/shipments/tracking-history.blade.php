@extends('layouts.app')

@section('title', __('cargotrace.menu_tracking'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_tracking') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Append-only chronological audit trail across LAND, SORTING, SEA, and AIR corridors.</p>
        </div>

        <form method="GET" action="{{ route('tracking.history') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment, Vehicle, Hub..." class="navy-input w-56 py-2 text-xs">
            <select name="mode" class="navy-input w-36 py-2 text-xs notranslate">
                <option value="">All Modes</option>
                @foreach (['LAND', 'SORTING', 'SEA', 'AIR'] as $m)
                    <option value="{{ $m }}" @selected(request('mode') === $m)>{{ $m }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-electric py-2 text-xs">Filter</button>
        </form>
    </div>

    <div class="glass-panel rounded-3xl p-5">
        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr>
                        <th>Timestamp (UTC)</th>
                        <th>Shipment</th>
                        <th>Mode & Vehicle</th>
                        <th>Location Hub</th>
                        <th>Status Snapshot</th>
                        <th>Description</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $ev)
                        <tr>
                            <td class="notranslate font-mono text-xs text-slate-300">{{ $ev->event_time?->format('Y-m-d H:i') }}</td>
                            <td class="notranslate font-mono text-xs font-bold text-sky-300">
                                <a href="{{ route('shipments.show', $ev->shipment_id) }}" class="hover:underline">{{ $ev->shipment?->shipment_number }}</a>
                            </td>
                            <td class="text-xs">
                                <span class="notranslate rounded bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-300">{{ $ev->transport_mode }}</span>
                                <p class="notranslate mt-1 text-[11px] text-slate-300">{{ $ev->vehicle_info ?? '-' }}</p>
                            </td>
                            <td class="text-xs font-semibold text-white">{{ $ev->location_name }}</td>
                            <td>
                                <x-status-badge :value="$ev->status_snapshot" />
                                @if ($ev->is_exception)
                                    <span class="ml-1 rounded bg-rose-500/20 px-1.5 py-0.5 text-[10px] font-bold text-rose-300">EXC</span>
                                @endif
                            </td>
                            <td class="max-w-md text-xs text-slate-300">{{ $ev->description }}</td>
                            <td class="text-xs text-slate-400">{{ $ev->recorder?->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-xs text-slate-400">No tracking events found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
@endsection
