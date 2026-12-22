<?php
/**
 * Centro de Ayuda Lateral Modular (Offcanvas derecha -> izquierda).
 * Carga dinámicamente únicamente las secciones del módulo actual desde config/help.php.
 */
$currentPage = $activePage ?? 'Dashboard';
$helpConfig = require BASE_PATH . DS . 'config' . DS . 'help.php';
$moduloAyuda = $helpConfig['modules'][$currentPage] ?? [
    'titulo'    => $pageTitle ?? $currentPage,
    'icono'     => 'bi-grid',
    'resumen'   => 'Guía rápida de uso para esta pantalla del taller.',
    'secciones' => [],
];
$guiaGeneral = $helpConfig['general'] ?? [];
?>
<aside class="offcanvas offcanvas-end s13-help-drawer" tabindex="-1" id="s13HelpDrawer" aria-labelledby="s13HelpDrawerLabel">
    <div class="offcanvas-header border-bottom">
        <div>
            <div class="small fw-semibold s13-muted mb-1"><i class="bi bi-life-preserver me-1"></i>Manual Interactivo</div>
            <h2 class="offcanvas-title h5 fw-bold mb-0" id="s13HelpDrawerLabel">Ayuda de <?= e($moduloAyuda['titulo']) ?></h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>

    <div class="offcanvas-body p-4 d-flex flex-column gap-4">
        <!-- Tarjeta de contexto del módulo actual -->
        <section class="s13-help-hero" aria-label="Resumen del módulo">
            <div class="d-flex align-items-start gap-3">
                <span class="s13-kpi-icon royal">
                    <i class="bi <?= e($moduloAyuda['icono']) ?>"></i>
                </span>
                <div>
                    <div class="fw-bold small mb-1">¿Para qué sirve esta pantalla?</div>
                    <p class="small s13-muted mb-0"><?= e($moduloAyuda['resumen']) ?></p>
                </div>
            </div>
        </section>

        <!-- Guías específicas de este módulo -->
        <section aria-label="Guías del módulo">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="small fw-bold text-uppercase s13-muted" style="letter-spacing: 0.04em;">
                    Qué puedes aprender aquí
                </span>
                <span class="s13-soft-pill"><?= count($moduloAyuda['secciones']) ?> guías</span>
            </div>

            <?php if (empty($moduloAyuda['secciones'])): ?>
                <div class="s13-help-card small s13-muted">
                    Este módulo aún no tiene recorridos específicos registrados. Usa la guía general de navegación abajo.
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($moduloAyuda['secciones'] as $sec): ?>
                        <?php renderBlock('partials/help_card', $sec); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Ayuda general colapsable (no satura el foco del módulo actual) -->
        <?php if (!empty($guiaGeneral)): ?>
        <section class="pt-3 border-top mt-auto" aria-label="Ayuda general del sistema">
            <button type="button"
                    class="s13-topbar-btn w-100 justify-content-between"
                    data-bs-toggle="collapse"
                    data-bs-target="#s13HelpGeneralCollapse"
                    aria-expanded="false"
                    aria-controls="s13HelpGeneralCollapse">
                <span class="d-inline-flex align-items-center gap-2"><i class="bi bi-compass s13-topbar-icon" aria-hidden="true"></i>Navegación general del sistema</span>
                <i class="bi bi-chevron-down" aria-hidden="true"></i>
            </button>
            <div class="collapse mt-3" id="s13HelpGeneralCollapse">
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($guiaGeneral as $gen): ?>
                        <?php renderBlock('partials/help_card', $gen); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </div>
</aside>
