<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Dashboard', 'pageTitle' => $pageTitle ?? 'Dashboard General']); ?>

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
                    <div class="small text-muted fw-semibold mb-1">Puestos del Taller</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['puestos_galpon'] ?> + 2 Frente</div>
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

<section aria-label="Puestos del taller" class="card s13-surface-card s13-fade-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Puestos en el Galpón y Frente</h2>
            <small class="text-muted">Distribución de bahías internas de trabajo y zona de espera frontal.</small>
        </div>
        <span class="s13-soft-pill"><?= count($resumen['puestos']) ?> espacios registrados</span>
    </div>
    <div class="card-body">
        <div class="row g-3 s13-stagger">
            <?php foreach ($resumen['puestos'] as $puesto):
                $esEspera = $puesto['zona'] === 'Espera_Frente';
                $esDisp = $puesto['estado_fisico'] === 'Disponible';
            ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="s13-bay-tile <?= $esEspera ? 'espera' : '' ?> h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold"><?= e($puesto['codigo_puesto']) ?></span>
                        <span class="badge <?= $esDisp ? 's13-badge-success' : 's13-badge-warning' ?>">
                            <?= e($puesto['estado_fisico']) ?>
                        </span>
                    </div>
                    <div class="small fw-semibold text-truncate mb-1"><?= e($puesto['nombre_puesto']) ?></div>
                    <div class="small text-muted"><?= $esEspera ? 'Zona frontal de espera' : 'Área interna de trabajo' ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php renderBlock('layouts/app_bottom'); ?>
