/**
 * Helper centralizado de notificaciones Toast y confirmaciones con SweetAlert2 (100% local).
 * Adapta colores automáticamente al tema activo (Claro / Oscuro).
 */
function getSwalColors() {
    const isDark = $('html').attr('data-bs-theme') === 'dark';
    return {
        background: isDark ? '#191B20' : '#FFFFFF',
        color: isDark ? '#F1F3F5' : '#0F172A',
        confirmButtonColor: isDark ? '#2563EB' : '#0F294A',
        cancelButtonColor: isDark ? '#2C303A' : '#64748B',
    };
}

export function mostrarToast(mensaje, tipo = 'success') {
    const icon = ['success', 'error', 'warning', 'info', 'question'].includes(tipo) ? tipo : 'success';
    if (typeof Swal === 'undefined') {
        return;
    }

    const palette = getSwalColors();
    Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2400,
        timerProgressBar: true,
        background: palette.background,
        color: palette.color,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        },
    }).fire({
        icon,
        title: String(mensaje ?? ''),
    });
}

export async function confirmarAccion(titulo, texto = '', textoConfirmar = 'Sí, continuar', icono = 'warning') {
    if (typeof Swal === 'undefined') {
        return window.confirm(titulo);
    }

    const palette = getSwalColors();
    const res = await Swal.fire({
        title: titulo,
        text: texto,
        icon: icono,
        showCancelButton: true,
        confirmButtonText: textoConfirmar,
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        background: palette.background,
        color: palette.color,
        confirmButtonColor: icono === 'warning' ? '#DC2626' : palette.confirmButtonColor,
        cancelButtonColor: palette.cancelButtonColor,
    });

    return Boolean(res.isConfirmed);
}

/**
 * Alterna el estado visual de carga en botones con .s13-btn-spinner (DRY).
 */
export function setBotonCargando(btnEl, cargando = true, ocultarTexto = false) {
    const $btn = $(btnEl);
    if (!$btn.length) return;
    $btn.prop('disabled', Boolean(cargando));
    $btn.find('.s13-btn-spinner').toggleClass('d-none', !cargando);
    if (ocultarTexto) {
        $btn.find('.s13-btn-label').toggleClass('d-none', Boolean(cargando));
    }
}

export function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
