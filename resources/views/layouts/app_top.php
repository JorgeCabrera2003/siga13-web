<?php
$user = $_SESSION['user'] ?? [];
$permisos = $user['permisos'] ?? [];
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
            <span class="badge bg-warning text-dark fw-bold">S13</span>
            <div>
                <div class="fw-bold lh-1">SIGA13</div>
                <small class="text-white-50">Auto 2013 C.A.</small>
            </div>
        </div>

        <nav class="d-flex flex-column gap-1 flex-grow-1">
            <?php if (!empty($permisos['DASH']['puede_ver'])): ?>
            <a href="<?= BASE_URL ?>?page=Dashboard" class="s13-nav-link <?= ($activePage ?? '') === 'Dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <?php endif; ?>

            <div class="small text-uppercase text-white-50 px-2 pt-3 pb-1 fw-semibold" style="font-size: 0.72rem;">Auxiliares</div>
            <?php if (!empty($permisos['CATR']['puede_ver'])): ?>
            <a href="<?= BASE_URL ?>?page=CategoriaRepuesto" class="s13-nav-link <?= ($activePage ?? '') === 'CategoriaRepuesto' ? 'active' : '' ?>">
                <i class="bi bi-tags"></i>
                <span>Categorías Repuestos</span>
            </a>
            <?php endif; ?>
        </nav>

        <div class="pt-3 border-top border-white border-opacity-10">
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
