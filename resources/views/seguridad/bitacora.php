<?php renderBlock('layouts/app_top', ['activePage' => 'Bitacora', 'pageTitle' => 'Bitácora y Auditoría']); ?>

<section aria-label="Resumen de auditoría" class="row g-2 mb-3 s13-stagger">
    <?php
    renderBlock('partials/kpi_mini', [
        'colClass' => 'col-12 col-md-4',
        'iconBg'   => 'royal',
        'icon'     => 'bi-journal-check',
        'label'    => 'Movimientos Registrados',
        'valHtml'  => '<span id="kpiBitaTotal">0</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-md-4',
        'cardClass' => 'success',
        'iconBg'    => 'success',
        'icon'      => 'bi-box-arrow-in-right',
        'label'     => 'Entradas al Sistema Hoy',
        'valHtml'   => '<span id="kpiBitaAccesos">0</span> <span class="fw-normal s13-kpi-mini-sub">· <span id="kpiBitaUsuarios">0</span> activos</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-md-4',
        'cardClass' => 'accent',
        'iconBg'    => 'orange',
        'icon'      => 'bi-pencil-square',
        'label'     => 'Cambios Realizados Hoy',
        'valHtml'   => '<span id="kpiBitaCambios">0</span>',
    ]);
    ?>
</section>

<section aria-label="Registro de actividad del taller" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Historial de Movimientos y Seguridad</h2>
            <p class="s13-muted small mb-0">Consulta quién entró al sistema, qué cambió y cuándo ocurrió cada acción.</p>
        </div>
    </div>

    <div class="px-4 py-3 border-bottom d-flex flex-wrap flex-xl-nowrap align-items-end gap-2" style="border-color: var(--s13-border) !important;">
        <div style="flex: 1 1 190px; min-width: 170px;">
            <label for="filtroBitaModulo" class="form-label small fw-semibold mb-1">Área / Módulo</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-grid" aria-hidden="true"></i></span>
                <select id="filtroBitaModulo" class="form-select" aria-label="Filtrar por módulo">
                    <option value="">Todos los módulos</option>
                </select>
            </div>
        </div>
        <div style="flex: 1 1 185px; min-width: 165px;">
            <label for="filtroBitaAccion" class="form-label small fw-semibold mb-1">Tipo de acción</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-lightning-charge" aria-hidden="true"></i></span>
                <select id="filtroBitaAccion" class="form-select" aria-label="Filtrar por tipo de acción">
                    <option value="">Todas las acciones</option>
                </select>
            </div>
        </div>
        <div style="flex: 0 1 155px; min-width: 145px;">
            <label for="filtroBitaDesde" class="form-label small fw-semibold mb-1">Desde</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                <input type="date" id="filtroBitaDesde" class="form-control" aria-label="Fecha inicial">
            </div>
        </div>
        <div style="flex: 0 1 155px; min-width: 145px;">
            <label for="filtroBitaHasta" class="form-label small fw-semibold mb-1">Hasta</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                <input type="date" id="filtroBitaHasta" class="form-control" aria-label="Fecha final">
            </div>
        </div>
        <div class="flex-shrink-0">
            <button type="button" id="btnBitaLimpiar" class="btn btn-sm s13-btn-secondary text-nowrap">
                <i class="bi bi-eraser"></i><span>Limpiar Filtros</span>
            </button>
        </div>
    </div>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaBitacora" class="table table-hover align-middle mb-0 w-100"
                   data-search-placeholder="Buscar usuario, módulo o resumen...">
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Usuario</th>
                        <th>Módulo</th>
                        <th>Acción</th>
                        <th>Resumen</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyBitacora"></tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('seguridad/bitacora_detalle'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/BitacoraHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
