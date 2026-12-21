<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'CategoriaRepuesto', 'pageTitle' => $pageTitle ?? 'Grupos de Repuestos']); ?>

<section aria-label="Categorías de repuestos y materiales" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'            => 'Grupos de Repuestos y Materiales',
        'subtitulo'         => 'Organiza tus piezas y materiales para encontrarlos rápido en el mostrador y el taller.',
        'filtroId'          => 'filtroCategoria',
        'filtroPlaceholder' => 'Buscar por nombre, tipo o nota...',
        'puedeCrear'        => tienePermiso('CATR', 'puede_crear'),
        'btnNuevoId'        => 'btnNuevaCategoria',
        'btnNuevoTexto'     => 'Nuevo Grupo',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaCategorias">
                <thead>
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

<!-- Modal adaptativo para agregar o editar grupo -->
<div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="modalCategoriaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
        <form id="formCategoria" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalCategoriaTitulo',
                'titulo'   => 'Agregar Grupo',
            ]); ?>
            <div class="modal-body">
                <input type="hidden" id="id_categoria" name="id_categoria">

                <div class="mb-3">
                    <label for="nombre_categoria" class="form-label fw-semibold small">Nombre del grupo <span class="s13-req">*</span></label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                        <input type="text" class="form-control" id="nombre_categoria" name="nombre_categoria"
                               placeholder="Ej. Frenos, Aceites, Sensores" maxlength="80" required>
                        <div class="invalid-feedback">Escribe un nombre claro de entre 3 y 80 letras o números.</div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12" id="wrapTipo">
                        <label for="tipo" class="form-label fw-semibold small">¿Qué tipo de artículo agrupa? <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-boxes" aria-hidden="true"></i></span>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="repuesto">Repuesto (para venta o instalación)</option>
                                <option value="consumible">Material de taller (silicón, grasa, teipe)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-5 d-none" id="wrapEstado">
                        <label for="estado" class="form-label fw-semibold small">¿Sigue en uso?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select class="form-select" id="estado" name="estado">
                                <option value="1">Sí, activo</option>
                                <option value="0">No, desactivado</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-1">
                    <label for="descripcion" class="form-label fw-semibold small">Nota corta (opcional)</label>
                    <div class="input-group has-validation s13-input-group-top">
                        <span class="input-group-text"><i class="bi bi-text-left" aria-hidden="true"></i></span>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="2"
                                  placeholder="Ej. Pastillas, discos, bombas y ligas de freno" maxlength="180"></textarea>
                        <div class="invalid-feedback">Usa máximo 180 caracteres.</div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', [
                'btnGuardarId' => 'btnGuardarCategoria',
                'textoGuardar' => 'Guardar Grupo',
            ]); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/CategoriaRepuestoHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
