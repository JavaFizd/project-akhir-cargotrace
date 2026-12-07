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
    {{-- Minimalist Geometric "FT" Corporate Monogram with Subtle Anchor Sweep --}}
    <svg class="{{ $iconClass }} shrink-0" width="44" height="44" style="max-width: 44px; max-height: 44px; width: 100%; aspect-ratio: 1/1;" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftMarkBg-{{ $size }}" x1="4" y1="2" x2="40" y2="42" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#3E434D" />
                <stop offset="100%" stop-color="#25282F" />
            </linearGradient>
            <linearGradient id="ftCreamMetal-{{ $size }}" x1="18" y1="12" x2="34" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#F5EFE2" />
                <stop offset="100%" stop-color="#C7A97E" />
            </linearGradient>
        </defs>

        {{-- Crisp Rounded Architectural Emblem --}}
        <rect x="2" y="2" width="40" height="40" rx="10" fill="url(#ftMarkBg-{{ $size }})" stroke="#E5D9C3" stroke-opacity="0.35" stroke-width="1.25" />

        {{-- Geometric "F" Flowing Cleanly Into "T" Crossbar --}}
        <path d="M12.5 31V13.5C12.5 12.67 13.17 12 14 12H32.5" stroke="#FFFFFF" stroke-width="2.75" stroke-linecap="square" stroke-linejoin="miter" />
        <path d="M12.5 21H20.5" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="square" />

        {{-- Sleek "T" Pillar With Subtle Anchor Crescent at Base --}}
        <path d="M26 12V28.2" stroke="url(#ftCreamMetal-{{ $size }})" stroke-width="2.75" stroke-linecap="round" />
        <path d="M19.8 27.8C21 31.2 23.2 32.5 26 32.5C28.8 32.5 31 31.2 32.2 27.8" stroke="url(#ftCreamMetal-{{ $size }})" stroke-width="2.4" stroke-linecap="round" />
    </svg>

    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight text-white">
            Fizd<span style="color: #9E7E52;">Track</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-semibold tracking-wide text-slate-300/85">{{ $subText }}</p>
        @endif
    </div>
</div>
