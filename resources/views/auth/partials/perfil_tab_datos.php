<!-- Pestaña 2 de Perfil: Editar Datos Personales -->
<section class="tab-pane fade" id="tabPerfilDatos" role="tabpanel" aria-labelledby="tabBtnDatos">
    <div class="card">
        <div class="card-header">
            <h3 class="h6 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square s13-topbar-icon" aria-hidden="true"></i>
                <span>Actualizar Datos Editables</span>
            </h3>
            <small class="s13-muted">Solo puedes cambiar tu nombre visible y correo. Datos oficiales como cédula y usuario permanecen bloqueados.</small>
        </div>
        <div class="card-body">
            <form id="formPerfilDatos" novalidate>
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="perfil_cedula_ro" class="form-label s13-muted">Cédula (solo lectura)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <input type="text" id="perfil_cedula_ro" class="form-control s13-tabular" value="<?= e($perfil['cedula'] ?? '') ?>" disabled readonly>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="perfil_username_ro" class="form-label s13-muted">Usuario (solo lectura)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-at" aria-hidden="true"></i></span>
                            <input type="text" id="perfil_username_ro" class="form-control" value="@<?= e($perfil['username'] ?? '') ?>" disabled readonly>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="perfil_nombre" class="form-label">Nombre completo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                            <input type="text" class="form-control" id="perfil_nombre" name="nombre_completo"
                                   value="<?= e($perfil['nombre_completo'] ?? '') ?>" maxlength="80" required>
                            <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="perfil_correo" class="form-label">Correo electrónico <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                            <input type="email" class="form-control" id="perfil_correo" name="correo"
                                   value="<?= e($perfil['correo'] ?? '') ?>" maxlength="120" required>
                            <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                        </div>
                    </div>
                </div>

                <button type="submit" id="btnGuardarPerfilDatos" class="btn s13-btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    <span>Guardar Cambios</span>
                </button>
            </form>
        </div>
    </div>
</section>
