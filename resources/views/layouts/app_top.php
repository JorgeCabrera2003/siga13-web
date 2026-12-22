<?php
$user = usuarioActual() ?? [];
$permisos = $user['permisos'] ?? [];
$menuGrupos = require BASE_PATH . DS . 'config' . DS . 'menu.php';
$currentPage = $activePage ?? 'Dashboard';

$pageGroupTitle = 'SIGA13';
$rutasInternasMeta = [
    'Perfil' => 'Cuenta de Usuario',
    'Notificacion' => 'General',
];
if (isset($rutasInternasMeta[$currentPage])) {
    $pageGroupTitle = $rutasInternasMeta[$currentPage];
} else {
    foreach ($menuGrupos as $grupoMeta) {
        foreach ($grupoMeta['items'] ?? [] as $itemMeta) {
            if (($itemMeta['ruta'] ?? '') === $currentPage) {
                $pageGroupTitle = (string) ($grupoMeta['titulo'] ?? 'SIGA13');
                break 2;
            }
        }
    }
}

$nombreUsuario = (string) ($user['nombre_completo'] ?? 'Usuario');
$username = (string) ($user['username'] ?? 'usuario');
$nombreRol = (string) ($user['nombre_rol'] ?? 'Personal');
$iniciales = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $username) ?: 'US', 0, 2));
$fotoTopbarUrl = !empty($user['foto_url']) ? (BASE_URL . ltrim((string) $user['foto_url'], '/')) : '';
?>
<!DOCTYPE html>
<html lang="es">
<?php renderBlock('partials/head', ['pageTitle' => ($pageTitle ?? 'SIGA13') . ' — Auto 2013 C.A.']); ?>
<body>
<div id="s13TopProgress" class="s13-top-progress" aria-hidden="true"></div>
<a href="#mainContent" class="s13-skip-link">Saltar al contenido principal</a>
<div class="s13-app-wrapper">
    <aside class="s13-sidebar p-3" id="s13Sidebar"
           data-current-page="<?= e($currentPage) ?>"
           data-user-key="<?= e(strtolower($username)) ?>">
        <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
            <div class="s13-logo-frame">
                <img src="<?= assetUrl('img/logo-auto2013.png') ?>" alt="Auto 2013" width="42" height="47">
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="fw-bold lh-1">SIGA13</div>
                <small class="text-white-50">Auto 2013 C.A.</small>
            </div>
            <button type="button" id="btnColapsarSidebar"
                    class="s13-sidebar-head-btn flex-shrink-0"
                    title="Ocultar menú lateral" aria-label="Ocultar menú lateral"
                    aria-controls="s13Sidebar" aria-expanded="true">
                <i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i>
            </button>
        </div>

        <div class="d-flex gap-1 mb-2" id="s13MenuControls">
            <div class="input-group input-group-sm s13-sidebar-search-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="s13MenuFilter" class="form-control form-control-sm s13-sidebar-search"
                       placeholder="Filtrar módulos..." aria-label="Filtrar módulos del menú" autocomplete="off">
            </div>
            <button type="button" id="btnPlegarMenu" class="s13-sidebar-head-btn flex-shrink-0"
                    title="Plegar todas las categorías" aria-label="Plegar todas las categorías">
                <i class="bi bi-arrows-collapse" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="d-flex flex-column gap-1 flex-grow-1 overflow-auto pe-1" id="s13SidebarNav" aria-label="Menú principal">
            <?php foreach ($menuGrupos as $grp):
                $tieneActivo = false;
                foreach ($grp['items'] as $it) {
                    if ($it['ruta'] === $currentPage) { $tieneActivo = true; break; }
                }
                $expanded = $tieneActivo || $grp['id'] === 'grp_general' || $grp['id'] === 'grp_auxiliares';
            ?>
            <div class="s13-menu-group mb-1">
                <button class="s13-group-btn" type="button" data-bs-toggle="collapse" data-bs-target="#<?= e($grp['id']) ?>" aria-expanded="<?= $expanded ? 'true' : 'false' ?>">
                    <span><i class="bi <?= e($grp['icono']) ?>" aria-hidden="true"></i><?= e($grp['titulo']) ?></span>
                    <i class="bi bi-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="collapse <?= $expanded ? 'show' : '' ?>" id="<?= e($grp['id']) ?>">
                    <div class="s13-submenu-list">
                        <?php foreach ($grp['items'] as $item):
                            $isCurrent = $item['ruta'] === $currentPage;
                            $isEnabled = !empty($item['activo']);
                            if ($isEnabled && !empty($item['permiso']) && !tienePermiso($item['permiso'], 'puede_ver')) {
                                continue;
                            }
                        ?>
                        <?php if ($isEnabled): ?>
                        <a href="<?= pageUrl($item['ruta']) ?>"
                           class="s13-nav-link <?= $isCurrent ? 'active' : '' ?>"
                           data-menu-name="<?= e(mb_strtolower($item['nombre'])) ?>">
                            <span class="text-truncate"><i class="bi <?= e($item['icono']) ?>" aria-hidden="true"></i><?= e($item['nombre']) ?></span>
                        </a>
                        <?php else: ?>
                        <span class="s13-nav-link disabled-soon"
                              data-menu-name="<?= e(mb_strtolower($item['nombre'])) ?>"
                              title="Planificado para próximos sprints"
                              aria-disabled="true">
                            <span class="text-truncate"><i class="bi <?= e($item['icono']) ?>" aria-hidden="true"></i><?= e($item['nombre']) ?></span>
                            <span class="badge bg-white bg-opacity-10 text-white-50 flex-shrink-0" style="font-size:0.65rem;">Pronto</span>
                        </span>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </nav>

        <div class="pt-3 mt-2 border-top border-white border-opacity-10">
            <a href="<?= pageUrl('Perfil') ?>" class="d-block text-decoration-none small text-white-50">
                <div class="fw-semibold text-white text-truncate"><?= e($nombreUsuario) ?></div>
                <div class="text-truncate"><?= e($nombreRol) ?></div>
            </a>
        </div>
    </aside>
    <script>
    (function () {
        try {
            var sidebar = document.getElementById('s13Sidebar');
            var nav = document.getElementById('s13SidebarNav');
            if (!sidebar || !nav) return;

            var page = sidebar.getAttribute('data-current-page') || 'Dashboard';
            var userKey = sidebar.getAttribute('data-user-key') || 'anon';
            var key = 's13-nav-state:' + userKey;

            if (page === 'Dashboard') {
                localStorage.removeItem(key);
                nav.scrollTop = 0;
                return;
            }

            var raw = localStorage.getItem(key);
            if (raw) {
                var st = JSON.parse(raw);
                if (st && Array.isArray(st.openGroups)) {
                    var openSet = Object.create(null);
                    for (var i = 0; i < st.openGroups.length; i++) {
                        openSet[st.openGroups[i]] = true;
                    }
                    var collapses = nav.querySelectorAll('.collapse');
                    for (var j = 0; j < collapses.length; j++) {
                        var col = collapses[j];
                        var hasActive = !!col.querySelector('.s13-nav-link.active');
                        var shouldOpen = !!openSet[col.id] || hasActive;
                        col.classList.toggle('show', shouldOpen);
                        var btn = nav.querySelector('[data-bs-target="#' + col.id + '"]');
                        if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                    }
                }
                if (st && typeof st.scrollTop === 'number' && st.scrollTop >= 0) {
                    nav.scrollTop = st.scrollTop;
                }
            }

            var active = nav.querySelector('.s13-nav-link.active');
            if (active) {
                var navRect = nav.getBoundingClientRect();
                var actRect = active.getBoundingClientRect();
                if (actRect.top < navRect.top + 8) {
                    nav.scrollTop -= (navRect.top + 8 - actRect.top);
                } else if (actRect.bottom > navRect.bottom - 8) {
                    nav.scrollTop += (actRect.bottom - navRect.bottom + 8);
                }
            }
        } catch (e) {}
    })();
    </script>
    <div class="s13-sidebar-backdrop" id="s13SidebarBackdrop" aria-hidden="true"></div>

    <div class="s13-main">
        <header class="s13-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="btnToggleSidebar"
                        class="s13-topbar-btn s13-sidebar-toggle-btn flex-shrink-0"
                        title="Desplegar menú lateral"
                        aria-label="Desplegar menú lateral"
                        aria-controls="s13Sidebar"
                        aria-expanded="false">
                    <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
                </button>
                <div class="s13-page-title-wrap">
                    <span class="s13-page-kicker"><?= e($pageGroupTitle) ?></span>
                    <h1 class="s13-page-title mb-0"><?= e($pageTitle ?? 'Panel') ?></h1>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2" id="s13TopbarActions">
                <!-- Botón global de Ayuda y Tutoriales -->
                <button type="button" id="btnAbrirAyuda" class="s13-topbar-btn"
                        data-bs-toggle="offcanvas" data-bs-target="#s13HelpDrawer" aria-controls="s13HelpDrawer">
                    <i class="bi bi-question-circle" aria-hidden="true"></i>
                    <span>Ayuda</span>
                </button>

                <!-- Desplegable de Notificaciones -->
                <div class="dropdown" id="s13NotifWrap">
                    <button type="button" id="s13NotifDropdownBtn" class="s13-topbar-btn position-relative"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notificaciones">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">Avisos</span>
                        <span id="s13NotifBadge" class="badge rounded-pill s13-badge-danger s13-tabular d-none">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end s13-notif-dropdown p-0 overflow-hidden" aria-labelledby="s13NotifDropdownBtn">
                        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold small d-inline-flex align-items-center gap-1"><i class="bi bi-bell s13-topbar-icon" aria-hidden="true"></i>Notificaciones</span>
                            <button type="button" id="btnMarcarTodasLeidas" class="btn btn-sm s13-btn-ghost">Marcar leídas</button>
                        </div>
                        <div id="s13NotifList" class="list-group list-group-flush" style="max-height: 280px; overflow-y: auto;">
                            <div class="p-3 text-center small s13-muted">Cargando notificaciones...</div>
                        </div>
                        <div class="p-2 border-top text-center">
                            <a href="<?= pageUrl('Notificacion') ?>" class="btn btn-sm s13-btn-ghost w-100">
                                <span>Ver todas las notificaciones</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Desplegable del Usuario -->
                <div class="dropdown" id="s13UserMenuWrap">
                    <button type="button" id="s13UserDropdownBtn" class="s13-topbar-btn s13-topbar-user-btn dropdown-toggle"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <span class="s13-avatar-badge" id="s13TopbarAvatar" data-iniciales="<?= e($iniciales) ?>">
                            <?php if ($fotoTopbarUrl !== ''): ?>
                                <img src="<?= e($fotoTopbarUrl) ?>" alt="Foto de <?= e($username) ?>">
                            <?php else: ?>
                                <?= e($iniciales) ?>
                            <?php endif; ?>
                        </span>
                        <span class="text-truncate" style="max-width: 110px;"><?= e($username) ?></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end s13-user-dropdown p-3" aria-labelledby="s13UserDropdownBtn">
                        <div class="pb-3 mb-3 border-bottom">
                            <div class="fw-bold small text-truncate"><?= e($nombreUsuario) ?></div>
                            <div class="s13-muted" style="font-size: 0.78rem;">@<?= e($username) ?> · <?= e($nombreRol) ?></div>
                        </div>

                        <div class="mb-3">
                            <div class="small fw-semibold s13-muted mb-2 d-flex align-items-center gap-1"><i class="bi bi-palette" aria-hidden="true"></i>Tema del sistema</div>
                            <div class="s13-theme-switch" role="group" aria-label="Selector de tema">
                                <button type="button" class="s13-theme-btn" data-theme-value="light">
                                    <i class="bi bi-sun" aria-hidden="true"></i><span>Claro</span>
                                </button>
                                <button type="button" class="s13-theme-btn" data-theme-value="dark">
                                    <i class="bi bi-moon-stars" aria-hidden="true"></i><span>Oscuro</span>
                                </button>
                                <button type="button" class="s13-theme-btn" data-theme-value="auto">
                                    <i class="bi bi-laptop" aria-hidden="true"></i><span>Sistema</span>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="<?= pageUrl('Perfil') ?>" class="s13-menu-action text-decoration-none">
                                <i class="bi bi-person-badge s13-topbar-icon" aria-hidden="true"></i><span>Mi Perfil de Usuario</span>
                            </a>
                            <a href="<?= pageUrl('Logout') ?>" class="s13-menu-action danger text-decoration-none">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Cerrar Sesión</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="mainContent" class="s13-main-content flex-grow-1">
