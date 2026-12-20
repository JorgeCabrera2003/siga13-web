import { autenticarUsuario } from '../Controllers/LoginController.js';
import { validarCampo } from '../Helpers/ValidadorHelper.js';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formLogin');
    const inpId = document.getElementById('identificador');
    const inpPass = document.getElementById('password');
    const btnToggle = document.getElementById('btnTogglePass');
    const btnLogin = document.getElementById('btnLogin');
    const btnText = document.getElementById('btnLoginText');
    const btnSpinner = document.getElementById('btnLoginSpinner');
    const alertBox = document.getElementById('loginAlert');

    if (!form) return;

    inpId.addEventListener('input', () => validarCampo(inpId, 'usuario', true));
    inpPass.addEventListener('input', () => validarCampo(inpPass, 'password', true));

    btnToggle?.addEventListener('click', () => {
        const isPass = inpPass.type === 'password';
        inpPass.type = isPass ? 'text' : 'password';
        btnToggle.setAttribute('aria-pressed', isPass ? 'true' : 'false');
        btnToggle.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('d-none');

        const ok1 = validarCampo(inpId, 'usuario', true);
        const ok2 = validarCampo(inpPass, 'password', true);
        if (!ok1 || !ok2) {
            return;
        }

        btnLogin.disabled = true;
        btnText.textContent = 'Verificando...';
        btnSpinner.classList.remove('d-none');

        try {
            const res = await autenticarUsuario(inpId.value.trim(), inpPass.value);
            if (res.ok) {
                window.location.href = res.redirect || `${window.BASE_URL}?page=Dashboard`;
                return;
            }
            alertBox.className = 'alert alert-danger py-2 small';
            alertBox.textContent = res.mensaje || 'Error al iniciar sesión.';
            alertBox.classList.remove('d-none');
        } catch {
            alertBox.className = 'alert alert-danger py-2 small';
            alertBox.textContent = 'No se pudo conectar con el servidor.';
            alertBox.classList.remove('d-none');
        } finally {
            btnLogin.disabled = false;
            btnText.textContent = 'Entrar al Sistema';
            btnSpinner.classList.add('d-none');
        }
    });
});
