/**
 * Helper centralizado de peticiones AJAX con jQuery (DRY / SOLID).
 */
export function postForm(page, dataObj = {}) {
    const payload = {};
    $.each(dataObj, (k, v) => {
        if (v !== undefined && v !== null) {
            payload[k] = v;
        }
    });

    return new Promise((resolve) => {
        $.ajax({
            url: `${window.BASE_URL}?page=${encodeURIComponent(page)}`,
            type: 'POST',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            data: payload,
            success: (json) => resolve(json || { ok: true }),
            error: (xhr) => {
                const json = xhr.responseJSON || {
                    ok: false,
                    mensaje: 'No se pudo completar la operación. Verifica tu conexión.',
                };
                if (json.ok !== false) {
                    json.ok = false;
                }
                resolve(json);
            },
        });
    });
}

export function postMultipart(page, formData) {
    return new Promise((resolve) => {
        $.ajax({
            url: `${window.BASE_URL}?page=${encodeURIComponent(page)}`,
            type: 'POST',
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            data: formData,
            processData: false,
            contentType: false,
            success: (json) => resolve(json || { ok: true }),
            error: (xhr) => {
                const json = xhr.responseJSON || {
                    ok: false,
                    mensaje: 'No se pudo subir el archivo. Verifica el formato y tamaño.',
                };
                if (json.ok !== false) {
                    json.ok = false;
                }
                resolve(json);
            },
        });
    });
}
