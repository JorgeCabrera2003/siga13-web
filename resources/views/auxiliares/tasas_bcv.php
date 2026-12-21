<?php
$pageTitle = 'Tasa BCV y Divisas';
$activePage = 'TasaBcv';
$canWrite = $canWrite ?? true;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section aria-label="Indicadores de tasa cambiaria" class="row g-2 mb-3 s13-stagger">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini h-100">
            <span class="s13-kpi-icon royal"><i class="bi bi-bank"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Dólar Oficial (BCV)</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiTasaBcv">Bs —</div>
                <div class="s13-kpi-mini-sub text-truncate" id="kpiFechaBcv">Cargando...</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini accent h-100">
            <span class="s13-kpi-icon accent"><i class="bi bi-currency-dollar"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Dólar USDT (Binance)</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiTasaUsdt">Bs —</div>
                <div class="s13-kpi-mini-sub text-truncate" id="kpiFuenteUsdt">Mercado cripto</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini neutral h-100">
            <span class="s13-kpi-icon neutral"><i class="bi bi-percent"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Brecha USDT vs BCV</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiBrecha">—</div>
                <div class="s13-kpi-mini-sub text-truncate" id="kpiBrechaBs">Diferencia actual</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini success h-100">
            <span class="s13-kpi-icon success"><i class="bi bi-clock-history"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Sincronización (VET)</div>
                <div class="s13-kpi-mini-val">2 veces al día</div>
                <div class="s13-kpi-mini-sub">09:05 a.m. · 05:05 p.m.</div>
            </div>
        </div>
    </article>
</section>

<section class="s13-panel mb-4" aria-label="Calculadora rápida de divisas">
    <div class="s13-panel-head flex-wrap">
        <div>
            <h2 class="h6 fw-bold mb-1"><i class="bi bi-calculator me-2 text-primary"></i>Calculadora Bidireccional de Caja (USD / USDT ↔ Bolívares)</h2>
            <p class="s13-muted small mb-0">Convierte al instante en ambos sentidos y copia el monto exacto para presupuestos o cobros.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2" role="group" aria-label="Montos frecuentes de taller">
            <span class="small s13-muted me-1">Atajos:</span>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="10">$10</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="20">$20</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="30">$30 Diagnóstico</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="50">$50</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="100">$100</button>
        </div>
    </div>

    <div class="p-4">
        <div class="row g-3 align-items-stretch">
            <div class="col-12 col-lg-4">
                <div class="h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <label for="calcMontoUsd" class="form-label fw-semibold small">Monto en Dólares ($ USD / USDT)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">$</span>
                            <input type="number" step="0.01" min="0" id="calcMontoUsd" class="form-control s13-tabular fw-semibold" value="30" placeholder="Ej. 30">
                        </div>
                    </div>
                    <div>
                        <label for="calcMontoBs" class="form-label fw-semibold small">O escribe en Bolívares (Bs → $ BCV)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Bs</span>
                            <input type="number" step="0.01" min="0" id="calcMontoBs" class="form-control s13-tabular" placeholder="Convierte Bs a USD">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="s13-calc-result primary h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small s13-muted fw-semibold">Cobro a Tasa Oficial BCV</span>
                            <span class="badge bg-primary-subtle text-primary-emphasis">Oficial</span>
                        </div>
                        <div class="h3 fw-bold mb-1 text-primary s13-tabular" id="calcResBcv">Bs 0,00</div>
                        <div class="small s13-muted s13-tabular" id="calcSubBcv">Equivalente en USD: $30,00</div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-copy-calc" data-target="#calcResBcv">
                            <i class="bi bi-clipboard"></i><span>Copiar monto BCV</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="s13-calc-result usdt h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small s13-muted fw-semibold">Cobro a Tasa USDT (Binance)</span>
                            <span class="badge bg-warning-subtle text-warning-emphasis">USDT</span>
                        </div>
                        <div class="h3 fw-bold mb-1 s13-tabular" id="calcResUsdt">Bs 0,00</div>
                        <div class="small s13-muted s13-tabular" id="calcSubUsdt">Equivalente en USDT: 30,00 USDT</div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-copy-calc" data-target="#calcResUsdt">
                            <i class="bi bi-clipboard"></i><span>Copiar monto USDT</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="s13-panel" aria-label="Historial inmutable de tasas cambiarias">
    <div class="s13-panel-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Histórico Inmutable de Tasas (BCV y USDT)</h2>
            <p class="s13-muted small mb-0">Cada actualización matutina, vespertina o manual queda registrada con fecha y hora para respaldar ventas pasadas.</p>
        </div>

        <div class="d-flex flex-wrap flex-md-nowrap align-items-center gap-2">
            <div class="input-group s13-search-group s13-search-group-compact">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroTasas" class="form-control" placeholder="Buscar fecha o fuente..." aria-label="Buscar fecha o fuente" autocomplete="off">
            </div>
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

    <div class="p-4">
        <div class="table-responsive">
            <table id="tablaTasas" class="table table-hover align-middle w-100">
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

<!-- Modal Registro Manual (Contingencia Sin Internet) -->
<div class="modal fade" id="modalTasaManual" tabindex="-1" aria-labelledby="modalTasaManualTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formTasaManual" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalTasaManualTitulo', 'titulo' => 'Registrar Tasa Manualmente']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="man_fecha" class="form-label fw-semibold">Fecha de vigencia <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-calendar-date" aria-hidden="true"></i></span>
                            <input type="date" id="man_fecha" name="fecha_vigencia" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_bcv" class="form-label fw-semibold">Dólar BCV (Bs) <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-bank" aria-hidden="true"></i></span>
                            <input type="number" step="0.0001" min="0.01" id="man_bcv" name="tasa_bs_por_usd" class="form-control" required placeholder="Ej. 947.40">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_usdt" class="form-label fw-semibold">Dólar USDT (Bs, opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-exchange" aria-hidden="true"></i></span>
                            <input type="number" step="0.0001" min="0.01" id="man_usdt" name="tasa_usdt" class="form-control" placeholder="Ej. 1051.76">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarTasaManual', 'textoGuardar' => 'Guardar Tasa']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/TasaBcvHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
