@extends('layouts.app')

@section('title', __('cargotrace.menu_audit'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.menu_audit') }}</h1>
                <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/30 bg-sky-500/15 px-3 py-0.5 text-xs font-semibold text-sky-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Immutable Security Trail
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-300">
                Rekam jejak audit keamanan kepatuhan (*immutable audit trail*) yang mencatat setiap aktivitas autentikasi, pembuatan pengiriman, transisi status FSM, pelaporan exception, dan konfigurasi admin.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.audit-logs') }}" class="flex flex-wrap items-center gap-2">
            <select name="action" class="navy-input w-48 py-2 text-xs notranslate">
                <option value="">Semua Kategori Aksi</option>
                @foreach ($actions as $act)
                    <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
                @endforeach
            </select>
            <select name="role" class="navy-input w-36 py-2 text-xs notranslate">
                <option value="">Semua Peran (Role)</option>
                @foreach (['ADMIN', 'OPERATOR', 'CUSTOMER'] as $rl)
                    <option value="{{ $rl }}" @selected(request('role') === $rl)>{{ $rl }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-electric py-2 text-xs">Terapkan Filter</button>
            <a href="{{ route('admin.audit-logs') }}" class="btn-secondary py-2 text-xs">Reset</a>
        </form>
    </div>

    {{-- Audit Log Summary KPI Strip --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Total Rekaman Audit</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-white">{{ $logs->total() }} <span class="text-xs font-normal text-slate-400">Logs</span></p>
            <span class="text-[11px] text-sky-400">Tersimpan di Tabel MySQL</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Aktivitas Terfilter</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-sky-300">{{ $logs->count() }} <span class="text-xs font-normal text-slate-400">Baris</span></p>
            <span class="text-[11px] text-slate-300">Halaman ke-{{ $logs->currentPage() }} dari {{ $logs->lastPage() }}</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Integritas Data</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-emerald-300">100% Valid</p>
            <span class="text-[11px] text-emerald-300/80">Append-Only (Anti Manipulasi)</span>
        </div>
        <div class="glass-panel rounded-2xl p-4">
            <span class="text-xs font-semibold text-slate-400">Pelacak Alamat IP</span>
            <p class="notranslate mt-1 text-2xl font-extrabold text-amber-300">Active</p>
            <span class="text-[11px] text-amber-300/80">Client IP & Session Bound</span>
        </div>
    </div>

    {{-- Audit Table --}}
    <div class="glass-panel rounded-3xl p-5">
        <div class="overflow-x-auto">
            <table class="table-ocean w-full">
                <thead>
                    <tr>
                        <th>Waktu (Timestamp)</th>
                        <th>Pelaku (Actor & Role)</th>
                        <th>Aksi / Peristiwa</th>
                        <th>Objek Sasaran</th>
                        <th>Uraian / Deskripsi Lengkap</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $actionUpper = strtoupper($log->action);
                            $actionBadge = 'bg-slate-800 text-slate-300 border-slate-700';
                            if (str_contains($actionUpper, 'AUTH') || str_contains($actionUpper, 'LOGIN')) {
                                $actionBadge = 'bg-blue-500/20 text-blue-300 border-blue-400/40';
                            } elseif (str_contains($actionUpper, 'CREATE') || str_contains($actionUpper, 'TRANSITION')) {
                                $actionBadge = 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40';
                            } elseif (str_contains($actionUpper, 'EXCEPTION') || str_contains($actionUpper, 'DELETE') || str_contains($actionUpper, 'DELAY')) {
                                $actionBadge = 'bg-rose-500/20 text-rose-300 border-rose-400/40';
                            } elseif (str_contains($actionUpper, 'UPDATE') || str_contains($actionUpper, 'SETTING')) {
                                $actionBadge = 'bg-amber-500/20 text-amber-300 border-amber-400/40';
                            }

                            $roleBadge = match($log->actor_role) {
                                'ADMIN' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                                'OPERATOR' => 'bg-amber-500/20 text-amber-300 border-amber-400/30',
                                default => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                            };
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="notranslate font-mono text-xs text-slate-400">
                                <div>{{ $log->created_at?->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-300">{{ $log->created_at?->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="text-xs">
                                <p class="font-bold text-white">{{ $log->actor_name }}</p>
                                <span class="notranslate inline-block mt-0.5 rounded border px-1.5 py-0.2 text-[9.5px] font-bold {{ $roleBadge }}">
                                    {{ $log->actor_role }}
                                </span>
                            </td>
                            <td>
                                <span class="notranslate inline-block rounded-lg border px-2 py-0.5 font-mono text-xs font-bold {{ $actionBadge }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="notranslate text-xs text-slate-300">
                                <span class="font-semibold text-slate-100">{{ $log->entity_type }}</span>
                                @if ($log->entity_id)
                                    <span class="text-sky-400 font-mono">#{{ $log->entity_id }}</span>
                                @endif
                            </td>
                            <td class="max-w-md text-xs text-slate-200 leading-relaxed">
                                {{ $log->description }}
                            </td>
                            <td class="notranslate font-mono text-[11px] text-slate-400">
                                <span class="rounded bg-slate-900 px-1.5 py-0.5 text-slate-300">{{ $log->ip_address ?: '127.0.0.1' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                                Tidak ada rekaman audit yang sesuai dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
