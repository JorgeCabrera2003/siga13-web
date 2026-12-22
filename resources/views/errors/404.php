<!DOCTYPE html>
<html lang="es">
<?php renderBlock('partials/head', ['pageTitle' => ($errorCode ?? 404) . ' — SIGA13 | Auto 2013 C.A.']); ?>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center p-4 s13-fade-in">
        <h1 class="display-4 fw-bold mb-2 s13-tabular"><?= (int) ($errorCode ?? 404) ?></h1>
        <p class="s13-muted mb-4"><?= e($errorMessage ?? 'La ruta o módulo solicitado no existe o no está autorizado.') ?></p>
        <a href="<?= pageUrl('Dashboard') ?>" class="btn s13-btn-primary">
            <i class="bi bi-house-door" aria-hidden="true"></i><span>Volver al inicio</span>
        </a>
    </div>
</body>
</html>
