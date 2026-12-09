<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — FizdTrack | {{ __('cargotrace.app_tagline') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('build/assets/app-BhuO937d.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <style>
        .login-feature-tile {
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 10px 26px rgba(62, 60, 58, 0.06);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .login-feature-tile:hover {
            transform: translateY(-2px);
            border-color: #C69E68;
            box-shadow: 0 14px 30px rgba(181, 141, 86, 0.14);
        }
        .login-cream-card {
            background: #FAF7F0 !important;
            border: 1px solid #E5DAC7 !important;
            box-shadow: 0 24px 60px rgba(62, 60, 58, 0.14) !important;
            color: #3E3C3A !important;
        }
        .login-cream-card h2,
        .login-cream-card .text-white {
            color: #3E3C3A !important;
        }
        .login-cream-card .text-zinc-300\/90,
        .login-cream-card .text-slate-300\/85,
        .login-cream-card .text-slate-200\/90,
        .login-cream-card .text-slate-200\/85,
        .login-cream-card .text-slate-100 {
            color: #635E57 !important;
        }
        .login-cream-card .login-glass-input {
            width: 100%;
            border-radius: 0.65rem;
            padding-top: 0.68rem;
            padding-bottom: 0.68rem;
            font-size: 0.875rem;
            background: #FFFFFF !important;
            border: 1px solid #DFD6C7 !important;
            color: #3E3C3A !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .login-cream-card .login-glass-input:focus {
            outline: none !important;
            border-color: #C69E68 !important;
            box-shadow: none !important;
        }
        .login-cream-card .login-glass-input::placeholder {
            color: #928B80 !important;
        }
        .login-cream-card .role-card {
            background: #FFFFFF !important;
            border: 1px solid #E2D9C8 !important;
            box-shadow: none !important;
        }
        .login-cream-card .role-card:hover {
            border-color: #C69E68 !important;
            background: #FCF9F4 !important;
        }
        .login-cream-card .role-card.role-active {
            background: #464340 !important;
            border: 1px solid #C69E68 !important;
            box-shadow: 0 6px 14px rgba(62, 60, 58, 0.16) !important;
        }
        .login-cream-card .role-card.role-active span,
        .login-cream-card .role-card.role-active svg {
            color: #FFFFFF !important;
        }
        .login-gold-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background: linear-gradient(90deg, #DFC59D 0%, #B88E54 50%, #D9BC91 100%);
            color: #FFFFFF;
            box-shadow: 0 10px 24px rgba(179, 137, 82, 0.34);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }
        .login-gold-btn::after {
            content: "↪";
            font-size: 0.95rem;
            line-height: 1;
            opacity: 0.95;
        }
        .login-gold-btn:hover {
            filter: brightness(1.03);
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(179, 137, 82, 0.42);
        }

        /* Cinematic Multimodal Entrance Choreography */
        .login-stage-hidden {
            opacity: 0;
            transform: translateY(20px) scale(0.985);
            pointer-events: none;
        }
        .login-stage-reveal {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes planeFlyIn {
            0% { transform: translate(-18vw, 18vh) rotate(-14deg) scale(0.82); opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { transform: translate(112vw, -22vh) rotate(-14deg) scale(1.08); opacity: 0; }
        }
        @keyframes shipSailIn {
            0% { transform: translateX(-22vw) translateY(0px); opacity: 0; }
            15% { opacity: 0.95; }
            50% { transform: translateX(42vw) translateY(-3px); }
            85% { opacity: 0.95; }
            100% { transform: translateX(110vw) translateY(0px); opacity: 0; }
        }
        @keyframes truckDriveIn {
            0% { transform: translateX(108vw); opacity: 0; }
            15% { opacity: 0.95; }
            85% { opacity: 0.95; }
            100% { transform: translateX(-22vw); opacity: 0; }
        }
        .intro-plane {
            animation: planeFlyIn 1.75s cubic-bezier(0.25, 0.8, 0.3, 1) forwards;
        }
        .intro-ship {
            animation: shipSailIn 1.85s cubic-bezier(0.25, 0.8, 0.3, 1) 0.1s forwards;
        }
        .intro-truck {
            animation: truckDriveIn 1.8s cubic-bezier(0.25, 0.8, 0.3, 1) 0.18s forwards;
        }
        @media (prefers-reduced-motion: reduce) {
            .intro-plane, .intro-ship, .intro-truck { animation: none !important; display: none !important; }
            .login-stage-hidden { opacity: 1 !important; transform: none !important; pointer-events: auto !important; }
        }
    </style>
</head>
<body class="relative min-h-screen overflow-x-hidden bg-[#F4EEE3] text-[#3E3C3A] antialiased">
    {{-- Exact Bright Cream, White, Soft Gray & Champagne Gold Logistics Cover Artwork --}}
    <div class="fixed inset-0 z-0 overflow-hidden bg-[#F4EEE3]">
        <img
            src="{{ asset('images/hero-port.jpg') }}?v={{ @filemtime(public_path('images/hero-port.jpg')) ?: 1 }}"
            alt="FizdTrack Global Maritime Terminal"
            class="h-full w-full object-cover object-center opacity-100"
        >
    </div>

    @if (!$errors->any())
        {{-- Multimodal Intro Layer: Plane, Container Ship & Freight Truck --}}
        <div id="login-intro-fleet" class="pointer-events-none fixed inset-0 z-20 overflow-hidden transition-opacity duration-500">
            {{-- Cargo Jet (Upper Sky) --}}
            <div class="intro-plane absolute left-0 top-[26%] flex items-center gap-2 opacity-0">
                <div class="h-[2px] w-28 rounded-full bg-gradient-to-r from-transparent via-[#C69E68]/70 to-[#FFFFFF]"></div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full border border-white/60 bg-[#464340]/90 text-[#DFC59D] shadow-xl backdrop-blur-md">
                    <svg class="h-6 w-6 rotate-45" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 15.5v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0v5l-8 5v2l8-2.5v5.5l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                    </svg>
                </div>
            </div>

            {{-- Container Ship (Sea Horizon) --}}
            <div class="intro-ship absolute left-0 top-[54%] flex flex-col items-center opacity-0">
                <div class="flex items-center gap-2.5 rounded-2xl border border-white/70 bg-white/90 px-4 py-2 text-[#3E3C3A] shadow-xl backdrop-blur-md">
                    <svg class="h-7 w-7 text-[#0284C7]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12V6.5A1.5 1.5 0 016.5 5h11A1.5 1.5 0 0119 6.5V12M9 5V2.5h6V5M3 13l9-3 9 3-1.8 6.2A2 2 0 0117.3 20.5H6.7a2 2 0 01-1.9-1.3L3 13z"/>
                    </svg>
                    <div class="text-left">
                        <span class="block text-[11px] font-extrabold tracking-wide text-[#3E3C3A]">MARITIME VESSEL</span>
                        <span class="block text-[10px] font-semibold text-[#B58D56]">Sea-Lane Corridor</span>
                    </div>
                </div>
            </div>

            {{-- Freight Truck (Lower Highway Lane) --}}
            <div class="intro-truck absolute left-0 bottom-[16%] flex items-center opacity-0">
                <div class="flex items-center gap-2.5 rounded-2xl border border-[#DFC59D] bg-[#464340]/95 px-4 py-2 text-white shadow-xl backdrop-blur-md">
                    <svg class="h-6 w-6 text-[#DFC59D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="5" width="12" height="10" rx="1.5"/>
                        <path stroke-linejoin="round" d="M14 9h4.2l2.3 2.8V15H14V9z"/>
                        <circle cx="7" cy="17.5" r="2"/>
                        <circle cx="17.5" cy="17.5" r="2"/>
                    </svg>
                    <div class="text-left">
                        <span class="block text-[11px] font-extrabold tracking-wide text-white">INLAND FREIGHT</span>
                        <span class="block text-[10px] font-semibold text-[#DFC59D]">Express Logistics</span>
                    </div>
                </div>
            </div>

            <button
                type="button"
                id="skip-intro-btn"
                onclick="revealLoginStage()"
                class="pointer-events-auto fixed bottom-5 right-5 rounded-full border border-[#DFC59D] bg-white/90 px-3.5 py-1.5 text-[11px] font-bold text-[#3E3C3A] shadow-md backdrop-blur transition hover:bg-[#FAF7F0]"
            >
                Lewati Animasi →
            </button>
        </div>
    @endif

    <div id="login-stage-content" class="{{ $errors->any() ? 'login-stage-reveal' : 'login-stage-hidden' }} relative z-10 mx-auto flex min-h-screen max-w-[1360px] flex-col justify-between px-5 py-4 sm:px-8 lg:px-12">
        {{-- Top Header Bar --}}
        <header class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="group inline-flex items-center transition hover:opacity-95">
                <x-brand-logo size="md" tone="light" :subtitle="__('cargotrace.app_tagline')" />
            </a>

            <div class="flex items-center gap-4 sm:gap-5">
                <nav class="hidden items-center gap-3 text-[13px] font-semibold text-[#4A4744] sm:flex">
                    <span>{{ __('cargotrace.nav_track') }}</span>
                    <span class="text-[#C69E68]">•</span>
                    <span>{{ __('cargotrace.nav_monitor') }}</span>
                    <span class="text-[#C69E68]">•</span>
                    <span>{{ __('cargotrace.nav_optimize') }}</span>
                </nav>

                <x-globe-language-menu idPrefix="login" align="right" variant="minimal" tone="light" />
            </div>
        </header>

        {{-- Main Split Content --}}
        <main class="my-auto grid grid-cols-1 items-center gap-8 py-4 lg:grid-cols-12 lg:gap-10">
            {{-- Left Hero Showcase --}}
            <section class="lg:col-span-7 lg:-mt-20 space-y-3.5">
                <div class="inline-flex items-center gap-2.5 rounded-full border border-[#DFD5C3] bg-white/92 px-3.5 py-1.5 shadow-sm backdrop-blur-md">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#C69E68] opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#B58D56]"></span>
                    </span>
                    <span class="text-xs font-semibold tracking-wide text-[#3E3C3A]">{{ __('cargotrace.hero_badge') }}</span>
                </div>

                <h1 class="text-4xl font-extrabold leading-[1.10] tracking-tight text-[#3E3C3A] sm:text-[44px] xl:text-[48px]">
                    {{ __('cargotrace.hero_title_1') }}<br>
                    {{ __('cargotrace.hero_title_2_pre') }}
                    <span class="bg-gradient-to-r from-[#C69E68] via-[#B58D56] to-[#98713C] bg-clip-text text-transparent font-extrabold">
                        {{ __('cargotrace.hero_title_2_accent') }}
                    </span>
                    {{ __('cargotrace.hero_title_2_post') }}
                </h1>

                <p class="max-w-[420px] text-[14.5px] leading-relaxed text-[#4F4B45] sm:text-[15.5px]">
                    {{ __('cargotrace.hero_subtitle') }}
                </p>

                <div class="grid max-w-[440px] grid-cols-2 gap-2.5 pt-1 sm:grid-cols-4">
                    <div class="login-feature-tile flex min-h-[96px] flex-col items-center justify-center rounded-xl px-2 py-3 text-center">
                        <svg class="mb-1.5 h-6 w-6 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.8-6.3A2 2 0 016.7 9.3h10.6a2 2 0 011.9 1.4L21 17M4 17h16M7 9.3V5h10v4.3M4 20c2 1 4 1 6 0s4-1 6 0 4 1 4 0" />
                        </svg>
                        <span class="text-[11px] font-semibold leading-tight text-[#3E3C3A]">{{ __('cargotrace.pill_tracking') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[96px] flex-col items-center justify-center rounded-xl px-2 py-3 text-center">
                        <svg class="mb-1.5 h-6 w-6 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16v-3m4 3v-5m4 5v-4m4 4V9M6 10l4-3 3 2 6-5m0 0h-3.5m3.5 0V7" />
                        </svg>
                        <span class="text-[11px] font-semibold leading-tight text-[#3E3C3A]">{{ __('cargotrace.pill_market') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[96px] flex-col items-center justify-center rounded-xl px-2 py-3 text-center">
                        <svg class="mb-1.5 h-6 w-6 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15a4 4 0 01-.4-7.98A5 5 0 0116.5 8a3.5 3.5 0 01.5 6.96M9 19l-1 2m4-2l-1 2m4-2l-1 2" />
                        </svg>
                        <span class="text-[11px] font-semibold leading-tight text-[#3E3C3A]">{{ __('cargotrace.pill_weather') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[96px] flex-col items-center justify-center rounded-xl px-2 py-3 text-center">
                        <svg class="mb-1.5 h-6 w-6 text-[#B58D56]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.4-7 10-4-1.6-7-5.5-7-10V6l7-3zm-2.5 9l1.8 1.8 3.7-3.8" />
                        </svg>
                        <span class="text-[11px] font-semibold leading-tight text-[#3E3C3A]">{{ __('cargotrace.pill_risk') }}</span>
                    </div>
                </div>
            </section>

            {{-- Right Soft Cream & Soft Gray Login Panel --}}
            <section class="lg:col-span-5 lg:col-start-8">
                <div class="login-cream-card mx-auto w-full max-w-[405px] rounded-[24px] px-7 py-7 sm:px-8 sm:py-8 lg:ml-auto lg:mr-0">
                    <div class="mb-5 flex flex-col items-center text-center">
                        <x-brand-logo size="lg" tone="light" :subtitle="__('cargotrace.app_system')" />
                        <div class="mt-4 h-px w-full bg-gradient-to-r from-transparent via-[#DFC59D]/80 to-transparent"></div>

                        <h2 class="mt-4 text-[24px] font-bold tracking-tight text-[#3E3C3A]">{{ __('cargotrace.welcome_back') }}</h2>
                        <p class="mt-0.5 text-[12.5px] text-[#635E57]">{{ __('cargotrace.sign_in_prompt') }}</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-rose-400/40 bg-rose-500/15 px-4 py-3 text-xs text-rose-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mb-4 rounded-xl border border-emerald-400/40 bg-emerald-500/15 px-4 py-3 text-xs text-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- 3-Role Visual Selector Tabs --}}
                    <div class="mb-5 grid grid-cols-3 gap-2.5" id="role-selector-grid">
                        <button
                            type="button"
                            data-role-card="ADMIN"
                            data-demo-email="admin@cargotrace.id"
                            data-demo-pass="AdminCargo2026!"
                            onclick="selectLoginRole('ADMIN', true)"
                            title="Company Administrator Portal"
                            class="role-card role-active relative flex min-h-[76px] flex-col items-center justify-center rounded-xl border px-2 py-2.5 text-center transition"
                        >
                            <span class="role-check absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#C69E68] text-white border border-white shadow-md">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <svg class="mb-1.5 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V7a2 2 0 012-2h4a2 2 0 012 2v14m4 0v-9a2 2 0 00-2-2h-2M9 9h2m-2 4h2m-2 4h2" />
                            </svg>
                            <span class="text-xs font-semibold leading-tight text-white">{{ __('cargotrace.role_admin') }}</span>
                            <span class="text-[10px] leading-tight text-slate-200/85">{{ __('cargotrace.role_admin_sub') }}</span>
                        </button>

                        <button
                            type="button"
                            data-role-card="OPERATOR"
                            data-demo-email="operator@cargotrace.id"
                            data-demo-pass="OperatorCargo2026!"
                            onclick="selectLoginRole('OPERATOR', true)"
                            title="Logistics Operator (Staff)"
                            class="role-card relative flex min-h-[76px] flex-col items-center justify-center rounded-xl border border-white/15 bg-white/[0.04] px-2 py-2.5 text-center transition hover:border-sky-400/50 hover:bg-white/[0.08]"
                        >
                            <span class="role-check hidden absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#C69E68] text-white border border-white shadow-md">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <svg class="mb-1.5 h-6 w-6 text-slate-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 13a8 8 0 0116 0v3a2 2 0 01-2 2h-2v-5h4M4 13v3a2 2 0 002 2h2v-5H4" />
                            </svg>
                            <span class="text-xs font-semibold leading-tight text-slate-100">{{ __('cargotrace.role_staff') }}</span>
                        </button>

                        <button
                            type="button"
                            data-role-card="CUSTOMER"
                            data-demo-email="procurement@astrakomponen.co.id"
                            data-demo-pass="CustomerCargo2026!"
                            onclick="selectLoginRole('CUSTOMER', true)"
                            title="Customer (Importer Portal)"
                            class="role-card relative flex min-h-[76px] flex-col items-center justify-center rounded-xl border border-white/15 bg-white/[0.04] px-2 py-2.5 text-center transition hover:border-sky-400/50 hover:bg-white/[0.08]"
                        >
                            <span class="role-check hidden absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#C69E68] text-white border border-white shadow-md">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <svg class="mb-1.5 h-6 w-6 text-slate-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM5 20a7 7 0 0114 0" />
                            </svg>
                            <span class="text-xs font-semibold leading-tight text-slate-100">{{ __('cargotrace.role_customer') }}</span>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-3.5">
                        @csrf

                        <div>
                            <label for="login-email" class="sr-only">{{ __('cargotrace.email_placeholder') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-300/80">
                                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <input
                                    id="login-email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="{{ __('cargotrace.email_placeholder') }}"
                                    class="login-glass-input pl-10"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="login-password" class="sr-only">{{ __('cargotrace.password_placeholder') }}</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-300/80">
                                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <input
                                    id="login-password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="{{ __('cargotrace.password_placeholder') }}"
                                    class="login-glass-input pl-10 pr-10"
                                >
                                <button
                                    type="button"
                                    onclick="togglePasswordVisibility()"
                                    aria-label="Toggle Password"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-300/80 transition hover:text-sky-300"
                                >
                                    <svg id="eye-icon-open" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                    <svg id="eye-icon-visible" class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-0.5 text-xs">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-slate-200/90">
                                <input type="checkbox" name="remember" class="login-checkbox">
                                <span>{{ __('cargotrace.remember_me') }}</span>
                            </label>
                            <button
                                type="button"
                                onclick="document.getElementById('forgot-modal').classList.remove('hidden')"
                                class="font-semibold text-[#3a3f47] hover:text-[#1f2228] hover:underline"
                            >
                                {{ __('cargotrace.forgot_password') }}
                            </button>
                        </div>

                        {{-- Champagne-Gold Sign In Button --}}
                        <button type="submit" id="login-submit-btn" class="login-gold-btn mt-2 w-full rounded-lg py-2.5 text-[15px] font-bold tracking-wide focus:outline-none focus:ring-2 focus:ring-[#C69E68]/50">
                            Sign In
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs text-[#4f545f]">
                        {{ __('cargotrace.no_account') }}
                        <button
                            type="button"
                            onclick="document.getElementById('demo-drawer').classList.toggle('hidden')"
                            class="font-bold text-[#2b2e35] underline hover:text-black"
                        >
                            {{ __('cargotrace.contact_admin') }}
                        </button>
                    </p>

                    {{-- Quick Evaluation Credentials Helper (1-click auto-fill) --}}
                    <div id="demo-drawer" class="mt-4 hidden rounded-xl border border-[#cfd3da] bg-[#ffffff] p-3 text-[11px] shadow-sm">
                        <div class="mb-2 flex items-center justify-between font-bold text-[#2b2e35]">
                            <span>Demo Portal Accounts (1-Click Fill)</span>
                            <span class="text-[10px] text-[#6b707b]">Seeder Active</span>
                        </div>
                        <div class="space-y-1.5">
                            <button type="button" onclick="fillDemoAccount('admin@cargotrace.id', 'AdminCargo2026!', 'ADMIN')" class="flex w-full items-center justify-between rounded-lg bg-[#f3eee2] px-2.5 py-1.5 text-left hover:bg-[#e7dfd0]">
                                <span class="font-bold text-[#23262c]">Company Admin</span>
                                <span class="notranslate text-[#4f545f]">admin@cargotrace.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('operator@cargotrace.id', 'OperatorCargo2026!', 'OPERATOR')" class="flex w-full items-center justify-between rounded-lg bg-[#f3eee2] px-2.5 py-1.5 text-left hover:bg-[#e7dfd0]">
                                <span class="font-bold text-[#23262c]">Logistics Staff</span>
                                <span class="notranslate text-[#4f545f]">operator@cargotrace.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('procurement@astrakomponen.co.id', 'CustomerCargo2026!', 'CUSTOMER')" class="flex w-full items-center justify-between rounded-lg bg-[#f3eee2] px-2.5 py-1.5 text-left hover:bg-[#e7dfd0]">
                                <span class="font-bold text-[#047857]">Customer: PT Astra</span>
                                <span class="notranslate text-[#4f545f]">procurement@astrakomponen.co.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('supply@techindoelektronik.co.id', 'CustomerCargo2026!', 'CUSTOMER')" class="flex w-full items-center justify-between rounded-lg bg-[#f3eee2] px-2.5 py-1.5 text-left hover:bg-[#e7dfd0]">
                                <span class="font-bold text-[#047857]">Customer: PT TechIndo</span>
                                <span class="notranslate text-[#4f545f]">supply@techindoelektronik.co.id</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Bottom Copyright Footer --}}
        <footer class="flex flex-wrap items-center justify-between gap-3 pt-2 text-[11px] font-medium text-[#5A554E]">
            <p>© {{ date('Y') }} FizdTrack. All rights reserved.</p>
            <p class="notranslate text-[11px] font-medium text-[#5A554E]">UTC <span data-live-tz="UTC">--:--:--</span> • WIB <span data-live-tz="Asia/Jakarta">--:--:--</span></p>
        </footer>
    </div>

    {{-- Forgot Password Modal --}}
    <div id="forgot-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">
        <div class="glass-panel w-full max-w-md rounded-2xl p-6">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Account Password Reset</h3>
                <button type="button" onclick="document.getElementById('forgot-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <p class="text-sm leading-relaxed text-slate-300">
                For supply-chain RBAC security, account credentials and role permissions are provisioned centrally by your Logistics Administrator.
                Please contact <span class="notranslate font-semibold text-sky-400">admin@cargotrace.id</span> to issue a temporary reset.
            </p>
            <div class="mt-5 flex justify-end">
                <button type="button" onclick="document.getElementById('forgot-modal').classList.add('hidden')" class="btn-electric">Close</button>
            </div>
        </div>
    </div>

    <script>
        function revealLoginStage() {
            const stage = document.getElementById('login-stage-content');
            const fleet = document.getElementById('login-intro-fleet');
            if (stage) {
                stage.classList.remove('login-stage-hidden');
                stage.classList.add('login-stage-reveal');
            }
            if (fleet) {
                fleet.style.opacity = '0';
                setTimeout(() => fleet.classList.add('hidden'), 500);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const fleet = document.getElementById('login-intro-fleet');
            if (fleet) {
                setTimeout(revealLoginStage, 1250);
            }
        });

        function selectLoginRole(role, fillIfEmptyOrDemo = false) {
            const cards = document.querySelectorAll('.role-card');
            let targetCard = null;

            cards.forEach((card) => {
                const isTarget = card.getAttribute('data-role-card') === role;
                const check = card.querySelector('.role-check');

                if (isTarget) {
                    targetCard = card;
                    card.classList.add('role-active');
                    if (check) check.classList.remove('hidden');
                } else {
                    card.classList.remove('role-active');
                    if (check) check.classList.add('hidden');
                }
            });

            if (fillIfEmptyOrDemo && targetCard) {
                const emailInput = document.getElementById('login-email');
                const passInput = document.getElementById('login-password');
                const knownDemos = [
                    '',
                    'admin@cargotrace.id',
                    'operator@cargotrace.id',
                    'procurement@astrakomponen.co.id',
                    'supply@techindoelektronik.co.id',
                    'import@medikafarma.co.id',
                ];
                if (knownDemos.includes(emailInput.value.trim())) {
                    emailInput.value = targetCard.getAttribute('data-demo-email');
                    passInput.value = targetCard.getAttribute('data-demo-pass');
                }
            }
        }

        function fillDemoAccount(email, pass, role) {
            selectLoginRole(role, false);
            document.getElementById('login-email').value = email;
            document.getElementById('login-password').value = pass;
        }

        function togglePasswordVisibility() {
            const input = document.getElementById('login-password');
            const openIcon = document.getElementById('eye-icon-open');
            const visibleIcon = document.getElementById('eye-icon-visible');
            const showingText = input.type === 'password';
            input.type = showingText ? 'text' : 'password';
            if (openIcon && visibleIcon) {
                openIcon.classList.toggle('hidden', showingText);
                visibleIcon.classList.toggle('hidden', !showingText);
            }
        }
    </script>
</body>
</html>
