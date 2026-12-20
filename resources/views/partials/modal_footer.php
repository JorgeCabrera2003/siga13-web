<?php
/**
 * Bloque reutilizable: Pie estándar de Modal Bootstrap con Cancelar y Guardar.
 * Parámetros: btnGuardarId, textoGuardar, textoCancelar
 */
?>
<div class="modal-footer">
    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= e($textoCancelar ?? 'Cancelar') ?></button>
    <button type="submit" id="<?= e($btnGuardarId ?? 'btnGuardar') ?>" class="btn s13-btn-primary"><?= e($textoGuardar ?? 'Guardar') ?></button>
</div>
