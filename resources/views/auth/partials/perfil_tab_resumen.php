<!-- Pestaña 1 de Perfil: Resumen y Ficha de Empleado -->
<section class="tab-pane fade show active" id="tabPerfilResumen" role="tabpanel" aria-labelledby="tabBtnResumen">
    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold d-inline-flex align-items-center gap-2"><i class="bi bi-person-badge s13-topbar-icon" aria-hidden="true"></i>Información de Acceso</span>
                    <span class="s13-soft-pill d-inline-flex align-items-center gap-1"><i class="bi bi-lock" aria-hidden="true"></i>Fijo en sistema</span>
                </div>
                <div class="card-body d-flex flex-column gap-3">
                    <div class="s13-locked-field d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="s13-employee-photo" id="usuarioFotoResumenContainer">
                                <?php if ($fotoUsuarioUrl !== ''): ?>
                                    <img src="<?= e($fotoUsuarioUrl) ?>" alt="Foto de cuenta de usuario">
                                <?php else: ?>
                                    <span class="fw-bold small s13-muted"><?= e($iniciales) ?></span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="small s13-muted">Foto de cuenta de usuario</div>
                                <div class="fw-semibold small" id="usuarioFotoEstadoTxt"><?= $fotoUsuarioUrl !== '' ? 'Foto de perfil activa' : 'Usando iniciales' ?></div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm s13-btn-secondary s13-open-foto-modal" data-objetivo="usuario">
                            <i class="bi bi-camera" aria-hidden="true"></i><span>Foto de usuario</span>
                        </button>
                    </div>
                    <div class="s13-locked-field d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small s13-muted">Usuario para entrar</div>
                            <div class="fw-semibold">@<?= e($perfil['username'] ?? '') ?></div>
                        </div>
                        <i class="bi bi-lock s13-muted" title="Asignado por administración" aria-hidden="true"></i>
                    </div>
                    <div class="s13-locked-field d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small s13-muted">Cédula de identidad</div>
                            <div class="fw-semibold s13-tabular"><?= e($perfil['cedula'] ?? '—') ?></div>
                        </div>
                        <i class="bi bi-lock s13-muted" title="Dato oficial no editable" aria-hidden="true"></i>
                    </div>
                    <div class="s13-locked-field">
                        <div class="small s13-muted">Correo actual</div>
                        <div class="fw-semibold" id="perfilResumenCorreo"><?= e($perfil['correo'] ?? '—') ?></div>
                    </div>
                    <div class="s13-locked-field">
                        <div class="small s13-muted">Miembro desde</div>
                        <div class="fw-semibold s13-tabular"><?= e(formatearFecha($perfil['creado_en'] ?? null, 'd/m/Y')) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold d-inline-flex align-items-center gap-2"><i class="bi bi-building-check" style="color: var(--s13-orange);" aria-hidden="true"></i>Ficha de Empleado de Origen</span>
                    <span class="s13-soft-pill d-inline-flex align-items-center gap-1"><i class="bi bi-lock" aria-hidden="true"></i>Solo lectura</span>
                </div>
                <div class="card-body d-flex flex-column gap-3">
                    <?php if (empty($empleado)): ?>
                        <div class="s13-muted small">No se encontró ficha de empleado vinculada.</div>
                    <?php else: ?>
                        <div class="s13-locked-field d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="s13-employee-photo" id="empleadoFotoContainer">
                                    <?php if ($fotoEmpleadoUrl !== ''): ?>
                                        <img src="<?= e($fotoEmpleadoUrl) ?>" alt="Registro facial del empleado">
                                    <?php else: ?>
                                        <i class="bi bi-person-bounding-box fs-3 s13-muted" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="small s13-muted">Registro fotográfico del empleado</div>
                                    <div class="fw-semibold small"><?= $fotoEmpleadoUrl !== '' ? 'Foto facial cargada' : 'Sin foto registrada aún' ?></div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm s13-btn-secondary s13-open-foto-modal" data-objetivo="empleado">
                                <i class="bi bi-camera" aria-hidden="true"></i><span>Foto de empleado</span>
                            </button>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small s13-muted">Nombre en ficha de taller</div>
                            <div class="fw-semibold"><?= e($empleado['nombre_completo']) ?></div>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small s13-muted">Cargo oficial</div>
                            <div class="fw-semibold"><?= e($empleado['rol_oficial']) ?></div>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small s13-muted">Especialidad principal</div>
                            <div class="fw-semibold"><?= e($empleado['especialidad_principal'] ?: 'Mecánica General') ?></div>
                        </div>
                        <div class="s13-locked-field">
                            <div class="small s13-muted">Esquema de pago</div>
                            <div class="fw-semibold"><?= e($esquemaPago) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
