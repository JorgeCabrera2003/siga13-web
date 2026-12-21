<!-- Barra de filtros por carpetas y estado (Activas / Papelera) en Galería -->
<div id="galeriaFiltros" class="s13-gallery-toolbar border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <nav class="s13-gallery-tabs" aria-label="Carpetas del taller">
        <button type="button" class="s13-gal-tab active" data-grupo="todas">
            <i class="bi bi-grid-1x2"></i>
            <span>Todas</span>
            <span class="s13-tab-count" id="cntTabTodas">0</span>
        </button>
        <button type="button" class="s13-gal-tab" data-grupo="vehiculo">
            <i class="bi bi-car-front"></i>
            <span>Carros</span>
            <span class="s13-tab-count" id="cntTabVehiculo">0</span>
        </button>
        <button type="button" class="s13-gal-tab" data-grupo="repuesto">
            <i class="bi bi-wrench-adjustable"></i>
            <span>Repuestos</span>
            <span class="s13-tab-count" id="cntTabRepuesto">0</span>
        </button>
        <button type="button" class="s13-gal-tab" data-grupo="personal">
            <i class="bi bi-people"></i>
            <span>Personal</span>
            <span class="s13-tab-count" id="cntTabPersonal">0</span>
        </button>
        <button type="button" class="s13-gal-tab" data-grupo="marca">
            <i class="bi bi-award"></i>
            <span>Marca y Otros</span>
            <span class="s13-tab-count" id="cntTabMarca">0</span>
        </button>
    </nav>

    <div class="s13-segmented my-2" role="group" aria-label="Estado de las fotos">
        <button type="button" class="s13-seg-btn active" data-estado="activas">
            <i class="bi bi-images"></i>
            <span>Activas</span>
            <span class="s13-seg-count" id="badgeGaleriaActivas">0</span>
        </button>
        <button type="button" class="s13-seg-btn" data-estado="papelera">
            <i class="bi bi-trash3"></i>
            <span>Papelera</span>
            <span class="s13-seg-count" id="badgeGaleriaPapelera">0</span>
        </button>
    </div>
</div>
