<?php
$pageTitle = 'Galería de Imágenes';
$activePage = 'Galeria';
$canWrite = $canWrite ?? true;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section class="s13-panel" aria-label="Control de galería multimedia">
    <div class="s13-panel-head s13-gallery-head d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Galería de Imágenes del Taller</h2>
            <p class="s13-muted small mb-0">Fotos organizadas por área para web, app móvil y análisis visual.</p>
        </div>

        <div class="s13-gallery-actions d-flex flex-wrap flex-sm-nowrap align-items-center gap-3">
            <div class="input-group s13-search-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroGaleria" class="form-control" placeholder="Buscar por nombre o área..." autocomplete="off" aria-label="Buscar imágenes">
            </div>

            <?php if ($canWrite): ?>
            <button type="button" id="btnSubirImagenGaleria" class="btn s13-btn-primary s13-btn-compact text-nowrap">
                <i class="bi bi-cloud-arrow-up"></i>
                <span>Subir Foto</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div id="galeriaFiltros" class="s13-gallery-toolbar border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <nav class="s13-gallery-tabs" aria-label="Carpetas del taller">
            <button type="button" class="s13-gal-tab active" data-grupo="todas">
                <i class="bi bi-grid-1x2"></i>
                <span>Todas</span>
                <span class="s13-tab-count" id="cntTabTodas">0</span>
            </button>
            <button type="button" class="s13-gal-tab" data-grupo="vehiculo">
                <i class="bi bi-car-front"></i>
                <span>Carros</span>
                <span class="s13-tab-count" id="cntTabVehiculo">0</span>
            </button>
            <button type="button" class="s13-gal-tab" data-grupo="repuesto">
                <i class="bi bi-wrench-adjustable"></i>
                <span>Repuestos</span>
                <span class="s13-tab-count" id="cntTabRepuesto">0</span>
            </button>
            <button type="button" class="s13-gal-tab" data-grupo="personal">
                <i class="bi bi-people"></i>
                <span>Personal</span>
                <span class="s13-tab-count" id="cntTabPersonal">0</span>
            </button>
            <button type="button" class="s13-gal-tab" data-grupo="marca">
                <i class="bi bi-award"></i>
                <span>Marca y Otros</span>
                <span class="s13-tab-count" id="cntTabMarca">0</span>
            </button>
        </nav>

        <div class="s13-segmented my-2" role="group" aria-label="Estado de las fotos">
            <button type="button" class="s13-seg-btn active" data-estado="activas">
                <i class="bi bi-images"></i>
                <span>Activas</span>
                <span class="s13-seg-count" id="badgeGaleriaActivas">0</span>
            </button>
            <button type="button" class="s13-seg-btn" data-estado="papelera">
                <i class="bi bi-trash3"></i>
                <span>Papelera</span>
                <span class="s13-seg-count" id="badgeGaleriaPapelera">0</span>
            </button>
        </div>
    </div>

    <div class="p-4">
        <div id="galeriaLoading" class="text-center py-5 d-none">
            <div class="spinner-border text-primary" role="status" aria-hidden="true"></div>
            <p class="s13-muted small mt-2 mb-0">Cargando imágenes...</p>
        </div>

        <div id="galeriaEmpty" class="text-center py-5 d-none">
            <div class="mb-2" style="font-size: 2.2rem; color: var(--s13-muted);"><i class="bi bi-images"></i></div>
            <h3 class="h6 fw-bold mb-1" id="galeriaEmptyTitle">Todavía no hay fotos en esta carpeta</h3>
            <p class="s13-muted small mb-3" id="galeriaEmptyDesc">Sube una foto nueva o cambia de pestaña para ver otros archivos del taller.</p>
            <?php if ($canWrite): ?>
            <button type="button" class="btn s13-btn-primary btn-sm" id="btnEmptySubirGaleria">
                <i class="bi bi-cloud-arrow-up"></i><span>Subir Primera Foto</span>
            </button>
            <?php endif; ?>
        </div>

        <div id="galeriaGrid" class="row g-4" data-can-write="<?= $canWrite ? '1' : '0' ?>"></div>
    </div>
</section>

<!-- Modal Subir / Editar Imagen -->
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

<!-- Modal Vista Previa / Lightbox -->
<div class="modal fade" id="modalGaleriaVer" tabindex="-1" aria-labelledby="modalGaleriaVerTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalGaleriaVerTitulo', 'titulo' => 'Vista de Imagen']); ?>
            <div class="modal-body text-center">
                <img id="galVerImg" src="" alt="Imagen ampliada" class="img-fluid rounded-3 mb-3" style="max-height: 60vh; object-fit: contain; background: var(--s13-subtle);">
                <div class="text-start p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold" id="galVerNombre">—</span>
                        <span class="badge rounded-pill" id="galVerCat" style="background: var(--s13-royal-soft); color: var(--s13-royal);">General</span>
                    </div>
                    <p class="small s13-muted mb-3" id="galVerDesc">Sin descripción adicional.</p>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small s13-muted" id="galVerMeta">—</span>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" id="btnGalCopiarEnlace" class="btn btn-sm s13-btn-secondary">
                                <i class="bi bi-link-45deg"></i><span>Copiar enlace rápido</span>
                            </button>
                            <a id="galVerUrl" href="#" target="_blank" rel="noopener" class="btn btn-sm s13-btn-primary">
                                <i class="bi bi-box-arrow-up-right"></i><span>Abrir original</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/GaleriaHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
