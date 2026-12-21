<?php
renderBlock('layouts/app_top', ['activePage' => 'Perfil', 'pageTitle' => 'Mi Perfil de Usuario']);

$iniciales = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) ($perfil['username'] ?? 'US')) ?: 'US', 0, 2));
$fotoUsuarioUrl = !empty($perfil['foto_url']) ? (BASE_URL . ltrim((string) $perfil['foto_url'], '/')) : '';
$fotoEmpleadoUrl = !empty($empleado['foto_url']) ? (BASE_URL . ltrim((string) $empleado['foto_url'], '/')) : '';
$esActivo = (int) ($perfil['estado'] ?? 1) === 1;
$esquemaPago = match ($empleado['tipo_pago'] ?? '') {
    'gerencia'     => 'Gerencia',
    '50_porciento' => 'Comisión 50% por servicio',
    'sueldo_fijo'  => 'Sueldo fijo semanal',
    default        => 'No especificado',
};
?>

<!-- Tarjeta Portada Social + Pestañas Especializadas -->
<section class="card border-0 shadow-sm mb-4 s13-fade-in" aria-label="Portada de perfil">
    <div class="s13-profile-cover"></div>
    <div class="card-body pt-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <div class="d-flex flex-wrap align-items-end gap-3">
                <div class="s13-profile-avatar-wrap">
                    <div class="s13-profile-avatar" id="perfilAvatarContainer" data-iniciales="<?= e($iniciales) ?>">
                        <?php if ($fotoUsuarioUrl !== ''): ?>
                            <img src="<?= e($fotoUsuarioUrl) ?>" alt="Foto de perfil">
                        <?php else: ?>
                            <?= e($iniciales) ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="s13-avatar-cam-btn s13-open-foto-modal" data-objetivo="ambos"
                            title="Cambiar foto de perfil" aria-label="Cambiar foto de perfil">
                        <i class="bi bi-camera-fill"></i>
                    </button>
                </div>
                <div class="pt-2">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <h2 class="h4 fw-bold mb-0" id="perfilHeroNombre"><?= e($perfil['nombre_completo'] ?? '') ?></h2>
                        <span class="badge <?= $esActivo ? 's13-badge-success' : 's13-badge-warning' ?>">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.48rem; vertical-align: middle;"></i>
                            <?= $esActivo ? 'Cuenta Activa' : 'Inactiva' ?>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">
                        <span><i class="bi bi-at"></i><?= e($perfil['username'] ?? '') ?></span>
                        <span><i class="bi bi-briefcase me-1 text-primary"></i><?= e($empleado['rol_oficial'] ?? ($perfil['nombre_rol'] ?? '')) ?></span>
                        <span><i class="bi bi-person-vcard me-1"></i>Cédula: <?= e($perfil['cedula'] ?? '—') ?></span>
                        <span><i class="bi bi-clock me-1"></i>Último acceso: <?= e(formatearFecha($perfil['ultimo_acceso'] ?? null, 'd/m/Y g:i a')) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navegación por Pestañas -->
        <nav class="s13-profile-tabs" id="perfilTabs" role="tablist" aria-label="Secciones de mi perfil">
            <button class="s13-profile-tab-btn active" id="tabBtnResumen" data-bs-toggle="tab" data-bs-target="#tabPerfilResumen" type="button" role="tab" aria-selected="true">
                <i class="bi bi-person-vcard"></i><span>Resumen y Empleado</span>
            </button>
            <button class="s13-profile-tab-btn" id="tabBtnDatos" data-bs-toggle="tab" data-bs-target="#tabPerfilDatos" type="button" role="tab" aria-selected="false">
                <i class="bi bi-pencil-square"></i><span>Editar Datos</span>
            </button>
            <button class="s13-profile-tab-btn" id="tabBtnRol" data-bs-toggle="tab" data-bs-target="#tabPerfilRol" type="button" role="tab" aria-selected="false">
                <i class="bi bi-shield-check"></i><span>Mi Rol y Permisos</span>
            </button>
            <button class="s13-profile-tab-btn" id="tabBtnSeguridad" data-bs-toggle="tab" data-bs-target="#tabPerfilSeguridad" type="button" role="tab" aria-selected="false">
                <i class="bi bi-key"></i><span>Seguridad</span>
            </button>
            <button class="s13-profile-tab-btn" id="tabBtnApariencia" data-bs-toggle="tab" data-bs-target="#tabPerfilApariencia" type="button" role="tab" aria-selected="false">
                <i class="bi bi-palette"></i><span>Apariencia</span>
            </button>
        </nav>
    </div>
</section>

<!-- Contenido de Pestañas -->
<div class="tab-content s13-fade-in" id="perfilTabContent">
    <!-- 1. RESUMEN Y FICHA DE EMPLEADO (SOLO LECTURA) -->
    <section class="tab-pane fade show active" id="tabPerfilResumen" role="tabpanel" aria-labelledby="tabBtnResumen">
        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>Información de Acceso</span>
                        <span class="s13-soft-pill"><i class="bi bi-lock me-1"></i>Fijo en sistema</span>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div class="s13-locked-field d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="s13-employee-photo" id="usuarioFotoResumenContainer">
                                    <?php if ($fotoUsuarioUrl !== ''): ?>
                                        <img src="<?= e($fotoUsuarioUrl) ?>" alt="Foto de cuenta de usuario">
                                    <?php else: ?>
                                        <span class="fw-bold small text-muted"><?= e($iniciales) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="small text-muted">Foto de cuenta de usuario</div>
                                    <div class="fw-semibold small" id="usuarioFotoEstadoTxt"><?= $fotoUsuarioUrl !== '' ? 'Foto de perfil activa' : 'Usando iniciales' ?></div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm s13-btn-secondary s13-open-foto-modal" data-objetivo="usuario">
                                <i class="bi bi-camera"></i><span>Foto de usuario</span>
                            </button>
                        </div>
                        <div class="s13-locked-field d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Usuario para entrar</div>
                                <div class="fw-semibold">@<?= e($perfil['username'] ?? '') ?></div>
                            </div>
                            <i class="bi bi-lock text-muted" title="Asignado por administración"></i>
                        </div>
                        <div class="s13-locked-field d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">Cédula de identidad</div>
                                <div class="fw-semibold"><?= e($perfil['cedula'] ?? '—') ?></div>
                            </div>
                            <i class="bi bi-lock text-muted" title="Dato oficial no editable"></i>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small text-muted">Correo actual</div>
                            <div class="fw-semibold" id="perfilResumenCorreo"><?= e($perfil['correo'] ?? '—') ?></div>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small text-muted">Miembro desde</div>
                            <div class="fw-semibold"><?= e(formatearFecha($perfil['creado_en'] ?? null, 'd/m/Y')) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="bi bi-building-check me-2 text-warning"></i>Ficha de Empleado de Origen</span>
                        <span class="s13-soft-pill"><i class="bi bi-lock me-1"></i>Solo lectura</span>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <?php if (empty($empleado)): ?>
                            <div class="text-muted small">No se encontró ficha de empleado vinculada.</div>
                        <?php else: ?>
                            <div class="s13-locked-field d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="s13-employee-photo" id="empleadoFotoContainer">
                                        <?php if ($fotoEmpleadoUrl !== ''): ?>
                                            <img src="<?= e($fotoEmpleadoUrl) ?>" alt="Registro facial del empleado">
                                        <?php else: ?>
                                            <i class="bi bi-person-bounding-box fs-3 text-muted"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="small text-muted">Registro fotográfico del empleado</div>
                                        <div class="fw-semibold small"><?= $fotoEmpleadoUrl !== '' ? 'Foto facial cargada' : 'Sin foto registrada aún' ?></div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm s13-btn-secondary s13-open-foto-modal" data-objetivo="empleado">
                                    <i class="bi bi-camera"></i><span>Foto de empleado</span>
                                </button>
                            </div>
                            <div class="s13-locked-field">
                                <div class="small text-muted">Nombre en ficha de taller</div>
                                <div class="fw-semibold"><?= e($empleado['nombre_completo']) ?></div>
                            </div>
                            <div class="s13-locked-field">
                                <div class="small text-muted">Cargo oficial</div>
                                <div class="fw-semibold"><?= e($empleado['rol_oficial']) ?></div>
                            </div>
                            <div class="s13-locked-field">
                                <div class="small text-muted">Especialidad principal</div>
                                <div class="fw-semibold"><?= e($empleado['especialidad_principal'] ?: 'Mecánica General') ?></div>
                            </div>
                            <div class="s13-locked-field">
                                <div class="small text-muted">Esquema de pago</div>
                                <div class="fw-semibold"><?= e($esquemaPago) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. EDITAR DATOS PERSONALES -->
    <section class="tab-pane fade" id="tabPerfilDatos" role="tabpanel" aria-labelledby="tabBtnDatos">
        <div class="card border-0 shadow-sm">
            <div class="card-header">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Actualizar Datos Editables</h3>
                <small class="text-muted">Solo puedes cambiar tu nombre visible y correo. Datos oficiales como cédula y usuario permanecen bloqueados.</small>
            </div>
            <div class="card-body">
                <form id="formPerfilDatos" novalidate>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small text-muted">Cédula (solo lectura)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" value="<?= e($perfil['cedula'] ?? '') ?>" disabled readonly>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small text-muted">Usuario (solo lectura)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-at" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" value="@<?= e($perfil['username'] ?? '') ?>" disabled readonly>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="perfil_nombre" class="form-label fw-semibold small">Nombre completo <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" id="perfil_nombre" name="nombre_completo"
                                       value="<?= e($perfil['nombre_completo'] ?? '') ?>" maxlength="80" required>
                                <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="perfil_correo" class="form-label fw-semibold small">Correo electrónico <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                <input type="email" class="form-control" id="perfil_correo" name="correo"
                                       value="<?= e($perfil['correo'] ?? '') ?>" maxlength="120" required>
                                <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btnGuardarPerfilDatos" class="btn s13-btn-primary">
                        <i class="bi bi-check2-circle"></i>
                        <span>Guardar Cambios</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 3. MI ROL Y PERMISOS -->
    <section class="tab-pane fade" id="tabPerfilRol" role="tabpanel" aria-labelledby="tabBtnRol">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h3 class="h6 fw-bold mb-0"><i class="bi bi-shield-check me-2 text-primary"></i>Rol Asignado: <?= e($perfil['nombre_rol'] ?? '') ?></h3>
                    <small class="text-muted"><?= e($perfil['rol_descripcion'] ?? 'Permisos activos dentro del taller y tienda.') ?></small>
                </div>
                <span class="s13-soft-pill"><?= count($permisos) ?> módulos habilitados</span>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Módulo</th>
                                <th class="text-center">Consultar</th>
                                <th class="text-center">Registrar</th>
                                <th class="text-center">Editar</th>
                                <th class="text-center">Papelera / Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($permisos as $p): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($p['nombre'] ?? '') ?></td>
                                <?php foreach (['puede_ver', 'puede_crear', 'puede_editar', 'puede_eliminar'] as $k): ?>
                                    <td class="text-center">
                                        <?php if (!empty($p[$k])): ?>
                                            <span class="badge s13-badge-success"><i class="bi bi-check2 me-1"></i>Sí</span>
                                        <?php else: ?>
                                            <span class="s13-soft-pill">No</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SEGURIDAD (CAMBIO DE CONTRASEÑA) -->
    <section class="tab-pane fade" id="tabPerfilSeguridad" role="tabpanel" aria-labelledby="tabBtnSeguridad">
        <div class="card border-0 shadow-sm">
            <div class="card-header">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-key me-2 text-danger"></i>Cambiar Contraseña de Acceso</h3>
                <small class="text-muted">Usa el botón del ojo para verificar lo que escribes antes de guardar tu nueva clave.</small>
            </div>
            <div class="card-body">
                <form id="formPerfilPassword" novalidate>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-lg-4">
                            <label for="pass_actual" class="form-label fw-semibold small">Contraseña actual <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-key" aria-hidden="true"></i></span>
                                <input type="password" class="form-control" id="pass_actual" name="password_actual" placeholder="Tu clave actual" maxlength="100" required>
                                <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_actual" aria-label="Mostrar u ocultar contraseña actual">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Ingresa tu contraseña actual (mínimo 4 caracteres).</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label for="pass_nueva" class="form-label fw-semibold small">Nueva contraseña <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                                <input type="password" class="form-control" id="pass_nueva" name="password_nueva" placeholder="Mínimo 4 caracteres" maxlength="100" required>
                                <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_nueva" aria-label="Mostrar u ocultar nueva contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Debe tener entre 4 y 100 caracteres.</div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label for="pass_confirmar" class="form-label fw-semibold small">Rectificar nueva contraseña <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                                <input type="password" class="form-control" id="pass_confirmar" name="password_confirmar" placeholder="Repite la nueva clave" maxlength="100" required>
                                <button class="btn s13-btn-secondary s13-toggle-pass" type="button" data-target="#pass_confirmar" aria-label="Mostrar u ocultar confirmación">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback">Las contraseñas nuevas no coinciden.</div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btnGuardarPassword" class="btn s13-btn-accent">
                        <i class="bi bi-shield-lock"></i>
                        <span>Actualizar Contraseña</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 5. APARIENCIA -->
    <section class="tab-pane fade" id="tabPerfilApariencia" role="tabpanel" aria-labelledby="tabBtnApariencia">
        <div class="card border-0 shadow-sm">
            <div class="card-header">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-palette me-2 text-warning"></i>Tema Visual del Sistema</h3>
                <small class="text-muted">Elige cómo prefieres trabajar en el taller o deja que el sistema se adapte a tu dispositivo.</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="light">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="d-flex align-items-center gap-2 fw-bold">
                                    <i class="bi bi-sun text-warning"></i><span>Modo Claro</span>
                                </div>
                                <span class="s13-theme-status"></span>
                            </div>
                            <div class="small text-muted">Ideal para talleres con mucha iluminación natural durante el día.</div>
                        </button>
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="dark">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="d-flex align-items-center gap-2 fw-bold">
                                    <i class="bi bi-moon-stars text-primary"></i><span>Modo Oscuro</span>
                                </div>
                                <span class="s13-theme-status"></span>
                            </div>
                            <div class="small text-muted">Descansa la vista con tonos oscuros neutros en jornadas largas.</div>
                        </button>
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="auto">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <div class="d-flex align-items-center gap-2 fw-bold">
                                    <i class="bi bi-laptop text-success"></i><span>Automático (Sistema)</span>
                                </div>
                                <span class="s13-theme-status"></span>
                            </div>
                            <div class="small text-muted">Cambia solo según la configuración de tu Windows o teléfono.</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal para subir o cambiar foto de Usuario / Empleado -->
<div class="modal fade" id="modalFotoPerfil" tabindex="-1" aria-labelledby="modalFotoPerfilTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <form id="formFotoPerfil" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalFotoPerfilTitulo',
                'titulo'   => 'Actualizar Foto de Perfil',
            ]); ?>
            <div class="modal-body text-center">
                <div class="s13-photo-preview mb-3 mx-auto" id="fotoPreviewBox">
                    <?php if ($fotoUsuarioUrl !== ''): ?>
                        <img src="<?= e($fotoUsuarioUrl) ?>" alt="Vista previa">
                    <?php else: ?>
                        <i class="bi bi-person-bounding-box fs-1 text-muted"></i>
                    <?php endif; ?>
                </div>

                <div class="text-start mb-3">
                    <label for="inpFotoArchivo" class="form-label fw-semibold small">Seleccionar fotografía <span class="s13-req">*</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-image" aria-hidden="true"></i></span>
                        <input type="file" class="form-control" id="inpFotoArchivo" name="foto" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="form-text">Formatos JPG, PNG o WebP (máximo 2 MB). Sirve como registro visual en el sistema.</div>
                </div>

                <div class="text-start">
                    <label for="inpFotoObjetivo" class="form-label fw-semibold small">¿Dónde guardar esta foto?</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-bounding-box" aria-hidden="true"></i></span>
                        <select class="form-select" id="inpFotoObjetivo" name="objetivo">
                            <option value="ambos">Usuario y Ficha de Empleado (Recomendado)</option>
                            <option value="usuario">Solo en mi cuenta de usuario</option>
                            <option value="empleado">Solo en mi ficha de empleado</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between gap-2">
                <button type="button" id="btnQuitarFoto" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft <?= ($fotoUsuarioUrl === '' && $fotoEmpleadoUrl === '') ? 'd-none' : '' ?>">
                    <i class="bi bi-trash3"></i><span>Quitar foto</span>
                </button>
                <div class="d-flex gap-2 ms-auto">
                    <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i><span>Cancelar</span>
                    </button>
                    <button type="submit" id="btnSubirFoto" class="btn s13-btn-primary">
                        <i class="bi bi-upload"></i><span class="s13-btn-label">Subir Foto</span>
                        <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/PerfilHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
