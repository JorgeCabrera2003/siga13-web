<!-- Tarjetas KPI principales del Dashboard -->
<section aria-label="Indicadores principales" class="row g-3 mb-4 s13-stagger">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <div class="small s13-muted fw-semibold mb-1">Dólar BCV de Hoy</div>
                    <div class="h4 fw-bold mb-2 s13-tabular">Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_bs_por_usd'], 2, ',', '.') ?></div>
                </div>
                <span class="s13-kpi-icon royal"><i class="bi bi-currency-exchange" aria-hidden="true"></i></span>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap s13-kpi-foot">
                <?php if (!empty($resumen['tasa_bcv']['tasa_usdt'])): ?>
                <span class="s13-muted fw-semibold s13-tabular text-nowrap">USDT: Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_usdt'], 2, ',', '.') ?></span>
                <?php endif; ?>
                <a href="<?= pageUrl('TasaBcv') ?>" class="fw-semibold s13-inline-link ms-auto" title="Abrir calculadora y tasas BCV/USDT">
                    <span>Tasas</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <div class="small s13-muted fw-semibold mb-1">Grupos de Repuestos</div>
                    <div class="h4 fw-bold mb-2 s13-tabular"><?= (int) $resumen['categorias_activas'] ?> activos</div>
                </div>
                <span class="s13-kpi-icon neutral"><i class="bi bi-tags" aria-hidden="true"></i></span>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-2 s13-kpi-foot">
                <span class="s13-muted fw-medium text-nowrap">En catálogo</span>
                <a href="<?= pageUrl('CategoriaRepuesto') ?>" class="fw-semibold s13-inline-link">
                    <span>Ver grupos</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </article>

    <?php
    $puestosOcup = (int) ($resumen['puestos_ocupados'] ?? 0);
    $puestosLib = (int) ($resumen['puestos_libres'] ?? 0);
    $puestosTotal = (int) ($resumen['puestos_total'] ?? ($puestosOcup + $puestosLib + (int) ($resumen['puestos_mantenimiento'] ?? 0)));
    $ocupacionPct = (int) ($resumen['ocupacion_pct'] ?? ($puestosTotal > 0 ? round(($puestosOcup / $puestosTotal) * 100) : 0));
    $ocupacionPct = max(0, min(100, $ocupacionPct));
    $barEstadoClass = $ocupacionPct >= 85 ? ' is-high' : '';
    ?>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <div class="small s13-muted fw-semibold mb-1">Puestos del Taller</div>
                    <div class="h4 fw-bold mb-2 s13-tabular"><?= $puestosOcup ?> ocupados · <?= $puestosLib ?> libres</div>
                </div>
                <span class="s13-kpi-icon accent"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i></span>
            </div>
            <div>
                <div class="s13-kpi-progress" role="progressbar"
                     aria-label="Porcentaje de ocupación del taller"
                     aria-valuenow="<?= $ocupacionPct ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="s13-kpi-progress-bar<?= $barEstadoClass ?>" style="width: <?= $ocupacionPct ?>%"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-2 mt-2 s13-kpi-foot">
                    <span class="s13-muted fw-medium s13-tabular text-nowrap"><?= $ocupacionPct ?>% ocupado</span>
                    <a href="<?= pageUrl('ControlBahias') ?>" class="fw-semibold s13-inline-link">
                        <span>Mapa en vivo</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </article>

    <?php
    $metodosNombres = is_array($resumen['metodos_pago_nombres'] ?? null) ? $resumen['metodos_pago_nombres'] : [];
    $metodosVisibles = array_slice($metodosNombres, 0, 3);
    $metodosExtra = max(0, count($metodosNombres) - count($metodosVisibles));
    ?>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div class="min-w-0">
                    <div class="small s13-muted fw-semibold mb-1">Formas de Cobro</div>
                    <div class="h4 fw-bold mb-2 s13-tabular"><?= (int) ($resumen['metodos_pago'] ?? count($metodosNombres)) ?> disponibles</div>
                </div>
                <span class="s13-kpi-icon success"><i class="bi bi-wallet2" aria-hidden="true"></i></span>
            </div>
            <div class="s13-chip-list" aria-label="Formas de cobro activas">
                <?php if (!empty($metodosVisibles)): ?>
                    <?php foreach ($metodosVisibles as $metodoNombre): ?>
                    <span class="s13-method-pill"><?= e($metodoNombre) ?></span>
                    <?php endforeach; ?>
                    <?php if ($metodosExtra > 0): ?>
                    <a href="<?= pageUrl('MetodoPago') ?>" class="s13-method-pill is-more" title="Ver todas las formas de cobro">+<?= $metodosExtra ?> más</a>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="s13-method-pill">Sin formas activas</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
</section>
