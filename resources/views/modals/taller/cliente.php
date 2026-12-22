<!-- Modal Crear / Editar Cliente -->
<div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <form id="formCliente" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalClienteTitulo', 'titulo' => 'Registrar Cliente']); ?>
            <div class="modal-body">
                <input type="hidden" id="cli_id" name="id_cliente">

                <div class="row g-3">
                    <div class="col-12 col-sm-5">
                        <label for="cli_cedula_num" class="form-label fw-semibold small">Cédula / RIF <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <select id="cli_cedula_tipo" name="cedula_tipo" class="form-select s13-doc-type-select" aria-label="Tipo de documento">
                                <option value="V">V-</option>
                                <option value="E">E-</option>
                                <option value="J">J-</option>
                                <option value="G">G-</option>
                                <option value="P">P-</option>
                            </select>
                            <input type="text" id="cli_cedula_num" name="cedula_num" class="form-control"
                                   placeholder="12345678" maxlength="12" inputmode="numeric" required>
                            <div class="invalid-feedback">Ingresa entre 6 y 10 dígitos (ej. 12345678).</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-7">
                        <label for="cli_nombre" class="form-label fw-semibold small">Nombre o Razón Social <span class="s13-req">*</span></label>
                        <input type="text" id="cli_nombre" name="nombre_razon_social" class="form-control"
                               placeholder="Ej. Carlos Pérez o Inversiones C.A." maxlength="80" required>
                        <div class="invalid-feedback">Escribe entre 2 y 80 caracteres válidos.</div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="cli_telefono" class="form-label fw-semibold small">Teléfono / WhatsApp <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                            <input type="text" id="cli_telefono" name="telefono_whatsapp" class="form-control"
                                   placeholder="0414-1234567" maxlength="20" inputmode="tel" required>
                            <div class="invalid-feedback">Teléfono inválido (ej. 0414-1234567).</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="cli_tipo" class="form-label fw-semibold small">Tipo de cliente</label>
                        <select id="cli_tipo" name="tipo" class="form-select">
                            <option value="Particular">Particular (vehículo propio)</option>
                            <option value="Flota">Flota o Empresa</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6" id="wrapCliCredito">
                        <label for="cli_credito" class="form-label fw-semibold small">Crédito autorizado</label>
                        <select id="cli_credito" name="es_confianza_credito" class="form-select">
                            <option value="0">Contado / Al día</option>
                            <option value="1">Cliente de confianza (puede deber)</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 d-none" id="wrapCliEstado">
                        <label for="cli_estado" class="form-label fw-semibold small">Estado en sistema</label>
                        <select id="cli_estado" name="estado" class="form-select">
                            <option value="1">Activo (visible en recepciones)</option>
                            <option value="0">Desactivado</option>
                        </select>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarCliente', 'textoGuardar' => 'Guardar Cliente']); ?>
        </form>
    </div>
</div>
