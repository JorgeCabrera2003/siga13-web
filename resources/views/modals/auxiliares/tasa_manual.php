<!-- Modal Registro Manual de Tasa (Contingencia Sin Internet) -->
<div class="modal fade" id="modalTasaManual" tabindex="-1" aria-labelledby="modalTasaManualTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formTasaManual" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalTasaManualTitulo', 'titulo' => 'Registrar Tasa Manualmente']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="man_fecha" class="form-label fw-semibold">Fecha de vigencia <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-calendar-date" aria-hidden="true"></i></span>
                            <input type="date" id="man_fecha" name="fecha_vigencia" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_bcv" class="form-label fw-semibold">Dólar BCV (Bs) <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-bank" aria-hidden="true"></i></span>
                            <input type="number" step="0.0001" min="0.01" id="man_bcv" name="tasa_bs_por_usd" class="form-control" required placeholder="Ej. 947.40">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="man_usdt" class="form-label fw-semibold">Dólar USDT (Bs, opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-exchange" aria-hidden="true"></i></span>
                            <input type="number" step="0.0001" min="0.01" id="man_usdt" name="tasa_usdt" class="form-control" placeholder="Ej. 1051.76">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarTasaManual', 'textoGuardar' => 'Guardar Tasa']); ?>
        </form>
    </div>
</div>
