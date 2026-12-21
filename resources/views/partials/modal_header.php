<?php
/**
 * Bloque reutilizable: Cabecera estándar de Modal Bootstrap.
 * Parámetros: idTitulo, titulo, tag ('h5'|'h2'), titleClass
 */
$tagCandidato = (string) ($tag ?? 'h5');
$tagSeguro = in_array($tagCandidato, ['h2', 'h3', 'h4', 'h5', 'h6'], true) ? $tagCandidato : 'h5';
$titleClass = $titleClass ?? 'modal-title fw-bold';
?>
<div class="modal-header">
    <<?= $tagSeguro ?> class="<?= e($titleClass) ?>" id="<?= e($idTitulo ?? 'modalTitulo') ?>"><?= e($titulo ?? 'Formulario') ?></<?= $tagSeguro ?>>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>
