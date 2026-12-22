import {
    listarNotificaciones,
    marcarNotificacionLeida,
    marcarTodasLeidas,
} from '../Controllers/NotificacionController.js';
import { escapeHtml, mostrarToast } from './MensajeriaHelper.js';

export async function refrescarNotificacionesTopbar() {
    const $list = $('#s13NotifList');
    const $badge = $('#s13NotifBadge');
    if (!$list.length) return;

    const res = await listarNotificaciones();
    if (!res.ok || !res.data) {
        $list.html('<div class="p-3 text-center small s13-muted">No se pudieron cargar las notificaciones.</div>');
        return;
    }

    const items = res.data.items || [];
    const noLeidas = Number(res.data.no_leidas || 0);

    if (noLeidas > 0) {
        $badge.text(noLeidas > 9 ? '9+' : String(noLeidas)).removeClass('d-none');
    } else {
        $badge.addClass('d-none').text('0');
    }

    if (!items.length) {
        $list.html('<div class="p-3 text-center small s13-muted">No tienes notificaciones nuevas.</div>');
        return;
    }

    $list.html(items.slice(0, 6).map((n) => {
        const leida = Number(n.leida) === 1;
        return `
            <button type="button" class="list-group-item list-group-item-action text-start py-2 px-3 s13-notif-item ${leida ? '' : 'unread'}"
                    data-id="${escapeHtml(n.id_notificacion)}" data-leida="${leida ? '1' : '0'}">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="fw-semibold small text-truncate">${escapeHtml(n.titulo)}</span>
                    ${!leida ? '<span class="badge s13-badge-info rounded-pill" style="font-size:0.65rem;">Nueva</span>' : ''}
                </div>
                <div class="small s13-muted text-truncate">${escapeHtml(n.mensaje)}</div>
            </button>
        `;
    }).join(''));
}

export function initNotificacionesTopbar() {
    if (!$('#s13NotifWrap').length) return;

    refrescarNotificacionesTopbar();

    $('#s13NotifList').on('click', '.s13-notif-item', async function () {
        const id = $(this).data('id');
        if (String($(this).data('leida')) === '0') {
            await marcarNotificacionLeida(id);
            await refrescarNotificacionesTopbar();
        }
    });

    $('#btnMarcarTodasLeidas').on('click', async () => {
        const res = await marcarTodasLeidas();
        if (res.ok) {
            mostrarToast('Notificaciones marcadas como leídas.');
            await refrescarNotificacionesTopbar();
        }
    });
}
