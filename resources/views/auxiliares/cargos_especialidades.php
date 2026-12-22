<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'CargoEspecialidad', 'pageTitle' => $pageTitle ?? 'Cargos y Especialidades']); ?>

<section aria-label="Catálogo de cargos y especialidades" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Cargos y Especialidades del Personal</h2>
            <p class="s13-muted small mb-0">Administra los cargos oficiales y especialidades técnicas disponibles en Trabajadores y Puestos del Galpón.</p>
        </div>

        <?php if (!empty($canCreate)): ?>
        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
            <button type="button" id="btnNuevoCargo" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-person-badge" aria-hidden="true"></i><span>Nuevo Cargo</span>
            </button>
            <button type="button" id="btnNuevaEspecialidad" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg" aria-hidden="true"></i><span>Nueva Especialidad</span>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <div class="s13-gallery-toolbar border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <nav class="s13-gallery-tabs" role="tablist" aria-label="Secciones de cargos y especialidades">
            <button type="button" class="s13-gal-tab active" id="tabCatEsp" data-bs-toggle="tab" data-bs-target="#paneCatEsp" role="tab" aria-selected="true">
                <i class="bi bi-tools" aria-hidden="true"></i>
                <span>Especialidades Técnicas</span>
                <span class="s13-tab-count" id="cntCatEsp">0</span>
            </button>
            <button type="button" class="s13-gal-tab" id="tabCatCargos" data-bs-toggle="tab" data-bs-target="#paneCatCargos" role="tab" aria-selected="false">
                <i class="bi bi-diagram-3" aria-hidden="true"></i>
                <span>Cargos del Taller</span>
                <span class="s13-tab-count" id="cntCatCargos">0</span>
            </button>
        </nav>
    </div>

    <div class="tab-content p-3">
        <!-- Pestaña 1: Especialidades -->
        <div class="tab-pane fade show active" id="paneCatEsp" role="tabpanel" aria-labelledby="tabCatEsp">
            <div class="table-responsive">
                <table id="tablaEspecialidadesTrabajador" class="table table-hover align-middle mb-0 w-100"
                       data-search-placeholder="Buscar especialidad técnica o descripción..."
                       data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                       data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                    <thead>
                        <tr>
                            <th>Especialidad</th>
                            <th>Personal</th>
                            <th>Estado</th>
                            <th class="text-end">Opciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyEspecialidadesTrabajador">
                        <tr><td colspan="4" class="text-center py-4 s13-muted">Cargando especialidades...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pestaña 2: Cargos -->
        <div class="tab-pane fade" id="paneCatCargos" role="tabpanel" aria-labelledby="tabCatCargos">
            <div class="table-responsive">
                <table id="tablaCargosTrabajador" class="table table-hover align-middle mb-0 w-100"
                       data-search-placeholder="Buscar cargo u ocupación..."
                       data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                       data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                    <thead>
                        <tr>
                            <th>Cargo Oficial</th>
                            <th>Área Operativa</th>
                            <th>Personal</th>
                            <th>Estado</th>
                            <th class="text-end">Opciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyCargosTrabajador">
                        <tr><td colspan="5" class="text-center py-4 s13-muted">Cargando cargos...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php
renderModal('auxiliares/cargo_trabajador');
renderModal('auxiliares/especialidad_trabajador');
?>

<script type="module" src="<?= assetUrl('js/Handlers/CargoEspecialidadHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
