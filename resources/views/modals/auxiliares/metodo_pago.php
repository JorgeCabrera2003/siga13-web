<!-- Modal Crear / Editar Método de Pago -->
<div class="modal fade" id="modalMetodoPago" tabindex="-1" aria-labelledby="modalMetodoPagoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <form id="formMetodoPago" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalMetodoPagoTitulo', 'titulo' => 'Registrar Método de Pago']); ?>
            <div class="modal-body">
                <input type="hidden" id="mpag_id" name="id_metodo_pago">
                <input type="hidden" id="mpag_modo" value="registrar">

                <div class="row g-3">
                    <div class="col-12">
                        <label for="mpag_nombre" class="form-label fw-semibold small">Nombre de la forma de cobro <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-credit-card" aria-hidden="true"></i></span>
                            <input type="text" id="mpag_nombre" name="nombre" class="form-control" maxlength="60"
                                   placeholder="Ej. Pago Móvil, Zelle, Binance, Cashea" required>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="mpag_moneda" class="form-label fw-semibold small">Moneda principal <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-cash-coin" aria-hidden="true"></i></span>
                            <select id="mpag_moneda" name="moneda_base" class="form-select" required>
                                <option value="USD">Dólares / Divisas (USD)</option>
                                <option value="BS">Bolívares (Bs)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="mpag_credito" class="form-label fw-semibold small">¿Es pago en cuotas?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar2-week" aria-hidden="true"></i></span>
                            <select id="mpag_credito" name="es_credito_cuotas" class="form-select">
                                <option value="0">Pago de contado</option>
                                <option value="1">Financiado en cuotas (ej. Cashea)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 d-none" id="wrapMpagEstado">
                        <label for="mpag_estado" class="form-label fw-semibold small">¿Activo en caja?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="mpag_estado" name="estado" class="form-select">
                                <option value="1">Sí, disponible para cobrar</option>
                                <option value="0">No, desactivado temporalmente</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarMetodoPago', 'textoGuardar' => 'Guardar Método']); ?>
        </form>
    </div>
</div>
