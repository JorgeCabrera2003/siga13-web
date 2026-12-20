export const REGEX = {
    usuario: /^[0-9a-zA-Z_@.]{3,80}$/,
    password: /^.{4,100}$/,
    nombre_objeto: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,()\/]{3,80}$/,
    descripcion: /^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,():;\/]{0,180}$/,
    tipo_cat: /^(repuesto|consumible)$/,
};

export function validarCampo(inputEl, patronKey, requerido = true) {
    if (!inputEl) return false;
    const val = inputEl.value.trim();
    inputEl.classList.remove('is-valid', 'is-invalid');

    if (val === '') {
        if (requerido) {
            inputEl.classList.add('is-invalid');
            return false;
        }
        return true;
    }

    const rx = REGEX[patronKey];
    const ok = rx ? rx.test(val) : true;
    inputEl.classList.add(ok ? 'is-valid' : 'is-invalid');
    return ok;
}

export function limpiarValidacion(formEl) {
    if (!formEl) return;
    formEl.querySelectorAll('.is-valid, .is-invalid').forEach((el) => {
        el.classList.remove('is-valid', 'is-invalid');
    });
}
