import { escapeHtml } from './MensajeriaHelper.js';
import { validarCampo } from './ValidadorHelper.js';

/**
 * Helper reutilizable para Selects con buscador y carga perezosa (Lazy Select) vía Tom Select.
 * Evita volcar catálogos extensos al DOM o al payload inicial: consulta al servidor bajo demanda (LIMIT 25).
 */
export function crearLazySelect(selector, config = {}) {
    const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if (!el || typeof window.TomSelect !== 'function') {
        return null;
    }
    if (el.tomselect) {
        el.tomselect.destroy();
    }

    const requerido = config.requerido ?? true;
    const placeholder = config.placeholder || el.getAttribute('data-placeholder') || 'Escribe para buscar...';
    let reqSeq = 0;

    const ts = new window.TomSelect(el, {
        valueField: 'id',
        labelField: 'text',
        searchField: ['text', 'subtext'],
        maxItems: 1,
        maxOptions: config.maxOptions || 25,
        preload: 'focus',
        loadThrottle: config.debounceMs || 220,
        openOnFocus: true,
        create: false,
        placeholder,
        shouldLoad: (query) => (typeof config.puedeBuscar === 'function' ? Boolean(config.puedeBuscar(query)) : true),
        load: async (query, callback) => {
            const seq = ++reqSeq;
            try {
                const items = await config.fetcher(String(query || '').trim());
                if (seq !== reqSeq) {
                    callback();
                    return;
                }
                callback(Array.isArray(items) ? items : []);
            } catch {
                callback([]);
            }
        },
        render: {
            option: (data) => `
                <div class="s13-ts-option">
                    <div class="fw-semibold small text-truncate">${escapeHtml(data.text || '')}</div>
                    ${data.subtext ? `<div class="small s13-muted s13-tabular">${escapeHtml(data.subtext)}</div>` : ''}
                </div>`,
            item: (data) => `
                <div class="d-flex align-items-baseline gap-1 text-truncate">
                    <span class="text-truncate">${escapeHtml(data.text || '')}</span>${data.subtext ? `<span class="s13-muted small s13-tabular flex-shrink-0">(${escapeHtml(data.subtext)})</span>` : ''}
                </div>`,
            loading: () => `
                <div class="p-2 small s13-muted d-flex align-items-center gap-2">
                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                    <span>Buscando...</span>
                </div>`,
            no_results: (data) => `
                <div class="p-2 small s13-muted">Sin coincidencias para "${escapeHtml(data.input || '')}".</div>`,
        },
        onChange: (val) => {
            validarCampo(el, 'select', requerido);
            if (typeof config.onChange === 'function') {
                config.onChange(String(val || ''));
            }
        },
    });

    const api = {
        ts,
        setValor(id, text, subtext = '') {
            const val = String(id || '').trim();
            ts.clear(true);
            ts.clearOptions();
            ts.loadedSearches = {};
            if (val !== '') {
                ts.addOption({ id: val, text: String(text || val), subtext: String(subtext || '') });
                ts.setValue(val, true);
            }
            $(el).removeClass('is-valid is-invalid');
            $(ts.wrapper).removeClass('is-valid is-invalid');
        },
        resetear(nuevoPlaceholder = null) {
            ts.clear(true);
            ts.clearOptions();
            ts.loadedSearches = {};
            if (typeof nuevoPlaceholder === 'string') {
                ts.settings.placeholder = nuevoPlaceholder;
                ts.inputState();
            }
            $(el).removeClass('is-valid is-invalid');
            $(ts.wrapper).removeClass('is-valid is-invalid');
        },
        setDeshabilitado(flag) {
            if (flag) {
                ts.disable();
            } else {
                ts.enable();
            }
        },
        getValor() {
            return String(ts.getValue() || '');
        },
        validar() {
            return validarCampo(el, 'select', requerido);
        },
    };

    return api;
}
