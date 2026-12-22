<!-- Modal Crear / Editar Cargo del Taller -->
<div class="modal fade" id="modalCargoTrabajador" tabindex="-1" aria-labelledby="modalCargoTrabajadorTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formCargoTrabajador" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalCargoTrabajadorTitulo', 'titulo' => 'Registrar Cargo']); ?>
            <div class="modal-body">
                <input type="hidden" id="carg_id" name="id_cargo">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="carg_nombre" class="form-label fw-semibold small">Nombre del cargo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                            <input type="text" id="carg_nombre" name="nombre_cargo" class="form-control" maxlength="80" required placeholder="Ej. Electricista Senior, Recepcionista">
                            <div class="invalid-feedback">Ingresa un nombre válido (3 a 80 caracteres).</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="carg_desc" class="form-label fw-semibold small">¿Qué funciones cumple? <span class="s13-muted fw-normal">(opc.)</span></label>
                        <input type="text" id="carg_desc" name="descripcion" class="form-control" maxlength="180" placeholder="Breve descripción operativa del puesto">
                    </div>

                    <div class="col-12 col-sm-6" id="wrapCargOperativo">
                        <label for="carg_operativo" class="form-label fw-semibold small">¿Atiende vehículos en bahía?</label>
                        <select id="carg_operativo" name="es_operativo_taller" class="form-select">
                            <option value="1">Sí (Mecánico / Operativo)</option>
                            <option value="0">No (Administrativo / Oficina)</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 d-none" id="wrapCargEstado">
                        <label for="carg_estado" class="form-label fw-semibold small">Estado en listas</label>
                        <select id="carg_estado" name="estado" class="form-select">
                            <option value="1">Activo (visible)</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarCargo', 'textoGuardar' => 'Guardar Cargo']); ?>
        </form>
    </div>
</div>
