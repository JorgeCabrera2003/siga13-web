<!-- Tabla de Histórico Inmutable de Tasas BCV y USDT -->
<?php $canWrite = $canWrite ?? true; ?>
<section class="s13-panel" aria-label="Historial inmutable de tasas cambiarias">
    <div class="s13-panel-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Histórico Inmutable de Tasas (BCV y USDT)</h2>
            <p class="s13-muted small mb-0">Cada actualización matutina, vespertina o manual queda registrada con fecha y hora para respaldar ventas pasadas.</p>
        </div>

        <?php if ($canWrite): ?>
        <div class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2">
            <button type="button" id="btnSyncTasas" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-arrow-repeat"></i>
                <span class="s13-btn-label">Actualizar Ahora</span>
                <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
            </button>
            <button type="button" id="btnManualTasa" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-pencil-square"></i>
                <span>Registro Manual</span>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaTasas" class="table table-hover align-middle w-100"
                   data-search-placeholder="Buscar fecha, tasa o fuente...">
                <thead>
                    <tr>
                        <th>Fecha y Hora (VET)</th>
                        <th class="text-end">BCV Oficial (Bs)</th>
                        <th class="text-end">USDT (Bs)</th>
                        <th class="text-end">Brecha</th>
                        <th>Ventana</th>
                        <th>Fuente</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
