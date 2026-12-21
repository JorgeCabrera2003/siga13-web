<?php renderBlock('layouts/app_top', ['activePage' => 'MetodoPago', 'pageTitle' => 'Métodos de Pago']); ?>

<section aria-label="Métodos de pago disponibles en el taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Formas de Cobro y Divisas',
        'subtitulo'     => 'Administra los medios aceptados en caja y mostrador (Bolívares, USD y crédito por cuotas).',
        'puedeCrear'    => $canCreate ?? false,
        'btnNuevoId'    => 'btnNuevoMetodoPago',
        'btnNuevoTexto' => 'Nuevo Método',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaMetodosPago" class="table table-hover align-middle mb-0 w-100"
                   data-search-placeholder="Buscar método o moneda..."
                   data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                   data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Forma de Cobro</th>
                        <th>Moneda Principal</th>
                        <th>Modalidad</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyMetodosPago"></tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('auxiliares/metodo_pago'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/MetodoPagoHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
