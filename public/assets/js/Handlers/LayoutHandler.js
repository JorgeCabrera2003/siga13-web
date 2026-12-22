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
    const $btnTopbar = $('#btnToggleSidebar');
    const $btnHead = $('#btnColapsarSidebar');
    const mqMobile = window.matchMedia('(max-width: 991.98px)');

    function syncSidebarToggleUi() {
        const abierto = mqMobile.matches
            ? $body.hasClass('s13-sidebar-mobile-open')
            : !$html.hasClass('s13-sidebar-collapsed');

        $btnTopbar.attr('aria-expanded', abierto ? 'true' : 'false');
        $btnHead.attr('aria-expanded', abierto ? 'true' : 'false');
    }

    function ajustarTablasAlRedimensionar() {
        window.setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
            if ($.fn?.dataTable) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            }
        }, 260);
    }

    function alternarSidebar() {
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
    }

    $btnTopbar.on('click', alternarSidebar);
    $btnHead.on('click', alternarSidebar);

    $('#s13SidebarBackdrop').on('click', () => {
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

    // Persistencia orgánica de exploración del menú lateral (por usuario y computadora)
    const $sidebar = $('#s13Sidebar');
    const $sidebarNav = $('#s13SidebarNav');
    const currentPage = String($sidebar.attr('data-current-page') || 'Dashboard');
    const userKey = String($sidebar.attr('data-user-key') || 'anon');
    const NAV_STORAGE_KEY = `s13-nav-state:${userKey}`;
    let scrollSaveTimer = null;

    function limpiarEstadosMenu() {
        try {
            Object.keys(localStorage).forEach((k) => {
                if (k.startsWith('s13-nav-state:')) {
                    localStorage.removeItem(k);
                }
            });
        } catch {}
    }

    function guardarEstadoMenu(overrideGroups = null, overrideScroll = null) {
        if (!$sidebarNav.length) return;
        const filtroActivo = String($('#s13MenuFilter').val() ?? '').trim() !== '';
        if (filtroActivo) return;

        try {
            const openGroups = overrideGroups ?? $sidebarNav
                .find('.collapse.show')
                .map((_, el) => el.id)
                .get()
                .filter(Boolean);
            const scrollTop = overrideScroll ?? Math.max(0, Math.round($sidebarNav.scrollTop() || 0));

            localStorage.setItem(NAV_STORAGE_KEY, JSON.stringify({
                openGroups,
                scrollTop,
                lastPage: currentPage,
                updatedAt: Date.now(),
            }));
        } catch {}
    }

    $sidebarNav.on('shown.bs.collapse hidden.bs.collapse', () => {
        guardarEstadoMenu();
    });

    $sidebarNav.on('scroll', () => {
        window.clearTimeout(scrollSaveTimer);
        scrollSaveTimer = window.setTimeout(() => guardarEstadoMenu(), 90);
    });

    // Botón para plegar todas las categorías del menú lateral
    $('#btnPlegarMenu').on('click', () => {
        $('#s13MenuFilter').val('').trigger('input');
        $sidebarNav.find('.collapse.show').each(function () {
            bootstrap.Collapse.getOrCreateInstance(this, { toggle: false }).hide();
        });
        $sidebarNav.scrollTop(0);
        if (currentPage === 'Dashboard') {
            try { localStorage.removeItem(NAV_STORAGE_KEY); } catch {}
        } else {
            guardarEstadoMenu([], 0);
        }
    });

    let skipSaveOnUnload = false;

    $(document).on('click', 'a[href*="?page="]', function (e) {
        const href = String($(this).attr('href') || '');
        if (href.includes('page=Logout')) {
            skipSaveOnUnload = true;
            limpiarEstadosMenu();
        } else if (href.includes('page=Dashboard')) {
            skipSaveOnUnload = true;
            try { localStorage.removeItem(NAV_STORAGE_KEY); } catch {}
        } else {
            guardarEstadoMenu();
        }

        if (!e.ctrlKey && !e.metaKey && !e.shiftKey) {
            $('#s13TopProgress').addClass('active');
        }
    });

    window.addEventListener('beforeunload', () => {
        if (!skipSaveOnUnload && currentPage !== 'Dashboard') {
            guardarEstadoMenu();
        }
    });
});
