/**
 * Gestión de tema Claro / Oscuro / Automático según preferencia del sistema (Windows/Android/iOS).
 */
const THEME_STORAGE_KEY = 's13-theme';

export function resolveTheme(pref) {
    if (pref === 'light' || pref === 'dark') return pref;
    if (pref === 'workshop') return 'light';
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

export function applyTheme(pref = 'auto', save = true) {
    const normalized = ['light', 'dark', 'auto'].includes(pref) ? pref : (pref === 'workshop' ? 'light' : 'auto');
    if (save) {
        try { localStorage.setItem(THEME_STORAGE_KEY, normalized); } catch {}
    }
    const resolved = resolveTheme(normalized);
    $('html')
        .attr('data-bs-theme', resolved)
        .attr('data-s13-theme-pref', normalized);

    $('.s13-theme-btn').each(function () {
        const isActive = $(this).data('themeValue') === normalized;
        $(this).toggleClass('active', isActive).attr('aria-pressed', isActive ? 'true' : 'false');
    });
}

export function initThemeManager() {
    let saved = 'auto';
    try { saved = localStorage.getItem(THEME_STORAGE_KEY) || 'auto'; } catch {}
    applyTheme(saved, false);

    $(document).on('click', '.s13-theme-btn', function () {
        applyTheme(String($(this).data('themeValue') || 'auto'), true);
    });

    const mq = window.matchMedia('(prefers-color-scheme: dark)');
    mq.addEventListener?.('change', () => {
        let current = 'auto';
        try { current = localStorage.getItem(THEME_STORAGE_KEY) || 'auto'; } catch {}
        if (current === 'auto') applyTheme('auto', false);
    });
}
