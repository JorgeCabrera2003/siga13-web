<?php
/**
 * Bloque reutilizable: Cabecera estándar de Modal Bootstrap.
 * Parámetros: idTitulo, titulo
 */
?>
<div class="modal-header">
    <h5 class="modal-title fw-bold" id="<?= e($idTitulo ?? 'modalTitulo') ?>"><?= e($titulo ?? 'Formulario') ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>
