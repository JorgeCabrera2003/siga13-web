<?php
/**
 * Bloque reutilizable DRY: Tarjeta de guía/tutorial dentro del Centro de Ayuda.
 * Parámetros: titulo, icono, tono (royal|orange|success|danger|neutral), descripcion,
 *             tour_page, tour_mode, es_simulacion, texto_boton
 */
$tonoClass = in_array($tono ?? 'royal', ['royal', 'orange', 'success', 'danger', 'neutral'], true) ? $tono : 'royal';
?>
<article class="s13-help-card">
    <div class="d-flex align-items-start gap-3">
        <span class="s13-kpi-icon <?= e($tonoClass) ?>">
            <i class="bi <?= e($icono ?? 'bi-compass') ?>"></i>
        </span>
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h3 class="h6 fw-bold mb-0"><?= e($titulo ?? '') ?></h3>
                <?php if (!empty($es_simulacion)): ?>
                    <span class="badge s13-badge-success" style="font-size: 0.68rem;">Sin guardar datos</span>
                <?php endif; ?>
            </div>
            <p class="small text-muted mb-3"><?= e($descripcion ?? '') ?></p>
            <button type="button"
                    class="btn btn-sm s13-help-action-btn s13-tour-trigger"
                    data-tour-page="<?= e($tour_page ?? 'Dashboard') ?>"
                    data-tour-mode="<?= e($tour_mode ?? 'rapido') ?>">
                <i class="bi bi-play-fill"></i>
                <span><?= e($texto_boton ?? 'Ver guía') ?></span>
            </button>
        </div>
    </div>
</article>
