<!-- Modal Crear / Editar Rol + Matriz de Permisos -->
<div class="modal fade" id="modalRol" tabindex="-1" aria-labelledby="modalRolTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formRol" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalRolTitulo', 'titulo' => 'Nuevo Rol y Permisos']); ?>
            <div class="modal-body">
                <input type="hidden" id="rol_id" name="id_rol">
                <input type="hidden" id="rol_modo" value="registrar">

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-7">
                        <label for="nombre_rol" class="form-label fw-semibold small">Nombre del rol <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                            <input type="text" id="nombre_rol" name="nombre_rol" class="form-control" maxlength="80"
                                   placeholder="Ej. Cajero de Mostrador, Recepcionista" required>
                            <div class="invalid-feedback">Escribe un nombre claro (3 a 80 caracteres).</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 d-none" id="wrapRolEstado">
                        <label for="rol_estado" class="form-label fw-semibold small">¿Rol activo?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="rol_estado" name="estado" class="form-select">
                                <option value="1">Sí, activo</option>
                                <option value="0">No, suspendido</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="rol_descripcion" class="form-label fw-semibold small">Descripción corta (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <input type="text" id="rol_descripcion" name="descripcion" class="form-control" maxlength="180"
                                   placeholder="Ej. Puede recibir vehículos y emitir presupuestos en taller">
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <h3 class="h6 fw-bold mb-0">Permisos por Área del Sistema</h3>
                        <small class="s13-muted">Marca solo lo que necesita este rol para trabajar sin distracciones.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-sm s13-btn-secondary js-rol-preset" data-preset="todo">
                            <i class="bi bi-check2-all"></i><span>Todo</span>
                        </button>
                        <button type="button" class="btn btn-sm s13-btn-secondary js-rol-preset" data-preset="lectura">
                            <i class="bi bi-eye"></i><span>Solo ver</span>
                        </button>
                        <button type="button" class="btn btn-sm s13-btn-secondary js-rol-preset" data-preset="limpiar">
                            <i class="bi bi-eraser"></i><span>Ninguno</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive border rounded">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Módulo</th>
                                <th class="text-center">Ver</th>
                                <th class="text-center">Registrar</th>
                                <th class="text-center">Editar</th>
                                <th class="text-center">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyPermisosMatriz"></tbody>
                    </table>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarRol', 'textoGuardar' => 'Guardar Rol']); ?>
        </form>
    </div>
</div>
