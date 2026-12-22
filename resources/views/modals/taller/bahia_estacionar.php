<!-- Modal Ingresar / Estacionar Vehículo en Puesto Libre -->
<?php $canEdit = $canEdit ?? false; ?>
<div class="modal fade" id="modalEstacionar" tabindex="-1" aria-labelledby="modalEstacionarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalEstacionarTitulo', 'titulo' => 'Estacionar Vehículo']); ?>
            <div class="modal-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge s13-badge-success s13-tabular" id="estBadgePuesto">B-01</span>
                        <span class="fw-semibold small" id="estNombrePuesto">Bahía libre</span>
                        <span class="small s13-muted">(<span class="s13-req">*</span> obligatorios)</span>
                    </div>
                    <?php if ($canEdit): ?>
                    <button type="button" id="btnMarcarMantenimiento" class="btn btn-sm s13-btn-secondary">
                        <i class="bi bi-cone-striped" style="color: var(--s13-status-warning-text);" aria-hidden="true"></i><span>Mantenimiento</span>
                    </button>
                    <?php endif; ?>
                </div>

                <!-- Pestañas: Vehículo ya registrado vs Ingreso rápido nuevo -->
                <ul class="nav nav-pills gap-2 mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold d-inline-flex align-items-center gap-2" id="tabBtnVehExistente" data-bs-toggle="pill" data-bs-target="#paneVehExistente" type="button" role="tab">
                            <i class="bi bi-car-front" aria-hidden="true"></i><span>Vehículo Registrado</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold d-inline-flex align-items-center gap-2" id="tabBtnVehNuevo" data-bs-toggle="pill" data-bs-target="#paneVehNuevo" type="button" role="tab">
                            <i class="bi bi-plus-circle" aria-hidden="true"></i><span>Cliente y Vehículo Nuevo</span>
                        </button>
                    </li>
                </ul>

                <form id="formEstacionar" novalidate>
                    <input type="hidden" id="est_id_puesto" name="id_puesto">
                    <input type="hidden" id="est_modo_rapido" value="0">

                    <div class="tab-content">
                        <!-- Tab 1: Vehículo existente -->
                        <div class="tab-pane fade show active" id="paneVehExistente" role="tabpanel">
                            <div class="mb-3">
                                <label for="est_id_vehiculo" class="form-label fw-semibold">Vehículo <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-car-front" aria-hidden="true"></i></span>
                                    <select id="est_id_vehiculo" name="id_vehiculo" class="form-select"></select>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Vehículo y cliente rápido -->
                        <div class="tab-pane fade" id="paneVehNuevo" role="tabpanel">
                            <div class="row g-2 mb-3">
                                <div class="col-12 col-sm-5">
                                    <label for="rap_cedula_num" class="form-label fw-semibold small">Cédula / RIF <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                                        <select id="rap_cedula_tipo" class="form-select s13-doc-type-select" aria-label="Tipo de documento">
                                            <option value="V">V-</option>
                                            <option value="E">E-</option>
                                            <option value="J">J-</option>
                                            <option value="G">G-</option>
                                            <option value="P">P-</option>
                                        </select>
                                        <input type="text" id="rap_cedula_num" class="form-control" placeholder="12345678" maxlength="12" inputmode="numeric">
                                        <div class="invalid-feedback">Ingresa entre 6 y 10 dígitos (ej. 12345678).</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-7">
                                    <label for="rap_cliente" class="form-label fw-semibold small">Nombre del Cliente <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_cliente" class="form-control" placeholder="Ej. Carlos Pérez" maxlength="80">
                                        <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-4">
                                    <label for="rap_tel" class="form-label fw-semibold small">WhatsApp <span class="s13-muted fw-normal">(opc.)</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_tel" class="form-control" placeholder="0414-0000000" maxlength="20" inputmode="tel">
                                        <div class="invalid-feedback">Teléfono inválido (ej. 0414-1234567).</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <label for="rap_placa" class="form-label fw-semibold small">Placa <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-123" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_placa" class="form-control text-uppercase" placeholder="AB123CD" maxlength="10">
                                        <div class="invalid-feedback">Ingresa una placa válida (5 a 10 caracteres).</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <label for="rap_color" class="form-label fw-semibold small">Color <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-palette" aria-hidden="true"></i></span>
                                        <select id="rap_color" class="form-select">
                                            <option value="Blanco">Blanco</option>
                                            <option value="Gris">Gris</option>
                                            <option value="Plata">Plata</option>
                                            <option value="Negro">Negro</option>
                                            <option value="Azul">Azul</option>
                                            <option value="Rojo">Rojo</option>
                                            <option value="Verde">Verde</option>
                                            <option value="Dorado">Dorado</option>
                                            <option value="Vinotinto">Vinotinto</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label for="rap_id_marca" class="form-label fw-semibold small">Marca <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                                        <select id="rap_id_marca" class="form-select">
                                            <option value="">Selecciona una marca...</option>
                                        </select>
                                        <button type="button" id="btnAtajoNuevaMarca" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                                title="Crear nueva marca sin salir" aria-label="Crear nueva marca">
                                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                        </button>
                                        <div class="invalid-feedback">Selecciona la marca del vehículo.</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="rap_id_modelo" class="form-label fw-semibold small">Modelo <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                                        <select id="rap_id_modelo" class="form-select" disabled>
                                            <option value="">Elige primero la marca...</option>
                                        </select>
                                        <button type="button" id="btnAtajoNuevoModelo" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                                title="Crear nuevo modelo sin salir" aria-label="Crear nuevo modelo">
                                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                        </button>
                                        <div class="invalid-feedback">Selecciona el modelo del vehículo.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="est_fecha_ingreso" class="form-label fw-semibold">Fecha de ingreso <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                                <input type="date" id="est_fecha_ingreso" name="fecha_ingreso" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="est_estado_inicial" class="form-label fw-semibold">Estado inicial</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-flag" aria-hidden="true"></i></span>
                                <select id="est_estado_inicial" name="estado_orden" class="form-select">
                                    <option value="En_Diagnostico">En Diagnóstico</option>
                                    <option value="Recepcionada">En Espera</option>
                                    <option value="En_Reparacion">En Reparación</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="est_mecanico" class="form-label fw-semibold">Mecánico responsable <span class="s13-muted fw-normal">(opcional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i></span>
                                <select id="est_mecanico" name="id_trabajador_jefe" class="form-select"></select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="est_falla" class="form-label fw-semibold">Motivo o falla <span class="s13-req">*</span></label>
                            <div class="input-group has-validation s13-input-group-top">
                                <span class="input-group-text"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
                                <textarea id="est_falla" name="falla_reportada" class="form-control" rows="2" required maxlength="500" placeholder="Ej. Ruido al frenar y escaneo."></textarea>
                            </div>
                        </div>
                    </div>

                    <?php renderBlock('partials/modal_footer', [
                        'btnGuardarId' => 'btnConfirmarEstacionar',
                        'textoGuardar' => 'Ingresar Vehículo',
                        'btnIcono'     => 'bi-car-front-fill',
                        'footerClass'  => 'px-0 pb-0 mt-3',
                    ]); ?>
                </form>
            </div>
        </div>
    </div>
</div>
