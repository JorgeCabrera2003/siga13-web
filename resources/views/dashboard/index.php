<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_top.php'; ?>

<section aria-label="Resumen del día" class="row g-3 mb-4">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card royal">
            <div class="small text-muted fw-semibold">Dólar BCV de Hoy</div>
            <div class="h4 fw-bold mb-1">Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_bs_por_usd'], 2, ',', '.') ?></div>
            <div class="small text-muted">Actualizado: <?= htmlspecialchars((string) $resumen['tasa_bcv']['fecha_vigencia'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card accent">
            <div class="small text-muted fw-semibold">Grupos de Repuestos</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['categorias_activas'] ?></div>
            <a href="<?= BASE_URL ?>?page=CategoriaRepuesto" class="small text-decoration-none">Ver o agregar grupos →</a>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card">
            <div class="small text-muted fw-semibold">Puestos del Taller</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['puestos_galpon'] ?> + 2 Frente</div>
            <div class="small text-muted">Espacios listos para vehículos</div>
        </div>
    </article>
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card success">
            <div class="small text-muted fw-semibold">Formas de Cobro</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['metodos_pago'] ?> disponibles</div>
            <div class="small text-success">Efectivo, Pago Móvil, Zelle, Cashea…</div>
        </div>
    </article>
</section>

<section aria-label="Taller y actividad" class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Puestos Disponibles en el Galpón
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <?php foreach ($resumen['puestos'] as $puesto): ?>
                    <div class="col-12 col-sm-6">
                        <div class="s13-bay-tile <?= $puesto['zona'] === 'Espera_Frente' ? 'espera' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold"><?= htmlspecialchars($puesto['codigo_puesto'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="badge text-bg-light border"><?= htmlspecialchars($puesto['estado_fisico'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div class="small text-muted text-truncate"><?= htmlspecialchars($puesto['nombre_puesto'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-clock-history me-2 text-warning"></i>Actividad Reciente
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($resumen['bitacora_reciente'])): ?>
                        <div class="p-4 text-center text-muted small">Todavía no hay movimientos registrados hoy.</div>
                    <?php else: ?>
                        <?php foreach ($resumen['bitacora_reciente'] as $b): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="badge text-bg-dark"><?= htmlspecialchars($b['accion'], ENT_QUOTES, 'UTF-8') ?></span>
                                <small class="text-muted"><?= htmlspecialchars($b['fecha_evento'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                            <div class="small fw-semibold mt-1"><?= htmlspecialchars($b['nombre_modulo'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($b['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_bottom.php'; ?>
