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

    <?php renderBlock('seguridad/partials/galeria_filtros'); ?>

    <div class="p-4">
        <div id="galeriaLoading" class="text-center py-5 d-none">
            <div class="spinner-border s13-topbar-icon" role="status" aria-hidden="true"></div>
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

<?php
renderModal('seguridad/galeria_editar');
renderModal('seguridad/galeria_ver');
?>

<script type="module" src="<?= assetUrl('js/Handlers/GaleriaHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom', ['activePage' => $activePage, 'pageTitle' => $pageTitle]); ?>
