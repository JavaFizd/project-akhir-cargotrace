import L from 'leaflet';
import Chart from 'chart.js/auto';

// Configure global Chart.js defaults for Deep Ocean Navy contrast
Chart.defaults.color = '#94a3b8';
Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.12)';
Chart.defaults.font.family = "'Inter', 'Plus Jakarta Sans', system-ui, sans-serif";
Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(7, 18, 38, 0.96)';
Chart.defaults.plugins.tooltip.borderColor = 'rgba(56, 189, 248, 0.35)';
Chart.defaults.plugins.tooltip.borderWidth = 1;
Chart.defaults.plugins.tooltip.titleColor = '#f8fafc';
Chart.defaults.plugins.tooltip.bodyColor = '#cbd5e1';

window.L = L;
window.Chart = Chart;

/**
 * Create a clean SVG circle/pin DivIcon so Vite/shared hosting never suffers from missing default marker PNG paths.
 */
window.cargoMarkerIcon = function cargoMarkerIcon(color = '#38bdf8', pulse = false, size = 14) {
    const ring = pulse
        ? `<span style="position:absolute;inset:-6px;border-radius:9999px;background:${color};opacity:0.35;animation:ping 1.8s cubic-bezier(0,0,0.2,1) infinite;"></span>`
        : '';

    return L.divIcon({
        className: 'cargo-custom-marker',
        html: `<div style="position:relative;width:${size}px;height:${size}px;display:flex;align-items:center;justify-content:center;">
            ${ring}
            <span style="width:${size}px;height:${size}px;border-radius:9999px;background:${color};border:2px solid #040b17;box-shadow:0 0 12px ${color};display:block;"></span>
        </div>`,
        iconSize: [size, size],
        iconAnchor: [size / 2, size / 2],
        popupAnchor: [0, -(size / 2 + 4)],
    });
};

/**
 * Create a vessel / cargo badge icon on interactive maps.
 */
window.cargoVesselIcon = function cargoVesselIcon(color = '#38bdf8', label = '') {
    return L.divIcon({
        className: 'cargo-vessel-marker',
        html: `<div class="notranslate" style="display:flex;align-items:center;gap:4px;transform:translate(-50%,-50%);">
            <span style="width:16px;height:16px;border-radius:9999px;background:${color};border:2px solid #f8fafc;box-shadow:0 0 14px ${color};display:inline-flex;align-items:center;justify-content:center;">
                <span style="width:5px;height:5px;border-radius:9999px;background:#040b17;"></span>
            </span>
            ${label ? `<span style="background:rgba(4,11,23,0.88);border:1px solid ${color};color:#e2e8f0;font-size:10px;font-weight:700;padding:1px 6px;border-radius:6px;white-space:nowrap;">${label}</span>` : ''}
        </div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 12],
    });
};

/**
 * Update all live UTC, WIB (Asia/Jakarta), and dynamic port/country IANA timezone clocks every second.
 */
function updateLiveClocks() {
    const now = new Date();
    const clockNodes = document.querySelectorAll('[data-live-tz]');

    clockNodes.forEach((el) => {
        const tz = el.getAttribute('data-live-tz') || 'UTC';
        const showDate = el.getAttribute('data-show-date') === '1';

        try {
            const formatter = new Intl.DateTimeFormat('en-GB', {
                timeZone: tz,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
                ...(showDate ? { day: '2-digit', month: 'short' } : {}),
            });
            el.textContent = formatter.format(now);
        } catch {
            el.textContent = now.toISOString().slice(11, 19);
        }
    });
}

/**
 * Global Hybrid Language Switcher (Native Laravel EN/ID + Google Translate bridge for all world languages).
 */
function setGoogleTranslateCookie(langCode) {
    if (!langCode || langCode === 'native') {
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        localStorage.removeItem('cargotrace_world_lang');
        return;
    }

    const value = `/en/${langCode}`;
    document.cookie = `googtrans=${value}; path=/`;
    localStorage.setItem('cargotrace_world_lang', langCode);
}

window.loadWorldLanguageTranslator = function loadWorldLanguageTranslator(langCode) {
    if (!langCode) {
        return;
    }

    setGoogleTranslateCookie(langCode);

    const statusBadge = document.getElementById('world-lang-status');
    if (statusBadge) {
        statusBadge.textContent = `Translating (${langCode.toUpperCase()})...`;
        statusBadge.classList.remove('hidden');
    }

    if (document.getElementById('google-translate-script')) {
        const gtCombo = document.querySelector('.goog-te-combo');
        if (gtCombo) {
            gtCombo.value = langCode;
            gtCombo.dispatchEvent(new Event('change'));
            return;
        }
    }

    window.googleTranslateElementInit = function googleTranslateElementInit() {
        if (!window.google || !window.google.translate) {
            return;
        }
        new window.google.translate.TranslateElement(
            {
                pageLanguage: 'en',
                autoDisplay: false,
            },
            'google_translate_element'
        );

        setTimeout(() => {
            const gtCombo = document.querySelector('.goog-te-combo');
            if (gtCombo) {
                gtCombo.value = langCode;
                gtCombo.dispatchEvent(new Event('change'));
            }
        }, 400);
    };

    const script = document.createElement('script');
    script.id = 'google-translate-script';
    script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
    script.async = true;
    script.onerror = () => {
        if (statusBadge) {
            statusBadge.textContent = 'Offline / Firewall: Native EN/ID active';
        }
    };
    document.head.appendChild(script);
};

window.resetWorldLanguage = function resetWorldLanguage(localeUrl) {
    setGoogleTranslateCookie(null);
    window.location.href = localeUrl;
};

document.addEventListener('DOMContentLoaded', () => {
    updateLiveClocks();
    setInterval(updateLiveClocks, 1000);

    // Restore selected world language if active
    const savedWorldLang = localStorage.getItem('cargotrace_world_lang');
    if (savedWorldLang) {
        const selector = document.getElementById('world-language-select');
        if (selector) {
            selector.value = savedWorldLang;
        }
        window.loadWorldLanguageTranslator(savedWorldLang);
    }

    // Globe dropdown toggles (shared across Login & Dashboard)
    document.querySelectorAll('[data-dropdown-toggle]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const targetId = btn.getAttribute('data-dropdown-toggle');
            const panel = document.getElementById(targetId);
            if (!panel) {
                return;
            }
            document.querySelectorAll('[data-dropdown-panel]').forEach((other) => {
                if (other.id !== targetId) {
                    other.classList.add('hidden');
                }
            });
            panel.classList.toggle('hidden');
        });
    });

    document.addEventListener('click', (event) => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
            if (!panel.contains(event.target)) {
                panel.classList.add('hidden');
            }
        });
    });
});
