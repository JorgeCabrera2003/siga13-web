<!-- Portada Social de Perfil + Navegación por Pestañas -->
<section class="card mb-4 s13-fade-in" aria-label="Portada de perfil">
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
                            <i class="bi bi-circle-fill" style="font-size: 0.48rem;" aria-hidden="true"></i>
                            <span><?= $esActivo ? 'Cuenta Activa' : 'Inactiva' ?></span>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 small s13-muted">
                        <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-at" aria-hidden="true"></i><?= e($perfil['username'] ?? '') ?></span>
                        <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-briefcase s13-topbar-icon" aria-hidden="true"></i><?= e($empleado['rol_oficial'] ?? ($perfil['nombre_rol'] ?? '')) ?></span>
                        <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-person-vcard" aria-hidden="true"></i>Cédula: <?= e($perfil['cedula'] ?? '—') ?></span>
                        <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-clock" aria-hidden="true"></i>Último acceso: <?= e(formatearFecha($perfil['ultimo_acceso'] ?? null, 'd/m/Y g:i a')) ?></span>
                    </div>
                </div>
            </div>
        </div>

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
