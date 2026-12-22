<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Trabajador', 'pageTitle' => $pageTitle ?? 'Trabajadores']); ?>

<section aria-label="Personal del taller Auto 2013" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Personal y Mecánicos del Taller',
        'subtitulo'     => 'Registra primero la ficha de cada empleado y mecánico para poder asignarlo en taller o crearle acceso al sistema.',
        'puedeCrear'    => tienePermiso('TRAB', 'puede_crear'),
        'btnNuevoId'    => 'btnNuevoTrabajador',
        'btnNuevoTexto' => 'Nuevo Trabajador',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaTrabajadores"
                   data-search-placeholder="Buscar por nombre, cédula, cargo o especialidad..."
                   data-can-edit="<?= tienePermiso('TRAB', 'puede_editar') ? '1' : '0' ?>"
                   data-can-delete="<?= tienePermiso('TRAB', 'puede_eliminar') ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>Cargo y Especialidad</th>
                        <th>Pago</th>
                        <th>Estado y Acceso</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyTrabajadores">
                    <tr><td colspan="5" class="text-center py-4 s13-muted">Cargando trabajadores...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
renderModal('seguridad/trabajador');
renderModal('auxiliares/atajo_cargo');
renderModal('auxiliares/atajo_especialidad');
?>

<script type="module" src="<?= assetUrl('js/Handlers/TrabajadorHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
