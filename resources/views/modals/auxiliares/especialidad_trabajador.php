<!-- Modal Crear / Editar Especialidad Técnica -->
<div class="modal fade" id="modalEspecialidadTrabajador" tabindex="-1" aria-labelledby="modalEspecialidadTrabajadorTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formEspecialidadTrabajador" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalEspecialidadTrabajadorTitulo', 'titulo' => 'Registrar Especialidad']); ?>
            <div class="modal-body">
                <input type="hidden" id="esp_id" name="id_especialidad">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="esp_nombre" class="form-label fw-semibold small">Nombre de la especialidad <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tools" aria-hidden="true"></i></span>
                            <input type="text" id="esp_nombre" name="nombre_especialidad" class="form-control" maxlength="80" required placeholder="Ej. Inyección Electrónica, Frenos ABS">
                            <div class="invalid-feedback">Ingresa un nombre válido (3 a 80 caracteres).</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="esp_desc" class="form-label fw-semibold small">Detalle técnico <span class="s13-muted fw-normal">(opc.)</span></label>
                        <input type="text" id="esp_desc" name="descripcion" class="form-control" maxlength="180" placeholder="Se mostrará como ayuda visual (tooltip) sobre el trabajador">
                    </div>

                    <div class="col-12 d-none" id="wrapEspEstado">
                        <label for="esp_estado" class="form-label fw-semibold small">Estado en listas</label>
                        <select id="esp_estado" name="estado" class="form-select">
                            <option value="1">Activa (disponible)</option>
                            <option value="0">Inactiva</option>
                        </select>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarEspecialidad', 'textoGuardar' => 'Guardar Especialidad']); ?>
        </form>
    </div>
</div>
