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
    {{-- Sleek Connected "FT" Corporate Monogram with Subtle Maritime Anchor Curve --}}
    <svg class="{{ $iconClass }} shrink-0 drop-shadow-sm" width="44" height="44" style="max-width: 44px; max-height: 44px; width: 100%; aspect-ratio: 1/1;" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftBg-{{ $size }}" x1="2" y1="2" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#3A3F48" />
                <stop offset="100%" stop-color="#22252A" />
            </linearGradient>
            <linearGradient id="ftAccent-{{ $size }}" x1="12" y1="10" x2="36" y2="36" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FAF7F0" />
                <stop offset="100%" stop-color="#D4BC94" />
            </linearGradient>
        </defs>

        {{-- Minimalist Rounded Square Badge --}}
        <rect x="2.5" y="2.5" width="39" height="39" rx="11" fill="url(#ftBg-{{ $size }})" stroke="#D4BC94" stroke-opacity="0.45" stroke-width="1.5" />

        {{-- Connected Elegant "F" Flowing into Top Crossbar of "T" --}}
        <path d="M12.5 32V14.5C12.5 13.1 13.6 12 15 12H33" stroke="#FAF7F0" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
        {{-- Elegant Middle Bar of "F" --}}
        <path d="M12.5 21.5H21.5" stroke="#FAF7F0" stroke-width="2.6" stroke-linecap="round" />

        {{-- Vertical "T" Stem Flowing into a Subtle, Minimalist Anchor Curve at Base --}}
        <path d="M26.5 12V29.5C26.5 32.8 29.2 34.5 32 33.5C33.8 32.8 34.8 31.2 35 29.5" stroke="url(#ftAccent-{{ $size }})" stroke-width="2.8" stroke-linecap="round" />
        <path d="M26.5 29.5C26.5 32.8 23.8 34.5 21 33.5C19.8 33 19 32 18.6 30.8" stroke="url(#ftAccent-{{ $size }})" stroke-width="2.4" stroke-linecap="round" />
    </svg>

    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight text-white">
            Fizd<span style="color: #A9895B;">Trace</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-semibold tracking-wide text-slate-300/85">{{ $subText }}</p>
        @endif
    </div>
</div>
