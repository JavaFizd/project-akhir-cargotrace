@props(['size' => 'md', 'subtitle' => null, 'showTagline' => true])

@php
    $iconClass = match ($size) {
        'lg' => 'h-10 w-10',
        'sm' => 'h-8 w-8',
        default => 'h-9 w-9',
    };
    $titleClass = match ($size) {
        'lg' => 'text-2xl',
        'sm' => 'text-lg',
        default => 'text-xl',
    };
    $subText = $subtitle ?? __('cargotrace.app_tagline');
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $iconClass }} shrink-0 drop-shadow-[0_0_12px_rgba(56,189,248,0.45)]" width="40" height="40" style="max-width: 44px; max-height: 44px; width: 100%; aspect-ratio: 1/1;" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ctGlobeGrad-{{ $size }}" x1="6" y1="6" x2="34" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#60A5FA" />
                <stop offset="55%" stop-color="#38BDF8" />
                <stop offset="100%" stop-color="#2563EB" />
            </linearGradient>
        </defs>
        {{-- Outer globe wireframe --}}
        <circle cx="20" cy="20" r="13.5" stroke="url(#ctGlobeGrad-{{ $size }})" stroke-width="2.2" />
        <ellipse cx="20" cy="20" rx="6.2" ry="13.5" stroke="#38BDF8" stroke-width="1.6" opacity="0.85" />
        <path d="M7.5 15.2H32.5M7.5 24.8H32.5" stroke="#38BDF8" stroke-width="1.6" stroke-linecap="round" opacity="0.85" />
        {{-- Signature upward logistics swoosh & arrowhead --}}
        <path d="M5.5 26.5C12.5 24.5 21.5 19.5 32.5 9.5" stroke="#60A5FA" stroke-width="2.8" stroke-linecap="round" />
        <path d="M25.5 8.8H33.4V16.6" stroke="#93C5FD" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight text-white">
            Cargo<span class="text-sky-400">Trace</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-medium tracking-wide text-slate-300/85">{{ $subText }}</p>
        @endif
    </div>
</div>
