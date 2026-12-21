<!-- Atajo Modal: Agregar Nuevo Modelo sin salir del Control de Bahías -->
<div class="modal fade" id="modalAtajoModelo" tabindex="-1" aria-labelledby="modalAtajoModeloTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <form id="formAtajoModelo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoModeloTitulo', 'titulo' => 'Agregar Nuevo Modelo']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="atajo_mod_id_marca" class="form-label fw-semibold small">Marca del vehículo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="atajo_mod_id_marca" class="form-select" required>
                                <option value="">Selecciona una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona la marca del modelo.</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="atajo_nombre_modelo" class="form-label fw-semibold small">Nombre del modelo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                            <input type="text" id="atajo_nombre_modelo" class="form-control" maxlength="60" required placeholder="Ej. Corolla Cross, Blazer">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoModelo', 'textoGuardar' => 'Guardar Modelo']); ?>
        </form>
    </div>
</div>
