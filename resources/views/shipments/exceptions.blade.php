@extends('layouts.app')

@section('title', __('cargotrace.menu_exceptions'))

@section('content')
    @php
        $canManage = auth()->user()->isAdmin() || auth()->user()->isOperator();
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_exceptions') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Customs holds, port congestion, weather delays, and documentation discrepancy resolution queue.</p>
        </div>

        <form method="GET" action="{{ route('exceptions.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="status" class="navy-input w-40 py-2 text-xs notranslate">
                <option value="">All Statuses</option>
                @foreach (['OPEN', 'INVESTIGATING', 'RESOLVED'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <select name="type" class="navy-input w-48 py-2 text-xs notranslate">
                <option value="">All Types</option>
                @foreach ($exceptionTypes as $tp)
                    <option value="{{ $tp }}" @selected(request('type') === $tp)>{{ $tp }}</option>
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
                        <th>ID</th>
                        <th>Shipment</th>
                        <th>Type & Severity</th>
                        <th>Status</th>
                        <th>Issue & Resolution Notes</th>
                        <th>Detected / Resolved</th>
                        @if ($canManage)
                            <th>Workflow Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exceptions as $exc)
                        <tr>
                            <td class="notranslate font-mono text-xs text-slate-400">#{{ $exc->id }}</td>
                            <td>
                                <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="notranslate font-mono text-xs font-bold text-sky-300 hover:underline">
                                    {{ $exc->shipment?->shipment_number }}
                                </a>
                                <p class="text-[11px] text-slate-400">{{ $exc->shipment?->customer?->company_name ?? $exc->shipment?->customer?->name }}</p>
                            </td>
                            <td class="space-y-1">
                                <span class="notranslate block text-xs font-semibold text-amber-300">{{ $exc->exception_type }}</span>
                                <x-status-badge :value="$exc->severity" />
                            </td>
                            <td><x-status-badge :value="$exc->status" /></td>
                            <td class="max-w-sm">
                                <p class="text-xs font-bold text-white">{{ $exc->title }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-300">{{ $exc->description }}</p>
                                @if ($exc->resolution_notes)
                                    <p class="mt-1 rounded bg-emerald-500/10 px-2 py-1 text-[11px] text-emerald-200">{{ $exc->resolution_notes }}</p>
                                @endif
                            </td>
                            <td class="notranslate text-[11px] text-slate-400">
                                <p>Det: {{ $exc->detected_at?->format('Y-m-d H:i') }}</p>
                                @if ($exc->resolved_at)
                                    <p class="text-emerald-300">Res: {{ $exc->resolved_at->format('Y-m-d H:i') }}</p>
                                @endif
                            </td>
                            @if ($canManage)
                                <td>
                                    @if ($exc->status !== 'RESOLVED')
                                        <form method="POST" action="{{ route('exceptions.update', $exc) }}" class="space-y-1.5 min-w-[200px]">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex gap-1.5">
                                                <select name="status" class="navy-input py-1 text-[11px] notranslate">
                                                    @if ($exc->status === 'OPEN')
                                                        <option value="INVESTIGATING">INVESTIGATING</option>
                                                        <option value="RESOLVED">RESOLVED</option>
                                                    @else
                                                        <option value="RESOLVED">RESOLVED</option>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn-electric px-2.5 py-1 text-[11px]">Save</button>
                                            </div>
                                            <input type="text" name="resolution_notes" placeholder="Resolution details..." class="navy-input py-1 text-[11px]">
                                        </form>
                                    @else
                                        <span class="text-xs text-emerald-400">Resolved by {{ $exc->resolver?->name ?? 'Staff' }}</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 7 : 6 }}" class="py-10 text-center text-xs text-slate-400">No shipment exceptions match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $exceptions->links() }}
        </div>
    </div>
@endsection
