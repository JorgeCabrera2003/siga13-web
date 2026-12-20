export async function postForm(page, dataObj = {}) {
    const body = new URLSearchParams();
    Object.entries(dataObj).forEach(([k, v]) => {
        if (v !== undefined && v !== null) {
            body.append(k, String(v));
        }
    });

    const resp = await fetch(`${window.BASE_URL}?page=${encodeURIComponent(page)}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: body.toString(),
    });

    const json = await resp.json().catch(() => ({
        ok: false,
        mensaje: 'Respuesta inesperada del servidor.',
    }));

    if (!resp.ok && json.ok !== false) {
        json.ok = false;
    }
    return json;
}
