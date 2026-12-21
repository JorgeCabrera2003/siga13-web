/**
 * Helper centralizado de validación y formateo (DRY / SOLID).
 * Consume el catálogo único emitido desde backend (window.SIGA13_PATTERNS) para garantizar
 * paridad exacta cliente/servidor sin duplicar expresiones regulares.
 */
const FALLBACK_PATTERNS = {
    id: /^[A-Za-z0-9-]{3,35}$/,
    usuario: /^[0-9a-zA-Z_@.]{3,80}$/,
    password: /^.{4,100}$/,
    nombre_persona: /^[A-Za-zÁÉÍÓÚÜáéíóúüñÑçÇ\s'.-]{3,80}$/u,
    nombre_objeto: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s.,()/-]{2,80}$/u,
    marca_modelo: /^[0-9A-Za-zÁÉÍÓÚÜáéíóúüñÑçÇ\s./-]{2,60}$/u,
    descripcion: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s.,():;/-]{0,180}$/u,
    tipo_cat: /^(repuesto|consumible)$/,
    correo: /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/,
    telefono: /^[0-9+\-\s()]{7,20}$/,
    telefono_ve: /^(?:04(?:12|14|16|22|24|26)|02[0-9]{2})-[0-9]{7}$/,
    cedula_tipo: /^[VEJPG]$/,
    cedula_num: /^[0-9]{6,10}(?:-[0-9])?$/,
    cedula_rif: /^[VEJPG]-[0-9]{6,10}(?:-[0-9])?$/i,
    placa: /^[A-Z0-9]{5,8}(?:-[A-Z0-9]{1,3})?$/i,
};

function compilarPatronesBackend() {
    const mapa = { ...FALLBACK_PATTERNS };
    const raw = typeof window !== 'undefined' ? window.SIGA13_PATTERNS : null;
    if (raw && typeof raw === 'object') {
        for (const [key, def] of Object.entries(raw)) {
            if (!def || typeof def.source !== 'string') continue;
            try {
                mapa[key] = new RegExp(def.source, def.flags || '');
            } catch {
                // Mantiene fallback local si algún navegador antiguo rechaza una bandera
            }
        }
    }
    return mapa;
}

export const REGEX = compilarPatronesBackend();

export const MENSAJES_VALIDACION = {
    cedula_num: 'Ingresa entre 6 y 10 dígitos (ej. 12345678).',
    cedula_rif: 'Formato esperado: V-12345678 o J-12345678-9.',
    nombre_persona: 'Escribe un nombre válido de solo letras y espacios (3 a 80 caracteres).',
    nombre_objeto: 'Escribe entre 2 y 80 caracteres válidos.',
    marca_modelo: 'Usa entre 2 y 60 caracteres válidos (ej. Toyota, Corolla).',
    placa: 'Ingresa una placa válida de 5 a 10 caracteres (ej. AB123CD).',
    telefono: 'Teléfono inválido (ej. 0414-0000000).',
    telefono_ve: 'Usa formato venezolano: 0412/0414/0416/0424/0426-1234567.',
    correo: 'Ingresa un correo electrónico válido.',
    descripcion: 'Máximo 180 caracteres permitidos.',
    select: 'Selecciona una opción de la lista.',
};

export function normalizarEspacios(texto) {
    return String(texto ?? '').replace(/\s+/g, ' ').trim();
}

/**
 * Capitaliza la primera letra de cada palabra conservando tildes y ñ.
 */
export function capitalizarTexto(texto, forzarDesdeMinusculas = true) {
    const limpio = normalizarEspacios(texto);
    if (!limpio) return '';

    const base = forzarDesdeMinusculas ? limpio.toLocaleLowerCase('es-VE') : limpio;
    return base
        .split(/(\s+)/)
        .map((seg) => (/^\s+$/.test(seg) || seg.length === 0)
            ? seg
            : seg.charAt(0).toLocaleUpperCase('es-VE') + seg.slice(1))
        .join('');
}

export function formatearTelefonoInput($input) {
    if (!$input || !$input.length) return;
    const raw = String($input.val() ?? '');
    const soloDig = raw.replace(/\D/g, '').slice(0, 11);
    if (soloDig.length > 4) {
        $input.val(`${soloDig.slice(0, 4)}-${soloDig.slice(4)}`);
    } else {
        $input.val(soloDig);
    }
}

export function validarCampo(inputEl, patronKey, requerido = true, customMessage = '') {
    const $el = $(inputEl);
    if (!$el.length) return false;

    const val = String($el.val() ?? '').trim();
    $el.removeClass('is-valid is-invalid');

    const actualizarFeedback = (msg) => {
        const $group = $el.closest('.input-group');
        const $fb = $group.length ? $group.find('.invalid-feedback').first() : $el.siblings('.invalid-feedback').first();
        if ($fb.length && msg) {
            $fb.text(msg);
        }
    };

    if (val === '') {
        if (requerido) {
            $el.addClass('is-invalid');
            actualizarFeedback(customMessage || 'Este campo es obligatorio.');
            return false;
        }
        return true;
    }

    const rx = patronKey === 'select' ? null : REGEX[patronKey];
    const ok = patronKey === 'select' ? val !== '' : (rx ? rx.test(val) : true);
    $el.addClass(ok ? 'is-valid' : 'is-invalid');
    if (!ok) {
        actualizarFeedback(customMessage || MENSAJES_VALIDACION[patronKey] || 'Formato no válido.');
    }
    return ok;
}

/**
 * Conecta validación en tiempo real + auto-capitalización / formateo sobre un formulario (DRY).
 */
export function vincularCamposValidados(reglas = []) {
    for (const r of reglas) {
        const $el = $(r.selector);
        if (!$el.length) continue;
        const ev = $el.is('select') ? 'change.s13val' : 'input.s13val';
        $el.off('.s13val').on(ev, () => {
            if (r.mayusculas) {
                const up = String($el.val() ?? '').toUpperCase().replace(/[^A-Z0-9-]/g, '');
                if ($el.val() !== up) $el.val(up);
            } else if (r.soloCedulaNum) {
                const limpio = String($el.val() ?? '').replace(/[^0-9-]/g, '');
                if ($el.val() !== limpio) $el.val(limpio);
            } else if (r.telefono) {
                formatearTelefonoInput($el);
            }
            validarCampo($el, r.patron, r.requerido ?? true, r.mensaje || '');
        });

        if (r.capitalizar) {
            $el.on('blur.s13val', () => {
                const cap = capitalizarTexto($el.val(), r.capitalizarEstricto ?? true);
                $el.val(cap);
                validarCampo($el, r.patron, r.requerido ?? true, r.mensaje || '');
            });
        }
    }
}

export function limpiarValidacion(formEl) {
    $(formEl).removeClass('was-validated').find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
}
