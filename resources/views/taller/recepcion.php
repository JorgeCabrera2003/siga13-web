<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Recepcion', 'pageTitle' => $pageTitle ?? 'Recepción de Vehículos']); ?>

<!-- Indicadores compactos de Recepción -->
<section aria-label="Resumen de recepción" class="row g-2 mb-3 s13-stagger">
    <?php renderBlock('partials/kpi_mini', [
        'colClass' => 'col-6 col-xl-3',
        'iconBg'   => 'royal',
        'icon'     => 'bi-calendar-check',
        'label'    => 'Recibidos Hoy',
        'valHtml'  => '<span id="recKpiHoy">0</span>',
    ]); ?>
    <?php renderBlock('partials/kpi_mini', [
        'colClass' => 'col-6 col-xl-3',
        'iconBg'   => 'accent',
        'icon'     => 'bi-car-front-fill',
        'label'    => 'Carros en Taller',
        'valHtml'  => '<span id="recKpiActivos">0</span>',
    ]); ?>
    <?php renderBlock('partials/kpi_mini', [
        'colClass' => 'col-6 col-xl-3',
        'iconBg'   => 'orange',
        'icon'     => 'bi-clipboard-pulse',
        'label'    => 'Por Diagnosticar',
        'valHtml'  => '<span id="recKpiSinDiag">0</span>',
    ]); ?>
    <?php renderBlock('partials/kpi_mini', [
        'colClass' => 'col-6 col-xl-3',
        'iconBg'   => 'success',
        'icon'     => 'bi-grid-3x3-gap',
        'label'    => 'Bahías Libres',
        'valHtml'  => '<span id="recKpiBahias">0</span>',
    ]); ?>
</section>

<!-- Panel principal de Recepciones -->
<section aria-label="Listado de recepciones de vehículos" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Recepción e Inspección de Vehículos</h2>
            <p class="s13-muted small mb-0">Registra la entrada, kilometraje, nivel de gasolina, daños visibles y fotos del vehículo al llegar al taller.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
            <div class="s13-segmented" role="group" aria-label="Filtrar recepciones">
                <button type="button" class="s13-seg-btn active js-rec-filtro-estado" data-estado="activos" aria-pressed="true">En taller</button>
                <button type="button" class="s13-seg-btn js-rec-filtro-estado" data-estado="todos" aria-pressed="false">Historial</button>
            </div>

            <a href="<?= pageUrl('ControlBahias') ?>" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-map" aria-hidden="true"></i><span>Plano del Taller</span>
            </a>

            <?php if (tienePermiso('RECE', 'puede_crear')): ?>
            <button type="button" id="btnNuevaRecepcion" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg" aria-hidden="true"></i><span>Nueva Recepción</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaRecepciones"
                   data-search-placeholder="Buscar por placa, orden, cliente o falla..."
                   data-can-edit="<?= tienePermiso('RECE', 'puede_editar') ? '1' : '0' ?>"
                   data-can-delete="<?= tienePermiso('RECE', 'puede_eliminar') ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Orden y Fecha</th>
                        <th>Vehículo</th>
                        <th>Cliente</th>
                        <th>Inspección</th>
                        <th>Ubicación y Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyRecepciones">
                    <tr><td colspan="6" class="text-center py-4 s13-muted">Cargando recepciones...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
renderModal('taller/recepcion_wizard');
renderModal('taller/recepcion_detalle');
renderModal('taller/bahia_atajo_marca');
renderModal('taller/bahia_atajo_modelo');
?>

<script type="module" src="<?= assetUrl('js/Handlers/RecepcionHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
