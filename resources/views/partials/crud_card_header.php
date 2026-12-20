<?php
/**
 * Bloque reutilizable: Cabecera de tarjeta CRUD con buscador y botón de creación.
 * Parámetros: titulo, subtitulo, filtroId, filtroPlaceholder, puedeCrear, btnNuevoId, btnNuevoTexto
 */
?>
<div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h2 class="h6 fw-bold mb-0"><?= e($titulo ?? '') ?></h2>
        <?php if (!empty($subtitulo)): ?>
            <small class="text-muted"><?= e($subtitulo) ?></small>
        <?php endif; ?>
    </div>
    <div class="d-flex gap-2">
        <?php if (!empty($filtroId)): ?>
            <input type="search"
                   id="<?= e($filtroId) ?>"
                   class="form-control form-control-sm"
                   placeholder="<?= e($filtroPlaceholder ?? 'Buscar...') ?>"
                   aria-label="<?= e($filtroPlaceholder ?? 'Buscar') ?>"
                   style="width: 210px;">
        <?php endif; ?>
        <?php if (!empty($puedeCrear) && !empty($btnNuevoId)): ?>
            <button type="button" id="<?= e($btnNuevoId) ?>" class="btn s13-btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i><?= e($btnNuevoTexto ?? 'Agregar Nuevo') ?>
            </button>
        <?php endif; ?>
    </div>
</div>
