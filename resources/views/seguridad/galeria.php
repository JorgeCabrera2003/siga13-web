<?php
$pageTitle = 'Galería Multimedia';
$activePage = 'Galeria';
$canWrite = $canWrite ?? true;

renderBlock('layouts/app_top', ['activePage' => $activePage, 'pageTitle' => $pageTitle]);
?>

<section class="s13-panel" aria-label="Control de galería multimedia">
    <div class="s13-panel-head flex-wrap gap-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Galería de Imágenes del Taller</h2>
            <p class="s13-muted small mb-0">Centraliza fotos de perfiles, vehículos, repuestos y marca; rota, optimiza o recupera archivos desde un solo lugar.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" id="filtroGaleria" class="form-control" placeholder="Buscar por título o tipo..." autocomplete="off" aria-label="Buscar imágenes">
            </div>

            <?php if ($canWrite): ?>
            <button type="button" id="btnSubirImagenGaleria" class="btn s13-btn-primary">
                <i class="bi bi-cloud-arrow-up"></i>
                <span>Subir Imagen</span>
            </button>
            <?php endif; ?>
        </div>
    </div>

    <div id="galeriaFiltros" class="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: var(--s13-border) !important;">
        <div class="d-flex flex-wrap align-items-center gap-2" role="group" aria-label="Filtrar por categoría">
            <button type="button" class="s13-filter-pill active" data-cat="todas">
                <i class="bi bi-grid-3x3-gap"></i><span>Todas</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="general">
                <i class="bi bi-image"></i><span>General</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="empleado">
                <i class="bi bi-person-badge"></i><span>Empleados</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="usuario">
                <i class="bi bi-person-circle"></i><span>Usuarios</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="vehiculo">
                <i class="bi bi-car-front"></i><span>Vehículos</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="repuesto">
                <i class="bi bi-gear"></i><span>Repuestos</span>
            </button>
            <button type="button" class="s13-filter-pill" data-cat="branding">
                <i class="bi bi-award"></i><span>Marca</span>
            </button>
        </div>

        <div class="d-flex align-items-center gap-2" role="group" aria-label="Estado de imágenes">
            <button type="button" class="s13-filter-pill active" data-estado="activas">
                <i class="bi bi-images"></i><span>Activas</span>
                <span id="badgeGaleriaActivas" class="badge rounded-pill ms-1" style="background: var(--s13-royal-soft); color: var(--s13-royal);">0</span>
            </button>
            <button type="button" class="s13-filter-pill" data-estado="papelera">
                <i class="bi bi-trash3"></i><span>Papelera</span>
                <span id="badgeGaleriaPapelera" class="badge rounded-pill ms-1" style="background: var(--s13-subtle); color: var(--s13-muted);">0</span>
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
            <h3 class="h6 fw-bold mb-1" id="galeriaEmptyTitle">No hay imágenes aquí todavía</h3>
            <p class="s13-muted small mb-3" id="galeriaEmptyDesc">Sube una foto nueva o cambia los filtros para ver otros archivos.</p>
            <?php if ($canWrite): ?>
            <button type="button" class="btn s13-btn-primary btn-sm" id="btnEmptySubirGaleria">
                <i class="bi bi-cloud-arrow-up"></i><span>Subir Primera Imagen</span>
            </button>
            <?php endif; ?>
        </div>

        <div id="galeriaGrid" class="row g-3" data-can-write="<?= $canWrite ? '1' : '0' ?>"></div>
    </div>
</section>

<!-- Modal Subir / Editar Imagen -->
<div class="modal fade" id="modalGaleria" tabindex="-1" aria-labelledby="modalGaleriaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formGaleria" class="modal-content" enctype="multipart/form-data" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalGaleriaTitulo', 'titulo' => 'Subir Imagen a Galería']); ?>
            <div class="modal-body">
                <input type="hidden" id="gal_id_imagen" name="id_imagen">
                <input type="hidden" id="gal_modo" value="subir">

                <div class="row g-3 align-items-start">
                    <div class="col-12 col-md-5">
                        <div class="border rounded-3 p-2 text-center" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                            <img id="gal_preview" src="" alt="Vista previa" class="img-fluid rounded-2 d-none" style="max-height: 220px; object-fit: contain;">
                            <div id="gal_preview_placeholder" class="py-5 s13-muted small">
                                <i class="bi bi-image fs-1 d-block mb-1"></i>
                                Selecciona una imagen JPG, PNG o WEBP
                            </div>
                        </div>

                        <div class="mt-2">
                            <label for="gal_foto" class="form-label fw-semibold small mb-1" id="lbl_gal_foto">Archivo de imagen *</label>
                            <input type="file" id="gal_foto" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text small">Máximo 5 MB. Formatos: JPG, PNG o WEBP.</div>
                        </div>

                        <div id="gal_gd_tools" class="mt-3 d-none">
                            <div class="small fw-semibold mb-2">Herramientas de imagen (local):</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-gd" data-accion="rotar_izq" title="Girar 90° a la izquierda">
                                    <i class="bi bi-arrow-counterclockwise"></i><span>Girar Izq.</span>
                                </button>
                                <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-gd" data-accion="rotar_der" title="Girar 90° a la derecha">
                                    <i class="bi bi-arrow-clockwise"></i><span>Girar Der.</span>
                                </button>
                                <button type="button" class="btn btn-sm s13-btn-secondary w-100 js-gal-gd" data-accion="optimizar" title="Reducir peso manteniendo buena calidad">
                                    <i class="bi bi-stars"></i><span>Optimizar Peso y Tamaño</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="gal_titulo" class="form-label fw-semibold">Título descriptivo *</label>
                                <input type="text" id="gal_titulo" name="titulo" class="form-control" maxlength="120" required placeholder="Ej. Corolla 2015 Placa ABC-123 o Logo Taller">
                            </div>
                            <div class="col-12">
                                <label for="gal_categoria" class="form-label fw-semibold">¿A qué área pertenece? *</label>
                                <select id="gal_categoria" name="categoria_media" class="form-select" required>
                                    <option value="general">General</option>
                                    <option value="empleado">Empleado (Foto de ficha)</option>
                                    <option value="usuario">Usuario (Foto de acceso)</option>
                                    <option value="vehiculo">Vehículo (Recepción / Daños)</option>
                                    <option value="repuesto">Repuesto (Catálogo)</option>
                                    <option value="branding">Marca / Sistema</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="gal_descripcion" class="form-label fw-semibold">Nota o detalle (opcional)</label>
                                <textarea id="gal_descripcion" name="descripcion" class="form-control" rows="4" maxlength="300" placeholder="Ej. Foto frontal tomada al recibir el vehículo o detalle de repuesto"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarGaleria', 'textoGuardar' => 'Guardar Imagen']); ?>
        </form>
    </div>
</div>

<!-- Modal Vista Previa / Lightbox -->
<div class="modal fade" id="modalGaleriaVer" tabindex="-1" aria-labelledby="modalGaleriaVerTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalGaleriaVerTitulo', 'titulo' => 'Vista de Imagen']); ?>
            <div class="modal-body text-center">
                <img id="galVerImg" src="" alt="Imagen ampliada" class="img-fluid rounded-3 mb-3" style="max-height: 62vh; object-fit: contain; background: var(--s13-subtle);">
                <div class="text-start p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold" id="galVerNombre">—</span>
                        <span class="badge rounded-pill" id="galVerCat" style="background: var(--s13-royal-soft); color: var(--s13-royal);">General</span>
                    </div>
                    <p class="small s13-muted mb-2" id="galVerDesc">Sin descripción adicional.</p>
                    <div class="small s13-muted d-flex flex-wrap gap-3">
                        <span id="galVerMeta">—</span>
                        <a id="galVerUrl" href="#" target="_blank" rel="noopener" class="text-decoration-none"><i class="bi bi-box-arrow-up-right"></i> Abrir original</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module" src="<?= assetUrl('js/Handlers/GaleriaHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
