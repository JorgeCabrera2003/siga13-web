<?php renderBlock('layouts/app_top', ['activePage' => 'MarcaModelo', 'pageTitle' => 'Marcas y Modelos de Vehículos']); ?>

<section aria-label="Catálogo de marcas y modelos" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Catálogo de Marcas y Modelos</h2>
            <p class="s13-muted small mb-0">Gestiona las marcas y modelos disponibles al registrar vehículos en el taller.</p>
        </div>

        <?php if (!empty($canCreate)): ?>
        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
            <button type="button" id="btnNuevaMarca" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-tag"></i><span>Nueva Marca</span>
            </button>
            <button type="button" id="btnNuevoModelo" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg"></i><span>Nuevo Modelo</span>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="s13-gallery-toolbar border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <nav class="s13-gallery-tabs" role="tablist" aria-label="Secciones de catálogo vehicular">
            <button type="button" class="s13-gal-tab active" id="tabCatModelos" data-bs-toggle="tab" data-bs-target="#paneCatModelos" role="tab" aria-selected="true">
                <i class="bi bi-car-front"></i>
                <span>Modelos por Marca</span>
                <span class="s13-tab-count" id="cntCatModelos">0</span>
            </button>
            <button type="button" class="s13-gal-tab" id="tabCatMarcas" data-bs-toggle="tab" data-bs-target="#paneCatMarcas" role="tab" aria-selected="false">
                <i class="bi bi-tags"></i>
                <span>Marcas</span>
                <span class="s13-tab-count" id="cntCatMarcas">0</span>
            </button>
        </nav>
    </div>

    <div class="tab-content p-3">
        <!-- Pestaña 1: Modelos -->
        <div class="tab-pane fade show active" id="paneCatModelos" role="tabpanel" aria-labelledby="tabCatModelos">
            <div class="table-responsive">
                <table id="tablaModelosVehiculo" class="table table-hover align-middle mb-0 w-100"
                       data-search-placeholder="Buscar modelo o marca..."
                       data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                       data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                    <thead>
                        <tr>
                            <th>Modelo</th>
                            <th>Marca</th>
                            <th>Estado</th>
                            <th class="text-end">Opciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyModelosVehiculo"></tbody>
                </table>
            </div>
        </div>

        <!-- Pestaña 2: Marcas -->
        <div class="tab-pane fade" id="paneCatMarcas" role="tabpanel" aria-labelledby="tabCatMarcas">
            <div class="table-responsive">
                <table id="tablaMarcasVehiculo" class="table table-hover align-middle mb-0 w-100"
                       data-search-placeholder="Buscar marca..."
                       data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                       data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                    <thead>
                        <tr>
                            <th>Marca</th>
                            <th>Modelos</th>
                            <th>Estado</th>
                            <th class="text-end">Opciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyMarcasVehiculo"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Marca -->
<div class="modal fade" id="modalMarcaVehiculo" tabindex="-1" aria-labelledby="modalMarcaVehiculoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <form id="formMarcaVehiculo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalMarcaVehiculoTitulo', 'titulo' => 'Registrar Marca']); ?>
            <div class="modal-body">
                <input type="hidden" id="mv_id_marca" name="id_marca">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="mv_nombre_marca" class="form-label fw-semibold small">Nombre de la marca <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <input type="text" id="mv_nombre_marca" name="nombre_marca" class="form-control" maxlength="50" required placeholder="Ej. Toyota, Chevrolet, Ford">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                    <div class="col-12 d-none" id="wrapMvEstado">
                        <label for="mv_estado" class="form-label fw-semibold small">¿Marca activa?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="mv_estado" name="estado" class="form-select">
                                <option value="1">Sí, disponible en listas</option>
                                <option value="0">No, desactivada</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarMarcaVeh', 'textoGuardar' => 'Guardar Marca']); ?>
        </form>
    </div>
</div>

<!-- Modal Modelo -->
<div class="modal fade" id="modalModeloVehiculo" tabindex="-1" aria-labelledby="modalModeloVehiculoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formModeloVehiculo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalModeloVehiculoTitulo', 'titulo' => 'Registrar Modelo']); ?>
            <div class="modal-body">
                <input type="hidden" id="modv_id_modelo" name="id_modelo">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="modv_id_marca" class="form-label fw-semibold small">Marca del vehículo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="modv_id_marca" name="id_marca" class="form-select" required>
                                <option value="">Selecciona una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona la marca a la que pertenece este modelo.</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="modv_nombre_modelo" class="form-label fw-semibold small">Nombre del modelo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                            <input type="text" id="modv_nombre_modelo" name="nombre_modelo" class="form-control" maxlength="60" required placeholder="Ej. Corolla, Fiesta, Aveo">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                    <div class="col-12 d-none" id="wrapModvEstado">
                        <label for="modv_estado" class="form-label fw-semibold small">¿Modelo activo?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on" aria-hidden="true"></i></span>
                            <select id="modv_estado" name="estado" class="form-select">
                                <option value="1">Sí, disponible en listas</option>
                                <option value="0">No, desactivado</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarModeloVeh', 'textoGuardar' => 'Guardar Modelo']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/MarcaModeloHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
