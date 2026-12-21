export const REGEX = {
    usuario: /^[0-9a-zA-Z_@.]{3,80}$/,
    password: /^.{4,100}$/,
    nombre_objeto: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,()\/]{3,80}$/,
    descripcion: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,():;\/]{0,180}$/,
    tipo_cat: /^(repuesto|consumible)$/,
    correo: /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/,
};

export function validarCampo(inputEl, patronKey, requerido = true) {
    const $el = $(inputEl);
    if (!$el.length) return false;

    const val = String($el.val() ?? '').trim();
    $el.removeClass('is-valid is-invalid');

    if (val === '') {
        if (requerido) {
            $el.addClass('is-invalid');
            return false;
        }
        return true;
    }

    const rx = REGEX[patronKey];
    const ok = rx ? rx.test(val) : true;
    $el.addClass(ok ? 'is-valid' : 'is-invalid');
    return ok;
}

export function limpiarValidacion(formEl) {
    $(formEl).find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
}
