<?php
$user = $_SESSION['user'] ?? [];
$permisos = $user['permisos'] ?? [];
$menuGrupos = require BASE_PATH . DS . 'config' . DS . 'menu.php';
$currentPage = $activePage ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'SIGA13', ENT_QUOTES, 'UTF-8') ?> — Auto 2013 C.A.</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/siga13.css">
</head>
<body>
<div class="s13-app-wrapper">
    <aside class="s13-sidebar p-3">
        <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
            <div class="s13-logo-frame">
                <img src="<?= BASE_URL ?>assets/img/logo-auto2013.jpg" alt="Auto 2013" width="40" height="40">
            </div>
            <div>
                <div class="fw-bold lh-1">SIGA13</div>
                <small class="text-white-50">Auto 2013 C.A.</small>
            </div>
        </div>

        <div class="mb-2">
            <input type="search" id="s13MenuFilter" class="form-control form-control-sm s13-sidebar-search" placeholder="Filtrar módulos...">
        </div>

        <nav class="d-flex flex-column gap-1 flex-grow-1 overflow-auto pe-1" id="s13SidebarNav">
            <?php foreach ($menuGrupos as $grp):
                $tieneActivo = false;
                foreach ($grp['items'] as $it) {
                    if ($it['ruta'] === $currentPage) { $tieneActivo = true; break; }
                }
                $expanded = $tieneActivo || $grp['id'] === 'grp_general' || $grp['id'] === 'grp_auxiliares';
            ?>
            <div class="s13-menu-group mb-1">
                <button class="s13-group-btn" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $grp['id'] ?>" aria-expanded="<?= $expanded ? 'true' : 'false' ?>">
                    <span><i class="bi <?= $grp['icono'] ?> me-1"></i><?= htmlspecialchars($grp['titulo'], ENT_QUOTES, 'UTF-8') ?></span>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="collapse <?= $expanded ? 'show' : '' ?>" id="<?= $grp['id'] ?>">
                    <div class="d-flex flex-column gap-1 ps-1">
                        <?php foreach ($grp['items'] as $item):
                            $isCurrent = $item['ruta'] === $currentPage;
                            $isEnabled = !empty($item['activo']);
                        ?>
                        <a href="<?= $isEnabled ? BASE_URL . '?page=' . urlencode($item['ruta']) : 'javascript:void(0)' ?>"
                           class="s13-nav-link <?= $isCurrent ? 'active' : '' ?> <?= !$isEnabled ? 'disabled-soon' : '' ?>"
                           data-menu-name="<?= htmlspecialchars(mb_strtolower($item['nombre']), ENT_QUOTES, 'UTF-8') ?>"
                           <?= !$isEnabled ? 'title="Planificado para próximos sprints"' : '' ?>>
                            <span class="text-truncate"><i class="bi <?= $item['icono'] ?> me-2"></i><?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if (!$isEnabled): ?>
                                <span class="badge bg-white bg-opacity-10 text-white-50" style="font-size:0.65rem;">Pronto</span>
                            <?php endif; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </nav>

        <div class="pt-3 mt-2 border-top border-white border-opacity-10">
            <div class="small text-white-50 mb-2">
                <div class="fw-semibold text-white text-truncate"><?= htmlspecialchars($user['nombre_completo'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars($user['nombre_rol'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <a href="<?= BASE_URL ?>?page=Logout" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-right me-1"></i>Cerrar Sesión
            </a>
        </div>
    </aside>

    <div class="s13-main">
        <header class="s13-topbar d-flex justify-content-between align-items-center">
            <h1 class="h5 fw-bold mb-0"><?= htmlspecialchars($pageTitle ?? 'Panel', ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="d-flex align-items-center gap-2">
                <span class="badge text-bg-light border">
                    <i class="bi bi-person-check me-1"></i><?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
