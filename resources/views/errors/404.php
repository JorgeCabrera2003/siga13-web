<!DOCTYPE html>
<html lang="es">
<?php renderBlock('partials/head', ['pageTitle' => ($errorCode ?? 404) . ' — SIGA13 | Auto 2013 C.A.']); ?>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center p-4">
        <h1 class="display-4 fw-bold text-dark"><?= (int) ($errorCode ?? 404) ?></h1>
        <p class="text-muted mb-3"><?= e($errorMessage ?? 'La ruta o módulo solicitado no existe o no está autorizado.') ?></p>
        <a href="<?= pageUrl('Dashboard') ?>" class="btn s13-btn-primary">
            <i class="bi bi-house-door me-1"></i>Volver al inicio
        </a>
    </div>
</body>
</html>
