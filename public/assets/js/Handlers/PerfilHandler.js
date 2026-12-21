import { actualizarPerfil, cambiarPassword } from '../Controllers/PerfilController.js';
import { validarCampo, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast } from '../Helpers/MensajeriaHelper.js';

$(() => {
    const $formDatos = $('#formPerfilDatos');
    const $formPass = $('#formPerfilPassword');
    const $inpNombre = $('#perfil_nombre');
    const $inpCorreo = $('#perfil_correo');
    const $inpPassActual = $('#pass_actual');
    const $inpPassNueva = $('#pass_nueva');

    $inpNombre.on('input', () => validarCampo($inpNombre, 'nombre_objeto', true));
    $inpCorreo.on('input', () => validarCampo($inpCorreo, 'correo', true));
    $inpPassActual.on('input', () => validarCampo($inpPassActual, 'password', true));
    $inpPassNueva.on('input', () => validarCampo($inpPassNueva, 'password', true));

    $('.s13-toggle-pass').on('click', function () {
        const $target = $($(this).data('target'));
        const isPass = $target.attr('type') === 'password';
        $target.attr('type', isPass ? 'text' : 'password');
        $(this).html(isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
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
        if (!validarCampo($inpPassActual, 'password', true) || !validarCampo($inpPassNueva, 'password', true)) return;

        const $btn = $('#btnGuardarPassword').prop('disabled', true);
        try {
            const res = await cambiarPassword({
                password_actual: String($inpPassActual.val()),
                password_nueva: String($inpPassNueva.val()),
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
