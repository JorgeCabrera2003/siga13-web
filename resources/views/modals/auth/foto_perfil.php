<!-- Modal para subir o cambiar fotografía de Usuario / Ficha de Empleado -->
<?php
$fotoUsuarioUrl = $fotoUsuarioUrl ?? '';
$fotoEmpleadoUrl = $fotoEmpleadoUrl ?? '';
?>
<div class="modal fade" id="modalFotoPerfil" tabindex="-1" aria-labelledby="modalFotoPerfilTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <form id="formFotoPerfil" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalFotoPerfilTitulo',
                'titulo'   => 'Actualizar Foto de Perfil',
            ]); ?>
            <div class="modal-body text-center">
                <div class="s13-photo-preview mb-3 mx-auto" id="fotoPreviewBox">
                    <?php if ($fotoUsuarioUrl !== ''): ?>
                        <img src="<?= e($fotoUsuarioUrl) ?>" alt="Vista previa">
                    <?php else: ?>
                        <i class="bi bi-person-bounding-box fs-1 s13-muted" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>

                <div class="text-start mb-3">
                    <label for="inpFotoArchivo" class="form-label fw-semibold small">Seleccionar fotografía <span class="s13-req">*</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-image" aria-hidden="true"></i></span>
                        <input type="file" class="form-control" id="inpFotoArchivo" name="foto" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="form-text">Formatos JPG, PNG o WebP (máximo 2 MB). Sirve como registro visual en el sistema.</div>
                </div>

                <div class="text-start">
                    <label for="inpFotoObjetivo" class="form-label fw-semibold small">¿Dónde guardar esta foto?</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-bounding-box" aria-hidden="true"></i></span>
                        <select class="form-select" id="inpFotoObjetivo" name="objetivo">
                            <option value="ambos">Usuario y Ficha de Empleado (Recomendado)</option>
                            <option value="usuario">Solo en mi cuenta de usuario</option>
                            <option value="empleado">Solo en mi ficha de empleado</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between gap-2">
                <button type="button" id="btnQuitarFoto" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft <?= ($fotoUsuarioUrl === '' && $fotoEmpleadoUrl === '') ? 'd-none' : '' ?>">
                    <i class="bi bi-trash3"></i><span>Quitar foto</span>
                </button>
                <div class="d-flex gap-2 ms-auto">
                    <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i><span>Cancelar</span>
                    </button>
                    <button type="submit" id="btnSubirFoto" class="btn s13-btn-primary">
                        <i class="bi bi-upload"></i><span class="s13-btn-label">Subir Foto</span>
                        <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
