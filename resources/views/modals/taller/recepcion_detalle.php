<!-- Modal Ficha Completa de Recepción y Evidencias Fotográficas -->
<div class="modal fade" id="modalRecepcionDetalle" tabindex="-1" aria-labelledby="modalRecDetalleTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="s13-plate-mini" id="detRecPlaca">AB123CD</span>
                    <h5 class="modal-title fw-bold mb-0" id="modalRecDetalleTitulo">Ficha de Recepción</h5>
                    <span class="badge s13-badge-info s13-tabular" id="detRecCodigo">OT-000</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="det_id_recepcion">
                <input type="hidden" id="det_id_orden">

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded border h-100" style="background: var(--s13-bg-subtle);">
                            <div class="small s13-muted fw-semibold mb-1">Vehículo y Cliente</div>
                            <div class="fw-bold" id="detRecVehiculo">—</div>
                            <div class="small s13-muted mb-2" id="detRecCliente">—</div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge s13-badge-neutral s13-tabular" id="detRecKm">0 km</span>
                                <span class="badge s13-badge-info" id="detRecGas">Gasolina: 1/4</span>
                                <span class="badge s13-badge-success" id="detRecBahia">Sin bahía</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded border h-100" style="background: var(--s13-bg-subtle);">
                            <div class="small s13-muted fw-semibold mb-1">Falla o servicio reportado</div>
                            <div class="small fw-semibold mb-2" id="detRecFalla">—</div>
                            <div class="small s13-muted" id="detRecResponsables">—</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="fw-semibold small mb-2">Zonas marcadas con detalles externos</div>
                        <div class="d-flex flex-wrap gap-1" id="detRecDanios"></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="fw-semibold small mb-2">Checklist físico de pertenencias</div>
                        <div class="d-flex flex-wrap gap-1" id="detRecChecklist"></div>
                    </div>

                    <div class="col-12" id="detRecNotasWrap">
                        <div class="p-2 px-3 rounded border small" id="detRecNotas">—</div>
                    </div>
                </div>

                <!-- Evidencia Fotográfica Galería / ImgProxy -->
                <div class="border-top pt-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-images me-1" aria-hidden="true"></i>Fotos de Recepción (Galería / ImgProxy)</h6>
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
