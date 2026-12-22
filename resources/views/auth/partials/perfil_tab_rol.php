<!-- Pestaña 3 de Perfil: Mi Rol y Permisos -->
<section class="tab-pane fade" id="tabPerfilRol" role="tabpanel" aria-labelledby="tabBtnRol">
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h3 class="h6 fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check s13-topbar-icon" aria-hidden="true"></i>
                    <span>Rol Asignado: <?= e($perfil['nombre_rol'] ?? '') ?></span>
                </h3>
                <small class="s13-muted"><?= e($perfil['rol_descripcion'] ?? 'Permisos activos dentro del taller y tienda.') ?></small>
            </div>
            <span class="s13-soft-pill s13-tabular"><?= count($permisos) ?> módulos habilitados</span>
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
                                        <span class="badge s13-badge-success"><i class="bi bi-check2" aria-hidden="true"></i><span>Sí</span></span>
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
