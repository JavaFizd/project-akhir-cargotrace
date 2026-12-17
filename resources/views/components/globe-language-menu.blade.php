@props(['align' => 'right', 'idPrefix' => 'nav', 'variant' => 'default', 'tone' => 'dark'])

@php
    $currentLocale = app()->getLocale();
    $panelId = $idPrefix . '-lang-dropdown';
    $worldLanguages = [
        'ar' => 'العربية (Arabic)',
        'zh-CN' => '中文 (简体 Chinese)',
        'zh-TW' => '中文 (繁體 Chinese)',
        'nl' => 'Nederlands (Dutch)',
        'fr' => 'Français (French)',
        'de' => 'Deutsch (German)',
        'hi' => 'हिन्दी (Hindi)',
        'it' => 'Italiano (Italian)',
        'ja' => '日本語 (Japanese)',
        'ko' => '한국어 (Korean)',
        'ms' => 'Bahasa Melayu (Malay)',
        'pt' => 'Português (Portuguese)',
        'ru' => 'Русский (Russian)',
        'es' => 'Español (Spanish)',
        'th' => 'ไทย (Thai)',
        'tr' => 'Türkçe (Turkish)',
        'vi' => 'Tiếng Việt (Vietnamese)',
        'pl' => 'Polski (Polish)',
        'sv' => 'Svenska (Swedish)',
        'el' => 'Ελληνικά (Greek)',
        'bn' => 'বাংলা (Bengali)',
        'fil' => 'Filipino (Tagalog)',
        'sw' => 'Kiswahili (Swahili)',
    ];
@endphp

<div class="relative inline-block text-left">
    @if ($variant === 'minimal')
        <button
            type="button"
            data-dropdown-toggle="{{ $panelId }}"
            title="Select Language / Pilih Bahasa ({{ strtoupper($currentLocale) }})"
            class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-transparent bg-transparent transition {{ $tone === 'light' ? 'text-[#3E3C3A] hover:border-[#C69E68]/50 hover:bg-white/60 hover:text-[#B58D56]' : 'text-white/90 hover:border-white/25 hover:bg-white/[0.08] hover:text-sky-300' }}"
        >
            <svg class="h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a14.5 14.5 0 010 18M12 3a14.5 14.5 0 000 18" />
            </svg>
        </button>
    @else
        <button
            type="button"
            data-dropdown-toggle="{{ $panelId }}"
            title="Select Language / Pilih Bahasa"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-400/20 bg-ocean-850/75 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:border-sky-400/50 hover:text-white"
        >
            <svg class="h-4 w-4 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a15 15 0 010 18M12 3a15 15 0 000 18" />
            </svg>
            <span class="notranslate uppercase tracking-wide">{{ $currentLocale }}</span>
            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>
    @endif

    <div
        id="{{ $panelId }}"
        data-dropdown-panel
        class="{{ $align === 'left' ? 'left-0' : 'right-0' }} glass-panel absolute z-50 mt-2 hidden w-72 rounded-2xl p-3.5"
    >
        <div class="mb-2.5 flex items-center justify-between border-b border-slate-400/15 pb-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-sky-300">Hybrid Language Selector</span>
            <span class="notranslate rounded bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold text-sky-300">{{ strtoupper($currentLocale) }}</span>
        </div>

        <p class="mb-2 text-[11px] text-slate-400">Native Logistics Dictionaries (Exact Terms):</p>
        <div class="mb-3 grid grid-cols-2 gap-2">
            <button
                type="button"
                onclick="window.resetWorldLanguage('{{ route('locale.switch', 'en') }}')"
                class="flex items-center justify-between rounded-xl border px-3 py-2 text-xs font-medium transition {{ $currentLocale === 'en' ? 'border-sky-400 bg-sky-500/20 text-white' : 'border-slate-400/20 bg-ocean-950/60 text-slate-300 hover:border-sky-400/40' }}"
            >
                <span>English</span>
                <span class="notranslate text-[10px] text-sky-300">EN</span>
            </button>
            <button
                type="button"
                onclick="window.resetWorldLanguage('{{ route('locale.switch', 'id') }}')"
                class="flex items-center justify-between rounded-xl border px-3 py-2 text-xs font-medium transition {{ $currentLocale === 'id' ? 'border-sky-400 bg-sky-500/20 text-white' : 'border-slate-400/20 bg-ocean-950/60 text-slate-300 hover:border-sky-400/40' }}"
            >
                <span>Indonesia</span>
                <span class="notranslate text-[10px] text-sky-300">ID</span>
            </button>
        </div>

        <div class="border-t border-slate-400/15 pt-2.5">
            <label for="world-language-select" class="mb-1.5 block text-[11px] text-slate-400">All World Countries / Auto-Translate:</label>
            <select
                id="world-language-select"
                onchange="window.loadWorldLanguageTranslator(this.value)"
                class="navy-input py-2 text-xs"
            >
                <option value="">-- Choose Any World Language --</option>
                @foreach ($worldLanguages as $code => $label)
                    <option value="{{ $code }}">{{ $label }}</option>
                @endforeach
            </select>
            <div id="world-lang-status" class="mt-1.5 hidden text-[10px] font-medium text-sky-300"></div>
            <p class="mt-2 text-[10px] leading-relaxed text-slate-400">
                Technical codes, UN/LOCODEs, rates, clocks, and Leaflet maps stay protected via <code class="notranslate text-sky-300">.notranslate</code>.
            </p>
        </div>

        <div id="google_translate_element" style="position:fixed;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;"></div>
    </div>
</div>
