<!-- Modal Crear / Editar Marca de Vehículo -->
<div class="modal fade" id="modalMarcaVehiculo" tabindex="-1" aria-labelledby="modalMarcaVehiculoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <form id="formMarcaVehiculo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalMarcaVehiculoTitulo', 'titulo' => 'Registrar Marca']); ?>
            <div class="modal-body">
                <input type="hidden" id="mv_id_marca" name="id_marca">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="mv_nombre_marca" class="form-label fw-semibold small">Nombre de la marca <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <input type="text" id="mv_nombre_marca" name="nombre_marca" class="form-control" maxlength="50" required placeholder="Ej. Toyota, Chevrolet, Ford">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                    <div class="col-12 d-none" id="wrapMvEstado">
                        <label for="mv_estado" class="form-label fw-semibold small">¿Marca activa?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="mv_estado" name="estado" class="form-select">
                                <option value="1">Sí, disponible en listas</option>
                                <option value="0">No, desactivada</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarMarcaVeh', 'textoGuardar' => 'Guardar Marca']); ?>
        </form>
    </div>
</div>
