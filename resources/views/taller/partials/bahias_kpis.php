<!-- Barra de resumen en vivo + Banner modo traslado -->
<section aria-label="Resumen de ocupación del taller" class="row g-2 mb-3 s13-stagger">
    <?php
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'success',
        'iconBg'    => 'success',
        'icon'      => 'bi-check-circle',
        'label'     => 'Libres en Galpón',
        'valHtml'   => '<span id="kpiLibresGalpon">—</span> <span class="fw-normal s13-kpi-mini-sub" id="kpiTotalGalpon">De 8 bahías</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => '',
        'iconBg'    => 'royal',
        'icon'      => 'bi-car-front-fill',
        'label'     => 'Carros en Galpón',
        'valHtml'   => '<span id="kpiOcupadosGalpon">—</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'accent',
        'iconBg'    => 'accent',
        'icon'      => 'bi-hourglass-split',
        'label'     => 'Espera al Frente',
        'valHtml'   => '<span id="kpiOcupadosFrente">—</span> <span class="fw-normal s13-kpi-mini-sub" id="kpiLibresFrente">— libres</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'neutral',
        'iconBg'    => 'neutral',
        'icon'      => 'bi-cone-striped',
        'label'     => 'En Mantenimiento',
        'valHtml'   => '<span id="kpiMantenimiento">—</span>',
    ]);
    ?>
</section>

<!-- Aviso fijo cuando el modo "Elegir bahía destino para trasladar" está activo -->
<div id="bannerModoTraslado" class="alert alert-primary d-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 shadow-sm" role="status">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-arrows-move fs-5"></i>
        <span id="txtModoTraslado">Toca cualquier puesto disponible (borde verde) para mover el vehículo hacia allí.</span>
    </div>
    <button type="button" id="btnCancelarTraslado" class="btn btn-sm btn-light fw-semibold">
        <i class="bi bi-x-lg me-1"></i>Cancelar traslado
    </button>
</div>
