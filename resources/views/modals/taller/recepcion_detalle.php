<!-- Modal Ficha Completa de Recepción y Evidencias Fotográficas -->
<div class="modal fade" id="modalRecepcionDetalle" tabindex="-1" aria-labelledby="modalRecDetalleTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <div class="d-flex flex-column gap-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="s13-plate-mini" id="detRecPlaca">AB123CD</span>
                        <h5 class="modal-title fw-bold mb-0" id="modalRecDetalleTitulo">Ficha de Recepción</h5>
                        <span class="badge s13-badge-neutral s13-tabular" id="detRecCodigo">OT-000</span>
                        <span class="badge s13-badge-info" id="detRecEstado">Recepcionada</span>
                    </div>
                    <div class="small s13-muted s13-tabular" id="detRecFecha">Ingreso: —</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="det_id_recepcion">
                <input type="hidden" id="det_id_orden">

                <!-- Resumen principal: Vehículo/Dueño + Servicio/Bahía -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded border h-100 d-flex flex-column gap-2" style="background: var(--s13-bg-subtle);">
                            <div class="small s13-muted fw-semibold text-uppercase" style="letter-spacing: .04em; font-size: .7rem;">Vehículo y Propietario</div>
                            <div>
                                <div class="fw-bold" id="detRecVehiculo">—</div>
                                <div class="small s13-muted" id="detRecVehMeta">—</div>
                            </div>
                            <div class="border-top pt-2 mt-auto">
                                <div class="fw-semibold small" id="detRecCliente">—</div>
                                <div class="small s13-muted s13-tabular" id="detRecClienteMeta">—</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded border h-100 d-flex flex-column gap-2" style="background: var(--s13-bg-subtle);">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="small s13-muted fw-semibold text-uppercase" style="letter-spacing: .04em; font-size: .7rem;">Servicio y Ubicación</span>
                                <span class="badge s13-badge-success" id="detRecBahia">Sin bahía</span>
                            </div>
                            <div class="small fw-semibold flex-grow-1" id="detRecFalla">—</div>
                            <div class="small s13-muted border-top pt-2 mt-auto" id="detRecResponsables">—</div>
                        </div>
                    </div>
                </div>

                <!-- Inspección física al ingresar -->
                <div class="p-3 rounded border mb-3" style="background: var(--s13-bg-subtle);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <span class="small s13-muted fw-semibold text-uppercase" style="letter-spacing: .04em; font-size: .7rem;">Inspección Física de Ingreso</span>
                        <span class="badge s13-badge-success" id="detRecDaniosResumen">Sin daños visibles</span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6 col-sm-4">
                            <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                <div class="small s13-muted" style="font-size: .72rem;">Kilometraje</div>
                                <div class="fw-bold s13-tabular" id="detRecKm">0 km</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small s13-muted" style="font-size: .72rem;">Gasolina</span>
                                    <span class="small fw-bold" id="detRecGas">1/4</span>
                                </div>
                                <div class="s13-fuel-meter" id="detRecGasMeter" aria-hidden="true"></div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="p-2 rounded border h-100" style="background: var(--s13-bg-surface);">
                                <div class="small s13-muted" style="font-size: .72rem;">Pertenencias revisadas</div>
                                <div class="fw-bold s13-tabular" id="detRecChecklistCount">0 de 8</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2">Zonas con golpes o rayones</div>
                            <div class="d-flex flex-wrap gap-1" id="detRecDanios"></div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="fw-semibold small mb-2">Pertenencias del vehículo</div>
                            <div class="d-flex flex-wrap gap-1" id="detRecChecklist"></div>
                        </div>

                        <div class="col-12 d-none" id="detRecNotasWrap">
                            <div class="p-2 px-3 rounded border small" style="background: var(--s13-bg-surface);" id="detRecNotas">—</div>
                        </div>
                    </div>
                </div>

                <!-- Evidencia Fotográfica -->
                <div class="border-top pt-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="fw-bold mb-0"><i class="bi bi-images me-1" aria-hidden="true"></i>Fotos de Recepción</h6>
                            <span class="badge s13-badge-neutral s13-tabular" id="detRecFotosCount">0 fotos</span>
                        </div>
                        <span class="small s13-muted">Haz clic en cualquier foto para ampliarla</span>
                    </div>

                    <form id="formRecAgregarFoto" class="row g-2 align-items-end mb-3 p-2 rounded border" style="background: var(--s13-bg-subtle);">
                        <div class="col-12 col-sm-4">
                            <label for="det_foto_zona" class="form-label fw-semibold small mb-1">Zona del vehículo</label>
                            <select id="det_foto_zona" name="zona_vehiculo" class="form-select form-select-sm">
                                <option value="Frontal">Frontal / Parachoques</option>
                                <option value="Lateral Izquierdo">Lateral Izquierdo</option>
                                <option value="Lateral Derecho">Lateral Derecho</option>
                                <option value="Trasera">Trasera / Maleta</option>
                                <option value="Tablero">Tablero / Kilometraje</option>
                                <option value="Motor">Compartimiento Motor</option>
                                <option value="Detalle Daño">Detalle de Golpe / Rayón</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-5">
                            <label for="det_foto_archivo" class="form-label fw-semibold small mb-1">Imagen</label>
                            <input type="file" id="det_foto_archivo" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required>
                        </div>
                        <div class="col-12 col-sm-3">
                            <button type="submit" id="btnDetSubirFoto" class="btn btn-sm s13-btn-primary w-100">
                                <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i><span class="s13-btn-label">Adjuntar</span>
                            </button>
                        </div>
                    </form>

                    <div class="row g-2" id="detRecFotosGrid"></div>
                </div>
            </div>

            <?php renderBlock('partials/modal_footer', ['soloCerrar' => true]); ?>
        </div>
    </div>
</div>
