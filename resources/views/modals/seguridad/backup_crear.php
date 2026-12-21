<!-- Modal Crear Respaldo (Simple y Claro) -->
<div class="modal fade" id="modalCrearBackup" tabindex="-1" aria-labelledby="modalCrearBackupTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <form id="formCrearBackup" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalCrearBackupTitulo', 'titulo' => 'Crear Respaldo Ahora']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="bk_alcance" class="form-label fw-semibold small">¿Qué deseas respaldar? <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-layers" aria-hidden="true"></i></span>
                            <select id="bk_alcance" name="alcance" class="form-select" required>
                                <option value="completo">Respaldo Completo (Taller + Usuarios y Seguridad)</option>
                                <option value="sistema">Solo Datos del Taller (Bahías, Tasas, Categorías y Órdenes)</option>
                                <option value="seguridad">Solo Seguridad (Roles, Usuarios y Bitácora)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch p-3 rounded border d-flex align-items-center justify-content-between gap-3 m-0">
                            <div>
                                <label class="form-check-label fw-semibold small d-block" for="bk_media">Incluir fotos del taller y perfiles</label>
                                <small class="s13-muted">Conserva logos, fotos de empleados y galería en el mismo paquete.</small>
                            </div>
                            <input class="form-check-input ms-0 flex-shrink-0" type="checkbox" role="switch" id="bk_media" checked style="width: 2.6rem; height: 1.35rem;">
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="bk_nota" class="form-label fw-semibold small">Nota o motivo breve (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <input type="text" id="bk_nota" name="nota" class="form-control" maxlength="180"
                                   placeholder="Ej. Cierre de semana o antes de cambiar tarifas">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnConfirmarCrearBackup', 'textoGuardar' => 'Generar Respaldo']); ?>
        </form>
    </div>
</div>
