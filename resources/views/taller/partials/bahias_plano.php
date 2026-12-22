<!-- Plano Visual Interactivo del Taller (Galpón + Frente del Local) -->
<?php
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;
?>
<section class="s13-panel mb-3" aria-label="Plano del Taller">
    <div class="s13-panel-head flex-wrap gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-map s13-topbar-icon" aria-hidden="true"></i>
                <span>Plano del Taller</span>
            </h2>
        </div>

        <div class="s13-bahias-controls d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
            <div class="input-group input-group-sm s13-search-group s13-bahias-search">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroBahias" class="form-control form-control-sm" placeholder="Buscar placa o cliente..." aria-label="Buscar vehículo por placa o cliente" autocomplete="off">
            </div>

            <div class="s13-segmented s13-bahias-seg" role="group" aria-label="Filtrar bahías">
                <button type="button" class="s13-seg-btn active js-bay-filter" data-filter="todos">Todos</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="libres">Libres</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="ocupados">Ocupados</button>
            </div>

            <div class="d-flex align-items-center gap-2 s13-bahias-btns">
                <a href="<?= pageUrl('PuestoTaller') ?>" class="btn btn-sm s13-btn-secondary s13-btn-compact flex-fill" title="Puestos">
                    <i class="bi bi-sliders" aria-hidden="true"></i><span>Puestos</span>
                </a>
            </div>
        </div>
    </div>

    <div class="p-2">
        <div class="s13-workshop-floor" id="workshopFloor"
             data-can-create="<?= $canCreate ? '1' : '0' ?>"
             data-can-edit="<?= $canEdit ? '1' : '0' ?>">

            <div class="s13-zone-header mb-1">
                <span class="s13-zone-tag galpon"><i class="bi bi-building" aria-hidden="true"></i>GALPÓN TECHADO</span>
                <div class="s13-zone-legend" aria-label="Leyenda de estados de bahía">
                    <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot libre"></span> Libre</span>
                    <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot ocupado"></span> En Galpón</span>
                    <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot espera"></span> Al Frente</span>
                    <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot mant"></span> Mantenimiento</span>
                </div>
            </div>

            <div id="galponGrid" class="s13-parking-grid mb-1"></div>

            <div class="s13-drive-lane my-1" aria-hidden="true">
                <div class="s13-gate-pill">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>PORTÓN</span>
                </div>
                <div class="s13-lane-line"></div>
            </div>

            <div class="s13-zone-header mb-1">
                <span class="s13-zone-tag frente"><i class="bi bi-sign-stop" aria-hidden="true"></i>FRENTE DEL LOCAL</span>
            </div>

            <div id="frenteGrid" class="s13-parking-grid s13-frente-grid"></div>
        </div>
    </div>
</section>
