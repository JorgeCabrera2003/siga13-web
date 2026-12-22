<?php
$pageTitle = 'Puestos del Galpón';
$activePage = 'PuestoTaller';
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;
$canDelete = $canDelete ?? false;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section aria-label="Puestos físicos del taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'         => 'Catálogo de Bahías y Espacios de Espera',
        'subtitulo'      => 'Configura los puestos físicos disponibles, en mantenimiento o inactivos que aparecerán en el mapa visual.',
        'puedeCrear'     => $canCreate,
        'btnNuevoId'     => 'btnNuevoPuesto',
        'btnNuevoTexto'  => 'Nuevo Puesto',
        'secondaryUrl'   => pageUrl('ControlBahias'),
        'secondaryIcon'  => 'bi-grid-3x3-gap',
        'secondaryTexto' => 'Ver Mapa Visual',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaPuestos" class="table table-hover align-middle w-100"
                   data-search-placeholder="Buscar código, bahía o especialidad..."
                   data-can-edit="<?= $canEdit ? '1' : '0' ?>"
                   data-can-delete="<?= $canDelete ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Puesto</th>
                        <th>Zona</th>
                        <th>Especialidad</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<?php
renderModal('auxiliares/puesto_taller');
renderModal('auxiliares/atajo_especialidad');
?>

<script type="module" src="<?= assetUrl('js/Handlers/PuestoTallerHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
