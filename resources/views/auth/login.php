<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — SIGA13 | Auto 2013 C.A.</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/siga13.css">
</head>
<body>
<div class="s13-login-shell">
    <!-- Panel Izquierdo: Identidad Auto 2013 C.A. -->
    <section class="s13-login-showcase">
        <div class="s13-showcase-inner">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="s13-logo-frame">
                    <img src="<?= BASE_URL ?>assets/img/logo-auto2013.jpg" alt="Logo Auto 2013 C.A." width="68" height="68">
                </div>
                <div>
                    <div class="fw-bold fs-5 lh-sm">AUTO 2013 C.A.</div>
                    <div class="small text-white-50">RIF: J-40248906-4 · Taller y Repuestos</div>
                </div>
            </div>
            <h1 class="display-6 fw-bold mb-3">SIGA13 — Control Integral</h1>
            <p class="text-white-50 fs-6 mb-4" style="max-width: 500px;">
                Control operativo unificado para recepción vehicular, diagnóstico técnico, libreta de almacén, inventario bimoneda y auditoría de transacciones.
            </p>

            <div class="s13-telemetry-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-uppercase fw-semibold text-white-50">Estado Operativo Base</span>
                    <span class="badge bg-success-subtle text-success-emphasis">Arquitectura Dual UPTAEB</span>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <div class="s13-metric-pill">
                            <div class="small text-white-50">Bahías Galpón</div>
                            <div class="fs-5 fw-bold">8 + 2</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="s13-metric-pill">
                            <div class="small text-white-50">Repuestos</div>
                            <div class="fs-5 fw-bold">1.653+</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="s13-metric-pill">
                            <div class="small text-white-50">Moneda</div>
                            <div class="fs-5 fw-bold">USD / Bs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="s13-showcase-inner d-flex justify-content-between align-items-center small text-white-50 pt-3 border-top border-white border-opacity-10">
            <span>Calle 40 entre Carreras 17 y 18 · Barquisimeto</span>
            <span>Operación Offline-Ready (100% Local)</span>
        </div>
    </section>

    <!-- Panel Derecho: Formulario de Autenticación -->
    <main class="s13-login-form-pane">
        <div class="s13-login-box">
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill text-bg-dark px-3 py-2">SIGA13</span>
                    <span class="small text-muted fw-semibold">Panel del Taller y Tienda</span>
                </div>
                <h2 class="h3 fw-bold mb-1">Iniciar sesión</h2>
                <p class="text-muted small mb-0">Escribe tu usuario y contraseña para entrar al sistema.</p>
            </div>

            <div id="loginAlert" class="alert d-none" role="alert" aria-live="polite"></div>

            <form id="formLogin" novalidate autocomplete="off">
                <div class="mb-3">
                    <label for="identificador" class="form-label fw-semibold small">Usuario o Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" id="identificador" name="identificador"
                               placeholder="ej. gerente o auto2013c@gmail.com" maxlength="80" required autofocus>
                    </div>
                    <div class="invalid-feedback" id="errIdentificador">Ingresa un usuario o correo válido (3 a 80 caracteres).</div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="••••••••" maxlength="100" required>
                        <button class="btn btn-outline-secondary" type="button" id="btnTogglePass" aria-label="Mostrar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="errPassword">La contraseña debe tener al menos 6 caracteres.</div>
                </div>

                <button type="submit" id="btnLogin" class="btn s13-btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                    <span id="btnLoginText">Iniciar Sesión</span>
                    <span id="btnLoginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <footer class="mt-4 pt-3 border-top small text-muted d-flex justify-content-between">
                <span><i class="bi bi-shield-check me-1"></i>Acceso seguro y privado</span>
                <span>Auto 2013 C.A.</span>
            </footer>
        </div>
    </main>
</div>

<script>window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="module" src="<?= BASE_URL ?>assets/js/Handlers/LoginHandler.js"></script>
</body>
</html>
