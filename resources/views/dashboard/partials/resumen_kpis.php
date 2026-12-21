<!-- Tarjetas KPI principales del Dashboard -->
<section aria-label="Indicadores principales" class="row g-3 mb-4 s13-stagger">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card royal h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Dólar BCV de Hoy</div>
                    <div class="h4 fw-bold mb-1">Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_bs_por_usd'], 2, ',', '.') ?></div>
                    <?php if (!empty($resumen['tasa_bcv']['tasa_usdt'])): ?>
                    <div class="small fw-semibold mb-1">USDT: Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_usdt'], 2, ',', '.') ?></div>
                    <?php endif; ?>
                    <a href="<?= pageUrl('TasaBcv') ?>" class="small text-decoration-none fw-semibold s13-inline-link">Ver tasas y calculadora →</a>
                </div>
                <span class="s13-kpi-icon royal"><i class="bi bi-currency-exchange"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card accent h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Grupos de Repuestos</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['categorias_activas'] ?> activos</div>
                    <a href="<?= pageUrl('CategoriaRepuesto') ?>" class="small text-decoration-none fw-semibold s13-inline-link">Ver grupos →</a>
                </div>
                <span class="s13-kpi-icon accent"><i class="bi bi-tags-fill"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Puestos del Taller</div>
                    <div class="h4 fw-bold mb-1"><?= (int) ($resumen['puestos_ocupados'] ?? 0) ?> ocupados · <?= (int) ($resumen['puestos_libres'] ?? 0) ?> libres</div>
                    <a href="<?= pageUrl('ControlBahias') ?>" class="small text-decoration-none fw-semibold s13-inline-link">Abrir mapa en vivo →</a>
                </div>
                <span class="s13-kpi-icon neutral"><i class="bi bi-grid-3x3-gap-fill"></i></span>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card success h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Formas de Cobro</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['metodos_pago'] ?> disponibles</div>
                    <div class="small text-success fw-medium">Efectivo, Pago Móvil, Zelle, Cashea</div>
                </div>
                <span class="s13-kpi-icon success"><i class="bi bi-wallet2"></i></span>
            </div>
        </div>
    </article>
</section>
