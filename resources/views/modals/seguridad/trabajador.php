<!-- Modal Crear / Editar Trabajador -->
<div class="modal fade" id="modalTrabajador" tabindex="-1" aria-labelledby="modalTrabajadorTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formTrabajador" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalTrabajadorTitulo', 'titulo' => 'Registrar Trabajador']); ?>
            <div class="modal-body">
                <input type="hidden" id="trab_id" name="id_trabajador">

                <div class="row g-3 align-items-start">
                    <div class="col-12">
                        <div class="d-flex flex-wrap align-items-center gap-3 p-3 rounded border" style="background: var(--s13-bg-subtle);">
                            <div class="s13-avatar-badge" id="trabFotoPreview" style="width: 56px; height: 56px; border-radius: var(--s13-radius-sm); font-size: 1.05rem;">TR</div>
                            <div class="flex-grow-1 min-w-0">
                                <label for="trab_foto" class="form-label fw-semibold small mb-1">Foto facial de ficha <span class="s13-muted fw-normal">(opc.)</span></label>
                                <input type="file" id="trab_foto" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-5">
                        <label for="trab_cedula_num" class="form-label fw-semibold small">Cédula <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <select id="trab_cedula_tipo" name="cedula_tipo" class="form-select s13-doc-type-select" aria-label="Tipo de documento">
                                <option value="V">V-</option>
                                <option value="E">E-</option>
                                <option value="P">P-</option>
                            </select>
                            <input type="text" id="trab_cedula_num" name="cedula_num" class="form-control"
                                   placeholder="12345678" maxlength="11" inputmode="numeric" required>
                            <div class="invalid-feedback">Ingresa entre 6 y 10 dígitos.</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-7">
                        <label for="trab_nombre" class="form-label fw-semibold small">Nombre completo <span class="s13-req">*</span></label>
                        <input type="text" id="trab_nombre" name="nombre_completo" class="form-control"
                               placeholder="Ej. José Gregorio Martínez" maxlength="80" required>
                        <div class="invalid-feedback">Escribe un nombre válido de solo letras (3 a 80 caracteres).</div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="trab_cargo" class="form-label fw-semibold small">Cargo oficial <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <select id="trab_cargo" name="id_cargo" class="form-select" required>
                                <option value="">Selecciona un cargo...</option>
                            </select>
                            <button type="button" id="btnTrabAtajoCargo" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                    title="Crear cargo nuevo sin salir" aria-label="Crear cargo nuevo">
                                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            </button>
                            <div class="invalid-feedback">Selecciona el cargo oficial del trabajador.</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="trab_especialidad" class="form-label fw-semibold small">Especialidad principal <span class="s13-muted fw-normal">(opc.)</span></label>
                        <div class="input-group">
                            <select id="trab_especialidad" name="id_especialidad" class="form-select">
                                <option value="">Sin especialidad específica</option>
                            </select>
                            <button type="button" id="btnTrabAtajoEspecialidad" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                    title="Crear especialidad nueva sin salir" aria-label="Crear especialidad nueva">
                                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="trab_telefono" class="form-label fw-semibold small">Número telefónico <span class="s13-muted fw-normal">(opc.)</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                            <input type="text" id="trab_telefono" name="telefono" class="form-control"
                                   placeholder="0414-0000000" maxlength="20" inputmode="tel">
                            <div class="invalid-feedback">Teléfono inválido (ej. 0414-1234567).</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6" id="wrapTrabTipoPago">
                        <label for="trab_tipo_pago" class="form-label fw-semibold small">Modalidad de pago <span class="s13-req">*</span></label>
                        <select id="trab_tipo_pago" name="tipo_pago" class="form-select" required>
                            <option value="50_porciento">Comisión 50% mano de obra</option>
                            <option value="sueldo_fijo">Sueldo fijo semanal ($)</option>
                            <option value="gerencia">Gerencia / Dirección</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 d-none" id="wrapTrabMonto">
                        <label for="trab_monto" class="form-label fw-semibold small">Sueldo semanal ($ USD)</label>
                        <div class="input-group">
                            <span class="input-group-text fw-semibold">$</span>
                            <input type="number" id="trab_monto" name="monto_fijo_semanal_usd" class="form-control"
                                   step="0.01" min="0" value="0.00" placeholder="0.00">
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 d-none" id="wrapTrabEstado">
                        <label for="trab_estado" class="form-label fw-semibold small">Estado en el taller</label>
                        <select id="trab_estado" name="estado" class="form-select">
                            <option value="1">Activo (disponible para asignación)</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarTrabajador', 'textoGuardar' => 'Guardar Trabajador']); ?>
        </form>
    </div>
</div>
