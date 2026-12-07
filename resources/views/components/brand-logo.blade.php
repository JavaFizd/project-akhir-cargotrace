@props(['size' => 'md', 'subtitle' => null, 'showTagline' => true])

@php
    $iconClass = match ($size) {
        'lg' => 'h-12 w-12',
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
    {{-- Custom Bespoke FizdTrace Monogram: "F" + Anchor-"T" Emblem --}}
    <svg class="{{ $iconClass }} shrink-0 drop-shadow-sm" width="48" height="48" style="max-width: 48px; max-height: 48px; width: 100%; aspect-ratio: 1/1;" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="ftShieldBg-{{ $size }}" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#454A54" />
                <stop offset="100%" stop-color="#272A30" />
            </linearGradient>
            <linearGradient id="ftCreamGold-{{ $size }}" x1="12" y1="8" x2="38" y2="40" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FAF7F0" />
                <stop offset="50%" stop-color="#E2CFAF" />
                <stop offset="100%" stop-color="#B8935A" />
            </linearGradient>
        </defs>

        {{-- Rounded Executive Shield Frame --}}
        <rect x="3" y="3" width="42" height="42" rx="12" fill="url(#ftShieldBg-{{ $size }})" stroke="url(#ftCreamGold-{{ $size }})" stroke-width="2" />

        {{-- Letter "F" (Left Crisp White-Cream Pillar) --}}
        <path d="M12.5 14H23.5M12.5 14V34M12.5 23.2H20.5" stroke="#FAF7F0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

        {{-- Letter "T" Shaped as Maritime Anchor (Top Ring, T-Crossbar, Shaft & Curved Flukes) --}}
        {{-- Anchor Shackle Ring at Top of T --}}
        <circle cx="30.5" cy="10.5" r="2.2" stroke="#E2CFAF" stroke-width="1.8" />
        {{-- T Crossbar / Anchor Stock --}}
        <path d="M23.5 14.5H37.5" stroke="url(#ftCreamGold-{{ $size }})" stroke-width="3" stroke-linecap="round" />
        {{-- T Vertical Shaft --}}
        <path d="M30.5 14.5V34.5" stroke="url(#ftCreamGold-{{ $size }})" stroke-width="2.8" stroke-linecap="round" />
        {{-- Anchor Curved Flukes & Hooks at Bottom --}}
        <path d="M22.5 28.5C22.5 33.2 26 36 30.5 36C35 36 38.5 33.2 38.5 28.5" stroke="#E2CFAF" stroke-width="2.6" stroke-linecap="round" />
        {{-- Anchor Fluke Arrow Tips --}}
        <path d="M20.8 29.8L22.5 27.2L24.5 29.5" stroke="#FAF7F0" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M36.5 29.5L38.5 27.2L40.2 29.8" stroke="#FAF7F0" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
    </svg>

    <div class="text-left leading-tight">
        <div class="notranslate {{ $titleClass }} font-extrabold tracking-tight text-white">
            Fizd<span style="color: #B68D54;">Trace</span>
        </div>
        @if ($showTagline && $subText)
            <p class="text-[10.5px] font-semibold tracking-wide text-slate-300/85">{{ $subText }}</p>
        @endif
    </div>
</div>
