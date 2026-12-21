<!-- Modal Vista Previa / Lightbox de Imagen -->
<div class="modal fade" id="modalGaleriaVer" tabindex="-1" aria-labelledby="modalGaleriaVerTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalGaleriaVerTitulo', 'titulo' => 'Vista de Imagen']); ?>
            <div class="modal-body text-center">
                <img id="galVerImg" src="" alt="Imagen ampliada" class="img-fluid rounded-3 mb-3" style="max-height: 60vh; object-fit: contain; background: var(--s13-subtle);">
                <div class="text-start p-3 rounded-3 border" style="border-color: var(--s13-border) !important; background: var(--s13-subtle);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold" id="galVerNombre">—</span>
                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill" id="galVerCat">General</span>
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
