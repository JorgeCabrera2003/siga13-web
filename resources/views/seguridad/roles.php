<?php renderBlock('layouts/app_top', ['activePage' => 'Rol', 'pageTitle' => 'Roles y Permisos']); ?>

<section aria-label="Roles y permisos del taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Roles y Permisos de Acceso',
        'subtitulo'     => 'Define los perfiles del taller y qué pantallas puede ver o editar cada uno.',
        'puedeCrear'    => $canCreate ?? false,
        'btnNuevoId'    => 'btnNuevoRol',
        'btnNuevoTexto' => 'Nuevo Rol',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaRoles" class="table table-hover align-middle mb-0 w-100"
                   data-search-placeholder="Buscar rol o descripción..."
                   data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                   data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Nombre del Rol</th>
                        <th>Descripción</th>
                        <th>Alcance</th>
                        <th>Usuarios</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyRoles"></tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('seguridad/rol'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/RolHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
