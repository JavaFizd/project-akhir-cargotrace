@extends('layouts.app')

@section('title', __('cargotrace.notifications'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">{{ __('cargotrace.notifications') }}</h1>
            <p class="mt-1 text-xs text-slate-300">Real-time operational delay warnings, customs exception alerts, and lifecycle updates.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn-secondary text-xs">{{ __('cargotrace.mark_all_read') }}</button>
        </form>
    </div>

    <div class="glass-panel rounded-3xl p-5 space-y-3">
        @forelse ($notifications as $notif)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border p-4 {{ $notif->read_at === null ? 'border-sky-400/40 bg-sky-500/10' : 'border-slate-400/15 bg-ocean-950/60' }}">
                <div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :value="$notif->severity" />
                        <span class="notranslate text-[11px] font-mono text-slate-400">{{ $notif->created_at?->format('Y-m-d H:i') }}</span>
                    </div>
                    <h3 class="mt-1 text-sm font-bold text-white">{{ $notif->title }}</h3>
                    <p class="mt-0.5 text-xs text-slate-300">{{ $notif->message }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($notif->action_url)
                        <a href="{{ $notif->action_url }}" class="btn-secondary py-1.5 text-xs">Inspect →</a>
                    @endif
                    @if ($notif->read_at === null)
                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                            @csrf
                            <button type="submit" class="btn-electric py-1.5 text-xs">Mark Read</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-xs text-slate-400">You have no notifications.</p>
        @endforelse

        <div class="pt-3">{{ $notifications->links() }}</div>
    </div>
@endsection
