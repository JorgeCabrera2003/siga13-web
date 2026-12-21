<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Papelera', 'pageTitle' => $pageTitle ?? 'Papelera de Reciclaje']); ?>

<section aria-label="Elementos en la papelera" class="card border-0 shadow-sm s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'            => 'Papelera de Reciclaje',
        'subtitulo'         => 'Aquí se guardan los elementos quitados de las listas para que puedas recuperarlos sin perder información.',
        'filtroId'          => 'filtroPapelera',
        'filtroPlaceholder' => 'Buscar por nombre o módulo...',
        'puedeCrear'        => false,
    ]); ?>

    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaPapelera">
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Nombre</th>
                        <th>Detalle</th>
                        <th>Quitado por</th>
                        <th>Fecha</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyPapelera">
                    <tr><td colspan="6" class="text-center py-4 text-muted">Cargando papelera...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script type="module" src="<?= assetUrl('js/Handlers/PapeleraHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
