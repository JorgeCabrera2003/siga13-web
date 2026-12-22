<!-- Modal Crear / Editar Vehículo -->
<div class="modal fade" id="modalVehiculo" tabindex="-1" aria-labelledby="modalVehiculoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formVehiculo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalVehiculoTitulo', 'titulo' => 'Registrar Vehículo']); ?>
            <div class="modal-body">
                <input type="hidden" id="veh_id" name="id_vehiculo">

                <div class="row g-3">
                    <div class="col-12 col-sm-7">
                        <label for="veh_cliente" class="form-label fw-semibold small">Propietario / Cliente <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <select id="veh_cliente" name="id_cliente" class="form-select" required>
                                <option value="">Selecciona un cliente...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona el dueño del vehículo.</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-5">
                        <label for="veh_placa" class="form-label fw-semibold small">Placa <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-123" aria-hidden="true"></i></span>
                            <input type="text" id="veh_placa" name="placa" class="form-control text-uppercase"
                                   placeholder="Ej. AB123CD" maxlength="10" required>
                            <div class="invalid-feedback">Ingresa una placa válida (5 a 10 caracteres).</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="veh_marca" class="form-label fw-semibold small mb-0">Marca <span class="s13-req">*</span></label>
                            <button type="button" id="btnVehAtajoMarca" class="btn btn-sm s13-btn-ghost py-0 px-2" style="min-height: 24px; font-size: 0.75rem;">
                                <i class="bi bi-plus-lg"></i><span>Nueva marca</span>
                            </button>
                        </div>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="veh_marca" class="form-select" required>
                                <option value="">Selecciona una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona la marca.</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="veh_modelo" class="form-label fw-semibold small mb-0">Modelo <span class="s13-req">*</span></label>
                            <button type="button" id="btnVehAtajoModelo" class="btn btn-sm s13-btn-ghost py-0 px-2" style="min-height: 24px; font-size: 0.75rem;">
                                <i class="bi bi-plus-lg"></i><span>Nuevo modelo</span>
                            </button>
                        </div>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-car-front" aria-hidden="true"></i></span>
                            <select id="veh_modelo" name="id_modelo" class="form-select" required>
                                <option value="">Elige primero una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona el modelo.</div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-3">
                        <label for="veh_anio" class="form-label fw-semibold small">Año <span class="s13-req">*</span></label>
                        <input type="number" id="veh_anio" name="anio" class="form-control"
                               min="1970" max="<?= (int) date('Y') + 1 ?>" value="<?= (int) date('Y') ?>" required>
                    </div>

                    <div class="col-6 col-sm-3">
                        <label for="veh_color" class="form-label fw-semibold small">Color <span class="s13-req">*</span></label>
                        <select id="veh_color" name="color" class="form-select" required>
                            <option value="Blanco">Blanco</option>
                            <option value="Plata">Plata</option>
                            <option value="Gris">Gris</option>
                            <option value="Negro">Negro</option>
                            <option value="Azul">Azul</option>
                            <option value="Rojo">Rojo</option>
                            <option value="Verde">Verde</option>
                            <option value="Vinotinto">Vinotinto</option>
                            <option value="Dorado">Dorado</option>
                        </select>
                    </div>

                    <div class="col-6 col-sm-3">
                        <label for="veh_combustible" class="form-label fw-semibold small">Combustible</label>
                        <select id="veh_combustible" name="tipo_combustible" class="form-select">
                            <option value="Gasolina">Gasolina</option>
                            <option value="Gas">Gas (GNV)</option>
                        </select>
                    </div>

                    <div class="col-6 col-sm-3">
                        <label for="veh_km" class="form-label fw-semibold small">Kilometraje</label>
                        <input type="number" id="veh_km" name="kilometraje_actual" class="form-control" min="0" value="0" placeholder="0">
                    </div>

                    <div class="col-12 col-sm-6" id="wrapVehSerial">
                        <label for="veh_serial" class="form-label fw-semibold small">Serial de carrocería <span class="s13-muted fw-normal">(opc.)</span></label>
                        <input type="text" id="veh_serial" name="serial_carroceria" class="form-control text-uppercase" maxlength="40" placeholder="Ej. 8X9CHERRY12345">
                    </div>

                    <div class="col-12 col-sm-6 d-none" id="wrapVehEstado">
                        <label for="veh_estado" class="form-label fw-semibold small">Estado en sistema</label>
                        <select id="veh_estado" name="estado" class="form-select">
                            <option value="1">Activo (habilitado para ingreso)</option>
                            <option value="0">Desactivado</option>
                        </select>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarVehiculo', 'textoGuardar' => 'Guardar Vehículo']); ?>
        </form>
    </div>
</div>
