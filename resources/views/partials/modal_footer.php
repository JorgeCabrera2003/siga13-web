<?php
/**
 * Bloque reutilizable: Pie estándar de Modal Bootstrap con iconos y verbos claros.
 * Parámetros: btnGuardarId, textoGuardar, textoCancelar
 */
?>
<div class="modal-footer gap-2">
    <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
        <i class="bi bi-x-lg"></i>
        <span><?= e($textoCancelar ?? 'Cancelar') ?></span>
    </button>
    <button type="submit" id="<?= e($btnGuardarId ?? 'btnGuardar') ?>" class="btn s13-btn-primary">
        <i class="bi bi-check2-circle"></i>
        <span class="s13-btn-label"><?= e($textoGuardar ?? 'Guardar') ?></span>
        <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
    </button>
</div>
