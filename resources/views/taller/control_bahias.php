<?php
$pageTitle = 'Control de Bahías (Galpón)';
$activePage = 'ControlBahias';
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<!-- Barra de resumen en vivo -->
<section aria-label="Resumen de ocupación del taller" class="row g-3 mb-4 s13-stagger">
    <article class="col-6 col-xl-3">
        <div class="s13-kpi-card success h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Libres en Galpón</div>
                    <div class="h3 fw-bold mb-0 s13-tabular" id="kpiLibresGalpon">—</div>
                    <div class="small s13-muted" id="kpiTotalGalpon">De 8 bahías</div>
                </div>
                <span class="s13-kpi-icon success"><i class="bi bi-check-circle"></i></span>
            </div>
        </div>
    </article>

    <article class="col-6 col-xl-3">
        <div class="s13-kpi-card royal h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Carros en Galpón</div>
                    <div class="h3 fw-bold mb-0 s13-tabular" id="kpiOcupadosGalpon">—</div>
                    <div class="small s13-muted">En revisión o reparación</div>
                </div>
                <span class="s13-kpi-icon royal"><i class="bi bi-car-front-fill"></i></span>
            </div>
        </div>
    </article>

    <article class="col-6 col-xl-3">
        <div class="s13-kpi-card accent h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">Espera al Frente</div>
                    <div class="h3 fw-bold mb-0 s13-tabular" id="kpiOcupadosFrente">—</div>
                    <div class="small s13-muted" id="kpiLibresFrente">— libres</div>
                </div>
                <span class="s13-kpi-icon accent"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>
    </article>

    <article class="col-6 col-xl-3">
        <div class="s13-kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <div class="small s13-muted fw-semibold mb-1">En Mantenimiento</div>
                    <div class="h3 fw-bold mb-0 s13-tabular" id="kpiMantenimiento">—</div>
                    <div class="small s13-muted">Bahías fuera de servicio</div>
                </div>
                <span class="s13-kpi-icon neutral"><i class="bi bi-cone-striped"></i></span>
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

<!-- Plano Visual Interactivo del Estacionamiento / Taller -->
<section class="s13-panel mb-4" aria-label="Plano interactivo de bahías del taller">
    <div class="s13-panel-head flex-wrap gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1"><i class="bi bi-map me-2 text-primary"></i>Plano en Vivo del Taller</h2>
            <p class="s13-muted small mb-0">Toca un puesto libre para ingresar un carro, toca un carro para ver o editar su orden, o arrastra/mueve entre bahías.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
            <div class="input-group s13-search-group" style="width: 240px;">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroBahias" class="form-control" placeholder="Buscar placa o cliente..." autocomplete="off">
            </div>

            <div class="s13-segmented" role="group" aria-label="Filtrar estado de bahías">
                <button type="button" class="s13-seg-btn active js-bay-filter" data-filter="todos">Todos</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="libres">Libres</button>
                <button type="button" class="s13-seg-btn js-bay-filter" data-filter="ocupados">Ocupados</button>
            </div>

            <button type="button" id="btnRefrescarMapa" class="btn s13-btn-secondary s13-btn-compact" title="Actualizar plano">
                <i class="bi bi-arrow-clockwise"></i><span>Actualizar</span>
            </button>

            <a href="<?= pageUrl('PuestoTaller') ?>" class="btn s13-btn-secondary s13-btn-compact" title="Administrar puestos físicos">
                <i class="bi bi-sliders"></i><span>Puestos</span>
            </a>
        </div>
    </div>

    <!-- Leyenda clara de estados -->
    <div class="px-4 py-2 border-bottom d-flex flex-wrap align-items-center gap-3 small" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
        <span class="fw-semibold s13-muted">Leyenda:</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot libre"></span> Libre</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot ocupado"></span> En Galpón (Activo)</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot espera"></span> Espera al Frente</span>
        <span class="d-inline-flex align-items-center gap-1"><span class="s13-legend-dot mant"></span> Mantenimiento</span>
    </div>

    <div class="p-3 p-md-4">
        <div class="s13-workshop-floor" id="workshopFloor"
             data-can-create="<?= $canCreate ? '1' : '0' ?>"
             data-can-edit="<?= $canEdit ? '1' : '0' ?>">

            <!-- ZONA 1: GALPÓN TECHADO -->
            <div class="s13-zone-header mb-3">
                <span class="s13-zone-tag galpon"><i class="bi bi-building me-1"></i>GALPÓN TECHADO — BAHÍAS DE TRABAJO</span>
                <span class="small s13-muted">Arrastra un vehículo sobre una bahía libre o tócalo para gestionarlo</span>
            </div>

            <div id="galponGrid" class="s13-parking-grid mb-4"></div>

            <!-- CARRIL DE CIRCULACIÓN CENTRAL + PORTÓN -->
            <div class="s13-drive-lane my-4" aria-hidden="true">
                <div class="s13-gate-pill">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>PORTÓN LATERAL · ENTRADA Y SALIDA</span>
                </div>
                <div class="s13-lane-line"></div>
                <div class="s13-lane-arrows">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Carril de maniobra</span>
                </div>
            </div>

            <!-- ZONA 2: ESPERA TEMPORAL AL FRENTE -->
            <div class="s13-zone-header mb-3">
                <span class="s13-zone-tag frente"><i class="bi bi-sign-stop me-1"></i>FRENTE DEL LOCAL — ESPERA TEMPORAL</span>
                <span class="small s13-muted">Puestos transitorios mientras se desocupa una bahía interna</span>
            </div>

            <div id="frenteGrid" class="s13-parking-grid s13-frente-grid"></div>
        </div>
    </div>
</section>

<!-- Historial reciente de movimientos en tiempo real -->
<section class="s13-panel" aria-label="Movimientos recientes en bahías">
    <div class="s13-panel-head">
        <div>
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Últimos Movimientos de Bahías</h2>
            <small class="s13-muted">Registro automático de ingresos, traslados entre puestos y salidas del taller.</small>
        </div>
    </div>
    <div class="p-3 p-md-4">
        <div id="movimientosTimeline" class="row g-2"></div>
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
                <select id="adv_estado_orden" class="form-select">
                    <option value="Recepcionada">Recepcionada (en espera)</option>
                    <option value="En_Diagnostico">En Diagnóstico Técnico</option>
                    <option value="Presupuestada">Presupuestada</option>
                    <option value="En_Reparacion">En Reparación</option>
                    <option value="Listo_Entrega">Listo para Entregar</option>
                </select>
            </div>
            <div>
                <label for="adv_mecanico" class="form-label fw-semibold small mb-1">Mecánico responsable</label>
                <select id="adv_mecanico" class="form-select"></select>
            </div>
            <div>
                <label for="adv_diagnostico" class="form-label fw-semibold small mb-1">Nota técnica / diagnóstico</label>
                <textarea id="adv_diagnostico" class="form-control" rows="2" maxlength="800" placeholder="Ej. Cambio de pastillas delanteras listo, probando freno."></textarea>
            </div>
            <?php if ($canEdit): ?>
            <button type="submit" class="btn s13-btn-primary w-100" style="min-height: 48px;">
                <i class="bi bi-check2-circle"></i><span>Guardar Avance del Vehículo</span>
            </button>
            <?php endif; ?>
        </form>

        <!-- Acciones físicas del puesto -->
        <?php if ($canEdit): ?>
        <div class="mt-auto pt-3 border-top d-flex flex-column gap-2" style="border-color: var(--s13-border) !important;">
            <button type="button" id="btnIniciarTraslado" class="btn s13-btn-secondary w-100" style="min-height: 48px;">
                <i class="bi bi-arrows-move"></i><span>Mover a Otra Bahía / Frente</span>
            </button>
            <button type="button" id="btnLiberarBahia" class="btn btn-outline-danger w-100 fw-semibold d-flex align-items-center justify-content-center gap-2" style="min-height: 48px;">
                <i class="bi bi-box-arrow-right"></i><span>Sacar Vehículo y Liberar Puesto</span>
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
                    </div>
                    <?php if ($canEdit): ?>
                    <button type="button" id="btnMarcarMantenimiento" class="btn btn-sm s13-btn-secondary">
                        <i class="bi bi-cone-striped text-warning"></i><span>Poner en Mantenimiento</span>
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
                                <label for="est_id_vehiculo" class="form-label fw-semibold">Selecciona el vehículo a estacionar *</label>
                                <select id="est_id_vehiculo" name="id_vehiculo" class="form-select"></select>
                                <div class="form-text small">Solo aparecen carros registrados que no están ocupando otra bahía.</div>
                            </div>
                        </div>

                        <!-- Tab 2: Vehículo y cliente rápido -->
                        <div class="tab-pane fade" id="paneVehNuevo" role="tabpanel">
                            <div class="row g-2 mb-3">
                                <div class="col-12 col-sm-4">
                                    <label for="rap_cedula" class="form-label fw-semibold small">Cédula / RIF *</label>
                                    <input type="text" id="rap_cedula" class="form-control text-uppercase" placeholder="V-12345678" maxlength="20">
                                </div>
                                <div class="col-12 col-sm-5">
                                    <label for="rap_cliente" class="form-label fw-semibold small">Nombre del Cliente *</label>
                                    <input type="text" id="rap_cliente" class="form-control" placeholder="Ej. Carlos Pérez" maxlength="120">
                                </div>
                                <div class="col-12 col-sm-3">
                                    <label for="rap_tel" class="form-label fw-semibold small">WhatsApp</label>
                                    <input type="text" id="rap_tel" class="form-control" placeholder="0414-0000000" maxlength="25">
                                </div>
                                <div class="col-6 col-sm-3">
                                    <label for="rap_placa" class="form-label fw-semibold small">Placa *</label>
                                    <input type="text" id="rap_placa" class="form-control text-uppercase" placeholder="AB123CD" maxlength="12">
                                </div>
                                <div class="col-6 col-sm-3">
                                    <label for="rap_marca" class="form-label fw-semibold small">Marca *</label>
                                    <input type="text" id="rap_marca" class="form-control" placeholder="Toyota" maxlength="50">
                                </div>
                                <div class="col-6 col-sm-3">
                                    <label for="rap_modelo" class="form-label fw-semibold small">Modelo *</label>
                                    <input type="text" id="rap_modelo" class="form-control" placeholder="Corolla" maxlength="60">
                                </div>
                                <div class="col-6 col-sm-3">
                                    <label for="rap_color" class="form-label fw-semibold small">Color *</label>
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
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="est_mecanico" class="form-label fw-semibold">Mecánico sugerido</label>
                            <select id="est_mecanico" name="id_trabajador_jefe" class="form-select"></select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="est_estado_inicial" class="form-label fw-semibold">Estado inicial</label>
                            <select id="est_estado_inicial" name="estado_orden" class="form-select">
                                <option value="En_Diagnostico">En Diagnóstico Técnico</option>
                                <option value="Recepcionada">Recepcionada (en espera)</option>
                                <option value="En_Reparacion">En Reparación</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="est_falla" class="form-label fw-semibold">Falla o motivo de ingreso *</label>
                            <textarea id="est_falla" name="falla_reportada" class="form-control" rows="2" required maxlength="500" placeholder="Ej. Ruido al frenar, revisión de tren delantero y escaneo."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer px-0 pb-0 mt-3 gap-2">
                        <button type="button" class="btn s13-btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i><span>Cancelar</span>
                        </button>
                        <button type="submit" id="btnConfirmarEstacionar" class="btn s13-btn-primary">
                            <i class="bi bi-car-front-fill"></i>
                            <span class="s13-btn-label">Ingresar Vehículo al Puesto</span>
                            <span class="spinner-border spinner-border-sm d-none s13-btn-spinner" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/ControlBahiasHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
