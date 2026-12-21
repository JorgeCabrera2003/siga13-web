<?php

declare(strict_types=1);

use App\Models\System\ControlBahias;

verificarSesion();
requerirPermiso('OCUP', 'puede_ver', 'No tienes permiso para acceder al Control de Bahías.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('OCUP', $peticion, [
        'ingresar'              => 'puede_crear',
        'ingresar_rapido'       => 'puede_crear',
        'trasladar'             => 'puede_editar',
        'actualizar_orden'      => 'puede_editar',
        'liberar'               => 'puede_editar',
        'cambiar_estado_puesto' => 'puede_editar',
    ]);

    try {
        $model = new ControlBahias();

        if ($peticion === 'mapa') {
            ejecutarTransaccion($model, 'mapa');
        }

        if ($peticion === 'ingresar') {
            $model->setIdPuesto(inputPost('id_puesto'));
            $model->setIdVehiculo(inputPost('id_vehiculo'));
            $model->setIdTrabajadorJefe(inputPost('id_trabajador_jefe'));
            $model->setEstadoOrden(inputPost('estado_orden', 'En_Diagnostico'));
            $model->setFallaReportada(inputPost('falla_reportada'));
            ejecutarTransaccion($model, 'ingresar', [
                'modulo'   => 'OCUP',
                'tabla'    => 'movimiento_puesto',
                'pk'       => 'id_orden',
                'acciones' => ['ingresar'],
            ]);
        }

        if ($peticion === 'ingresar_rapido') {
            $model->setIdPuesto(inputPost('id_puesto'));
            $model->setDatosRapidos($_POST);
            $model->setIdTrabajadorJefe(inputPost('id_trabajador_jefe'));
            $model->setEstadoOrden(inputPost('estado_orden', 'Recepcionada'));
            $model->setFallaReportada(inputPost('falla_reportada'));
            ejecutarTransaccion($model, 'ingresar_rapido', [
                'modulo'   => 'OCUP',
                'tabla'    => 'movimiento_puesto',
                'pk'       => 'id_orden',
                'acciones' => ['ingresar_rapido'],
            ]);
        }

        if ($peticion === 'trasladar') {
            $model->setIdOrden(inputPost('id_orden'));
            $model->setIdPuesto(inputPost('id_puesto_origen'));
            $model->setIdPuestoDestino(inputPost('id_puesto_destino'));
            $model->setMotivo(inputPost('motivo'));
            ejecutarTransaccion($model, 'trasladar', [
                'modulo'   => 'OCUP',
                'tabla'    => 'movimiento_puesto',
                'pk'       => 'id_orden',
                'acciones' => ['trasladar'],
            ]);
        }

        if ($peticion === 'actualizar_orden') {
            $model->setIdOrden(inputPost('id_orden'));
            $model->setEstadoOrden(inputPost('estado_orden', 'En_Diagnostico'));
            $model->setIdTrabajadorJefe(inputPost('id_trabajador_jefe'));
            $model->setDiagnosticoTecnico(inputPost('diagnostico_tecnico'));
            ejecutarTransaccion($model, 'actualizar_orden', [
                'modulo'   => 'OCUP',
                'tabla'    => 'orden_trabajo',
                'pk'       => 'id_orden',
                'acciones' => ['actualizar_orden'],
            ]);
        }

        if ($peticion === 'liberar') {
            $model->setIdOrden(inputPost('id_orden'));
            $model->setEstadoSalida(inputPost('estado_salida', 'Entregada'));
            $model->setMotivo(inputPost('motivo'));
            ejecutarTransaccion($model, 'liberar', [
                'modulo'   => 'OCUP',
                'tabla'    => 'movimiento_puesto',
                'pk'       => 'id_orden',
                'acciones' => ['liberar'],
            ]);
        }

        if ($peticion === 'cambiar_estado_puesto') {
            $model->setIdPuesto(inputPost('id_puesto'));
            $model->setEstadoFisico(inputPost('estado_fisico', 'Disponible'));
            ejecutarTransaccion($model, 'cambiar_estado_puesto', [
                'modulo'   => 'OCUP',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['cambiar_estado_puesto'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/control_bahias', [
    'canCreate' => tienePermiso('OCUP', 'puede_crear'),
    'canEdit'   => tienePermiso('OCUP', 'puede_editar'),
]);
