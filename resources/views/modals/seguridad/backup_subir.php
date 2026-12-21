<!-- Modal Subir Respaldo Externo (.zip) -->
<div class="modal fade" id="modalSubirBackup" tabindex="-1" aria-labelledby="modalSubirBackupTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formSubirBackup" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalSubirBackupTitulo', 'titulo' => 'Cargar Copia Externa (.zip)']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="bk_archivo_zip" class="form-label fw-semibold small">Archivo de respaldo SIGA13 (.zip) <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-file-earmark-zip" aria-hidden="true"></i></span>
                            <input type="file" id="bk_archivo_zip" name="archivo_zip" class="form-control" accept=".zip,application/zip" required>
                        </div>
                        <div class="form-text small">Verificaremos su integridad automáticamente antes de incorporarlo a la lista.</div>
                    </div>
                    <div class="col-12">
                        <label for="bk_nota_subida" class="form-label fw-semibold small">Nota identificativa (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <input type="text" id="bk_nota_subida" name="nota" class="form-control" maxlength="180"
                                   placeholder="Ej. Respaldo traído de Drive">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnConfirmarSubirBackup', 'textoGuardar' => 'Verificar y Cargar']); ?>
        </form>
    </div>
</div>
