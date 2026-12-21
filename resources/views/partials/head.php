<?php
/**
 * Bloque reutilizable: <head> común con favicon local y hojas de estilo 100% locales.
 * Parámetros: pageTitle
 */
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'SIGA13 — Auto 2013 C.A.') ?></title>
    <link rel="icon" type="image/png" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="apple-touch-icon" href="<?= assetUrl('img/logo-auto2013.png') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/datatables/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('css/siga13.css') ?>">
</head>
