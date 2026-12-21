<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Dashboard', 'pageTitle' => $pageTitle ?? 'Dashboard General']); ?>

<section aria-label="Bienvenida y accesos rápidos" class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Resumen del Taller — Hoy</h2>
            <p class="text-muted small mb-0">Consulta la tasa del día, los puestos del galpón y los movimientos recientes.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= pageUrl('CategoriaRepuesto') ?>" class="btn s13-btn-primary btn-sm">
                <i class="bi bi-tags me-1"></i>Ver Grupos de Repuestos
            </a>
            <a href="<?= pageUrl('Logout') ?>" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-right"></i>Cerrar Sesión
            </a>
        </div>
    </div>
</section>

<section aria-label="Indicadores principales" class="row g-3 mb-4">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card royal h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Dólar BCV de Hoy</div>
                    <div class="h4 fw-bold mb-1">Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_bs_por_usd'], 2, ',', '.') ?></div>
                    <div class="small text-muted">Vigente: <?= e(formatearFecha((string) $resumen['tasa_bcv']['fecha_vigencia'], 'd/m/Y')) ?></div>
                </div>
                <span class="badge bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-currency-exchange fs-5"></i></span>
            </div>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card accent h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Grupos de Repuestos</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['categorias_activas'] ?> activos</div>
                    <a href="<?= pageUrl('CategoriaRepuesto') ?>" class="small text-decoration-none fw-semibold">Administrar grupos →</a>
                </div>
                <span class="badge bg-warning-subtle text-warning p-2 rounded-3"><i class="bi bi-tags-fill fs-5"></i></span>
            </div>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Puestos del Taller</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['puestos_galpon'] ?> + 2 Frente</div>
                    <div class="small text-muted">Espacios listos para vehículos</div>
                </div>
                <span class="badge bg-secondary-subtle text-dark p-2 rounded-3"><i class="bi bi-grid-3x3-gap-fill fs-5"></i></span>
            </div>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card success h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted fw-semibold">Formas de Cobro</div>
                    <div class="h4 fw-bold mb-1"><?= (int) $resumen['metodos_pago'] ?> disponibles</div>
                    <div class="small text-success">Efectivo, Pago Móvil, Zelle, Cashea</div>
                </div>
                <span class="badge bg-success-subtle text-success p-2 rounded-3"><i class="bi bi-wallet2 fs-5"></i></span>
            </div>
        </div>
    </article>
</section>

<section aria-label="Taller y actividad reciente" class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Puestos en el Galpón y Frente</span>
                <span class="badge text-bg-light border"><?= count($resumen['puestos']) ?> espacios</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($resumen['puestos'] as $puesto):
                        $esEspera = $puesto['zona'] === 'Espera_Frente';
                        $esDisp = $puesto['estado_fisico'] === 'Disponible';
                    ?>
                    <div class="col-12 col-sm-6">
                        <div class="s13-bay-tile <?= $esEspera ? 'espera' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold"><?= e($puesto['codigo_puesto']) ?></span>
                                <span class="badge <?= $esDisp ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>">
                                    <?= e($puesto['estado_fisico']) ?>
                                </span>
                            </div>
                            <div class="small fw-semibold text-truncate"><?= e($puesto['nombre_puesto']) ?></div>
                            <div class="small text-muted"><?= $esEspera ? 'Zona frontal de espera' : 'Área interna de trabajo' ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-clock-history me-2 text-warning"></i>Movimientos Recientes</span>
                <span class="small text-muted">Últimas acciones</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($resumen['bitacora_reciente'])): ?>
                        <div class="p-4 text-center text-muted small">Todavía no hay movimientos registrados hoy.</div>
                    <?php else: ?>
                        <?php foreach ($resumen['bitacora_reciente'] as $b):
                            $accLabel = match (strtoupper((string) $b['accion'])) {
                                'LOGIN'     => ['Ingreso al sistema', 'bg-primary-subtle text-primary'],
                                'LOGOUT'    => ['Salida del sistema', 'bg-secondary-subtle text-dark'],
                                'REGISTRAR' => ['Nuevo registro', 'bg-success-subtle text-success'],
                                'MODIFICAR' => ['Actualización', 'bg-warning-subtle text-warning'],
                                'ELIMINAR'  => ['Eliminación', 'bg-danger-subtle text-danger'],
                                default     => [$b['accion'], 'bg-light text-dark'],
                            };
                        ?>
                        <div class="list-group-item py-3 px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge <?= $accLabel[1] ?>"><?= e($accLabel[0]) ?></span>
                                <small class="text-muted"><?= e(formatearFecha((string) $b['fecha_evento'], 'd/m/Y g:i a')) ?></small>
                            </div>
                            <div class="small fw-semibold mt-1"><?= e($b['nombre_modulo']) ?></div>
                            <div class="small text-muted"><i class="bi bi-person me-1"></i><?= e($b['nombre_completo']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php renderBlock('layouts/app_bottom'); ?>
