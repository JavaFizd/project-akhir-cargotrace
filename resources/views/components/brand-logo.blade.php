@props(['size' => 'md', 'subtitle' => null, 'showTagline' => true])

@php
    $iconClass = match ($size) {
        'lg' => 'h-11 w-11',
        'sm' => 'h-9 w-9',
        default => 'h-10 w-10',
    };
    $titleClass = match ($size) {
        'lg' => 'text-2xl',
        'sm' => 'text-lg',
        default => 'text-xl',
    };
    $subText = $subtitle ?? __('cargotrace.app_tagline');
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    {{-- Custom Bespoke FizdTrace Hexagon Compass & Logistics Route Emblem --}}
    <svg class="{{ $iconClass }} shrink-0 drop-shadow-sm" width="44" height="44" style="max-width: 44px; max-height: 44px; width: 100%; aspect-ratio: 1/1;" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftBadgeBg-{{ $size }}" x1="4" y1="4" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#434852" />
                <stop offset="100%" stop-color="#282b32" />
            </linearGradient>
            <linearGradient id="ftGoldAccent-{{ $size }}" x1="10" y1="10" x2="34" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#F3EDE0" />
                <stop offset="55%" stop-color="#D4B483" />
                <stop offset="100%" stop-color="#A67C46" />
            </linearGradient>
        </defs>
        {{-- Rounded Hexagon Shield --}}
        <path d="M22 3L37.5 11.8V32.2L22 41L6.5 32.2V11.8L22 3Z" fill="url(#ftBadgeBg-{{ $size }})" stroke="url(#ftGoldAccent-{{ $size }})" stroke-width="2" />
        {{-- Inner Stylized "F" + Forward Cargo Route Vector --}}
        <path d="M15 14.5H28.5M15 14.5V29.5M15 21.8H24.5" stroke="#FAF7F0" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Dynamic Route Pin & Trajectory Dot --}}
        <path d="M23.5 27.5C26.5 25.5 29 22 30.5 17.5" stroke="#D4B483" stroke-width="2.1" stroke-linecap="round" stroke-dasharray="2.5 2.5" />
        <circle cx="30.8" cy="16.5" r="2.6" fill="#D4B483" stroke="#FAF7F0" stroke-width="1.2" />
    </svg>

    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight text-white">
            Fizd<span style="color: #B48A52;">Trace</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-semibold tracking-wide text-slate-300/85">{{ $subText }}</p>
        @endif
    </div>
</div>
