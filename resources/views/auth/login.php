<!DOCTYPE html>
<html lang="es">
<?php renderBlock('partials/head', ['pageTitle' => 'Iniciar Sesión — SIGA13 | Auto 2013 C.A.']); ?>
<body>
<div class="s13-login-shell">
    <!-- Panel Izquierdo: Identidad limpia Auto 2013 C.A. -->
    <section class="s13-login-showcase">
        <div class="s13-showcase-inner">
            <div class="d-flex align-items-center gap-3 mb-5">
                <div class="s13-logo-frame">
                    <img src="<?= assetUrl('img/logo-auto2013.png') ?>" alt="Logo Auto 2013 C.A." width="76" height="85">
                </div>
                <div>
                    <div class="fw-bold fs-5 lh-sm">AUTO 2013 C.A.</div>
                    <div class="small text-white-50">RIF: J-40248906-4 · Taller y Repuestos</div>
                </div>
            </div>

            <div class="s13-brand-kicker">
                <i class="bi bi-wrench-adjustable-circle-fill"></i>
                <span>Gestión Automotriz</span>
            </div>
            <h1 class="s13-showcase-title mb-2">SIGA13</h1>
            <p class="text-white-50 fs-6 lh-base mb-0" style="max-width: 390px;">
                Control operativo unificado para recepción de vehículos y diagnóstico técnico.
            </p>

            <div class="s13-feature-list">
                <div class="s13-feature-item">
                    <span class="s13-feature-icon"><i class="bi bi-car-front-fill"></i></span>
                    <div>
                        <div class="fw-semibold small">Recepción y Diagnóstico</div>
                        <div class="small text-white-50">Ingreso rápido de vehículos y seguimiento por bahía.</div>
                    </div>
                </div>
                <div class="s13-feature-item">
                    <span class="s13-feature-icon"><i class="bi bi-box-seam-fill"></i></span>
                    <div>
                        <div class="fw-semibold small">Repuestos y Materiales</div>
                        <div class="small text-white-50">Control organizado de existencias y precios USD / Bs.</div>
                    </div>
                </div>
                <div class="s13-feature-item">
                    <span class="s13-feature-icon"><i class="bi bi-clipboard2-check-fill"></i></span>
                    <div>
                        <div class="fw-semibold small">Órdenes y Cobros Claros</div>
                        <div class="small text-white-50">Presupuestos, mano de obra y entregas sin confusiones.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="s13-showcase-inner d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50 pt-3 border-top border-white border-opacity-10">
            <span><i class="bi bi-geo-alt me-1"></i>Calle 40 entre Carreras 17 y 18 · Barquisimeto</span>
            <span><i class="bi bi-hdd-network me-1"></i>100% Local</span>
        </div>
    </section>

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
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalAyudaAcceso">
                        <i class="bi bi-question-circle me-1"></i>¿Necesitas ayuda?
                    </button>
                </div>

                <button type="submit" id="btnLogin" class="btn s13-btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-right fs-5"></i>
                    <span id="btnLoginText">Entrar al Sistema</span>
                    <span id="btnLoginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <footer class="mt-4 pt-3 border-top small s13-muted d-flex justify-content-between align-items-center" style="border-color: var(--s13-border) !important;">
                <span><i class="bi bi-shield-check me-1 text-success"></i>Acceso seguro</span>
                <span>Auto 2013 C.A.</span>
            </footer>
        </div>
    </main>
</div>

<!-- Modal de ayuda bajo demanda (evita saturar la pantalla inicial) -->
<div class="modal fade" id="modalAyudaAcceso" tabindex="-1" aria-labelledby="modalAyudaAccesoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalAyudaAccesoTitulo',
                'titulo'   => '¿Problemas para ingresar?',
            ]); ?>
            <div class="modal-body small s13-muted">
                <p class="mb-2">
                    <strong style="color: var(--s13-ink);"><i class="bi bi-key me-1 text-primary"></i>¿Olvidaste tu contraseña o clave de acceso?</strong><br>
                    Por seguridad del taller, el restablecimiento de claves lo realiza directamente el <strong style="color: var(--s13-ink);">Gerente General</strong> desde el módulo de usuarios.
                </p>
                <p class="mb-0">
                    <strong style="color: var(--s13-ink);"><i class="bi bi-person-plus me-1 text-primary"></i>¿Aún no tienes usuario?</strong><br>
                    Solicita tu usuario asignado en administración para acceder según tu rol en el taller.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn s13-btn-primary btn-sm px-3" data-bs-dismiss="modal">
                    <i class="bi bi-check2 me-1"></i>Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<script>window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= assetUrl('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script type="module" src="<?= assetUrl('js/Handlers/LoginHandler.js') ?>"></script>
</body>
</html>
