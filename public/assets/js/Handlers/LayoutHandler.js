import { initThemeManager } from '../Helpers/ThemeHelper.js';
import { initNotificacionesTopbar } from '../Helpers/NotificacionHelper.js';
import { initTourManager } from '../Helpers/TourHelper.js';

$(() => {
    initThemeManager();
    initNotificacionesTopbar();
    initTourManager();

    // Filtrado en vivo del menú lateral
    $('#s13MenuFilter').on('input', function () {
        const q = String($(this).val() ?? '').trim().toLowerCase();
        $('#s13SidebarNav .s13-menu-group').each(function () {
            const $grp = $(this);
            let visible = 0;
            $grp.find('.s13-nav-link').each(function () {
                const match = !q || String($(this).data('menuName') || '').includes(q);
                $(this).toggleClass('d-none', !match);
                if (match) visible++;
            });
            $grp.toggleClass('d-none', visible === 0);
            if (q && visible > 0) {
                $grp.find('.collapse').addClass('show');
            }
        });
    });

    // Botón para plegar todas las categorías del menú lateral
    $('#btnPlegarMenu').on('click', () => {
        $('#s13MenuFilter').val('').trigger('input');
        $('#s13SidebarNav .collapse.show').each(function () {
            bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide();
        });
    });

    // Barra visual de progreso al navegar entre módulos
    $(document).on('click', 'a[href*="?page="]', function (e) {
        if (!e.ctrlKey && !e.metaKey && !e.shiftKey) {
            $('#s13TopProgress').addClass('active');
        }
    });
});
