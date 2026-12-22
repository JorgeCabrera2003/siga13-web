<!DOCTYPE html>
<html lang="es">
<?php renderBlock('partials/head', ['pageTitle' => 'Iniciar Sesión — SIGA13 | Auto 2013 C.A.']); ?>
<body>
<div class="s13-login-shell">
    <?php renderBlock('auth/partials/login_showcase'); ?>

    <!-- Panel Derecho: Formulario limpio y sin saturación visual -->
    <main class="s13-login-form-pane">
        <div class="s13-login-box">
            <header class="mb-4">
                <h2 class="s13-login-title mb-1">Bienvenido al Sistema</h2>
                <p class="s13-muted small mb-0">Ingresa tus datos para acceder al taller y tienda.</p>
            </header>

            <div id="loginAlert" class="alert d-none" role="alert" aria-live="polite"></div>

            <form id="formLogin" novalidate autocomplete="off">
                <div class="mb-3">
                    <label for="identificador" class="form-label fw-semibold small">Usuario o Correo <span class="s13-req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" id="identificador" name="identificador"
                               placeholder="Ej. gerente o auto2013ca@gmail.com" maxlength="80" required autofocus>
                    </div>
                    <div class="invalid-feedback" id="errIdentificador">Ingresa un usuario o correo válido (3 a 80 caracteres).</div>
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label fw-semibold small">Contraseña <span class="s13-req">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Tu clave de acceso" maxlength="100" required>
                        <button class="btn s13-btn-secondary" type="button" id="btnTogglePass"
                                title="Mostrar u ocultar contraseña" aria-label="Mostrar u ocultar contraseña" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="errPassword">La contraseña debe tener al menos 4 caracteres.</div>
                </div>

                <div class="d-flex justify-content-end mb-4">
                    <button type="button" class="btn btn-sm s13-btn-ghost"
                            data-bs-toggle="modal" data-bs-target="#modalAyudaAcceso">
                        <i class="bi bi-question-circle s13-topbar-icon" aria-hidden="true"></i>
                        <span>¿Necesitas ayuda?</span>
                    </button>
                </div>

                <button type="submit" id="btnLogin" class="btn s13-btn-primary s13-btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    <span id="btnLoginText">Entrar al Sistema</span>
                    <span id="btnLoginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <footer class="mt-4 pt-3 border-top small s13-muted d-flex justify-content-between align-items-center">
                <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-shield-check" style="color: var(--s13-status-success-text);" aria-hidden="true"></i>Acceso seguro</span>
                <span>Auto 2013 C.A.</span>
            </footer>
        </div>
    </main>
</div>

<?php renderModal('auth/ayuda_acceso'); ?>

<script>window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= assetUrl('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script type="module" src="<?= assetUrl('js/Handlers/LoginHandler.js') ?>"></script>
</body>
</html>
