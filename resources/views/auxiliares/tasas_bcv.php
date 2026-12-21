<?php
$pageTitle = 'Tasa BCV y Divisas';
$activePage = 'TasaBcv';
$canWrite = $canWrite ?? true;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);

renderBlock('auxiliares/partials/tasas_kpis');
renderBlock('auxiliares/partials/tasas_calculadora');
renderBlock('auxiliares/partials/tasas_historico', ['canWrite' => $canWrite]);

renderModal('auxiliares/tasa_manual');
?>

<script type="module" src="<?= assetUrl('js/Handlers/TasaBcvHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
