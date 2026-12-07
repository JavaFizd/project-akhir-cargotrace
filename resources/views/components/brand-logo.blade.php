@props(['size' => 'md', 'subtitle' => null, 'showTagline' => true, 'tone' => 'dark'])

@php
    $iconClass = match ($size) {
        'lg' => 'h-12 w-16',
        'sm' => 'h-10 w-12',
        default => 'h-12 w-14',
    };
    $titleClass = match ($size) {
        'lg' => 'text-[26px]',
        'sm' => 'text-xl',
        default => 'text-2xl',
    };
    $primaryTextClass = $tone === 'light' ? 'text-[#3E3C3A]' : 'text-white';
    $subTextClass = $tone === 'light' ? 'text-[#6D6860]' : 'text-slate-300/85';
    $dividerClass = $tone === 'light' ? 'bg-[#C69E68]/45' : 'bg-[#cfc7b8]/80';
    $subText = $subtitle ?? __('cargotrace.app_tagline');
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    {{-- Razor-Sharp Vector HD Champagne-Gold Sweeping "FT" Monogram Mark --}}
    <svg class="{{ $iconClass }} shrink-0" width="52" height="42" viewBox="0 0 64 50" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftGoldVector-{{ $size }}-{{ $tone }}" x1="6" y1="8" x2="58" y2="44" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#DFC49C" />
                <stop offset="52%" stop-color="#C59C64" />
                <stop offset="100%" stop-color="#A87E46" />
            </linearGradient>
        </defs>
        {{-- Upper Sweeping Wing --}}
        <path d="M18 19.5C21.5 14 26.5 12.2 35.5 12.2C44 12.2 52 9.5 60.5 6.5C53.5 13 43.5 17.5 34.5 19.5H18Z" fill="url(#ftGoldVector-{{ $size }}-{{ $tone }})" />
        {{-- Connected "F" Upright + Middle Bar + "T" Crossbar --}}
        <path d="M9.5 40.5L18.5 23.5C19.8 21.4 21.8 20.5 24.5 20.5H52L48.5 27.5H23.5L14 40.5H9.5Z" fill="url(#ftGoldVector-{{ $size }}-{{ $tone }})" />
        {{-- Connected "T" Sweeping Stem --}}
        <path d="M33.5 26.5H41L33.5 41.5C31.5 44.8 28 46.2 23.5 46.5L33.5 26.5Z" fill="url(#ftGoldVector-{{ $size }}-{{ $tone }})" />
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
