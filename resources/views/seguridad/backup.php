<?php renderBlock('layouts/app_top', ['activePage' => 'Backup', 'pageTitle' => 'Respaldos del Sistema']); ?>

<section aria-label="Resumen de respaldos" class="row g-2 mb-3 s13-stagger">
    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini h-100" id="kpiBkUltimoCard" data-bs-toggle="tooltip" title="Copia más reciente verificada">
            <span class="s13-kpi-icon royal"><i class="bi bi-cloud-check"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Último Respaldo</div>
                <div class="s13-kpi-mini-val text-truncate" id="kpiBkUltimo">Sin respaldos aún</div>
                <div class="s13-kpi-mini-sub text-truncate" id="kpiBkEstadoTxt">Recomendado crear uno hoy</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini success h-100">
            <span class="s13-kpi-icon success"><i class="bi bi-archive"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Copias Guardadas</div>
                <div class="s13-kpi-mini-val s13-tabular">
                    <span id="kpiBkTotal">0</span> <span class="fw-normal s13-kpi-mini-sub" id="kpiBkPesoTotal">· 0 KB en disco</span>
                </div>
            </div>
        </div>
    </article>

    <article class="col-12 col-md-4">
        <div class="s13-kpi-mini accent h-100" data-bs-toggle="tooltip" title="Incluye datos del taller, usuarios y fotos subidas">
            <span class="s13-kpi-icon orange"><i class="bi bi-shield-check"></i></span>
            <div class="min-width-0">
                <div class="s13-kpi-mini-label">Cobertura Segura</div>
                <div class="s13-kpi-mini-val" id="kpiBkIntegridad">0 verificadas</div>
            </div>
        </div>
    </article>
</section>

<section aria-label="Copias de seguridad del taller" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Copias de Seguridad y Restauración</h2>
            <p class="s13-muted small mb-0">Descarga tus respaldos para guardarlos fuera del equipo o restaura un punto seguro cuando lo necesites.</p>
        </div>

        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
            <div class="input-group s13-search-group s13-search-group-compact">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroBackup" class="form-control"
                       placeholder="Buscar fecha o nota..." aria-label="Buscar respaldo" autocomplete="off">
            </div>

            <?php if (!empty($canCreate)): ?>
            <button type="button" id="btnSubirBackup" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-upload"></i><span>Subir Copia</span>
            </button>
            <button type="button" id="btnCrearBackup" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg"></i><span>Crear Respaldo</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($canDelete)): ?>
    <div class="px-4 py-2 border-bottom d-none justify-content-between align-items-center gap-2 flex-wrap"
         id="barLimpiarBackups" style="border-color: var(--s13-border) !important;">
        <span class="small s13-muted"><i class="bi bi-info-circle me-1"></i>Tienes más de 5 copias guardadas. Puedes depurar las más antiguas para liberar espacio.</span>
        <button type="button" id="btnLimpiarBackups" class="btn btn-sm s13-btn-secondary">
            <i class="bi bi-broom"></i><span>Conservar solo últimas 5</span>
        </button>
    </div>
    <?php endif; ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaBackups" class="table table-hover align-middle mb-0 w-100"
                   data-can-create="<?= !empty($canCreate) ? '1' : '0' ?>"
                   data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                   data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Fecha y Nota</th>
                        <th>Contenido</th>
                        <th>Tamaño</th>
                        <th>Autor</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyBackups"></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Crear Respaldo (Simple y Claro) -->
<div class="modal fade" id="modalCrearBackup" tabindex="-1" aria-labelledby="modalCrearBackupTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <form id="formCrearBackup" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalCrearBackupTitulo', 'titulo' => 'Crear Respaldo Ahora']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="bk_alcance" class="form-label fw-semibold small">¿Qué deseas respaldar? <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-layers" aria-hidden="true"></i></span>
                            <select id="bk_alcance" name="alcance" class="form-select" required>
                                <option value="completo">Respaldo Completo (Taller + Usuarios y Seguridad)</option>
                                <option value="sistema">Solo Datos del Taller (Bahías, Tasas, Categorías y Órdenes)</option>
                                <option value="seguridad">Solo Seguridad (Roles, Usuarios y Bitácora)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch p-3 rounded border d-flex align-items-center justify-content-between gap-3 m-0">
                            <div>
                                <label class="form-check-label fw-semibold small d-block" for="bk_media">Incluir fotos del taller y perfiles</label>
                                <small class="s13-muted">Conserva logos, fotos de empleados y galería en el mismo paquete.</small>
                            </div>
                            <input class="form-check-input ms-0 flex-shrink-0" type="checkbox" role="switch" id="bk_media" checked style="width: 2.6rem; height: 1.35rem;">
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="bk_nota" class="form-label fw-semibold small">Nota o motivo breve (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <input type="text" id="bk_nota" name="nota" class="form-control" maxlength="180"
                                   placeholder="Ej. Cierre de semana o antes de cambiar tarifas">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnConfirmarCrearBackup', 'textoGuardar' => 'Generar Respaldo']); ?>
        </form>
    </div>
</div>

<!-- Modal Subir Respaldo Externo (.zip) -->
<div class="modal fade" id="modalSubirBackup" tabindex="-1" aria-labelledby="modalSubirBackupTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <form id="formSubirBackup" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalSubirBackupTitulo', 'titulo' => 'Cargar Copia Externa (.zip)']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="bk_archivo_zip" class="form-label fw-semibold small">Archivo de respaldo SIGA13 (.zip) <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-file-earmark-zip" aria-hidden="true"></i></span>
                            <input type="file" id="bk_archivo_zip" name="archivo_zip" class="form-control" accept=".zip,application/zip" required>
                        </div>
                        <div class="form-text small">Verificaremos su integridad automáticamente antes de incorporarlo a la lista.</div>
                    </div>
                    <div class="col-12">
                        <label for="bk_nota_subida" class="form-label fw-semibold small">Nota identificativa (opcional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                            <input type="text" id="bk_nota_subida" name="nota" class="form-control" maxlength="180"
                                   placeholder="Ej. Respaldo traído de Drive">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnConfirmarSubirBackup', 'textoGuardar' => 'Verificar y Cargar']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/BackupHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
