<!-- Modal Crear / Editar Puesto del Taller -->
<div class="modal fade" id="modalPuesto" tabindex="-1" aria-labelledby="modalPuestoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPuesto" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalPuestoTitulo', 'titulo' => 'Registrar Puesto']); ?>
            <div class="modal-body">
                <input type="hidden" id="puesto_id" name="id_puesto">
                <input type="hidden" id="puesto_modo" value="registrar">

                <div class="row g-3">
                    <div class="col-12 col-sm-5">
                        <label for="codigo_puesto" class="form-label fw-semibold">Código <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-upc-scan" aria-hidden="true"></i></span>
                            <input type="text" id="codigo_puesto" name="codigo_puesto" class="form-control text-uppercase" maxlength="15" required placeholder="Ej. B-09 o ESP-03">
                        </div>
                    </div>
                    <div class="col-12 col-sm-7">
                        <label for="zona" class="form-label fw-semibold">Zona del taller <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                            <select id="zona" name="zona" class="form-select" required>
                                <option value="Galpon">Galpón (Interno)</option>
                                <option value="Espera_Frente">Espera al Frente (Exterior)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="nombre_puesto" class="form-label fw-semibold">Nombre descriptivo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-p-square" aria-hidden="true"></i></span>
                            <input type="text" id="nombre_puesto" name="nombre_puesto" class="form-control" maxlength="60" required placeholder="Ej. Bahía 9 (Alineación)">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="especialidad_sugerida" class="form-label fw-semibold mb-0">Especialidad sugerida</label>
                            <button type="button" id="btnPuestoAtajoEspecialidad" class="btn btn-sm s13-btn-ghost py-0 px-2" style="min-height: 26px; font-size: 0.74rem;" title="Crear especialidad nueva">
                                <i class="bi bi-plus-lg"></i><span>Nueva</span>
                            </button>
                        </div>
                        <select id="especialidad_sugerida" name="especialidad_sugerida" class="form-select">
                            <option value="">General / Multiuso</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="estado_fisico" class="form-label fw-semibold small mb-1 d-block">Estado físico <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-cone-striped" aria-hidden="true"></i></span>
                            <select id="estado_fisico" name="estado_fisico" class="form-select" required>
                                <option value="Disponible">Disponible</option>
                                <option value="Mantenimiento">En Mantenimiento</option>
                                <option value="Inactivo">Inactivo (oculto)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="pos_x" class="form-label fw-semibold">Columna en plano (X)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-distribute-horizontal" aria-hidden="true"></i></span>
                            <input type="number" id="pos_x" name="pos_x" class="form-control" min="1" max="20" value="1">
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="pos_y" class="form-label fw-semibold">Fila en plano (Y)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-distribute-vertical" aria-hidden="true"></i></span>
                            <input type="number" id="pos_y" name="pos_y" class="form-control" min="1" max="20" value="1">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarPuesto', 'textoGuardar' => 'Guardar Puesto']); ?>
        </form>
    </div>
</div>
