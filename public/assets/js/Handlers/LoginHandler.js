import { autenticarUsuario } from '../Controllers/LoginController.js';
import { validarCampo } from '../Helpers/ValidadorHelper.js';
import { initThemeManager } from '../Helpers/ThemeHelper.js';

$(() => {
    initThemeManager();
    const $form = $('#formLogin');
    const $inpId = $('#identificador');
    const $inpPass = $('#password');
    const $btnToggle = $('#btnTogglePass');
    const $btnLogin = $('#btnLogin');
    const $btnText = $('#btnLoginText');
    const $btnSpinner = $('#btnLoginSpinner');
    const $alertBox = $('#loginAlert');

    if (!$form.length) return;

    // Al volver al Login (sesión cerrada o expirada), limpia memoria de exploración del menú
    try {
        Object.keys(localStorage).forEach((k) => {
            if (k.startsWith('s13-nav-state:')) {
                localStorage.removeItem(k);
            }
        });
    } catch {}

    $inpId.on('input', () => validarCampo($inpId, 'usuario', true));
    $inpPass.on('input', () => validarCampo($inpPass, 'password', true));

    $btnToggle.on('click', () => {
        const isPass = $inpPass.attr('type') === 'password';
        $inpPass.attr('type', isPass ? 'text' : 'password');
        $btnToggle
            .attr('aria-pressed', isPass ? 'true' : 'false')
            .html(isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>');
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        $alertBox.addClass('d-none');

        const ok1 = validarCampo($inpId, 'usuario', true);
        const ok2 = validarCampo($inpPass, 'password', true);
        if (!ok1 || !ok2) {
            return;
        }

        $btnLogin.prop('disabled', true);
        $btnText.text('Verificando...');
        $btnSpinner.removeClass('d-none');

        try {
            const res = await autenticarUsuario(String($inpId.val()).trim(), String($inpPass.val()));
            if (res.ok) {
                window.location.href = res.redirect || `${window.BASE_URL}?page=Dashboard`;
                return;
            }
            $alertBox
                .attr('class', 'alert alert-danger py-2 small')
                .text(res.mensaje || 'El usuario o la clave no coinciden. Verifica e intenta de nuevo.')
                .removeClass('d-none');
        } catch {
            $alertBox
                .attr('class', 'alert alert-danger py-2 small')
                .text('No se pudo conectar con el servidor.')
                .removeClass('d-none');
        } finally {
            $btnLogin.prop('disabled', false);
            $btnText.text('Entrar al Sistema');
            $btnSpinner.addClass('d-none');
        }
    });
});
