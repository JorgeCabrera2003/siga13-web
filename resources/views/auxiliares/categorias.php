<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_top.php'; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0">Módulo Auxiliar: Categorías de Repuestos y Consumibles</h2>
            <small class="text-muted">IDs generados con nomenclatura <code>CATR...</code> (sin AUTO_INCREMENT)</small>
        </div>
        <div class="d-flex gap-2">
            <input type="search" id="filtroCategoria" class="form-control form-control-sm" placeholder="Buscar categoría..." style="width: 210px;">
            <?php if (!empty($_SESSION['user']['permisos']['CATR']['puede_crear'])): ?>
            <button type="button" id="btnNuevaCategoria" class="btn s13-btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Nueva Categoría
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaCategorias">
                <thead class="table-light">
                    <tr>
                        <th>ID Nomenclatura</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyCategorias">
                    <tr><td colspan="6" class="text-center py-4 text-muted">Cargando categorías...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Registrar / Editar -->
<div class="modal fade" id="modalCategoria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formCategoria" class="modal-content" novalidate>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalCategoriaTitulo">Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id_categoria" name="id_categoria">

                <div class="mb-3">
                    <label for="nombre_categoria" class="form-label fw-semibold small">Nombre de Categoría *</label>
                    <input type="text" class="form-control" id="nombre_categoria" name="nombre_categoria" maxlength="80" required>
                    <div class="invalid-feedback">Usa entre 3 y 80 caracteres válidos (letras, números, guiones o paréntesis).</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tipo" class="form-label fw-semibold small">Tipo *</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="repuesto">Repuesto</option>
                            <option value="consumible">Consumible</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-none" id="wrapEstado">
                        <label for="estado" class="form-label fw-semibold small">Estado</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="descripcion" class="form-label fw-semibold small">Descripción (máx. 180 caracteres)</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="2" maxlength="180"></textarea>
                    <div class="invalid-feedback">Máximo 180 caracteres permitidos.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" id="btnGuardarCategoria" class="btn s13-btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script type="module" src="<?= BASE_URL ?>assets/js/Handlers/CategoriaRepuestoHandler.js"></script>
<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_bottom.php'; ?>
