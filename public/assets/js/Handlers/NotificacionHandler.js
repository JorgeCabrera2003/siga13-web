import { marcarNotificacionLeida, marcarTodasLeidas } from '../Controllers/NotificacionController.js';
import { refrescarNotificacionesTopbar } from '../Helpers/NotificacionHelper.js';
import { mostrarToast } from '../Helpers/MensajeriaHelper.js';

$(() => {
    $('#notifPageList').on('click', '.btn-marcar-leida', async function () {
        const $btn = $(this);
        const id = $btn.data('id');
        const res = await marcarNotificacionLeida(id);
        if (res.ok) {
            const $item = $btn.closest('.s13-notif-item');
            $item.removeClass('unread');
            $item.find('.badge').removeClass('bg-primary text-white').addClass('bg-secondary-subtle text-secondary-emphasis').text('Leída');
            $btn.remove();
            const remaining = Math.max(0, Number($('#notifPageUnread').text()) - 1);
            $('#notifPageUnread').text(String(remaining));
            await refrescarNotificacionesTopbar();
        }
    });

    $('#btnNotifPageMarcarTodas').on('click', async () => {
        const res = await marcarTodasLeidas();
        if (res.ok) {
            $('#notifPageList .s13-notif-item').removeClass('unread');
            $('#notifPageList .badge').removeClass('bg-primary text-white').addClass('bg-secondary-subtle text-secondary-emphasis').text('Leída');
            $('#notifPageList .btn-marcar-leida').remove();
            $('#notifPageUnread').text('0');
            mostrarToast('Todas las notificaciones marcadas como leídas.');
            await refrescarNotificacionesTopbar();
        }
    });
});
