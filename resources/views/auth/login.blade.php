<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — FizdTrace | {{ __('cargotrace.app_tagline') }}</title>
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
        .login-cream-card {
            background: rgba(243, 237, 224, 0.96) !important;
            border: 1px solid #d5d8de !important;
            box-shadow: 0 24px 55px rgba(0, 0, 0, 0.45) !important;
            color: #2b2e35 !important;
        }
        .login-cream-card h2,
        .login-cream-card .text-white {
            color: #23262c !important;
        }
        .login-cream-card .text-zinc-300\/90,
        .login-cream-card .text-slate-300\/85,
        .login-cream-card .text-slate-200\/90,
        .login-cream-card .text-slate-200\/85,
        .login-cream-card .text-slate-100 {
            color: #4f545f !important;
        }
        .login-cream-card .login-glass-input {
            background: #ffffff !important;
            border: 1px solid #c9cdd6 !important;
            color: #23262c !important;
        }
        .login-cream-card .login-glass-input::placeholder {
            color: #8b909a !important;
        }
        .login-cream-card .role-card {
            background: #ffffff !important;
            border-color: #cfd3da !important;
        }
        .login-cream-card .role-card.role-active {
            background: #434852 !important;
            border-color: #31353d !important;
            box-shadow: 0 8px 18px rgba(49, 53, 61, 0.22) !important;
        }
        .login-cream-card .role-card.role-active span,
        .login-cream-card .role-card.role-active svg {
            color: #ffffff !important;
        }
    </style>
</head>
<body class="relative min-h-screen overflow-x-hidden bg-[#0c0d10] text-zinc-100 antialiased">
    {{-- Full-Bleed Warm Cream & Soft Gray Harmonized Port Cover Backdrop --}}
    <div class="fixed inset-0 z-0 overflow-hidden bg-[#efe9dc]">
        <img
            src="{{ asset('images/hero-port.jpg') }}?v={{ @filemtime(public_path('images/hero-port.jpg')) ?: 1 }}"
            alt="FizdTrace Global Maritime Terminal"
            class="h-full w-full object-cover object-center opacity-100"
            style="filter: sepia(0.20) saturate(1.06) contrast(0.98) brightness(1.02);"
        >
        {{-- Warm Cream-Charcoal readability gradient matching Cream, White & Soft Gray theme --}}
        <div class="absolute inset-0 bg-gradient-to-r from-[#2c2a26]/72 via-[#3a3630]/25 to-[#efe9dc]/20"></div>
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#2c2a26]/70 to-transparent"></div>
        <div class="absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-[#2c2a26]/50 to-transparent"></div>
    </div>

    <div class="relative z-10 mx-auto flex min-h-screen max-w-[1360px] flex-col justify-between px-5 py-4 sm:px-8 lg:px-12">
        {{-- Top Header Bar --}}
        <header class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="group inline-flex items-center transition hover:opacity-95">
                <x-brand-logo size="md" :subtitle="__('cargotrace.app_tagline')" />
            </a>

            <div class="flex items-center gap-4 sm:gap-5">
                <nav class="hidden items-center gap-3 text-[13px] font-medium text-slate-200/95 sm:flex">
                    <span>{{ __('cargotrace.nav_track') }}</span>
                    <span class="text-sky-400">•</span>
                    <span>{{ __('cargotrace.nav_monitor') }}</span>
                    <span class="text-sky-400">•</span>
                    <span>{{ __('cargotrace.nav_optimize') }}</span>
                </nav>

                <x-globe-language-menu idPrefix="login" align="right" variant="minimal" />
            </div>
        </header>

        {{-- Main Split Content --}}
        <main class="my-auto grid grid-cols-1 items-center gap-8 py-4 lg:grid-cols-12 lg:gap-10">
            {{-- Left Hero Showcase (Lifted cleanly above ship & truck without inflating viewport height) --}}
            <section class="lg:col-span-7 lg:-mt-16 space-y-4">
                <div class="inline-flex items-center gap-2.5 rounded-full border border-white/25 bg-[#081732]/65 px-3.5 py-1.5 backdrop-blur-md">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    </span>
                    <span class="text-xs font-medium tracking-wide text-slate-100">{{ __('cargotrace.hero_badge') }}</span>
                </div>

                <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight text-white drop-shadow-[0_2px_18px_rgba(0,0,0,0.65)] sm:text-[46px] xl:text-[50px]">
                    {{ __('cargotrace.hero_title_1') }}<br>
                    {{ __('cargotrace.hero_title_2_pre') }}
                    <span class="bg-gradient-to-r from-sky-400 via-cyan-300 to-sky-300 bg-clip-text text-transparent font-extrabold drop-shadow-[0_0_24px_rgba(56,189,248,0.55)]">
                        {{ __('cargotrace.hero_title_2_accent') }}
                    </span>
                    {{ __('cargotrace.hero_title_2_post') }}
                </h1>

                <p class="max-w-[445px] text-[15px] leading-relaxed text-slate-200/95 drop-shadow-[0_1px_12px_rgba(0,0,0,0.65)] sm:text-base">
                    {{ __('cargotrace.hero_subtitle') }}
                </p>

                <div class="grid max-w-[496px] grid-cols-2 gap-3 pt-1 sm:grid-cols-4">
                    <div class="login-feature-tile flex min-h-[104px] flex-col items-center justify-center rounded-xl px-2.5 py-3.5 text-center">
                        <svg class="mb-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.8-6.3A2 2 0 016.7 9.3h10.6a2 2 0 011.9 1.4L21 17M4 17h16M7 9.3V5h10v4.3M4 20c2 1 4 1 6 0s4-1 6 0 4 1 4 0" />
                        </svg>
                        <span class="text-[11px] font-medium leading-tight text-slate-100">{{ __('cargotrace.pill_tracking') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[104px] flex-col items-center justify-center rounded-xl px-2.5 py-3.5 text-center">
                        <svg class="mb-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16v-3m4 3v-5m4 5v-4m4 4V9M6 10l4-3 3 2 6-5m0 0h-3.5m3.5 0V7" />
                        </svg>
                        <span class="text-[11px] font-medium leading-tight text-slate-100">{{ __('cargotrace.pill_market') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[104px] flex-col items-center justify-center rounded-xl px-2.5 py-3.5 text-center">
                        <svg class="mb-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15a4 4 0 01-.4-7.98A5 5 0 0116.5 8a3.5 3.5 0 01.5 6.96M9 19l-1 2m4-2l-1 2m4-2l-1 2" />
                        </svg>
                        <span class="text-[11px] font-medium leading-tight text-slate-100">{{ __('cargotrace.pill_weather') }}</span>
                    </div>

                    <div class="login-feature-tile flex min-h-[104px] flex-col items-center justify-center rounded-xl px-2.5 py-3.5 text-center">
                        <svg class="mb-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.4-7 10-4-1.6-7-5.5-7-10V6l7-3zm-2.5 9l1.8 1.8 3.7-3.8" />
                        </svg>
                        <span class="text-[11px] font-medium leading-tight text-slate-100">{{ __('cargotrace.pill_risk') }}</span>
                    </div>
                </div>
            </section>

            {{-- Right Soft Cream & Soft Gray Login Panel --}}
            <section class="lg:col-span-5">
                <div class="login-cream-card mx-auto w-full max-w-[425px] rounded-[20px] px-7 py-8 sm:px-9 sm:py-9 lg:ml-auto lg:mr-0">
                    <div class="mb-6 flex flex-col items-center text-center">
                        <x-brand-logo size="lg" :subtitle="__('cargotrace.app_system')" />

                        <h2 class="mt-5 text-[26px] font-bold tracking-tight text-white">{{ __('cargotrace.welcome_back') }}</h2>
                        <p class="mt-1 text-[13px] text-zinc-300/90">{{ __('cargotrace.sign_in_prompt') }}</p>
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
                            <span class="role-check absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#2f3238] text-[#faf7f0] border border-[#faf7f0] shadow-md">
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
                            <span class="role-check hidden absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-zinc-100 text-zinc-950 shadow-md">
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
                            <span class="role-check hidden absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-zinc-100 text-zinc-950 shadow-md">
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
                                class="font-medium text-sky-400 hover:text-sky-300"
                            >
                                {{ __('cargotrace.forgot_password') }}
                            </button>
                        </div>

                        {{-- Clean Sign In Button (Soft Charcoal Gray on Soft Cream) --}}
                        <button type="submit" id="login-submit-btn" class="mt-2 w-full rounded-lg bg-[#2f3238] py-2.5 text-[15px] font-bold tracking-wide text-[#faf7f0] shadow-[0_8px_20px_rgba(35,37,42,0.28)] transition duration-200 hover:bg-[#23252a] focus:outline-none focus:ring-2 focus:ring-zinc-500/50">
                            Sign In
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs text-slate-300/85">
                        {{ __('cargotrace.no_account') }}
                        <button
                            type="button"
                            onclick="document.getElementById('demo-drawer').classList.toggle('hidden')"
                            class="font-semibold text-sky-400 hover:text-sky-300"
                        >
                            {{ __('cargotrace.contact_admin') }}
                        </button>
                    </p>

                    {{-- Quick Evaluation Credentials Helper (1-click auto-fill) --}}
                    <div id="demo-drawer" class="mt-4 hidden rounded-xl border border-sky-400/25 bg-[#07152F]/80 p-3 text-[11px] backdrop-blur-md">
                        <div class="mb-2 flex items-center justify-between font-semibold text-sky-300">
                            <span>Demo Portal Accounts (1-Click Fill)</span>
                            <span class="text-[10px] text-slate-400">Seeder Active</span>
                        </div>
                        <div class="space-y-1.5">
                            <button type="button" onclick="fillDemoAccount('admin@cargotrace.id', 'AdminCargo2026!', 'ADMIN')" class="flex w-full items-center justify-between rounded-lg bg-white/[0.06] px-2.5 py-1.5 text-left hover:bg-white/[0.12]">
                                <span class="font-semibold text-white">Company Admin</span>
                                <span class="notranslate text-slate-300">admin@cargotrace.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('operator@cargotrace.id', 'OperatorCargo2026!', 'OPERATOR')" class="flex w-full items-center justify-between rounded-lg bg-white/[0.06] px-2.5 py-1.5 text-left hover:bg-white/[0.12]">
                                <span class="font-semibold text-sky-300">Logistics Staff</span>
                                <span class="notranslate text-slate-300">operator@cargotrace.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('procurement@astrakomponen.co.id', 'CustomerCargo2026!', 'CUSTOMER')" class="flex w-full items-center justify-between rounded-lg bg-white/[0.06] px-2.5 py-1.5 text-left hover:bg-white/[0.12]">
                                <span class="font-semibold text-emerald-300">Customer: PT Astra</span>
                                <span class="notranslate text-slate-300">procurement@astrakomponen.co.id</span>
                            </button>
                            <button type="button" onclick="fillDemoAccount('supply@techindoelektronik.co.id', 'CustomerCargo2026!', 'CUSTOMER')" class="flex w-full items-center justify-between rounded-lg bg-white/[0.06] px-2.5 py-1.5 text-left hover:bg-white/[0.12]">
                                <span class="font-semibold text-emerald-300">Customer: PT TechIndo</span>
                                <span class="notranslate text-slate-300">supply@techindoelektronik.co.id</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Bottom Copyright Footer --}}
        <footer class="flex flex-wrap items-center justify-between gap-3 pt-2 text-[11px] text-slate-300/80">
            <p>© {{ date('Y') }} FizdTrace. All rights reserved.</p>
            <p class="notranslate text-[11px] text-slate-300/80">UTC <span data-live-tz="UTC">--:--:--</span> • WIB <span data-live-tz="Asia/Jakarta">--:--:--</span></p>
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
