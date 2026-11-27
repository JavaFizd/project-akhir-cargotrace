@props(['value' => 'LOW', 'type' => 'status'])

@php
    $normalized = strtoupper((string) $value);
    $classes = match ($normalized) {
        'DELIVERED', 'RESOLVED', 'LOW', 'POSITIVE' => 'border-emerald-400/35 bg-emerald-500/15 text-emerald-300',
        'IN_TRANSIT', 'BOOKED', 'INVESTIGATING', 'NEUTRAL' => 'border-sky-400/35 bg-sky-500/15 text-sky-300',
        'PICKED_UP', 'MEDIUM', 'MODERATE' => 'border-amber-400/35 bg-amber-500/15 text-amber-300',
        'HIGH', 'CRITICAL', 'OPEN', 'NEGATIVE', 'DELAYED' => 'border-rose-400/40 bg-rose-500/20 text-rose-300',
        'CREATED' => 'border-slate-400/30 bg-slate-500/15 text-slate-300',
        default => 'border-slate-400/25 bg-slate-500/15 text-slate-300',
    };
@endphp

<span {{ $attributes->merge(['class' => "notranslate inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tracking-wide {$classes}"]) }}>
    {{ $value }}
</span>
