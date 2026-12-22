<!-- Calculadora Bidireccional de Caja (USD / USDT ↔ Bolívares) -->
<section class="s13-panel mb-4" aria-label="Calculadora rápida de divisas">
    <div class="s13-panel-head flex-wrap">
        <div>
            <h2 class="h6 fw-bold mb-1 d-flex align-items-center gap-2"><i class="bi bi-calculator s13-topbar-icon" aria-hidden="true"></i><span>Calculadora Bidireccional de Caja (USD / USDT ↔ Bolívares)</span></h2>
            <p class="s13-muted small mb-0">Convierte al instante en ambos sentidos y copia el monto exacto para presupuestos o cobros.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2" role="group" aria-label="Montos frecuentes de taller">
            <span class="small s13-muted">Atajos:</span>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="10">$10</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="20">$20</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="30">$30 Diagnóstico</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="50">$50</button>
            <button type="button" class="s13-quick-chip js-calc-chip" data-usd="100">$100</button>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3 align-items-stretch">
            <div class="col-12 col-lg-4">
                <div class="h-100 d-flex flex-column justify-content-between gap-3">
                    <div>
                        <label for="calcMontoUsd" class="form-label">Monto en Dólares ($ USD / USDT)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">$</span>
                            <input type="number" step="0.01" min="0" id="calcMontoUsd" class="form-control s13-tabular fw-semibold" value="30" placeholder="Ej. 30">
                        </div>
                    </div>
                    <div>
                        <label for="calcMontoBs" class="form-label">O escribe en Bolívares (Bs → $ BCV)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-bold">Bs</span>
                            <input type="number" step="0.01" min="0" id="calcMontoBs" class="form-control s13-tabular" placeholder="Convierte Bs a USD">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="s13-calc-result h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small s13-muted fw-semibold">Cobro a Tasa Oficial BCV</span>
                            <span class="badge s13-badge-info">Oficial</span>
                        </div>
                        <div class="h3 fw-bold mb-1 s13-tabular" id="calcResBcv">Bs 0,00</div>
                        <div class="small s13-muted s13-tabular" id="calcSubBcv">Equivalente en USD: $30,00</div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-copy-calc" data-target="#calcResBcv">
                            <i class="bi bi-clipboard" aria-hidden="true"></i><span>Copiar monto BCV</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="s13-calc-result h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small s13-muted fw-semibold">Cobro a Tasa USDT (Binance)</span>
                            <span class="badge s13-badge-warning">USDT</span>
                        </div>
                        <div class="h3 fw-bold mb-1 s13-tabular" id="calcResUsdt">Bs 0,00</div>
                        <div class="small s13-muted s13-tabular" id="calcSubUsdt">Equivalente en USDT: 30,00 USDT</div>
                    </div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-copy-calc" data-target="#calcResUsdt">
                            <i class="bi bi-clipboard" aria-hidden="true"></i><span>Copiar monto USDT</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
