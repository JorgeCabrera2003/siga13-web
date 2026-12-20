<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — SIGA13 | Auto 2013 C.A.</title>
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('vendor/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= assetUrl('css/siga13.css') ?>">
</head>
<body>
<div class="s13-login-shell">
    <!-- Panel Izquierdo (39%): Identidad Auto 2013 C.A. limpia -->
    <section class="s13-login-showcase">
        <div class="s13-showcase-inner">
            <div class="d-flex align-items-center gap-3 mb-5">
                <div class="s13-logo-frame">
                    <img src="<?= assetUrl('img/logo-auto2013.png') ?>" alt="Logo Auto 2013 C.A." width="76" height="85">
                </div>
                <div>
                    <div class="fw-bold fs-5 lh-sm tracking-tight">AUTO 2013 C.A.</div>
                    <div class="small text-white-50">RIF: J-40248906-4 · Taller y Repuestos</div>
                </div>
            </div>

            <div class="s13-brand-kicker">
                <i class="bi bi-wrench-adjustable-circle-fill"></i>
                <span>Sistema de Gestión Automotriz</span>
            </div>
            <h1 class="s13-showcase-title mb-3">SIGA13</h1>
            <p class="text-white-50 fs-6 lh-base mb-0" style="max-width: 390px;">
                Control operativo unificado para la recepción de vehículos, diagnóstico técnico, repuestos y atención al cliente.
            </p>
        </div>

        <div class="s13-showcase-inner d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50 pt-3 border-top border-white border-opacity-10">
            <span><i class="bi bi-geo-alt me-1"></i>Calle 40 entre Carreras 17 y 18 · Barquisimeto</span>
            <span><i class="bi bi-hdd-network me-1"></i>100% Local</span>
        </div>
    </section>

    <!-- Panel Derecho (61%): Formulario de Acceso Protagonista -->
    <main class="s13-login-form-pane">
        <div class="s13-login-box">
            <header class="mb-4">
                <span class="s13-pill-brand mb-3">
                    <i class="bi bi-speedometer2 me-2"></i>SIGA13 · Panel del Taller y Tienda
                </span>
                <h2 class="s13-login-title mb-1">Bienvenido al Sistema</h2>
                <p class="text-muted small mb-0">Ingresa tu usuario y contraseña para continuar con tus actividades.</p>
            </header>

            <div id="loginAlert" class="alert d-none" role="alert" aria-live="polite"></div>

            <form id="formLogin" novalidate autocomplete="off">
                <div class="mb-3">
                    <label for="identificador" class="form-label fw-semibold small">Usuario o Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" id="identificador" name="identificador"
                               placeholder="Ej. gerente o auto2013ca@gmail.com" maxlength="80" required autofocus>
                    </div>
                    <div class="invalid-feedback" id="errIdentificador">Ingresa un usuario o correo válido (3 a 80 caracteres).</div>
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label fw-semibold small">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Ingresa tu clave de acceso" maxlength="100" required>
                        <button class="btn btn-outline-secondary" type="button" id="btnTogglePass"
                                title="Mostrar u ocultar contraseña" aria-label="Mostrar u ocultar contraseña" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="errPassword">La contraseña debe tener al menos 6 caracteres.</div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 small">
                    <span class="text-muted"><i class="bi bi-info-circle me-1 text-primary"></i>Usa tus credenciales asignadas</span>
                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold"
                            data-bs-toggle="collapse" data-bs-target="#ayudaAcceso" aria-expanded="false" aria-controls="ayudaAcceso">
                        <i class="bi bi-question-circle me-1"></i>¿Necesitas ayuda?
                    </button>
                </div>

                <div class="collapse mb-3" id="ayudaAcceso">
                    <div class="p-3 rounded-3 bg-light border small text-muted">
                        <i class="bi bi-life-preserver me-1 text-primary"></i>
                        Si olvidaste tu contraseña o necesitas acceso, comunícate con el <strong>Gerente General</strong> del taller para restablecerla.
                    </div>
                </div>

                <button type="submit" id="btnLogin" class="btn s13-btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-right fs-5"></i>
                    <span id="btnLoginText">Entrar al Sistema</span>
                    <span id="btnLoginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <footer class="mt-4 pt-3 border-top small text-muted d-flex justify-content-between align-items-center">
                <span><i class="bi bi-shield-check me-1 text-success"></i>Acceso seguro y privado</span>
                <span>Auto 2013 C.A.</span>
            </footer>
        </div>
    </main>
</div>

<script>window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= assetUrl('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script type="module" src="<?= assetUrl('js/Handlers/LoginHandler.js') ?>"></script>
</body>
</html>
