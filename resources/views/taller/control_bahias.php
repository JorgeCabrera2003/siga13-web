<?php
$pageTitle = 'Control de Bahías (Galpón)';
$activePage = 'ControlBahias';
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<!-- Barra de resumen en vivo -->
<section aria-label="Resumen de ocupación del taller" class="row g-2 mb-3 s13-stagger">
    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini success h-100">
            <span class="s13-kpi-icon success"><i class="bi bi-check-circle"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Libres en Galpón</div>
                <div class="s13-kpi-mini-val s13-tabular">
                    <span id="kpiLibresGalpon">—</span>
                    <span class="fw-normal s13-kpi-mini-sub" id="kpiTotalGalpon">De 8 bahías</span>
                </div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini h-100">
            <span class="s13-kpi-icon royal"><i class="bi bi-car-front-fill"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Carros en Galpón</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiOcupadosGalpon">—</div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini accent h-100">
            <span class="s13-kpi-icon accent"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <div class="s13-kpi-mini-label">Espera al Frente</div>
                <div class="s13-kpi-mini-val s13-tabular">
                    <span id="kpiOcupadosFrente">—</span>
                    <span class="fw-normal s13-kpi-mini-sub" id="kpiLibresFrente">— libres</span>
                </div>
            </div>
        </div>
    </article>

    <article class="col-12 col-sm-6 col-xl-3">
        <div class="s13-kpi-mini neutral h-100">
            <span class="s13-kpi-icon neutral"><i class="bi bi-cone-striped"></i></span>
            <div>
                <div class="s13-kpi-mini-label">En Mantenimiento</div>
                <div class="s13-kpi-mini-val s13-tabular" id="kpiMantenimiento">—</div>
            </div>
        </div>
    </article>
</section>

<!-- Aviso fijo cuando el modo "Elegir bahía destino para trasladar" está activo -->
<div id="bannerModoTraslado" class="alert alert-primary d-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 shadow-sm" role="status">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-arrows-move fs-5"></i>
        <span id="txtModoTraslado">Toca cualquier puesto disponible (borde verde) para mover el vehículo hacia allí.</span>
    </div>
    <button type="button" id="btnCancelarTraslado" class="btn btn-sm btn-light fw-semibold">
        <i class="bi bi-x-lg me-1"></i>Cancelar traslado
    </button>
</div>

<!-- Plano Visual Interactivo del Taller -->
<section class="s13-panel mb-4" aria-label="Plano del Taller">
    <div class="s13-panel-head flex-wrap gap-3">
        <div>
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-map me-2 text-primary"></i>Plano del Taller</h2>
        </div>

        <div class="s13-bahias-controls d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
            <div class="input-group s13-search-group s13-bahias-search">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroBahias" class="form-control" placeholder="Buscar placa o cliente..." autocomplete="off">
            </div>

            <div class="s13-segmented s13-bahias-seg" role="group" aria-label="Filtrar bahías">
                <button type="button" class="s13-seg-btn active js-bay-filter" data-filter="todos">Todos</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="libres">Libres</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="ocupados">Ocupados</button>
            </div>

            <div class="d-flex align-items-center gap-2 s13-bahias-btns">
                <a href="<?= pageUrl('PuestoTaller') ?>" class="btn s13-btn-secondary s13-btn-compact flex-fill" title="Puestos">
                    <i class="bi bi-sliders"></i><span>Puestos</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Leyenda -->
    <div class="px-4 py-2 border-bottom d-flex flex-wrap align-items-center gap-3 small" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot libre"></span> Libre</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot ocupado"></span> En Galpón</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot espera"></span> Al Frente</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot mant"></span> Mantenimiento</span>
    </div>

    <div class="p-3 p-md-4">
        <div class="s13-workshop-floor" id="workshopFloor"
             data-can-create="<?= $canCreate ? '1' : '0' ?>"
             data-can-edit="<?= $canEdit ? '1' : '0' ?>">

            <div class="s13-zone-header mb-3">
                <span class="s13-zone-tag galpon"><i class="bi bi-building me-1"></i>GALPÓN TECHADO</span>
            </div>

            <div id="galponGrid" class="s13-parking-grid mb-4"></div>

            <div class="s13-drive-lane my-4" aria-hidden="true">
                <div class="s13-gate-pill">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>PORTÓN</span>
                </div>
                <div class="s13-lane-line"></div>
            </div>

            <div class="s13-zone-header mb-3">
                <span class="s13-zone-tag frente"><i class="bi bi-sign-stop me-1"></i>FRENTE DEL LOCAL</span>
            </div>

            <div id="frenteGrid" class="s13-parking-grid s13-frente-grid"></div>
        </div>
    </div>
</section>

<!-- Historial reciente -->
<section class="s13-panel" aria-label="Últimos Movimientos">
    <div class="s13-panel-head flex-wrap gap-2">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Últimos Movimientos</h2>
        <button type="button" id="btnToggleMovimientos" class="btn btn-sm s13-btn-secondary d-none"></button>
    </div>
    <div class="p-3 p-md-4">
        <div id="movimientosTimeline" class="row g-3"></div>
    </div>
</section>

<!-- Drawer lateral al tocar una bahía ocupada (cero hover, táctil) -->
<div class="offcanvas offcanvas-end s13-bahia-drawer" tabindex="-1" id="offcanvasBahia" aria-labelledby="offcanvasBahiaTitulo">
    <div class="offcanvas-header border-bottom" style="border-color: var(--s13-border) !important;">
        <div>
            <span class="badge bg-primary-subtle text-primary-emphasis mb-1" id="drawerCodigoPuesto">B-01</span>
            <h5 class="offcanvas-title fw-bold mb-0" id="drawerNombrePuesto">Bahía</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
        <!-- Tarjeta del vehículo -->
        <div class="p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <span class="s13-plate-tag" id="drawerPlaca">ABC-123</span>
                    <div class="fw-bold fs-6 mt-2" id="drawerVehiculo">—</div>
                    <div class="small s13-muted" id="drawerColorKm">—</div>
                </div>
                <span class="badge bg-secondary-subtle text-secondary-emphasis" id="drawerCodigoOrden">OT-000</span>
            </div>
            <div class="small pt-2 border-top d-flex flex-column gap-1" style="border-color: var(--s13-border) !important;">
                <div><i class="bi bi-person me-1 text-primary"></i><strong>Cliente:</strong> <span id="drawerCliente">—</span></div>
                <div><i class="bi bi-whatsapp me-1 text-success"></i><strong>Teléfono:</strong> <span id="drawerTelefono">—</span></div>
                <div><i class="bi bi-clock me-1"></i><strong>Ingreso:</strong> <span id="drawerIngreso">—</span></div>
            </div>
        </div>

        <!-- Falla reportada -->
        <div>
            <div class="small fw-semibold mb-1">Falla reportada al ingresar</div>
            <div class="p-2 rounded-2 border small s13-muted" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);" id="drawerFalla">—</div>
        </div>

        <!-- Formulario rápido de avance -->
        <form id="formAvanceBahia" class="d-flex flex-column gap-3">
            <input type="hidden" id="adv_id_orden">
            <input type="hidden" id="adv_id_puesto">
            <div>
                <label for="adv_estado_orden" class="form-label fw-semibold small mb-1">Estado del trabajo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-flag" aria-hidden="true"></i></span>
                    <select id="adv_estado_orden" class="form-select">
                        <option value="Recepcionada">Recepcionada (en espera)</option>
                        <option value="En_Diagnostico">En Diagnóstico Técnico</option>
                        <option value="Presupuestada">Presupuestada</option>
                        <option value="En_Reparacion">En Reparación</option>
                        <option value="Listo_Entrega">Listo para Entregar</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="adv_mecanico" class="form-label fw-semibold small mb-1">Mecánico responsable</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i></span>
                    <select id="adv_mecanico" class="form-select"></select>
                </div>
            </div>
            <div>
                <label for="adv_fecha_ingreso" class="form-label fw-semibold small mb-1">Fecha de ingreso al taller</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                    <input type="date" id="adv_fecha_ingreso" class="form-control" max="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <div>
                <label for="adv_diagnostico" class="form-label fw-semibold small mb-1">Nota técnica <span class="s13-muted fw-normal">(opcional)</span></label>
                <div class="input-group s13-input-group-top">
                    <span class="input-group-text"><i class="bi bi-clipboard2-pulse" aria-hidden="true"></i></span>
                    <textarea id="adv_diagnostico" class="form-control" rows="2" maxlength="800" placeholder="Ej. Pastillas delanteras listas."></textarea>
                </div>
            </div>
            <?php if ($canEdit): ?>
            <button type="submit" class="btn s13-btn-primary w-100" style="min-height: 48px;">
                <i class="bi bi-check2-circle"></i><span>Guardar Avance</span>
            </button>
            <?php endif; ?>
        </form>

        <!-- Acciones físicas del puesto -->
        <?php if ($canEdit): ?>
        <div class="mt-auto pt-3 border-top d-flex flex-column gap-2" style="border-color: var(--s13-border) !important;">
            <button type="button" id="btnIniciarTraslado" class="btn s13-btn-secondary w-100" style="min-height: 48px;">
                <i class="bi bi-arrows-move"></i><span>Mover de Puesto</span>
            </button>
            <button type="button" id="btnLiberarBahia" class="btn s13-btn-secondary s13-btn-danger-soft w-100" style="min-height: 48px;">
                <i class="bi bi-box-arrow-right"></i><span>Sacar Vehículo</span>
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Ingresar / Estacionar Vehículo en Puesto Libre -->
<div class="modal fade" id="modalEstacionar" tabindex="-1" aria-labelledby="modalEstacionarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalEstacionarTitulo', 'titulo' => 'Estacionar Vehículo']); ?>
            <div class="modal-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--s13-border) !important;">
                    <div>
                        <span class="badge bg-success-subtle text-success-emphasis me-1" id="estBadgePuesto">B-01</span>
                        <span class="fw-semibold small" id="estNombrePuesto">Bahía libre</span>
                        <span class="small s13-muted ms-2">(<span class="s13-req">*</span> obligatorios)</span>
                    </div>
                    <?php if ($canEdit): ?>
                    <button type="button" id="btnMarcarMantenimiento" class="btn btn-sm s13-btn-secondary">
                        <i class="bi bi-cone-striped text-warning"></i><span>Mantenimiento</span>
                    </button>
                    <?php endif; ?>
                </div>

                <!-- Pestañas: Vehículo ya registrado vs Ingreso rápido nuevo -->
                <ul class="nav nav-pills gap-2 mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="tabBtnVehExistente" data-bs-toggle="pill" data-bs-target="#paneVehExistente" type="button" role="tab">
                            <i class="bi bi-car-front me-1"></i>Vehículo Registrado
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="tabBtnVehNuevo" data-bs-toggle="pill" data-bs-target="#paneVehNuevo" type="button" role="tab">
                            <i class="bi bi-plus-circle me-1"></i>Cliente y Vehículo Nuevo
                        </button>
                    </li>
                </ul>

                <form id="formEstacionar" novalidate>
                    <input type="hidden" id="est_id_puesto" name="id_puesto">
                    <input type="hidden" id="est_modo_rapido" value="0">

                    <div class="tab-content">
                        <!-- Tab 1: Vehículo existente -->
                        <div class="tab-pane fade show active" id="paneVehExistente" role="tabpanel">
                            <div class="mb-3">
                                <label for="est_id_vehiculo" class="form-label fw-semibold">Vehículo <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-car-front" aria-hidden="true"></i></span>
                                    <select id="est_id_vehiculo" name="id_vehiculo" class="form-select"></select>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Vehículo y cliente rápido -->
                        <div class="tab-pane fade" id="paneVehNuevo" role="tabpanel">
                            <div class="row g-2 mb-3">
                                <div class="col-12 col-sm-5">
                                    <label for="rap_cedula_num" class="form-label fw-semibold small">Cédula / RIF <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                                        <select id="rap_cedula_tipo" class="form-select s13-doc-type-select" aria-label="Tipo de documento">
                                            <option value="V">V-</option>
                                            <option value="E">E-</option>
                                            <option value="J">J-</option>
                                            <option value="G">G-</option>
                                            <option value="P">P-</option>
                                        </select>
                                        <input type="text" id="rap_cedula_num" class="form-control" placeholder="12345678" maxlength="12" inputmode="numeric">
                                        <div class="invalid-feedback">Ingresa entre 6 y 10 dígitos (ej. 12345678).</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-7">
                                    <label for="rap_cliente" class="form-label fw-semibold small">Nombre del Cliente <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_cliente" class="form-control" placeholder="Ej. Carlos Pérez" maxlength="80">
                                        <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-4">
                                    <label for="rap_tel" class="form-label fw-semibold small">WhatsApp <span class="s13-muted fw-normal">(opc.)</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_tel" class="form-control" placeholder="0414-0000000" maxlength="20" inputmode="tel">
                                        <div class="invalid-feedback">Teléfono inválido (ej. 0414-1234567).</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <label for="rap_placa" class="form-label fw-semibold small">Placa <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-123" aria-hidden="true"></i></span>
                                        <input type="text" id="rap_placa" class="form-control text-uppercase" placeholder="AB123CD" maxlength="10">
                                        <div class="invalid-feedback">Ingresa una placa válida (5 a 10 caracteres).</div>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <label for="rap_color" class="form-label fw-semibold small">Color <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-palette" aria-hidden="true"></i></span>
                                        <select id="rap_color" class="form-select">
                                            <option value="Blanco">Blanco</option>
                                            <option value="Gris">Gris</option>
                                            <option value="Plata">Plata</option>
                                            <option value="Negro">Negro</option>
                                            <option value="Azul">Azul</option>
                                            <option value="Rojo">Rojo</option>
                                            <option value="Verde">Verde</option>
                                            <option value="Dorado">Dorado</option>
                                            <option value="Vinotinto">Vinotinto</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label for="rap_id_marca" class="form-label fw-semibold small">Marca <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                                        <select id="rap_id_marca" class="form-select">
                                            <option value="">Selecciona una marca...</option>
                                        </select>
                                        <button type="button" id="btnAtajoNuevaMarca" class="btn s13-btn-secondary px-2 flex-shrink-0"
                                                title="Crear nueva marca sin salir" aria-label="Crear nueva marca">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <div class="invalid-feedback">Selecciona la marca del vehículo.</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="rap_id_modelo" class="form-label fw-semibold small">Modelo <span class="s13-req">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                                        <select id="rap_id_modelo" class="form-select" disabled>
                                            <option value="">Elige primero la marca...</option>
                                        </select>
                                        <button type="button" id="btnAtajoNuevoModelo" class="btn s13-btn-secondary px-2 flex-shrink-0"
                                                title="Crear nuevo modelo sin salir" aria-label="Crear nuevo modelo">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <div class="invalid-feedback">Selecciona el modelo del vehículo.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="est_fecha_ingreso" class="form-label fw-semibold">Fecha de ingreso <span class="s13-req">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                                <input type="date" id="est_fecha_ingreso" name="fecha_ingreso" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="est_estado_inicial" class="form-label fw-semibold">Estado inicial</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-flag" aria-hidden="true"></i></span>
                                <select id="est_estado_inicial" name="estado_orden" class="form-select">
                                    <option value="En_Diagnostico">En Diagnóstico</option>
                                    <option value="Recepcionada">En Espera</option>
                                    <option value="En_Reparacion">En Reparación</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="est_mecanico" class="form-label fw-semibold">Mecánico responsable <span class="s13-muted fw-normal">(opcional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i></span>
                                <select id="est_mecanico" name="id_trabajador_jefe" class="form-select"></select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="est_falla" class="form-label fw-semibold">Motivo o falla <span class="s13-req">*</span></label>
                            <div class="input-group has-validation s13-input-group-top">
                                <span class="input-group-text"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
                                <textarea id="est_falla" name="falla_reportada" class="form-control" rows="2" required maxlength="500" placeholder="Ej. Ruido al frenar y escaneo."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer px-0 pb-0 mt-3 gap-2">
                        <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i><span>Cancelar</span>
                        </button>
                        <button type="submit" id="btnConfirmarEstacionar" class="btn s13-btn-primary">
                            <i class="bi bi-car-front-fill"></i>
                            <span class="s13-btn-label">Ingresar Vehículo</span>
                            <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Atajo Modal: Nueva Marca sin salir del módulo -->
<div class="modal fade" id="modalAtajoMarca" tabindex="-1" aria-labelledby="modalAtajoMarcaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <form id="formAtajoMarca" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoMarcaTitulo', 'titulo' => 'Agregar Nueva Marca']); ?>
            <div class="modal-body">
                <label for="atajo_nombre_marca" class="form-label fw-semibold small">Nombre de la marca <span class="s13-req">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                    <input type="text" id="atajo_nombre_marca" class="form-control" maxlength="50" required placeholder="Ej. Mazda, Jeep, Suzuki">
                    <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoMarca', 'textoGuardar' => 'Guardar Marca']); ?>
        </form>
    </div>
</div>

<!-- Atajo Modal: Nuevo Modelo sin salir del módulo -->
<div class="modal fade" id="modalAtajoModelo" tabindex="-1" aria-labelledby="modalAtajoModeloTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <form id="formAtajoModelo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoModeloTitulo', 'titulo' => 'Agregar Nuevo Modelo']); ?>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label for="atajo_mod_id_marca" class="form-label fw-semibold small">Marca del vehículo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                            <select id="atajo_mod_id_marca" class="form-select" required>
                                <option value="">Selecciona una marca...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona la marca del modelo.</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="atajo_nombre_modelo" class="form-label fw-semibold small">Nombre del modelo <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                            <input type="text" id="atajo_nombre_modelo" class="form-control" maxlength="60" required placeholder="Ej. Corolla Cross, Blazer">
                            <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoModelo', 'textoGuardar' => 'Guardar Modelo']); ?>
        </form>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/ControlBahiasHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
