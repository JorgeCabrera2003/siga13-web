<!-- Modal Subir / Editar Imagen en Galería -->
<div class="modal fade" id="modalGaleria" tabindex="-1" aria-labelledby="modalGaleriaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formGaleria" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalGaleriaTitulo', 'titulo' => 'Subir Foto a Galería']); ?>
            <div class="modal-body">
                <input type="hidden" id="gal_id_imagen" name="id_imagen">
                <input type="hidden" id="gal_modo" value="subir">

                <div class="row g-3 align-items-start">
                    <div class="col-12 col-md-5">
                        <div class="border rounded-3 p-2 text-center" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                            <img id="gal_preview" src="" alt="Vista previa" class="img-fluid rounded-2 d-none" style="max-height: 220px; object-fit: contain;">
                            <div id="gal_preview_placeholder" class="py-5 s13-muted small">
                                <i class="bi bi-image fs-1 d-block mb-1"></i>
                                Selecciona una foto JPG, PNG o WEBP
                            </div>
                        </div>

                        <div class="mt-2">
                            <label for="gal_foto" class="form-label fw-semibold small mb-1" id="lbl_gal_foto">Archivo de imagen <span class="s13-req">*</span></label>
                            <div class="input-group input-group-sm has-validation">
                                <span class="input-group-text"><i class="bi bi-image" aria-hidden="true"></i></span>
                                <input type="file" id="gal_foto" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                            </div>
                            <div class="form-text small">Máximo 5 MB. Se optimiza automáticamente al guardar.</div>
                        </div>

                        <div id="gal_gd_tools" class="mt-3 d-none">
                            <div class="small fw-semibold mb-2">Ajustes rápidos de imagen:</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-gd" data-accion="rotar_izq" title="Girar 90° a la izquierda">
                                    <i class="bi bi-arrow-counterclockwise"></i><span>Girar Izq.</span>
                                </button>
                                <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-gd" data-accion="rotar_der" title="Girar 90° a la derecha">
                                    <i class="bi bi-arrow-clockwise"></i><span>Girar Der.</span>
                                </button>
                                <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-gal-gd" data-accion="optimizar" title="Reducir peso manteniendo buena calidad">
                                    <i class="bi bi-stars"></i><span>Optimizar Peso y Calidad</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="gal_titulo" class="form-label fw-semibold">Título descriptivo <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-type" aria-hidden="true"></i></span>
                                    <input type="text" id="gal_titulo" name="titulo" class="form-control" maxlength="100" required placeholder="Se completa automático al elegir la foto">
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="gal_categoria" class="form-label fw-semibold">¿A qué carpeta pertenece? <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
                                    <select id="gal_categoria" name="categoria_media" class="form-select" required>
                                        <option value="general">General</option>
                                        <option value="vehiculo">Carros (Recepción / Daños)</option>
                                        <option value="repuesto">Repuestos (Catálogo)</option>
                                        <option value="empleado">Empleados (Foto de ficha)</option>
                                        <option value="usuario">Usuarios (Foto de acceso)</option>
                                        <option value="branding">Marca / Logos del Taller</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="gal_descripcion" class="form-label fw-semibold">Nota o detalle (automático si lo dejas vacío)</label>
                                <div class="input-group s13-input-group-top">
                                    <span class="input-group-text"><i class="bi bi-card-text" aria-hidden="true"></i></span>
                                    <textarea id="gal_descripcion" name="descripcion" class="form-control" rows="4" maxlength="200" placeholder="Se completa automático con las dimensiones y peso"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarGaleria', 'textoGuardar' => 'Guardar Foto']); ?>
        </form>
    </div>
</div>
