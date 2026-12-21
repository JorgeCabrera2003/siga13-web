<?php renderBlock('layouts/app_top', ['activePage' => 'Bitacora', 'pageTitle' => 'Bitácora y Auditoría']); ?>

<section aria-label="Resumen de auditoría" class="row g-3 mb-4 s13-stagger">
    <article class="col-12 col-md-4">
        <div class="card s13-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Movimientos Registrados</div>
                    <div class="h4 fw-bold mb-1 s13-tabular" id="kpiBitaTotal">0</div>
                    <div class="small s13-muted">Historial inmutable de acciones</div>
                </div>
                <span class="s13-kpi-icon royal"><i class="bi bi-journal-check"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="card s13-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Entradas al Sistema Hoy</div>
                    <div class="h4 fw-bold mb-1 s13-tabular" id="kpiBitaAccesos">0</div>
                    <div class="small text-success fw-medium"><span id="kpiBitaUsuarios">0</span> usuarios activos hoy</div>
                </div>
                <span class="s13-kpi-icon success"><i class="bi bi-box-arrow-in-right"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="card s13-kpi-card h-100">
            <div class="card-body d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Cambios Realizados Hoy</div>
                    <div class="h4 fw-bold mb-1 s13-tabular" id="kpiBitaCambios">0</div>
                    <div class="small s13-muted">Registros, ediciones y traslados</div>
                </div>
                <span class="s13-kpi-icon orange"><i class="bi bi-pencil-square"></i></span>
            </div>
        </div>
    </article>
</section>

<section aria-label="Registro de actividad del taller" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Historial de Movimientos y Seguridad</h2>
            <p class="s13-muted small mb-0">Consulta quién entró al sistema, qué cambió y cuándo ocurrió cada acción.</p>
        </div>

        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
            <input type="search" id="filtroBitacoraTexto" class="form-control"
                   placeholder="Buscar usuario, módulo..." aria-label="Buscar en bitácora"
                   style="width: 210px; height: 44px; min-height: 44px;">
            <button type="button" id="btnBitacoraRefrescar" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-arrow-repeat"></i><span>Actualizar</span>
            </button>
        </div>
    </div>

    <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-end gap-3" style="border-color: var(--s13-border) !important;">
        <div style="min-width: 190px;">
            <label for="filtroBitaModulo" class="form-label small fw-semibold mb-1">Área / Módulo</label>
            <select id="filtroBitaModulo" class="form-select form-select-sm" aria-label="Filtrar por módulo">
                <option value="">Todos los módulos</option>
            </select>
        </div>
        <div style="min-width: 170px;">
            <label for="filtroBitaAccion" class="form-label small fw-semibold mb-1">Tipo de acción</label>
            <select id="filtroBitaAccion" class="form-select form-select-sm" aria-label="Filtrar por tipo de acción">
                <option value="">Todas las acciones</option>
            </select>
        </div>
        <div>
            <label for="filtroBitaDesde" class="form-label small fw-semibold mb-1">Desde</label>
            <input type="date" id="filtroBitaDesde" class="form-control form-control-sm" aria-label="Fecha inicial">
        </div>
        <div>
            <label for="filtroBitaHasta" class="form-label small fw-semibold mb-1">Hasta</label>
            <input type="date" id="filtroBitaHasta" class="form-control form-control-sm" aria-label="Fecha final">
        </div>
        <div>
            <button type="button" id="btnBitaLimpiar" class="btn btn-sm s13-btn-secondary">
                <i class="bi bi-eraser"></i><span>Limpiar Filtros</span>
            </button>
        </div>
    </div>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaBitacora" class="table table-hover align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Usuario</th>
                        <th>Módulo</th>
                        <th>Acción</th>
                        <th>Resumen</th>
                        <th>IP</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyBitacora"></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Detalle Legible de Auditoría -->
<div class="modal fade" id="modalDetalleBitacora" tabindex="-1" aria-labelledby="modalDetalleBitacoraTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 620px;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h6 fw-bold mb-0" id="modalDetalleBitacoraTitulo">Detalle del Movimiento</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="bitaDetalleBody">
                <div class="text-center py-4 s13-muted small">Cargando información...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i><span>Cerrar</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/BitacoraHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
