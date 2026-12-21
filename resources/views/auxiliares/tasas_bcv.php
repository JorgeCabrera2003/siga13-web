<?php
$pageTitle = 'Tasa BCV y Divisas';
$activePage = 'TasaBcv';
$canWrite = $canWrite ?? true;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section aria-label="Indicadores de tasa cambiaria" class="row g-3 mb-4 s13-stagger">
    <article class="col-12 col-md-4">
        <div class="s13-kpi-card royal h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Dólar Oficial (BCV)</div>
                    <div class="h3 fw-bold mb-1" id="kpiTasaBcv">Bs —</div>
                    <div class="small s13-muted" id="kpiFechaBcv">Cargando vigencia...</div>
                </div>
                <span class="s13-kpi-icon royal"><i class="bi bi-bank"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-card accent h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Dólar USDT (Binance P2P)</div>
                    <div class="h3 fw-bold mb-1" id="kpiTasaUsdt">Bs —</div>
                    <div class="small s13-muted" id="kpiFuenteUsdt">Referencia mercado cripto</div>
                </div>
                <span class="s13-kpi-icon accent"><i class="bi bi-currency-dollar"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-card success h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Actualización Automática</div>
                    <div class="h6 fw-bold mb-1">2 veces al día (Hora Venezuela)</div>
                    <div class="small s13-muted">09:05 a.m. (Mañana) · 05:05 p.m. (Cierre BCV)</div>
                </div>
                <span class="s13-kpi-icon success"><i class="bi bi-clock-history"></i></span>
            </div>
        </div>
    </article>
</section>

<section class="s13-panel mb-4" aria-label="Calculadora rápida de divisas">
    <div class="s13-panel-head">
        <div>
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-calculator me-2 text-primary"></i>Calculadora Rápida de Taller (USD / USDT ↔ Bs)</h2>
            <small class="s13-muted">Escribe un monto en dólares para ver al instante cuánto cobrar en bolívares.</small>
        </div>
    </div>
    <div class="p-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="calcMontoUsd" class="form-label fw-semibold small">Monto en Dólares ($)</label>
                <input type="number" step="0.01" min="0" id="calcMontoUsd" class="form-control" value="10" placeholder="Ej. 30">
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                    <div class="small s13-muted">Equivalente a Tasa BCV</div>
                    <div class="h5 fw-bold mb-0 text-primary" id="calcResBcv">Bs 0,00</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                    <div class="small s13-muted">Equivalente a Tasa USDT</div>
                    <div class="h5 fw-bold mb-0" id="calcResUsdt">Bs 0,00</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="s13-panel" aria-label="Historial de tasas cambiarias">
    <div class="s13-panel-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="h6 fw-bold mb-0">Historial de Tasas Registradas</h2>
            <small class="s13-muted">Registro diario consultado desde DolarApi (BCV Oficial) y Binance P2P (USDT).</small>
        </div>

        <div class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2">
            <input type="search" id="filtroTasas" class="form-control" placeholder="Buscar fecha o fuente..." style="width: 220px; height: 44px; min-height: 44px;">
            <?php if ($canWrite): ?>
            <button type="button" id="btnSyncTasas" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-arrow-repeat"></i>
                <span class="s13-btn-label">Actualizar Ahora</span>
                <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
            </button>
            <button type="button" id="btnManualTasa" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-pencil-square"></i>
                <span>Registro Manual</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaTasas" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th class="text-end">BCV Oficial (Bs)</th>
                        <th class="text-end">USDT (Bs)</th>
                        <th>Horario / Ventana</th>
                        <th>Fuente</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Registro Manual (Contingencia Sin Internet) -->
<div class="modal fade" id="modalTasaManual" tabindex="-1" aria-labelledby="modalTasaManualTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formTasaManual" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalTasaManualTitulo', 'titulo' => 'Registrar Tasa Manualmente']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="man_fecha" class="form-label fw-semibold">Fecha de vigencia *</label>
                        <input type="date" id="man_fecha" name="fecha_vigencia" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_bcv" class="form-label fw-semibold">Dólar BCV (Bs) *</label>
                        <input type="number" step="0.0001" min="0.01" id="man_bcv" name="tasa_bs_por_usd" class="form-control" required placeholder="Ej. 947.40">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_usdt" class="form-label fw-semibold">Dólar USDT (Bs, opcional)</label>
                        <input type="number" step="0.0001" min="0.01" id="man_usdt" name="tasa_usdt" class="form-control" placeholder="Ej. 1098.50">
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarTasaManual', 'textoGuardar' => 'Guardar Tasa']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/TasaBcvHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
