<?php renderBlock('layouts/app_top', ['activePage' => 'Usuario', 'pageTitle' => 'Usuarios del Sistema']); ?>

<section aria-label="Usuarios del sistema vinculados a empleados" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Usuarios y Cuentas de Acceso',
        'subtitulo'     => 'Todo usuario nace de un empleado registrado en el taller; asigna su rol o restablece su clave.',
        'puedeCrear'    => $canCreate ?? false,
        'btnNuevoId'    => 'btnNuevoUsuario',
        'btnNuevoTexto' => 'Nuevo Usuario',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table id="tablaUsuarios" class="table table-hover align-middle mb-0 w-100"
                   data-search-placeholder="Buscar empleado, usuario o rol..."
                   data-can-edit="<?= !empty($canEdit) ? '1' : '0' ?>"
                   data-can-delete="<?= !empty($canDelete) ? '1' : '0' ?>"
                   data-self-id="<?= e((string) (usuarioActual()['id_usuario'] ?? '')) ?>">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Cuenta de Acceso</th>
                        <th>Rol</th>
                        <th>Última Entrada</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyUsuarios"></tbody>
            </table>
        </div>
    </div>
</section>

<?php renderModal('seguridad/usuario'); ?>

<script type="module" src="<?= assetUrl('js/Handlers/UsuarioHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
