<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Cliente', 'pageTitle' => $pageTitle ?? 'Clientes']); ?>

<section aria-label="Cartera de clientes del taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Cartera de Clientes',
        'subtitulo'     => 'Administra los datos de contacto, cédula o RIF y condición de crédito de cada cliente.',
        'puedeCrear'    => tienePermiso('CLIE', 'puede_crear'),
        'btnNuevoId'    => 'btnNuevoCliente',
        'btnNuevoTexto' => 'Nuevo Cliente',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaClientes"
                   data-search-placeholder="Buscar por nombre, cédula, RIF o WhatsApp..."
                   data-can-edit="<?= tienePermiso('CLIE', 'puede_editar') ? '1' : '0' ?>"
                   data-can-delete="<?= tienePermiso('CLIE', 'puede_eliminar') ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Cédula / RIF</th>
                        <th>WhatsApp</th>
                        <th>Tipo y Crédito</th>
                        <th>Vehículos</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyClientes">
                    <tr><td colspan="7" class="text-center py-4 s13-muted">Cargando clientes...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('taller/cliente'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/ClienteHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
