<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'CategoriaRepuesto', 'pageTitle' => $pageTitle ?? 'Grupos de Repuestos']); ?>

<section aria-label="Categorías de repuestos y materiales" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Grupos de Repuestos y Materiales',
        'subtitulo'     => 'Organiza tus piezas y materiales para encontrarlos rápido en el mostrador y el taller.',
        'puedeCrear'    => tienePermiso('CATR', 'puede_crear'),
        'btnNuevoId'    => 'btnNuevaCategoria',
        'btnNuevoTexto' => 'Nuevo Grupo',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaCategorias"
                   data-search-placeholder="Buscar por nombre, tipo o nota...">
                <thead>
                    <tr>
                        <th>Nombre del Grupo</th>
                        <th>¿Qué es?</th>
                        <th>¿Para qué sirve?</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyCategorias">
                    <tr><td colspan="5" class="text-center py-4 text-muted">Cargando lista...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('auxiliares/categoria'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/CategoriaRepuestoHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
