<?php require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'layouts' . DS . 'app_top.php'; ?>

<section aria-label="Categorías de repuestos y materiales" class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0">Grupos de Repuestos y Materiales</h2>
            <small class="text-muted">Organiza tus piezas y materiales para encontrarlos rápido en el mostrador y el taller.</small>
        </div>
        <div class="d-flex gap-2">
            <input type="search" id="filtroCategoria" class="form-control form-control-sm" placeholder="Buscar por nombre..." aria-label="Buscar grupo" style="width: 210px;">
            <?php if (!empty($_SESSION['user']['permisos']['CATR']['puede_crear'])): ?>
            <button type="button" id="btnNuevaCategoria" class="btn s13-btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Agregar Nuevo Grupo
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablaCategorias">
                <thead class="table-light">
                    <tr>
                        <th>Nombre del Grupo</th>
                        <th>¿Qué es?</th>
                        <th>¿Para qué sirve?</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyCategorias">
                    <tr><td colspan="5" class="text-center py-4 text-muted">Cargando lista...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal sencillo y claro para crear o editar -->
<div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="modalCategoriaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formCategoria" class="modal-content" novalidate>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalCategoriaTitulo">Agregar Grupo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id_categoria" name="id_categoria">

                <div class="mb-3">
                    <label for="nombre_categoria" class="form-label fw-semibold small">Nombre del grupo *</label>
                    <input type="text" class="form-control" id="nombre_categoria" name="nombre_categoria"
                           placeholder="Ej. Frenos, Aceites, Sensores" maxlength="80" required>
                    <div class="invalid-feedback">Escribe un nombre claro de entre 3 y 80 letras o números.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tipo" class="form-label fw-semibold small">¿Qué tipo de artículo agrupa? *</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="repuesto">Repuesto (para vender o instalar)</option>
                            <option value="consumible">Material de uso en taller (ej. silicón, grasa)</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-none" id="wrapEstado">
                        <label for="estado" class="form-label fw-semibold small">¿Sigue en uso?</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="1">Sí, activo</option>
                            <option value="0">No, desactivado</option>
                        </select>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="descripcion" class="form-label fw-semibold small">Nota corta (opcional)</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="2"
                              placeholder="Ej. Pastillas, discos, bombas y ligas de freno" maxlength="180"></textarea>
                    <div class="invalid-feedback">Usa máximo 180 caracteres.</div>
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
