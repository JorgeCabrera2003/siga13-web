import { initThemeManager } from '../Helpers/ThemeHelper.js';
import { initNotificacionesTopbar } from '../Helpers/NotificacionHelper.js';
import { initTourManager } from '../Helpers/TourHelper.js';

$(() => {
    initThemeManager();
    initNotificacionesTopbar();
    initTourManager();

    // Despliegue lateral del menú (plegado persistente en escritorio + drawer lateral en móvil)
    const $html = $('html');
    const $body = $('body');
    const $btnSidebar = $('#btnToggleSidebar');
    const mqMobile = window.matchMedia('(max-width: 991.98px)');

    function syncSidebarToggleUi() {
        if (!$btnSidebar.length) return;
        const abierto = mqMobile.matches
            ? $body.hasClass('s13-sidebar-mobile-open')
            : !$html.hasClass('s13-sidebar-collapsed');
        $btnSidebar.attr('aria-expanded', abierto ? 'true' : 'false');
        $btnSidebar.attr('title', abierto ? 'Ocultar menú lateral' : 'Desplegar menú lateral');
        $btnSidebar.find('i')
            .toggleClass('bi-layout-sidebar-inset', abierto)
            .toggleClass('bi-layout-sidebar', !abierto);
    }

    function ajustarTablasAlRedimensionar() {
        window.setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
            if ($.fn?.dataTable) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            }
        }, 260);
    }

    $btnSidebar.on('click', () => {
        if (mqMobile.matches) {
            $body.toggleClass('s13-sidebar-mobile-open');
            syncSidebarToggleUi();
            return;
        }
        const collapsed = !$html.hasClass('s13-sidebar-collapsed');
        $html.toggleClass('s13-sidebar-collapsed', collapsed);
        try {
            localStorage.setItem('s13-sidebar-collapsed', collapsed ? '1' : '0');
        } catch {}
        syncSidebarToggleUi();
        ajustarTablasAlRedimensionar();
    });

    $('#btnCerrarSidebarMovil, #s13SidebarBackdrop').on('click', () => {
        $body.removeClass('s13-sidebar-mobile-open');
        syncSidebarToggleUi();
    });

    $(document).on('keydown', (e) => {
        if (e.key === 'Escape' && $body.hasClass('s13-sidebar-mobile-open')) {
            $body.removeClass('s13-sidebar-mobile-open');
            syncSidebarToggleUi();
        }
    });

    mqMobile.addEventListener?.('change', () => {
        if (!mqMobile.matches) {
            $body.removeClass('s13-sidebar-mobile-open');
        }
        syncSidebarToggleUi();
    });

    syncSidebarToggleUi();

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
