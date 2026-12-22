<!-- Pestaña 4 de Perfil: Seguridad y Cambio de Contraseña -->
<section class="tab-pane fade" id="tabPerfilSeguridad" role="tabpanel" aria-labelledby="tabBtnSeguridad">
    <div class="card">
        <div class="card-header">
            <h3 class="h6 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-key" style="color: var(--s13-status-danger-text);" aria-hidden="true"></i>
                <span>Cambiar Contraseña de Acceso</span>
            </h3>
            <small class="s13-muted">Usa el botón del ojo para verificar lo que escribes antes de guardar tu nueva clave.</small>
        </div>
        <div class="card-body">
            <form id="formPerfilPassword" novalidate>
                <div class="row g-3 mb-4">
                    <div class="col-12 col-lg-4">
                        <label for="pass_actual" class="form-label">Contraseña actual <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-key" aria-hidden="true"></i></span>
                            <input type="password" class="form-control" id="pass_actual" name="password_actual" placeholder="Tu clave actual" maxlength="100" required>
                            <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_actual" aria-label="Mostrar u ocultar contraseña actual">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                            <div class="invalid-feedback">Ingresa tu contraseña actual (mínimo 4 caracteres).</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="pass_nueva" class="form-label">Nueva contraseña <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                            <input type="password" class="form-control" id="pass_nueva" name="password_nueva" placeholder="Mínimo 4 caracteres" maxlength="100" required>
                            <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_nueva" aria-label="Mostrar u ocultar nueva contraseña">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                            <div class="invalid-feedback">Debe tener entre 4 y 100 caracteres.</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="pass_confirmar" class="form-label">Rectificar nueva contraseña <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                            <input type="password" class="form-control" id="pass_confirmar" name="password_confirmar" placeholder="Repite la nueva clave" maxlength="100" required>
                            <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_confirmar" aria-label="Mostrar u ocultar confirmación">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                            <div class="invalid-feedback">Las contraseñas nuevas no coinciden.</div>
                        </div>
                    </div>
                </div>

                <button type="submit" id="btnGuardarPassword" class="btn s13-btn-accent">
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    <span>Actualizar Contraseña</span>
                </button>
            </form>
        </div>
    </div>
</section>
