<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FizdTrack') — Global Logistics & Risk Intelligence</title>
    
    {{-- Instant Theme Initialization: Default to 4-Color Gold, Soft Gray, Cream & White --}}
    <script>
        (function() {
            var savedTheme = localStorage.getItem('cargotrace_theme_v3');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Synchronous Leaflet 1.9.4 Core (Never fails regardless of Vite bundling) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('build/assets/app-BhuO937d.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cargotrace-map.css') }}?v={{ @filemtime(public_path('css/cargotrace-map.css')) ?: time() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/globe.gl@2.35.1/dist/globe.gl.min.js" onerror="this.onerror=null;this.src='https://cdn.jsdelivr.net/npm/globe.gl@2.35.1/dist/globe.gl.min.js';"></script>
    <script src="{{ asset('js/cargotrace-map-engine.js') }}?v={{ @filemtime(public_path('js/cargotrace-map-engine.js')) ?: time() }}"></script>
    <script src="{{ asset('js/cargotrace-globe-engine.js') }}?v={{ @filemtime(public_path('js/cargotrace-globe-engine.js')) ?: time() }}"></script>
    <script src="{{ asset('js/cargotrace-i18n.js') }}?v={{ @filemtime(public_path('js/cargotrace-i18n.js')) ?: time() }}"></script>
    <style>
        /* ==========================================================================
           Soft Cream & Soft Gray Professional Theme (Default) + Soft Gray Dark Mode
           ========================================================================== */
        html.dark body {
            background-color: #12161f !important;
            color: #f3ede0 !important;
        }
        html.dark .ocean-backdrop {
            background-color: #0e131d !important;
            background-image:
                radial-gradient(circle at 12% 14%, rgba(198, 158, 104, 0.12) 0%, transparent 38%),
                radial-gradient(circle at 88% 82%, rgba(56, 189, 248, 0.10) 0%, transparent 42%),
                radial-gradient(circle at 52% 45%, rgba(30, 58, 95, 0.24) 0%, transparent 60%),
                linear-gradient(rgba(223, 197, 157, 0.032) 1px, transparent 1px),
                linear-gradient(90deg, rgba(223, 197, 157, 0.032) 1px, transparent 1px),
                linear-gradient(165deg, #0d121c 0%, #141a26 52%, #18202e 100%) !important;
            background-size: auto, auto, auto, 44px 44px, 44px 44px, auto !important;
        }
        html.dark .glass-panel {
            background: linear-gradient(155deg, rgba(27, 33, 46, 0.92) 0%, rgba(20, 25, 36, 0.95) 100%) !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(223, 197, 157, 0.16) !important;
            box-shadow: inset 0 1px 0 rgba(223, 197, 157, 0.14), 0 18px 36px -14px rgba(0, 0, 0, 0.72) !important;
        }
        html.dark .glass-card {
            background: linear-gradient(160deg, rgba(32, 39, 54, 0.90) 0%, rgba(23, 28, 40, 0.94) 100%) !important;
            border: 1px solid rgba(223, 197, 157, 0.13) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06), 0 8px 22px -8px rgba(0, 0, 0, 0.55) !important;
        }
        html.dark aside#app-sidebar {
            background: linear-gradient(180deg, #10151f 0%, #151b28 100%) !important;
            border-right: 1px solid rgba(223, 197, 157, 0.14) !important;
        }
        html.dark header {
            background: rgba(16, 21, 31, 0.90) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(223, 197, 157, 0.14) !important;
            box-shadow: inset 0 1px 0 rgba(223, 197, 157, 0.12) !important;
        }
        html.dark .navy-input {
            background-color: rgba(18, 24, 35, 0.92) !important;
            border-color: rgba(223, 197, 157, 0.20) !important;
            color: #f5f0e6 !important;
        }
        html.dark .btn-electric {
            background: linear-gradient(135deg, #DFC59D 0%, #C69E68 100%) !important;
            color: #161a23 !important;
            font-weight: 700 !important;
            box-shadow: 0 6px 18px rgba(198, 158, 104, 0.28) !important;
        }
        html.dark .bg-ocean-950\/65,
        html.dark .bg-ocean-950\/60,
        html.dark .bg-ocean-950\/50,
        html.dark .bg-ocean-850\/75 {
            background-color: rgba(24, 30, 42, 0.90) !important;
            border-color: rgba(223, 197, 157, 0.14) !important;
        }

        /* ==========================================================================
           Default Theme: Rich Soft Cream (Backdrop) + Pure White (Cards) + Soft Gray (Sidebar & Controls)
           ========================================================================== */
        html.light body {
            background-color: #ebe2d0 !important;
            color: #2b2e35 !important;
        }
        html.light .ocean-backdrop {
            background: linear-gradient(160deg, #efe7d6 0%, #e8dec9 55%, #e1d5bc 100%) !important;
        }
        html.light .glass-panel {
            background: #ffffff !important;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            border: 1px solid #cfd3da !important;
            box-shadow: 0 10px 25px -8px rgba(43, 46, 53, 0.10) !important;
        }
        html.light .glass-card {
            background: #ffffff !important;
            border: 1px solid #d7dbe2 !important;
            box-shadow: 0 3px 10px -3px rgba(43, 46, 53, 0.07) !important;
        }
        html.light aside#app-sidebar {
            background: #EAE4D7 !important;
            border-right: 1px solid #D6CBB8 !important;
        }
        html.light aside#app-sidebar a.bg-\[\#2f3238\],
        html.light aside#app-sidebar a.bg-sky-500\/20 {
            background: #464340 !important;
            color: #FAF7F0 !important;
            border-color: #C69E68 !important;
            border-left: 3px solid #C69E68 !important;
            box-shadow: 0 4px 12px rgba(62, 60, 58, 0.14) !important;
        }
        html.light aside#app-sidebar a.bg-sky-500\/20 *,
        html.light aside#app-sidebar a.bg-\[\#2f3238\] * {
            color: #FAF7F0 !important;
        }
        html.light header {
            background: rgba(255, 255, 255, 0.96) !important;
            border-bottom: 1px solid #DFD4C1 !important;
            box-shadow: inset 0 2px 0 #C69E68 !important;
            z-index: 40 !important;
        }
        html.light .text-rose-200 {
            color: #be123c !important;
        }
        html.light .navy-input {
            background-color: #ffffff !important;
            border-color: #DFD4C1 !important;
            color: #3E3C3A !important;
        }
        html.light .navy-input::placeholder {
            color: #8E887F !important;
        }
        html.light .btn-electric {
            background: linear-gradient(135deg, #DFC59D 0%, #C69E68 55%, #B38952 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 14px rgba(179, 137, 82, 0.28) !important;
        }
        html.light .btn-secondary {
            background: #FAF7F0 !important;
            border-color: #DFD4C1 !important;
            color: #3E3C3A !important;
        }
        html.light .btn-secondary:hover {
            background: #EFE7D8 !important;
            border-color: #C69E68 !important;
        }
        html.light .text-slate-100,
        html.light .text-zinc-100,
        html.light .text-white {
            color: #23252a !important;
        }
        html.light .text-slate-200,
        html.light .text-slate-200\/90,
        html.light .text-zinc-200 {
            color: #363940 !important;
        }
        html.light .text-slate-300,
        html.light .text-slate-300\/85,
        html.light .text-slate-300\/80,
        html.light .text-zinc-300,
        html.light .text-zinc-300\/90 {
            color: #4b4e57 !important;
        }
        html.light .text-slate-400,
        html.light .text-slate-400\/80,
        html.light .text-zinc-400 {
            color: #5E5952 !important;
        }
        html.light .table-ocean th,
        html.light .navy-table th {
            color: #5A554E !important;
            border-bottom-color: #DFD4C1 !important;
        }
        html.light .table-ocean td,
        html.light .navy-table td {
            color: #3E3C3A !important;
            border-bottom-color: #EFE9DC !important;
        }
        html.light .table-ocean tbody tr:hover,
        html.light .navy-table tbody tr:hover {
            background-color: #FAF7F0 !important;
        }
        html.light .text-sky-200,
        html.light .text-sky-300,
        html.light .text-sky-400 {
            color: #3E3C3A !important;
        }
        html.light .text-emerald-200,
        html.light .text-emerald-300,
        html.light .text-emerald-400 {
            color: #047857 !important;
        }
        html.light .text-rose-300,
        html.light .text-rose-400 {
            color: #be123c !important;
        }
        html.light .text-amber-200,
        html.light .text-amber-300,
        html.light .text-amber-400 {
            color: #9a6b2f !important;
        }
        html.light .bg-sky-500,
        html.light .bg-blue-600,
        html.light .bg-electric-500 {
            background: #464340 !important;
            border-color: #C69E68 !important;
            color: #ffffff !important;
        }
        html.light .bg-sky-500 *,
        html.light .bg-blue-600 *,
        html.light .bg-electric-500 *,
        html.light .bg-emerald-500,
        html.light .bg-emerald-500 *,
        html.light .bg-\[\#2f3238\],
        html.light .bg-\[\#2f3238\] * {
            color: #ffffff !important;
        }
        html.light .bg-ocean-950\/65,
        html.light .bg-ocean-950\/60,
        html.light .bg-ocean-950\/70,
        html.light .bg-ocean-950\/80,
        html.light .bg-ocean-950\/90,
        html.light .bg-ocean-950\/50,
        html.light .bg-ocean-900,
        html.light .bg-ocean-900\/70,
        html.light .bg-ocean-850\/75,
        html.light .bg-ocean-850\/80,
        html.light .bg-slate-800,
        html.light .bg-slate-800\/70,
        html.light .bg-zinc-800,
        html.light .bg-zinc-800\/70,
        html.light .bg-slate-900,
        html.light .bg-slate-900\/70 {
            background-color: #FAF7F0 !important;
            border-color: #DFD4C1 !important;
            color: #3E3C3A !important;
        }
        html.light .bg-ocean-950\/70:hover,
        html.light .bg-ocean-900:hover,
        html.light .bg-slate-800:hover {
            background-color: #EFE7D8 !important;
            border-color: #C69E68 !important;
        }
        html.light .bg-sky-500\/10,
        html.light .bg-sky-500\/15,
        html.light .bg-sky-500\/20 {
            background-color: #FAF7F0 !important;
            border-color: #C69E68 !important;
            color: #3E3C3A !important;
        }
        html.light #cargotrace-chat-toggle-btn {
            background: linear-gradient(135deg, #464340 0%, #3E3C3A 100%) !important;
            border: 1.5px solid #C69E68 !important;
            color: #FAF7F0 !important;
            box-shadow: 0 10px 25px rgba(62, 60, 58, 0.25) !important;
        }
        html.light #cargotrace-chat-toggle-btn * {
            color: #FAF7F0 !important;
        }
        html.light .leaflet-popup-content-wrapper {
            background: #FAF7F0 !important;
            color: #3E3C3A !important;
            border: 1px solid #C69E68 !important;
            box-shadow: 0 14px 32px rgba(62, 60, 58, 0.22) !important;
        }
        html.light .leaflet-popup-tip {
            background: #FAF7F0 !important;
        }
        html.light .leaflet-popup-content-wrapper * {
            color: #3E3C3A !important;
        }
        html.light .leaflet-popup-content-wrapper a {
            color: #9A6F32 !important;
            font-weight: 700 !important;
        }
        html.light .cargotrace-map {
            background: #e8e3d8 !important;
        }
        html.light .cargotrace-zoom-hud,
        html.light .cargotrace-nav-toolbar,
        html.light .cargotrace-basemap-control {
            background: rgba(252, 250, 245, 0.95) !important;
            border-color: #d5cfc1 !important;
            color: #23252a !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
        }
        html.light .cargotrace-nav-btn {
            background: #f3efe6 !important;
            color: #23252a !important;
            border-color: #d5cfc1 !important;
        }
        html.light .cargotrace-nav-btn:hover {
            background: #e2e8f0 !important;
        }
        html.light .cargotrace-basemap-btn {
            color: #475569 !important;
        }
        html.light .cargotrace-basemap-btn.active {
            background: #464340 !important;
            border: 1px solid #C69E68 !important;
            color: #ffffff !important;
        }

        /* ==========================================================================
           Smooth Page, Button, Card, Map & Modal Micro-Animations
           ========================================================================== */
        @keyframes ctPageEnter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes ctModalPop {
            from { opacity: 0; transform: translateY(12px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes ctMapFade {
            from { opacity: 0.25; transform: scale(0.992); }
            to { opacity: 1; transform: scale(1); }
        }
        main {
            animation: ctPageEnter 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .glass-card {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease !important;
        }
        .glass-card:hover {
            transform: translateY(-2px);
        }
        button, .btn-electric, .btn-secondary {
            transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        }
        button:active:not(:disabled), .btn-electric:active, .btn-secondary:active {
            transform: scale(0.97);
        }
        #dashboard-map:not(.hidden), #dashboard-globe-wrapper:not(.hidden) {
            animation: ctMapFade 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #berthing-modal:not(.hidden) > div,
        #cargotrace-chat-window:not(.hidden) {
            animation: ctModalPop 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            main, #dashboard-map, #dashboard-globe-wrapper, #berthing-modal > div, #cargotrace-chat-window { animation: none !important; }
            .glass-card:hover, button:active { transform: none !important; }
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    @stack('styles')
</head>
<body class="ocean-backdrop min-h-screen text-slate-100 antialiased">
@php
    $authUser = auth()->user();
    $unreadCount = $authUser ? $authUser->appNotifications()->whereNull('read_at')->count() : 0;
    $recentNotifications = $authUser ? $authUser->appNotifications()->limit(6)->get() : collect();
    $openExceptionsBadge = 0;
    if ($authUser) {
        $excQuery = \App\Models\ShipmentException::query()->whereIn('status', ['OPEN', 'INVESTIGATING']);
        if ($authUser->isCustomer()) {
            $excQuery->whereHas('shipment', static fn ($q) => $q->where('customer_id', $authUser->id));
        }
        $openExceptionsBadge = $excQuery->count();
    }
    $roleBadgeColor = match ($authUser?->role) {
        'ADMIN' => 'border-[#C69E68] bg-[#464340] text-[#FAF7F0]',
        'OPERATOR' => 'border-[#C69E68] bg-[#F4EEE3] text-[#3E3C3A]',
        default => 'border-[#C69E68] bg-white text-[#8B6735]',
    };
    $roleLabel = match ($authUser?->role) {
        'ADMIN' => 'Administrator',
        'OPERATOR' => 'Logistics Staff',
        default => 'Customer Importer',
    };
@endphp

<div class="flex min-h-screen">
    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 z-40 hidden bg-black/65 backdrop-blur-sm lg:hidden"></div>

    {{-- Sticky Cream-Gray Glassmorphism Sidebar --}}
    <aside id="app-sidebar" class="glass-panel fixed inset-y-0 left-0 z-50 flex w-68 -translate-x-full flex-col justify-between border-y-0 border-l-0 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0" style="width: 272px; min-width: 272px;">
        <div class="flex h-full flex-col overflow-y-auto px-4 py-5">
            {{-- Brand --}}
            <a href="{{ route('dashboard') }}" class="px-2 pb-4 transition hover:opacity-90">
                <x-brand-logo size="sm" subtitle="Global Visibility" />
            </a>

            {{-- Portal Access Pill --}}
            <div class="mb-5 flex items-center justify-between rounded-xl border border-slate-400/15 bg-ocean-950/60 px-3 py-2">
                <span class="text-[11px] font-medium text-slate-400">{{ __('cargotrace.portal_access') }}</span>
                <span class="notranslate rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $roleBadgeColor }}">{{ $roleLabel }}</span>
            </div>

            {{-- Navigation Menu --}}
            <nav class="flex-1 space-y-5 text-[13px]">
                <div>
                    <p class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">{{ __('cargotrace.section_main') }}</p>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#2f3238] text-[#faf7f0] font-bold shadow-sm' : 'text-zinc-300 hover:bg-zinc-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0v-6a1 1 0 011-1h2a1 1 0 011 1v6" /></svg>
                        <span>{{ __('cargotrace.menu_dashboard') }}</span>
                    </a>
                </div>

                <div>
                    <p class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">{{ __('cargotrace.section_shipments') }}</p>
                    <div class="space-y-1">
                        <a href="{{ route('shipments.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('shipments.index', 'shipments.show', 'shipments.create') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" /></svg>
                            <span>{{ $authUser?->isCustomer() ? 'Pengiriman Saya' : __('cargotrace.menu_shipments') }}</span>
                        </a>
                        <a href="{{ route('tracking.history') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('tracking.history') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span>{{ __('cargotrace.menu_tracking') }}</span>
                        </a>
                        @if (! $authUser?->isCustomer())
                            <a href="{{ route('shipments.map') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('shipments.map') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
                                <span>{{ __('cargotrace.menu_map') }}</span>
                            </a>
                        @endif
                        <a href="{{ route('exceptions.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('exceptions.index') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
                                <span>{{ __('cargotrace.menu_exceptions') }}</span>
                            </span>
                            @if ($openExceptionsBadge > 0)
                                <span id="sidebar-exc-badge" class="notranslate rounded-full bg-rose-500/25 px-2 py-0.5 text-[10px] font-bold text-rose-300">{{ $openExceptionsBadge }}</span>
                            @else
                                <span id="sidebar-exc-badge" class="notranslate hidden rounded-full bg-rose-500/25 px-2 py-0.5 text-[10px] font-bold text-rose-300">0</span>
                            @endif
                        </a>
                        @if ($authUser?->isCustomer())
                            <a href="{{ route('notifications.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('notifications.index') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                                <span>{{ __('cargotrace.notifications') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if (! $authUser?->isCustomer())
                <div>
                    <p class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">{{ __('cargotrace.section_intelligence') }}</p>
                    <div class="space-y-1">
                        <a href="{{ route('intelligence.countries') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.countries') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2z" /></svg>
                            <span>{{ __('cargotrace.menu_countries') }}</span>
                        </a>
                        <a href="{{ route('intelligence.compare') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.compare') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            <span>{{ __('cargotrace.menu_compare') }}</span>
                        </a>
                        <a href="{{ route('intelligence.weather') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.weather') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999A5.002 5.002 0 006 8a4 4 0 00-3 7z" /></svg>
                            <span>{{ __('cargotrace.menu_weather_ports') }}</span>
                        </a>
                        <a href="{{ route('intelligence.analytics') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.analytics') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" /></svg>
                            <span>{{ __('cargotrace.menu_analytics') }}</span>
                        </a>
                        <a href="{{ route('intelligence.news') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.news') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2" /></svg>
                            <span>{{ __('cargotrace.menu_news') }}</span>
                        </a>
                        <a href="{{ route('intelligence.watchlist') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('intelligence.watchlist') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" /></svg>
                            <span>{{ __('cargotrace.menu_watchlist') }}</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="mb-1.5 px-2.5 text-[10px] font-bold uppercase tracking-widest text-slate-400/80">{{ __('cargotrace.section_resources') }}</p>
                    <div class="space-y-1">
                        <a href="{{ route('carriers.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('carriers.index') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h7v-5l-3-4h-4v9z" /></svg>
                            <span>{{ __('cargotrace.menu_carriers') }}</span>
                        </a>
                        <a href="{{ route('locations.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('locations.index') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>{{ __('cargotrace.menu_locations') }}</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- Dedicated Administrator Control Console --}}
                @if ($authUser?->isAdmin())
                    <div>
                        <div class="mb-1.5 flex items-center justify-between px-2.5">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-sky-400">Pusat Administrasi</p>
                            <span class="rounded bg-sky-500/20 px-1.5 py-0.2 text-[9px] font-extrabold text-sky-300">ADMIN</span>
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('admin.users') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" /></svg>
                                <span>👥 Manajemen Pengguna</span>
                            </a>
                            <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('admin.settings') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span>⚙️ Aturan SLA & Sentimen</span>
                            </a>
                            <a href="{{ route('admin.audit-logs') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('admin.audit-logs') ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'text-slate-300 hover:bg-ocean-800/60 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                <span>🛡️ Catatan Audit Kepatuhan</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            {{-- Sidebar Footer / Logout --}}
            <div class="mt-6 border-t border-slate-400/15 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl border border-rose-500/25 bg-rose-500/10 px-3 py-2.5 text-xs font-semibold text-rose-200 transition hover:bg-rose-500/20 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span>{{ __('cargotrace.sign_out') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Workspace Column --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Top Sticky Command Bar --}}
        <header class="glass-panel sticky top-0 z-30 flex flex-wrap items-center justify-between gap-3 border-x-0 border-t-0 px-4 py-3 sm:px-6">
            <div class="flex flex-1 items-center gap-3">
                <button type="button" onclick="toggleMobileSidebar(true)" class="rounded-xl border border-slate-400/20 bg-ocean-850/75 p-2 text-slate-200 lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>

                <form action="{{ route('shipments.index') }}" method="GET" class="relative hidden max-w-md flex-1 md:block">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" /></svg>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('cargotrace.search_global') }}"
                        class="navy-input py-2 pl-10 text-xs"
                    >
                </form>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3.5">
                {{-- Real-Time UTC & WIB Clocks --}}
                <div class="notranslate hidden items-center gap-2.5 rounded-xl border border-slate-400/15 bg-ocean-950/65 px-3 py-1.5 text-[11px] font-mono text-slate-300 xl:flex">
                    <span><strong class="text-sky-400">UTC</strong> <span data-live-tz="UTC">--:--:--</span></span>
                    <span class="text-slate-600">|</span>
                    <span><strong class="text-emerald-400">WIB</strong> <span data-live-tz="Asia/Jakarta">--:--:--</span></span>
                </div>

                {{-- Globe Hybrid Language Switcher --}}
                <x-globe-language-menu idPrefix="topbar" align="right" />

                {{-- Dark / Light Theme Mode Toggle Button --}}
                <button
                    type="button"
                    id="theme-toggle-btn"
                    onclick="toggleThemeMode()"
                    class="flex items-center gap-1.5 rounded-xl border border-slate-400/20 bg-ocean-850/75 px-2.5 py-1.5 text-xs font-semibold text-slate-200 transition hover:border-sky-400/45 hover:text-white"
                    title="Ganti Mode Tampilan (Gelap / Terang)"
                >
                    <span id="theme-toggle-icon">🌙</span>
                    <span id="theme-toggle-label" class="hidden sm:inline">Gelap</span>
                </button>

                {{-- Notifications Dropdown --}}
                <div class="relative">
                    <button
                        type="button"
                        data-dropdown-toggle="notif-dropdown"
                        class="relative rounded-xl border border-slate-400/20 bg-ocean-850/75 p-2 text-slate-200 transition hover:border-sky-400/45 hover:text-white"
                        title="{{ __('cargotrace.notifications') }}"
                    >
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        @if ($unreadCount > 0)
                            <span id="topbar-notif-badge" class="notranslate absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                        @else
                            <span id="topbar-notif-badge" class="notranslate hidden absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">0</span>
                        @endif
                    </button>

                    <div id="notif-dropdown" data-dropdown-panel class="glass-panel absolute right-0 z-50 mt-2 hidden w-80 rounded-2xl p-3.5 sm:w-96">
                        <div class="mb-2.5 flex items-center justify-between border-b border-slate-400/15 pb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-sky-300">{{ __('cargotrace.notifications') }}</span>
                            @if ($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-medium text-sky-400 hover:underline">{{ __('cargotrace.mark_all_read') }}</button>
                                </form>
                            @endif
                        </div>

                        <div class="max-h-72 space-y-2 overflow-y-auto pr-1">
                            @forelse ($recentNotifications as $notif)
                                <div class="rounded-xl border border-slate-400/10 p-2.5 {{ $notif->read_at === null ? 'bg-sky-500/10 border-sky-400/30' : 'bg-ocean-950/50' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-semibold text-white">{{ $notif->title }}</p>
                                        <span class="notranslate text-[10px] text-slate-400">{{ $notif->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px] leading-snug text-slate-300">{{ $notif->message }}</p>
                                    <div class="mt-2 flex items-center justify-between">
                                        @if ($notif->action_url)
                                            <a href="{{ $notif->action_url }}" class="text-[11px] font-semibold text-sky-400 hover:underline">Open Details →</a>
                                        @else
                                            <span></span>
                                        @endif
                                        @if ($notif->read_at === null)
                                            <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                                @csrf
                                                <button type="submit" class="text-[10px] text-slate-400 hover:text-white">Mark read</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-center text-xs text-slate-400">No notifications yet.</p>
                            @endforelse
                        </div>

                        <div class="mt-2.5 border-t border-slate-400/15 pt-2 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">View Notification Center</a>
                        </div>
                    </div>
                </div>

                {{-- User Profile Badge + Quick Switch / Sign Out Dropdown --}}
                <div class="relative">
                    <button
                        type="button"
                        data-dropdown-toggle="user-menu-dropdown"
                        class="flex items-center gap-2.5 rounded-xl border border-slate-400/15 bg-ocean-950/60 px-3 py-1.5 text-left transition hover:border-amber-400/45"
                        title="Profil & Ganti Akun"
                    >
                        <div class="notranslate flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-zinc-200 to-zinc-400 text-xs font-bold text-zinc-950">
                            {{ strtoupper(substr($authUser?->name ?? 'FT', 0, 2)) }}
                        </div>
                        <div class="hidden leading-tight sm:block">
                            <p class="notranslate text-xs font-semibold text-white">{{ $authUser?->name }}</p>
                            <p class="notranslate text-[10px] text-slate-400">{{ $authUser?->company_name ?? $roleLabel }}</p>
                        </div>
                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </button>

                    <div id="user-menu-dropdown" data-dropdown-panel class="glass-panel absolute right-0 z-50 mt-2 hidden w-60 rounded-2xl p-3">
                        <div class="border-b border-slate-400/15 pb-2.5">
                            <p class="notranslate text-xs font-bold text-white">{{ $authUser?->name }}</p>
                            <p class="notranslate text-[11px] text-slate-400">{{ $authUser?->email }}</p>
                            <span class="notranslate mt-1.5 inline-block rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $roleBadgeColor }}">{{ $roleLabel }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-500/30 bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-200 transition hover:bg-rose-500/25 hover:text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                <span>Keluar / Ganti Akun</span>
                            </button>
                        </form>
                    </div>
                </div>
                {{-- Direct 1-Click Logout / Switch Account Button --}}
                <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                    @csrf
                    <button
                        type="submit"
                        class="flex items-center gap-1.5 rounded-xl border border-rose-500/35 bg-rose-500/15 px-2.5 py-1.5 text-xs font-bold text-rose-200 transition hover:bg-rose-500/30 hover:text-white"
                        title="Keluar dan pindah ke akun Admin / Staff / Customer lain"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span class="hidden md:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 space-y-6 px-4 py-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="glass-card flex items-center justify-between border-emerald-400/35 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    <span>{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-300 hover:text-white">✕</button>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-card flex items-center justify-between border-rose-400/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-300 hover:text-white">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-card border-rose-400/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    <p class="font-semibold text-rose-100">Please review the submitted fields:</p>
                    <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Global Attribution Footer --}}
        <footer class="border-t border-slate-400/10 px-6 py-4 text-[11px] text-slate-400 flex flex-wrap items-center justify-between gap-2">
            <span>FizdTrack Global Visibility & Supply Chain Risk Intelligence — Fizd Company</span>
            <span class="notranslate">Data Sources: OpenStreetMap • Open-Meteo • World Bank • REST Countries • ExchangeRate/Frankfurter • GNews • World Port Index</span>
        </footer>
    </div>
</div>

<script>
    function toggleMobileSidebar(open) {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }

    function updateThemeToggleUI(theme) {
        const icon = document.getElementById('theme-toggle-icon');
        const label = document.getElementById('theme-toggle-label');
        if (theme === 'light') {
            if (icon) icon.textContent = '☀️';
            if (label) label.textContent = 'Terang';
        } else {
            if (icon) icon.textContent = '🌙';
            if (label) label.textContent = 'Gelap';
        }
    }

    function toggleThemeMode() {
        const isLight = document.documentElement.classList.contains('light');
        const newTheme = isLight ? 'dark' : 'light';
        if (newTheme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        }
        localStorage.setItem('cargotrace_theme_v3', newTheme);
        updateThemeToggleUI(newTheme);

        // Switch all active 2D Leaflet maps basemaps
        if (typeof window.switchAllMapsTheme === 'function') {
            window.switchAllMapsTheme(newTheme);
        }

        // Switch 3D globe texture (Day Blue Marble in Light vs Night City Lights in Dark)
        if (window.CargoTraceGlobeEngine && window.CargoTraceGlobeEngine.instances) {
            Object.values(window.CargoTraceGlobeEngine.instances).forEach(function(mgr) {
                if (mgr && typeof mgr.setDayMode === 'function') {
                    mgr.setDayMode(newTheme === 'light');
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const currentTheme = document.documentElement.classList.contains('light') ? 'light' : 'dark';
        updateThemeToggleUI(currentTheme);
        if (window.Chart && currentTheme === 'light') {
            Chart.defaults.color = '#4A4744';
        }
    });
</script>

{{-- FizdTrack AI Logistics Copilot Floating Assistant --}}
<x-chatbot-widget />

@stack('scripts')
</body>
</html>
