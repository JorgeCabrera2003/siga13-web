<?php
$pageTitle = 'Control de Bahías (Galpón)';
$activePage = 'ControlBahias';
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);

renderBlock('taller/partials/bahias_kpis');
renderBlock('taller/partials/bahias_plano', ['canCreate' => $canCreate, 'canEdit' => $canEdit]);
renderBlock('taller/partials/bahias_movimientos');
renderBlock('taller/partials/bahias_offcanvas', ['canEdit' => $canEdit]);

renderModal('taller/bahia_estacionar', ['canEdit' => $canEdit]);
renderModal('taller/bahia_atajo_marca');
renderModal('taller/bahia_atajo_modelo');
?>

<script type="module" src="<?= assetUrl('js/Handlers/ControlBahiasHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
