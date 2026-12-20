<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_top.php'; ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card royal">
            <div class="small text-muted fw-semibold">Tasa BCV Vigente</div>
            <div class="h4 fw-bold mb-1">Bs <?= number_format((float) $resumen['tasa_bcv']['tasa_bs_por_usd'], 2, ',', '.') ?></div>
            <div class="small text-muted"><?= htmlspecialchars((string) $resumen['tasa_bcv']['fecha_vigencia'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card accent">
            <div class="small text-muted fw-semibold">Categorías Activas</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['categorias_activas'] ?></div>
            <a href="<?= BASE_URL ?>?page=CategoriaRepuesto" class="small text-decoration-none">Gestionar auxiliar →</a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card">
            <div class="small text-muted fw-semibold">Bahías de Galpón</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['puestos_galpon'] ?> + 2 Espera</div>
            <div class="small text-muted">Capacidad operativa activa</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-card success">
            <div class="small text-muted fw-semibold">Métodos de Pago / Migraciones</div>
            <div class="h4 fw-bold mb-1"><?= (int) $resumen['metodos_pago'] ?> vías · <?= (int) $resumen['migraciones_ejecutadas'] ?> mig.</div>
            <div class="small text-success">Historial inmutable al día</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Distribución Base de Bahías (Auto 2013 C.A.)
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
                <i class="bi bi-journal-check me-2 text-warning"></i>Últimos Eventos en Bitácora
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($resumen['bitacora_reciente'])): ?>
                        <div class="p-4 text-center text-muted small">Sin eventos registrados aún.</div>
                    <?php else: ?>
                        <?php foreach ($resumen['bitacora_reciente'] as $b): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="badge text-bg-dark"><?= htmlspecialchars($b['accion'], ENT_QUOTES, 'UTF-8') ?></span>
                                <small class="text-muted"><?= htmlspecialchars($b['fecha_evento'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                            <div class="small fw-semibold mt-1"><?= htmlspecialchars($b['nombre_modulo'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) $b['tabla_afectada'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($b['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_bottom.php'; ?>
