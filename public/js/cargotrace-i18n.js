/**
 * FizdTrack Hybrid Language Switcher
 * - Native Laravel EN/ID switching (zero API errors, exact logistics terms)
 * - Clean Google Translate Element bridge for 16+ world languages
 */
(function () {
    'use strict';

    // Hide Google Translate top banner & body offset cleanly
    const style = document.createElement('style');
    style.textContent = [
        '.goog-te-banner-frame.skiptranslate, iframe.goog-te-banner-frame, .VIpgJd-ZVi9od-ORHb-OEVmcd { display: none !important; }',
        'body { top: 0px !important; position: static !important; }',
        '.goog-tooltip, .goog-tooltip:hover { display: none !important; }',
        '.goog-text-highlight { background-color: transparent !important; box-shadow: none !important; }',
    ].join('\n');
    document.head.appendChild(style);

    function setGoogleTranslateCookie(langCode) {
        if (!langCode || langCode === 'native') {
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=' + window.location.hostname + ';';
            localStorage.removeItem('cargotrace_world_lang');
            return;
        }
        const value = '/auto/' + langCode;
        document.cookie = 'googtrans=' + value + '; path=/;';
        localStorage.setItem('cargotrace_world_lang', langCode);
    }

    function triggerGoogleCombo(langCode, attemptsLeft) {
        const gtCombo = document.querySelector('.goog-te-combo');
        if (gtCombo) {
            gtCombo.value = langCode;
            gtCombo.dispatchEvent(new Event('change'));
            const statusBadge = document.getElementById('world-lang-status');
            if (statusBadge) statusBadge.classList.add('hidden');
            return;
        }
        if (attemptsLeft > 0) {
            setTimeout(function () {
                triggerGoogleCombo(langCode, attemptsLeft - 1);
            }, 250);
        }
    }

    window.loadWorldLanguageTranslator = function (langCode) {
        if (!langCode) return;

        // If user picks native English or Indonesian, use Laravel's exact native dictionary
        if (langCode === 'en' || langCode === 'id') {
            window.resetWorldLanguage('/locale/' + langCode);
            return;
        }

        setGoogleTranslateCookie(langCode);

        const statusBadge = document.getElementById('world-lang-status');
        if (statusBadge) {
            statusBadge.textContent = 'Menerjemahkan (' + langCode.toUpperCase() + ')...';
            statusBadge.classList.remove('hidden');
        }

        if (document.querySelector('.goog-te-combo')) {
            triggerGoogleCombo(langCode, 5);
            return;
        }

        window.googleTranslateElementInit = function () {
            if (!window.google || !window.google.translate) return;
            const targetEl = document.getElementById('google_translate_element');
            if (!targetEl) return;

            targetEl.innerHTML = '';
            new window.google.translate.TranslateElement(
                {
                    pageLanguage: document.documentElement.lang || 'id',
                    autoDisplay: false,
                },
                'google_translate_element'
            );

            triggerGoogleCombo(langCode, 16);
        };

        if (!document.getElementById('google-translate-script')) {
            const script = document.createElement('script');
            script.id = 'google-translate-script';
            script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            script.async = true;
            script.onerror = function () {
                if (statusBadge) {
                    statusBadge.textContent = 'Offline / Firewall: Bahasa EN/ID aktif';
                }
            };
            document.head.appendChild(script);
        } else if (typeof window.googleTranslateElementInit === 'function') {
            window.googleTranslateElementInit();
        }
    };

    window.resetWorldLanguage = function (localeUrl) {
        setGoogleTranslateCookie(null);
        window.location.href = localeUrl;
    };

    document.addEventListener('DOMContentLoaded', function () {
        const savedWorldLang = localStorage.getItem('cargotrace_world_lang');
        if (savedWorldLang && savedWorldLang !== 'en' && savedWorldLang !== 'id') {
            const selectEl = document.getElementById('world-language-select');
            if (selectEl) selectEl.value = savedWorldLang;
            window.loadWorldLanguageTranslator(savedWorldLang);
        }
    });
})();
