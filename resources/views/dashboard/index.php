<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Dashboard', 'pageTitle' => $pageTitle ?? 'Dashboard General']); ?>

<?php
renderBlock('dashboard/partials/resumen_kpis');
renderBlock('dashboard/partials/puestos_grid');
?>

<script type="module" src="<?= assetUrl('js/Handlers/DashboardHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
