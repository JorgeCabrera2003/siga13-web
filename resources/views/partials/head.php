<?php
/**
 * Bloque reutilizable: <head> común con tema instantáneo, favicon y estilos 100% locales.
 * Parámetros: pageTitle
 */
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'SIGA13 — Auto 2013 C.A.') ?></title>
    <?= renderPatronesValidacionJs() ?>
    <?= renderJsImportMap() ?>
    <script>
    (function () {
        try {
            var pref = localStorage.getItem('s13-theme') || 'auto';
            var resolved = pref === 'auto'
                ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                : (pref === 'dark' ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', resolved);
            document.documentElement.setAttribute('data-s13-theme-pref', pref);
            if (localStorage.getItem('s13-sidebar-collapsed') === '1') {
                document.documentElement.classList.add('s13-sidebar-collapsed');
            }
        } catch (e) {}
    })();
    </script>
    <link rel="icon" type="image/png" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="apple-touch-icon" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/datatables/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/driverjs/driver.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/sweetalert2/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/tom-select/tom-select.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('css/siga13.css') ?>">
</head>
