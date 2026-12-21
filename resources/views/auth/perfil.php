<?php renderBlock('layouts/app_top', ['activePage' => 'Perfil', 'pageTitle' => 'Mi Perfil de Usuario']); ?>

<div class="row g-4">
    <!-- Columna Izquierda: Resumen de Cuenta + Empleado Vinculado + Tema -->
    <div class="col-12 col-lg-5">
        <section class="card border-0 shadow-sm mb-4" aria-label="Resumen de usuario">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold fs-4 text-white"
                         style="width: 56px; height: 56px; background: var(--s13-navy);">
                        <?= e(strtoupper(substr((string) ($perfil['username'] ?? 'US'), 0, 2))) ?>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-0"><?= e($perfil['nombre_completo'] ?? '') ?></h2>
                        <div class="small text-muted">@<?= e($perfil['username'] ?? '') ?> · <span class="badge bg-primary-subtle text-primary"><?= e($perfil['nombre_rol'] ?? '') ?></span></div>
                    </div>
                </div>

                <dl class="row small mb-0">
                    <dt class="col-5 text-muted">Cédula:</dt>
                    <dd class="col-7 mb-2"><?= e($perfil['cedula'] ?? '—') ?></dd>
                    <dt class="col-5 text-muted">Correo:</dt>
                    <dd class="col-7 mb-2"><?= e($perfil['correo'] ?? '—') ?></dd>
                    <dt class="col-5 text-muted">Último acceso:</dt>
                    <dd class="col-7 mb-0"><?= e(formatearFecha($perfil['ultimo_acceso'] ?? null, 'd/m/Y g:i a')) ?></dd>
                </dl>
            </div>
        </section>

        <?php if (!empty($empleado)): ?>
        <section class="card border-0 shadow-sm mb-4" aria-label="Ficha de empleado">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-person-vcard me-2 text-primary"></i>Ficha de Empleado Vinculada
            </div>
            <div class="card-body small">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Cargo oficial:</dt>
                    <dd class="col-7 mb-2 fw-semibold"><?= e($empleado['rol_oficial']) ?></dd>
                    <dt class="col-5 text-muted">Especialidad:</dt>
                    <dd class="col-7 mb-2"><?= e($empleado['especialidad_principal'] ?: 'General') ?></dd>
                    <dt class="col-5 text-muted">Esquema de pago:</dt>
                    <dd class="col-7 mb-0"><?= e(match ($empleado['tipo_pago']) {
                        'gerencia'     => 'Gerencia',
                        '50_porciento' => 'Comisión 50%',
                        default        => 'Sueldo fijo semanal',
                    }) ?></dd>
                </dl>
            </div>
        </section>
        <?php endif; ?>

        <section class="card border-0 shadow-sm" aria-label="Apariencia del sistema">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-palette me-2 text-warning"></i>Apariencia del Sistema
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Elige cómo prefieres ver el sistema o déjalo automático según el modo de tu dispositivo.</p>
                <div class="btn-group w-100" role="group" aria-label="Cambiar tema">
                    <button type="button" class="btn btn-outline-secondary s13-theme-btn" data-theme-value="light">
                        <i class="bi bi-sun me-1"></i>Claro
                    </button>
                    <button type="button" class="btn btn-outline-secondary s13-theme-btn" data-theme-value="dark">
                        <i class="bi bi-moon-stars me-1"></i>Oscuro
                    </button>
                    <button type="button" class="btn btn-outline-secondary s13-theme-btn" data-theme-value="auto">
                        <i class="bi bi-laptop me-1"></i>Sistema
                    </button>
                </div>
            </div>
        </section>
    </div>

    <!-- Columna Derecha: Edición de Datos y Cambio de Contraseña -->
    <div class="col-12 col-lg-7">
        <section class="card border-0 shadow-sm mb-4" aria-label="Actualizar mis datos">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-pencil-square me-2 text-primary"></i>Actualizar Mis Datos
            </div>
            <div class="card-body">
                <form id="formPerfilDatos" novalidate>
                    <div class="mb-3">
                        <label for="perfil_nombre" class="form-label fw-semibold small">Nombre completo *</label>
                        <input type="text" class="form-control" id="perfil_nombre" name="nombre_completo"
                               value="<?= e($perfil['nombre_completo'] ?? '') ?>" maxlength="80" required>
                        <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                    </div>
                    <div class="mb-3">
                        <label for="perfil_correo" class="form-label fw-semibold small">Correo electrónico *</label>
                        <input type="email" class="form-control" id="perfil_correo" name="correo"
                               value="<?= e($perfil['correo'] ?? '') ?>" maxlength="120" required>
                        <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                    </div>
                    <button type="submit" class="btn s13-btn-primary">
                        <i class="bi bi-check2-circle me-1"></i>Guardar Cambios
                    </button>
                </form>
            </div>
        </section>

        <section class="card border-0 shadow-sm" aria-label="Cambiar contraseña">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-shield-lock me-2 text-danger"></i>Cambiar Contraseña
            </div>
            <div class="card-body">
                <form id="formPerfilPassword" novalidate>
                    <div class="mb-3">
                        <label for="pass_actual" class="form-label fw-semibold small">Contraseña actual *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="pass_actual" name="password_actual" maxlength="100" required>
                            <button class="btn btn-outline-secondary s13-toggle-pass" type="button" data-target="#pass_actual" aria-label="Mostrar u ocultar">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">Ingresa tu contraseña actual (mínimo 4 caracteres).</div>
                    </div>
                    <div class="mb-3">
                        <label for="pass_nueva" class="form-label fw-semibold small">Nueva contraseña *</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="pass_nueva" name="password_nueva" maxlength="100" required>
                            <button class="btn btn-outline-secondary s13-toggle-pass" type="button" data-target="#pass_nueva" aria-label="Mostrar u ocultar">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback">La nueva contraseña debe tener entre 4 y 100 caracteres.</div>
                    </div>
                    <button type="submit" class="btn s13-btn-accent">
                        <i class="bi bi-key me-1"></i>Actualizar Contraseña
                    </button>
                </form>
            </div>
        </section>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/PerfilHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
