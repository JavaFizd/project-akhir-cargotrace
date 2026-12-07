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
    {{-- Exact Champagne-Gold Sweeping "FT" Monogram Mark --}}
    <img
        src="{{ asset('images/fizdtrack-mark.png') }}?v={{ @filemtime(public_path('images/fizdtrack-mark.png')) ?: 1 }}"
        alt="FizdTrack Logo"
        class="{{ $iconClass }} shrink-0 object-contain"
    >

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
