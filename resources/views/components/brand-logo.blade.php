@props(['size' => 'md', 'subtitle' => null, 'showTagline' => true, 'tone' => 'dark'])

@php
    $iconClass = match ($size) {
        'lg' => 'h-10 w-12',
        'sm' => 'h-8 w-10',
        default => 'h-9 w-11',
    };
    $titleClass = match ($size) {
        'lg' => 'text-2xl',
        'sm' => 'text-lg',
        default => 'text-xl',
    };
    $primaryTextClass = $tone === 'light' ? 'text-[#3E3C3A]' : 'text-white';
    $subTextClass = $tone === 'light' ? 'text-[#6D6860]' : 'text-slate-300/85';
    $dividerClass = $tone === 'light' ? 'bg-[#C69E68]/45' : 'bg-[#cfc7b8]/80';
    $subText = $subtitle ?? __('cargotrace.app_tagline');
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    {{-- Sleek Champagne-Gold Sweeping "FT" Monogram Mark --}}
    <svg class="{{ $iconClass }} shrink-0" width="48" height="40" viewBox="0 0 56 44" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftGoldRibbon-{{ $size }}" x1="4" y1="6" x2="52" y2="38" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#E6D2B2" />
                <stop offset="50%" stop-color="#C69E68" />
                <stop offset="100%" stop-color="#9E7642" />
            </linearGradient>
        </defs>
        {{-- Sweeping Upper Wing / Crossbar of F & T --}}
        <path d="M12 14.5C20 10.5 34 8.5 51 9.5C44 13.5 34 15.5 22 16.5L12 14.5Z" fill="url(#ftGoldRibbon-{{ $size }})" />
        {{-- Diagonal "F" Upright Stem --}}
        <path d="M19.5 14L11.5 34.5H16.8L24.8 14H19.5Z" fill="url(#ftGoldRibbon-{{ $size }})" />
        {{-- "F" Middle Bar --}}
        <path d="M15.5 22.5H26.5L25 26H14L15.5 22.5Z" fill="url(#ftGoldRibbon-{{ $size }})" />
        {{-- Connected "T" Stem with Subtle Maritime Anchor Curve --}}
        <path d="M35.5 13.5L26.5 35.5C29.5 36.5 33.5 35.5 36 32.5L40.5 13.5H35.5Z" fill="url(#ftGoldRibbon-{{ $size }})" />
    </svg>

    <div class="h-8 w-px {{ $dividerClass }}"></div>

    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight {{ $primaryTextClass }}">
            Fizd<span style="color: #B58D56;">Track</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-medium tracking-wide {{ $subTextClass }}">{{ $subText }}</p>
        @endif
    </div>
</div>
