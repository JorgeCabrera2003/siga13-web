<!-- Modal Crear / Editar Modelo de Vehículo -->
<div class="modal fade" id="modalModeloVehiculo" tabindex="-1" aria-labelledby="modalModeloVehiculoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formModeloVehiculo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalModeloVehiculoTitulo', 'titulo' => 'Registrar Modelo']); ?>
            <div class="modal-body">
                <input type="hidden" id="modv_id_modelo" name="id_modelo">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="modv_id_marca" class="form-label fw-semibold small">Marca del vehículo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="modv_id_marca" name="id_marca" class="form-select" required>
                                <option value="">Selecciona una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona la marca a la que pertenece este modelo.</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="modv_nombre_modelo" class="form-label fw-semibold small">Nombre del modelo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                            <input type="text" id="modv_nombre_modelo" name="nombre_modelo" class="form-control" maxlength="60" required placeholder="Ej. Corolla, Fiesta, Aveo">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                    <div class="col-12 d-none" id="wrapModvEstado">
                        <label for="modv_estado" class="form-label fw-semibold small">¿Modelo activo?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="modv_estado" name="estado" class="form-select">
                                <option value="1">Sí, disponible en listas</option>
                                <option value="0">No, desactivado</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarModeloVeh', 'textoGuardar' => 'Guardar Modelo']); ?>
        </form>
    </div>
</div>
