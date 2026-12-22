<?php renderBlock('layouts/app_top', ['activePage' => 'Backup', 'pageTitle' => 'Respaldos del Sistema']); ?>

<section aria-label="Resumen de respaldos" class="row g-2 mb-3 s13-stagger">
    <?php
    renderBlock('partials/kpi_mini', [
        'colClass' => 'col-12 col-md-4',
        'cardId'   => 'kpiBkUltimoCard',
        'tooltip'  => 'Copia más reciente verificada',
        'iconBg'   => 'royal',
        'icon'     => 'bi-cloud-check',
        'label'    => 'Último Respaldo',
        'valHtml'  => '<span class="text-truncate d-block" id="kpiBkUltimo">Sin respaldos aún</span>',
        'subHtml'  => '<span id="kpiBkEstadoTxt">Recomendado crear uno hoy</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-md-4',
        'cardClass' => 'success',
        'iconBg'    => 'success',
        'icon'      => 'bi-archive',
        'label'     => 'Copias Guardadas',
        'valHtml'   => '<span id="kpiBkTotal">0</span> <span class="fw-normal s13-kpi-mini-sub" id="kpiBkPesoTotal">· 0 KB en disco</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-md-4',
        'cardClass' => 'accent',
        'tooltip'   => 'Incluye datos del taller, usuarios y fotos subidas',
        'iconBg'    => 'orange',
        'icon'      => 'bi-shield-check',
        'label'     => 'Cobertura Segura',
        'valHtml'   => '<span id="kpiBkIntegridad">0 verificadas</span>',
    ]);
    ?>
</section>

<section aria-label="Copias de seguridad del taller" class="s13-panel s13-fade-in">
    <div class="s13-panel-head d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="flex-grow-1" style="min-width: 0;">
            <h2 class="h6 fw-bold mb-1">Copias de Seguridad y Restauración</h2>
            <p class="s13-muted small mb-0">Descarga tus respaldos para guardarlos fuera del equipo o restaura un punto seguro cuando lo necesites.</p>
        </div>

        <?php if (!empty($canCreate)): ?>
        <div class="d-flex flex-wrap flex-xl-nowrap align-items-center gap-2 flex-shrink-0">
            <button type="button" id="btnSubirBackup" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
                <i class="bi bi-upload"></i><span>Subir Copia</span>
            </button>
            <button type="button" id="btnCrearBackup" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-plus-lg"></i><span>Crear Respaldo</span>
            </button>
        </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($canDelete)): ?>
    <div class="px-4 py-2 border-bottom d-none justify-content-between align-items-center gap-2 flex-wrap"
         id="barLimpiarBackups">
        <span class="small s13-muted d-inline-flex align-items-center gap-1"><i class="bi bi-info-circle" aria-hidden="true"></i>Tienes más de 5 copias guardadas. Puedes depurar las más antiguas para liberar espacio.</span>
        <button type="button" id="btnLimpiarBackups" class="btn btn-sm s13-btn-secondary">
            <i class="bi bi-broom"></i><span>Conservar solo últimas 5</span>
        </button>
    </div>
    <?php endif; ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaBackups" class="table table-hover align-middle mb-0 w-100"
                   data-search-placeholder="Buscar fecha, nota o autor..."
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

<?php
renderModal('seguridad/backup_crear');
renderModal('seguridad/backup_subir');
?>

<script type="module" src="<?= assetUrl('js/Handlers/BackupHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
