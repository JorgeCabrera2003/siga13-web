import {
    actualizarPerfil,
    cambiarPassword,
    subirFotoPerfil,
    quitarFotoPerfil,
} from '../Controllers/PerfilController.js';
import { validarCampo, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';

$(() => {
    const $formDatos = $('#formPerfilDatos');
    const $formPass = $('#formPerfilPassword');
    const $inpNombre = $('#perfil_nombre');
    const $inpCorreo = $('#perfil_correo');
    const $inpPassActual = $('#pass_actual');
    const $inpPassNueva = $('#pass_nueva');
    const $inpPassConfirmar = $('#pass_confirmar');

    // Modal de fotografía de usuario/empleado
    const $modalFotoEl = $('#modalFotoPerfil');
    const $formFoto = $('#formFotoPerfil');
    const $inpFoto = $('#inpFotoArchivo');
    const $inpObjetivo = $('#inpFotoObjetivo');
    const $previewBox = $('#fotoPreviewBox');
    const $btnSubirFoto = $('#btnSubirFoto');
    const $btnQuitarFoto = $('#btnQuitarFoto');
    const modalFoto = $modalFotoEl.length ? new bootstrap.Modal($modalFotoEl[0]) : null;

    function validarConfirmacionClave() {
        const nueva = String($inpPassNueva.val() ?? '');
        const conf = String($inpPassConfirmar.val() ?? '');
        $inpPassConfirmar.removeClass('is-valid is-invalid');
        if (conf === '') return false;
        const ok = nueva === conf && validarCampo($inpPassNueva, 'password', true);
        $inpPassConfirmar.addClass(ok ? 'is-valid' : 'is-invalid');
        return ok;
    }

    $inpNombre.on('input', () => validarCampo($inpNombre, 'nombre_objeto', true));
    $inpCorreo.on('input', () => validarCampo($inpCorreo, 'correo', true));
    $inpPassActual.on('input', () => validarCampo($inpPassActual, 'password', true));
    $inpPassNueva.on('input', () => {
        validarCampo($inpPassNueva, 'password', true);
        if (String($inpPassConfirmar.val() ?? '') !== '') validarConfirmacionClave();
    });
    $inpPassConfirmar.on('input', validarConfirmacionClave);

    $('.s13-toggle-pass').on('click', function () {
        const $target = $($(this).data('target'));
        const isPass = $target.attr('type') === 'password';
        $target.attr('type', isPass ? 'text' : 'password');
        $(this).html(isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
    });

    function aplicarFotoEnDom(urlCompleta, objetivo) {
        const safeUrl = escapeHtml(urlCompleta);
        if (objetivo === 'usuario' || objetivo === 'ambos') {
            $('#perfilAvatarContainer').html(`<img src="${safeUrl}" alt="Foto de perfil">`);
            $('#s13TopbarAvatar').html(`<img src="${safeUrl}" alt="Foto de usuario">`);
            $('#usuarioFotoResumenContainer').html(`<img src="${safeUrl}" alt="Foto de cuenta de usuario">`);
            $('#usuarioFotoEstadoTxt').text('Foto de perfil activa');
        }
        if (objetivo === 'empleado' || objetivo === 'ambos') {
            const $emp = $('#empleadoFotoContainer');
            if ($emp.length) {
                $emp.html(`<img src="${safeUrl}" alt="Registro facial del empleado">`);
                $emp.siblings().find('.fw-semibold').text('Foto facial cargada');
            }
        }
        $btnQuitarFoto.removeClass('d-none');
    }

    function limpiarFotoEnDom(objetivo) {
        if (objetivo === 'usuario' || objetivo === 'ambos') {
            const iniPerfil = String($('#perfilAvatarContainer').data('iniciales') || 'US');
            const iniTopbar = String($('#s13TopbarAvatar').data('iniciales') || 'US');
            $('#perfilAvatarContainer').text(iniPerfil);
            $('#s13TopbarAvatar').text(iniTopbar);
            $('#usuarioFotoResumenContainer').html(`<span class="fw-bold small s13-muted">${escapeHtml(iniPerfil)}</span>`);
            $('#usuarioFotoEstadoTxt').text('Usando iniciales');
        }
        if (objetivo === 'empleado' || objetivo === 'ambos') {
            const $emp = $('#empleadoFotoContainer');
            if ($emp.length) {
                $emp.html('<i class="bi bi-person-bounding-box fs-3 s13-muted"></i>');
                $emp.siblings().find('.fw-semibold').text('Sin foto registrada aún');
            }
        }
        $previewBox.html('<i class="bi bi-person-bounding-box fs-1 s13-muted"></i>');
    }

    $(document).on('click', '.s13-open-foto-modal', function () {
        if (!modalFoto) return;
        const obj = String($(this).data('objetivo') || 'ambos');
        $formFoto[0].reset();
        limpiarValidacion($formFoto);
        $inpObjetivo.val(obj);
        const currentImg = obj === 'empleado'
            ? $('#empleadoFotoContainer img').attr('src')
            : $('#perfilAvatarContainer img').attr('src');
        if (currentImg) {
            $previewBox.html(`<img src="${escapeHtml(currentImg)}" alt="Vista previa">`);
        } else {
            $previewBox.html('<i class="bi bi-person-bounding-box fs-1 s13-muted"></i>');
        }
        modalFoto.show();
    });

    $inpFoto.on('change', function () {
        const ok = validarCampo(this, 'archivo', true, '', {
            mimes: ['image/jpeg', 'image/png', 'image/webp'],
            maxBytes: 2 * 1024 * 1024,
            msgFormato: 'Solo se permiten imágenes JPG, PNG o WebP.',
        });
        if (!ok) {
            mostrarToast('Selecciona una imagen JPG, PNG o WebP menor a 2 MB.', 'error');
            return;
        }
        const file = this.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (ev) => {
            $previewBox.html(`<img src="${ev.target?.result}" alt="Vista previa">`);
        };
        reader.readAsDataURL(file);
    });

    $formFoto.on('submit', async (e) => {
        e.preventDefault();
        const ok = validarCampo($inpFoto, 'archivo', true, 'Selecciona primero una foto para subir.', {
            mimes: ['image/jpeg', 'image/png', 'image/webp'],
            maxBytes: 2 * 1024 * 1024,
            msgFormato: 'Solo se permiten imágenes JPG, PNG o WebP.',
        });
        const file = $inpFoto[0]?.files?.[0];
        if (!ok || !file) {
            mostrarToast('Selecciona primero una foto válida para subir.', 'warning');
            return;
        }

        const fd = new FormData();
        fd.append('peticion', 'subir_foto');
        fd.append('foto', file);
        fd.append('objetivo', String($inpObjetivo.val() || 'ambos'));

        setBotonCargando($btnSubirFoto, true);
        try {
            const res = await subirFotoPerfil(fd);
            mostrarToast(res.mensaje || (res.ok ? 'Foto actualizada.' : 'No se pudo subir la foto.'), res.ok ? 'success' : 'error');
            if (res.ok && res.data?.foto_url_completa) {
                aplicarFotoEnDom(res.data.foto_url_completa, res.data.objetivo || 'ambos');
                modalFoto?.hide();
            }
        } finally {
            setBotonCargando($btnSubirFoto, false);
        }
    });

    $btnQuitarFoto.on('click', async () => {
        const obj = String($inpObjetivo.val() || 'ambos');
        const ok = await confirmarAccion(
            '¿Quitar fotografía?',
            'Se mostrará el avatar con tus iniciales hasta que subas una nueva foto.',
            'Sí, quitar',
            'warning'
        );
        if (!ok) return;

        const res = await quitarFotoPerfil(obj);
        mostrarToast(res.mensaje || (res.ok ? 'Foto quitada.' : 'No se pudo quitar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            limpiarFotoEnDom(obj);
            modalFoto?.hide();
        }
    });

    $formDatos.on('submit', async (e) => {
        e.preventDefault();
        if (!validarCampo($inpNombre, 'nombre_objeto', true) || !validarCampo($inpCorreo, 'correo', true)) return;

        const $btn = $('#btnGuardarPerfilDatos').prop('disabled', true);
        try {
            const res = await actualizarPerfil({
                nombre_completo: String($inpNombre.val()).trim(),
                correo: String($inpCorreo.val()).trim(),
            });
            mostrarToast(res.mensaje || (res.ok ? 'Perfil actualizado.' : 'Error al actualizar.'), res.ok ? 'success' : 'error');
            if (res.ok && res.data) {
                $('#perfilHeroNombre').text(res.data.nombre_completo);
                $('#perfilResumenCorreo').text(res.data.correo);
                limpiarValidacion($formDatos);
            }
        } finally {
            $btn.prop('disabled', false);
        }
    });

    $formPass.on('submit', async (e) => {
        e.preventDefault();
        const okActual = validarCampo($inpPassActual, 'password', true);
        const okNueva = validarCampo($inpPassNueva, 'password', true);
        const okConf = validarConfirmacionClave();
        if (!okActual || !okNueva || !okConf) return;

        const $btn = $('#btnGuardarPassword').prop('disabled', true);
        try {
            const res = await cambiarPassword({
                password_actual: String($inpPassActual.val()),
                password_nueva: String($inpPassNueva.val()),
                password_confirmar: String($inpPassConfirmar.val()),
            });
            mostrarToast(res.mensaje || (res.ok ? 'Contraseña cambiada.' : 'No se pudo cambiar.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                $formPass[0].reset();
                limpiarValidacion($formPass);
            }
        } finally {
            $btn.prop('disabled', false);
        }
    });
});
