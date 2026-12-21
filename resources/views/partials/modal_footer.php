<?php
/**
 * Bloque reutilizable: Pie estándar de Modal Bootstrap con iconos y verbos claros.
 * Parámetros opcionales:
 *  - soloCerrar (bool): muestra únicamente el botón de cierre.
 *  - btnGuardarId, textoGuardar, btnIcono
 *  - textoCancelar, footerClass, btnExtraHtml
 */
$soloCerrar = !empty($soloCerrar);
$textoCerrar = $textoCancelar ?? ($soloCerrar ? 'Cerrar' : 'Cancelar');
$footerClass = trim('modal-footer gap-2 ' . ($footerClass ?? ''));
$btnIcono = $btnIcono ?? 'bi-check2-circle';
?>
<div class="<?= e($footerClass) ?>">
    <?php if (!empty($btnExtraHtml)): ?>
        <?= $btnExtraHtml ?>
    <?php endif; ?>

    <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
        <i class="bi bi-x-lg"></i>
        <span><?= e($textoCerrar) ?></span>
    </button>

    <?php if (!$soloCerrar): ?>
    <button type="submit" id="<?= e($btnGuardarId ?? 'btnGuardar') ?>" class="btn s13-btn-primary">
        <i class="bi <?= e($btnIcono) ?>"></i>
        <span class="s13-btn-label"><?= e($textoGuardar ?? 'Guardar') ?></span>
        <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
    </button>
    <?php endif; ?>
</div>
