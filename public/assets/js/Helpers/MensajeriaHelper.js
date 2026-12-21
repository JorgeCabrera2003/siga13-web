export function mostrarToast(mensaje, tipo = 'success') {
    const $container = $('#s13ToastContainer');
    if (!$container.length || typeof bootstrap === 'undefined') {
        return;
    }

    const bgClass = tipo === 'error' ? 'text-bg-danger' : 'text-bg-dark';
    const $toastEl = $(`
        <div class="toast align-items-center ${bgClass} border-0" role="alert" aria-live="polite">
            <div class="d-flex">
                <div class="toast-body">${escapeHtml(mensaje)}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
            </div>
        </div>
    `);

    $container.append($toastEl);
    const toast = new bootstrap.Toast($toastEl[0], { delay: 3200 });
    $toastEl.on('hidden.bs.toast', () => $toastEl.remove());
    toast.show();
}

export function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
