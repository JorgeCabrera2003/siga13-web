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

<section aria-label="Puestos del taller" class="card s13-surface-card s13-fade-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Puestos en el Galpón y Frente</h2>
            <small class="s13-muted">
                <?= (int) ($resumen['puestos_libres'] ?? 0) ?> disponibles ·
                <?= (int) ($resumen['puestos_ocupados'] ?? 0) ?> ocupados ·
                <?= (int) ($resumen['puestos_mantenimiento'] ?? 0) ?> en mantenimiento
            </small>
        </div>
        <a href="<?= pageUrl('ControlBahias') ?>" class="btn btn-sm s13-btn-primary">
            <i class="bi bi-map"></i><span>Ir a Control de Bahías</span>
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3 s13-stagger">
            <?php foreach ($resumen['puestos'] as $puesto):
                $esEspera = $puesto['zona'] === 'Espera_Frente';
                $esMant = $puesto['estado_fisico'] === 'Mantenimiento';
                $ocupado = !empty($puesto['placa']);
                if ($esMant) {
                    $badgeCls = 'bg-secondary-subtle text-secondary-emphasis';
                    $badgeTxt = 'Mantenimiento';
                } elseif ($ocupado) {
                    $badgeCls = $esEspera ? 's13-badge-warning' : 'bg-primary-subtle text-primary-emphasis';
                    $badgeTxt = 'Ocupado';
                } else {
                    $badgeCls = 's13-badge-success';
                    $badgeTxt = 'Disponible';
                }
            ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="s13-bay-tile <?= $esEspera ? 'espera' : '' ?> h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold"><?= e($puesto['codigo_puesto']) ?></span>
                        <span class="badge <?= $badgeCls ?>">
                            <?= e($badgeTxt) ?>
                        </span>
                    </div>
                    <div class="small fw-semibold text-truncate mb-1"><?= e($puesto['nombre_puesto']) ?></div>
                    <?php if ($ocupado): ?>
                        <div class="small fw-bold text-primary text-truncate">
                            <i class="bi bi-car-front-fill me-1"></i><?= e($puesto['placa']) ?> · <?= e(trim($puesto['marca'] . ' ' . $puesto['modelo'])) ?>
                        </div>
                    <?php elseif ($esMant): ?>
                        <div class="small text-warning-emphasis"><i class="bi bi-cone-striped me-1"></i>Fuera de servicio</div>
                    <?php else: ?>
                        <div class="small s13-muted"><?= $esEspera ? 'Zona frontal de espera' : 'Área interna libre' ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php renderBlock('layouts/app_bottom'); ?>
