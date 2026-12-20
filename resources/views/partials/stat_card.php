<?php
/**
 * Bloque reutilizable: Tarjeta de indicador / KPI.
 * Parámetros: titulo, valor, icono, claseColor, subtitulo
 */
?>
<div class="card border-0 shadow-sm h-100">
    <div class="card-body d-flex align-items-center gap-3">
        <?php if (!empty($icono)): ?>
            <div class="rounded-3 p-3 <?= e($claseColor ?? 'bg-primary bg-opacity-10 text-primary') ?>">
                <i class="bi <?= e($icono) ?> fs-4"></i>
            </div>
        <?php endif; ?>
        <div>
            <div class="small text-muted"><?= e($titulo ?? '') ?></div>
            <div class="h4 fw-bold mb-0"><?= e((string) ($valor ?? '0')) ?></div>
            <?php if (!empty($subtitulo)): ?>
                <small class="text-muted"><?= e($subtitulo) ?></small>
            <?php endif; ?>
        </div>
    </div>
</div>
