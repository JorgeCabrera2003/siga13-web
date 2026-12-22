<!-- Modal Ver Detalles del Vehículo -->
<div class="modal fade" id="modalVehiculoDetalle" tabindex="-1" aria-labelledby="modalVehiculoDetalleTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                    <span class="s13-plate-mini" id="detVehPlaca">—</span>
                    <div class="min-w-0">
                        <h5 class="modal-title fw-bold mb-0" id="modalVehiculoDetalleTitulo">Ficha del Vehículo</h5>
                        <div class="small s13-muted" id="detVehSubtitulo">—</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="det_veh_id">

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge s13-badge-success" id="detVehEstadoBadge">Activo</span>
                    <span class="badge s13-badge-neutral" id="detVehUbicacionBadge">Fuera del taller</span>
                </div>

                <div class="row g-3">
                    <!-- Datos técnicos del carro -->
                    <div class="col-12 col-md-7">
                        <div class="p-3 rounded border h-100" style="background: var(--s13-bg-subtle);">
                            <div class="fw-bold small mb-2 text-uppercase s13-muted" style="letter-spacing: 0.04em;">
                                <i class="bi bi-car-front me-1" aria-hidden="true"></i>Características Técnicas
                            </div>
                            <div class="row g-2 small">
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Marca</div>
                                        <div class="fw-semibold" id="detVehMarca">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Modelo</div>
                                        <div class="fw-semibold" id="detVehModelo">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Año</div>
                                        <div class="fw-semibold s13-tabular" id="detVehAnio">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Color</div>
                                        <div class="fw-semibold" id="detVehColor">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Combustible</div>
                                        <div class="fw-semibold" id="detVehCombustible">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                        <div class="s13-muted" style="font-size: 0.74rem;">Kilometraje actual</div>
                                        <div class="fw-bold s13-tabular" id="detVehKm">—</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-2 rounded border d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: var(--s13-bg-surface);">
                                        <span class="s13-muted" style="font-size: 0.74rem;">Serial de carrocería (VIN)</span>
                                        <span class="fw-semibold s13-tabular font-monospace text-break" id="detVehSerial">—</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Propietario -->
                    <div class="col-12 col-md-5">
                        <div class="p-3 rounded border h-100" style="background: var(--s13-bg-subtle);">
                            <div class="fw-bold small mb-2 text-uppercase s13-muted" style="letter-spacing: 0.04em;">
                                <i class="bi bi-person-vcard me-1" aria-hidden="true"></i>Propietario
                            </div>
                            <div class="fw-bold mb-1" id="detVehCliNombre">—</div>
                            <div class="small s13-muted s13-tabular mb-2" id="detVehCliCedula">—</div>
                            <div class="small s13-tabular mb-2">
                                <i class="bi bi-telephone s13-muted me-1" aria-hidden="true"></i>
                                <span id="detVehCliTel">—</span>
                            </div>
                            <div class="d-flex flex-wrap gap-1" id="detVehCliBadges"></div>
                        </div>
                    </div>

                    <!-- Últimas visitas al taller -->
                    <div class="col-12">
                        <div class="p-3 rounded border" style="background: var(--s13-bg-subtle);">
                            <div class="fw-bold small mb-2 text-uppercase s13-muted" style="letter-spacing: 0.04em;">
                                <i class="bi bi-clock-history me-1" aria-hidden="true"></i>Últimas Visitas al Taller
                            </div>
                            <div id="detVehHistorial" class="d-flex flex-column gap-2 small">
                                <span class="s13-muted">Sin visitas registradas todavía.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top d-flex justify-content-between">
                <button type="button" id="btnDetVehEditar" class="btn s13-btn-secondary d-none">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i><span>Editar Ficha</span>
                </button>
                <button type="button" class="btn s13-btn-ghost ms-auto" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
