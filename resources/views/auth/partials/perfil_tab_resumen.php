<!-- Pestaña 1 de Perfil: Resumen y Ficha de Empleado -->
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
