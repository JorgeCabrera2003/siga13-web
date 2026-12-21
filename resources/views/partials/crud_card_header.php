<?php
/**
 * Bloque reutilizable: Cabecera estándar de módulo (.s13-panel-head) con buscador y botones uniformes.
 * Parámetros: titulo, subtitulo, filtroId, filtroPlaceholder, puedeCrear, btnNuevoId, btnNuevoTexto,
 *             secondaryUrl, secondaryIcon, secondaryTexto
 */
?>
<div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
    <div class="flex-grow-1" style="min-width: 0;">
        <h2 class="h6 fw-bold mb-1"><?= e($titulo ?? '') ?></h2>
        <?php if (!empty($subtitulo)): ?>
            <p class="s13-muted small mb-0"><?= e($subtitulo) ?></p>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
        <?php if (!empty($filtroId)): ?>
            <div class="input-group s13-search-group s13-search-group-compact">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search"
                       id="<?= e($filtroId) ?>"
                       class="form-control"
                       placeholder="<?= e($filtroPlaceholder ?? 'Buscar...') ?>"
                       aria-label="<?= e($filtroPlaceholder ?? 'Buscar') ?>"
                       autocomplete="off">
            </div>
        <?php endif; ?>

        <?php if (!empty($secondaryUrl) && !empty($secondaryTexto)): ?>
            <a href="<?= e($secondaryUrl) ?>" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi <?= e($secondaryIcon ?? 'bi-arrow-right') ?>"></i>
                <span><?= e($secondaryTexto) ?></span>
            </a>
        <?php endif; ?>

        <?php if (!empty($puedeCrear) && !empty($btnNuevoId)): ?>
            <button type="button" id="<?= e($btnNuevoId) ?>" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg"></i>
                <span><?= e($btnNuevoTexto ?? 'Agregar Nuevo') ?></span>
            </button>
        <?php endif; ?>
    </div>
</div>
