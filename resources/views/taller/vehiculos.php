<?php renderBlock('layouts/app_top', ['activePage' => $activePage ?? 'Vehiculo', 'pageTitle' => $pageTitle ?? 'Vehículos']); ?>

<section aria-label="Flota de vehículos del taller" class="s13-panel s13-fade-in">
    <?php renderBlock('partials/crud_card_header', [
        'titulo'        => 'Vehículos Registrados',
        'subtitulo'     => 'Consulta la placa, marca, modelo, kilometraje y propietario de cada carro que atiende el taller.',
        'puedeCrear'    => tienePermiso('VEHI', 'puede_crear'),
        'btnNuevoId'    => 'btnNuevoVehiculo',
        'btnNuevoTexto' => 'Nuevo Vehículo',
    ]); ?>

    <div class="p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 w-100" id="tablaVehiculos"
                   data-search-placeholder="Buscar por placa, marca, modelo o dueño..."
                   data-can-edit="<?= tienePermiso('VEHI', 'puede_editar') ? '1' : '0' ?>"
                   data-can-delete="<?= tienePermiso('VEHI', 'puede_eliminar') ? '1' : '0' ?>">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Vehículo</th>
                        <th>Propietario</th>
                        <th>Kilometraje</th>
                        <th>Combustible</th>
                        <th>Estado</th>
                        <th class="text-end">Opciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyVehiculos">
                    <tr><td colspan="7" class="text-center py-4 s13-muted">Cargando vehículos...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php
renderModal('taller/vehiculo');
renderModal('taller/bahia_atajo_marca');
renderModal('taller/bahia_atajo_modelo');
?>

<script type="module" src="<?= assetUrl('js/Handlers/VehiculoHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
