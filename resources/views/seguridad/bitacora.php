<?php renderBlock('layouts/app_top', ['activePage' => 'Bitacora', 'pageTitle' => 'Bitácora y Auditoría']); ?>

<section aria-label="Resumen de auditoría" class="row g-2 mb-3 s13-stagger">
    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini h-100">
            <span class="s13-kpi-icon royal"><i class="bi bi-journal-check"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Movimientos Registrados</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiBitaTotal">0</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini success h-100">
            <span class="s13-kpi-icon success"><i class="bi bi-box-arrow-in-right"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Entradas al Sistema Hoy</div>
                <div class="s13-kpi-mini-val s13-tabular">
                    <span id="kpiBitaAccesos">0</span>
                    <span class="fw-normal s13-kpi-mini-sub">· <span id="kpiBitaUsuarios">0</span> activos</span>
                </div>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini accent h-100">
            <span class="s13-kpi-icon orange"><i class="bi bi-pencil-square"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Cambios Realizados Hoy</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiBitaCambios">0</div>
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
            <div class="input-group s13-search-group s13-search-group-compact">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroBitacoraTexto" class="form-control"
                       placeholder="Buscar usuario, módulo..." aria-label="Buscar en bitácora" autocomplete="off">
            </div>
        </div>
    </div>

    <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-end gap-3" style="border-color: var(--s13-border) !important;">
        <div style="min-width: 215px;">
            <label for="filtroBitaModulo" class="form-label small fw-semibold mb-1">Área / Módulo</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-grid" aria-hidden="true"></i></span>
                <select id="filtroBitaModulo" class="form-select" aria-label="Filtrar por módulo">
                    <option value="">Todos los módulos</option>
                </select>
            </div>
        </div>
        <div style="min-width: 195px;">
            <label for="filtroBitaAccion" class="form-label small fw-semibold mb-1">Tipo de acción</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-lightning-charge" aria-hidden="true"></i></span>
                <select id="filtroBitaAccion" class="form-select" aria-label="Filtrar por tipo de acción">
                    <option value="">Todas las acciones</option>
                </select>
            </div>
        </div>
        <div>
            <label for="filtroBitaDesde" class="form-label small fw-semibold mb-1">Desde</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                <input type="date" id="filtroBitaDesde" class="form-control" aria-label="Fecha inicial">
            </div>
        </div>
        <div>
            <label for="filtroBitaHasta" class="form-label small fw-semibold mb-1">Hasta</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                <input type="date" id="filtroBitaHasta" class="form-control" aria-label="Fecha final">
            </div>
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
