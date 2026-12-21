/**
 * Helper centralizado de peticiones AJAX con jQuery (DRY / SOLID).
 */
function enviarAjax(stringPage, opcionesAjax, mensajeErrorRed) {
    return new Promise((resolve) => {
        $.ajax({
            url: `${window.BASE_URL}?page=${encodeURIComponent(stringPage)}`,
            type: 'POST',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            ...opcionesAjax,
            success: (json) => resolve(json || { ok: true }),
            error: (xhr) => {
                const json = xhr.responseJSON || { ok: false, mensaje: mensajeErrorRed };
                if (json.ok !== false) json.ok = false;
                resolve(json);
            },
        });
    });
}

export function postForm(page, dataObj = {}) {
    const payload = Object.fromEntries(
        Object.entries(dataObj).filter(([, v]) => v !== undefined && v !== null)
    );
    return enviarAjax(page, { data: payload }, 'No se pudo completar la operación. Verifica tu conexión.');
}

export function postMultipart(page, formData) {
    return enviarAjax(
        page,
        { data: formData, processData: false, contentType: false },
        'No se pudo subir el archivo. Verifica el formato y tamaño.'
    );
}
