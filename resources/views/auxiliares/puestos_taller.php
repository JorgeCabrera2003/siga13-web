<?php
$pageTitle = 'Puestos del Galpón';
$activePage = 'PuestoTaller';
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;
$canDelete = $canDelete ?? false;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section aria-label="Puestos físicos del taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'            => 'Catálogo de Bahías y Espacios de Espera',
        'subtitulo'         => 'Configura los puestos físicos disponibles, en mantenimiento o inactivos que aparecerán en el mapa visual.',
        'filtroId'          => 'filtroPuesto',
        'filtroPlaceholder' => 'Buscar código o bahía...',
        'puedeCrear'        => $canCreate,
        'btnNuevoId'        => 'btnNuevoPuesto',
        'btnNuevoTexto'     => 'Nuevo Puesto',
        'secondaryUrl'      => pageUrl('ControlBahias'),
        'secondaryIcon'     => 'bi-grid-3x3-gap',
        'secondaryTexto'    => 'Ver Mapa Visual',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaPuestos" class="table table-hover align-middle w-100"
                   data-can-edit="<?= $canEdit ? '1' : '0' ?>"
                   data-can-delete="<?= $canDelete ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Puesto</th>
                        <th>Zona</th>
                        <th>Especialidad</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Crear / Editar Puesto -->
<div class="modal fade" id="modalPuesto" tabindex="-1" aria-labelledby="modalPuestoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formPuesto" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalPuestoTitulo', 'titulo' => 'Registrar Puesto']); ?>
            <div class="modal-body">
                <input type="hidden" id="puesto_id" name="id_puesto">
                <input type="hidden" id="puesto_modo" value="registrar">

                <div class="row g-3">
                    <div class="col-12 col-sm-5">
                        <label for="codigo_puesto" class="form-label fw-semibold">Código <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-upc-scan" aria-hidden="true"></i></span>
                            <input type="text" id="codigo_puesto" name="codigo_puesto" class="form-control text-uppercase" maxlength="15" required placeholder="Ej. B-09 o ESP-03">
                        </div>
                    </div>
                    <div class="col-12 col-sm-7">
                        <label for="zona" class="form-label fw-semibold">Zona del taller <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                            <select id="zona" name="zona" class="form-select" required>
                                <option value="Galpon">Galpón (Interno)</option>
                                <option value="Espera_Frente">Espera al Frente (Exterior)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="nombre_puesto" class="form-label fw-semibold">Nombre descriptivo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-p-square" aria-hidden="true"></i></span>
                            <input type="text" id="nombre_puesto" name="nombre_puesto" class="form-control" maxlength="60" required placeholder="Ej. Bahía 9 (Alineación)">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="especialidad_sugerida" class="form-label fw-semibold">Especialidad sugerida</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-wrench" aria-hidden="true"></i></span>
                            <input type="text" id="especialidad_sugerida" name="especialidad_sugerida" class="form-control" maxlength="80" placeholder="Ej. Frenos, Motor, Escáner">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label for="estado_fisico" class="form-label fw-semibold">Estado físico <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-cone-striped" aria-hidden="true"></i></span>
                            <select id="estado_fisico" name="estado_fisico" class="form-select" required>
                                <option value="Disponible">Disponible para vehículos</option>
                                <option value="Mantenimiento">En Mantenimiento</option>
                                <option value="Inactivo">Inactivo (oculto del mapa)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="pos_x" class="form-label fw-semibold">Columna en plano (X)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-distribute-horizontal" aria-hidden="true"></i></span>
                            <input type="number" id="pos_x" name="pos_x" class="form-control" min="1" max="20" value="1">
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="pos_y" class="form-label fw-semibold">Fila en plano (Y)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-distribute-vertical" aria-hidden="true"></i></span>
                            <input type="number" id="pos_y" name="pos_y" class="form-control" min="1" max="20" value="1">
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarPuesto', 'textoGuardar' => 'Guardar Puesto']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/PuestoTallerHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
