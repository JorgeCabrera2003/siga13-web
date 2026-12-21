<?php renderBlock('layouts/app_top', ['activePage' => 'Usuario', 'pageTitle' => 'Usuarios del Sistema']); ?>

<section aria-label="Usuarios del sistema vinculados a empleados" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'            => 'Usuarios y Cuentas de Acceso',
        'subtitulo'         => 'Todo usuario nace de un empleado registrado en el taller; asigna su rol o restablece su clave.',
        'filtroId'          => 'filtroUsuario',
        'filtroPlaceholder' => 'Buscar empleado, usuario o rol...',
        'puedeCrear'        => $canCreate ?? false,
        'btnNuevoId'        => 'btnNuevoUsuario',
        'btnNuevoTexto'     => 'Nuevo Usuario',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaUsuarios" class="table table-hover align-middle mb-0 w-100"
                   data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                   data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>"
                   data-self-id="<?= e((string) (usuarioActual()['id_usuario'] ?? '')) ?>">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Cuenta de Acceso</th>
                        <th>Rol</th>
                        <th>Última Entrada</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyUsuarios"></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Crear / Editar Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="modalUsuarioTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 640px;">
        <form id="formUsuario" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalUsuarioTitulo', 'titulo' => 'Registrar Usuario']); ?>
            <div class="modal-body">
                <input type="hidden" id="usu_id" name="id_usuario">
                <input type="hidden" id="usu_modo" value="registrar">

                <div class="row g-3">
                    <div class="col-12" id="wrapUsuTrabajador">
                        <label for="usu_trabajador" class="form-label fw-semibold small">Empleado del taller <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                            <select id="usu_trabajador" name="id_trabajador" class="form-select" required>
                                <option value="">Selecciona un empleado disponible...</option>
                            </select>
                        </div>
                        <div class="form-text small" id="usuTrabInfo">Solo aparecen empleados activos que aún no tienen cuenta de acceso.</div>
                    </div>

                    <div class="col-12 d-none" id="wrapUsuFichaFija">
                        <div class="p-3 rounded border">
                            <div class="small s13-muted">Empleado vinculado (ficha fija)</div>
                            <div class="fw-bold" id="usuFichaNombre">—</div>
                            <div class="small s13-muted" id="usuFichaDetalle">—</div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_nombre" class="form-label fw-semibold small">Nombre visible <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                            <input type="text" id="usu_nombre" name="nombre_completo" class="form-control" maxlength="80"
                                   placeholder="Nombre completo en sistema" required>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_rol" class="form-label fw-semibold small">Rol asignado <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                            <select id="usu_rol" name="id_rol" class="form-select" required>
                                <option value="">Selecciona un rol...</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_username" class="form-label fw-semibold small">Usuario para entrar <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-at" aria-hidden="true"></i></span>
                            <input type="text" id="usu_username" name="username" class="form-control" maxlength="50"
                                   placeholder="Ej. jperez o cajero1" required>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_correo" class="form-label fw-semibold small">Correo electrónico <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                            <input type="email" id="usu_correo" name="correo" class="form-control" maxlength="120"
                                   placeholder="nombre@auto2013.local" required>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_password" class="form-label fw-semibold small" id="lblUsuPassword">Contraseña <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-key" aria-hidden="true"></i></span>
                            <input type="password" id="usu_password" class="form-control" minlength="4" maxlength="100"
                                   placeholder="Mínimo 4 caracteres">
                            <button type="button" class="btn s13-btn-secondary js-toggle-pass" data-target="#usu_password" aria-label="Mostrar u ocultar clave">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label for="usu_password_conf" class="form-label fw-semibold small" id="lblUsuPasswordConf">Confirmar contraseña <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                            <input type="password" id="usu_password_conf" class="form-control" minlength="4" maxlength="100"
                                   placeholder="Repite la contraseña">
                            <button type="button" class="btn s13-btn-secondary js-toggle-pass" data-target="#usu_password_conf" aria-label="Mostrar u ocultar confirmación">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 d-none" id="wrapUsuEstado">
                        <label for="usu_estado" class="form-label fw-semibold small">Estado de la cuenta</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="usu_estado" name="estado" class="form-select">
                                <option value="1">Activa (puede entrar al sistema)</option>
                                <option value="0">Suspendida (acceso bloqueado)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarUsuario', 'textoGuardar' => 'Guardar Usuario']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/UsuarioHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
