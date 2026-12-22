/**
 * Helper centralizado de notificaciones Toast y confirmaciones con SweetAlert2 (100% local).
 * Adapta colores automáticamente al tema activo (Claro / Oscuro).
 */
function getSwalColors() {
    const cs = getComputedStyle(document.documentElement);
    const pick = (token, fallback) => cs.getPropertyValue(token).trim() || fallback;
    const isDark = $('html').attr('data-bs-theme') === 'dark';

    return {
        background: pick('--s13-bg-surface', isDark ? '#191B20' : '#FFFFFF'),
        color: pick('--s13-text-primary', isDark ? '#F1F3F5' : '#0F172A'),
        confirmButtonColor: pick('--s13-action-primary', isDark ? '#3B82F6' : '#0F294A'),
        cancelButtonColor: pick('--s13-text-muted', isDark ? '#9CA3AF' : '#475569'),
        dangerButtonColor: pick('--s13-status-danger-solid', '#DC2626'),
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
        confirmButtonColor: icono === 'warning' ? palette.dangerButtonColor : palette.confirmButtonColor,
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
    const isBusy = Boolean(cargando);
    $btn.prop('disabled', isBusy)
        .toggleClass('is-loading', isBusy)
        .attr('aria-busy', isBusy ? 'true' : 'false');
    $btn.find('.s13-btn-spinner').toggleClass('d-none', !isBusy);
    if (ocultarTexto) {
        $btn.find('.s13-btn-label').toggleClass('d-none', isBusy);
    }
}

export async function mostrarFotoAmpliada(url, titulo = 'Evidencia fotográfica', descripcion = '') {
    if (!url || typeof Swal === 'undefined') return;
    const palette = getSwalColors();
    await Swal.fire({
        title: String(titulo || 'Evidencia fotográfica'),
        text: String(descripcion || ''),
        imageUrl: url,
        imageAlt: String(titulo || 'Foto de vehículo'),
        confirmButtonText: 'Cerrar',
        width: 'min(92vw, 720px)',
        background: palette.background,
        color: palette.color,
        confirmButtonColor: palette.confirmButtonColor,
    });
}

export function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
