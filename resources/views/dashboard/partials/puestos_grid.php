<!-- Vista rápida de puestos en el Galpón y Frente (Dashboard) -->
<section aria-label="Puestos del taller" class="card s13-surface-card s13-fade-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-grid-3x3-gap s13-topbar-icon" aria-hidden="true"></i>
                <span>Puestos en el Galpón y Frente</span>
            </h2>
            <small class="s13-muted s13-tabular">
                <?= (int) ($resumen['puestos_libres'] ?? 0) ?> disponibles ·
                <?= (int) ($resumen['puestos_ocupados'] ?? 0) ?> ocupados ·
                <?= (int) ($resumen['puestos_mantenimiento'] ?? 0) ?> en mantenimiento
            </small>
        </div>
        <a href="<?= pageUrl('ControlBahias') ?>" class="btn btn-sm s13-btn-primary">
            <span>Ir a Control de Bahías</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="card-body">
        <div class="s13-bays-dashboard-grid s13-stagger">
            <?php foreach ($resumen['puestos'] as $puesto):
                $esEspera = $puesto['zona'] === 'Espera_Frente';
                $esMant = $puesto['estado_fisico'] === 'Mantenimiento';
                $ocupado = !empty($puesto['placa']);
                if ($esMant) {
                    $badgeCls = 's13-badge-warning';
                    $badgeIcon = 'bi-cone-striped';
                    $badgeTxt = 'Mantenimiento';
                } elseif ($ocupado) {
                    $badgeCls = $esEspera ? 's13-badge-warning' : 's13-badge-info';
                    $badgeIcon = $esEspera ? 'bi-hourglass-split' : 'bi-wrench-adjustable';
                    $badgeTxt = 'Ocupado';
                } else {
                    $badgeCls = 's13-badge-success';
                    $badgeIcon = 'bi-check-circle';
                    $badgeTxt = 'Disponible';
                }
            ?>
            <div class="s13-bay-tile h-100">
                <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                    <span class="fw-bold s13-tabular"><?= e($puesto['codigo_puesto']) ?></span>
                    <span class="badge <?= $badgeCls ?>">
                        <i class="bi <?= $badgeIcon ?>" aria-hidden="true"></i>
                        <span><?= e($badgeTxt) ?></span>
                    </span>
                </div>
                <div class="small fw-semibold text-truncate mb-1"><?= e($puesto['nombre_puesto']) ?></div>
                <?php if ($ocupado): ?>
                    <div class="small fw-bold text-truncate s13-tabular">
                        <i class="bi bi-car-front-fill s13-muted me-1" aria-hidden="true"></i><?= e($puesto['placa']) ?> · <?= e(trim($puesto['marca'] . ' ' . $puesto['modelo'])) ?>
                    </div>
                <?php elseif ($esMant): ?>
                    <div class="small s13-muted"><i class="bi bi-cone-striped me-1" aria-hidden="true"></i>Fuera de servicio</div>
                <?php else: ?>
                    <div class="small s13-muted"><?= $esEspera ? 'Zona frontal de espera' : 'Área interna libre' ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
