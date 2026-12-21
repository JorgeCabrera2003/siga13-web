<?php

declare(strict_types=1);

use App\Models\System\PuestoTaller;

verificarSesion();
requerirPermiso('PUES', 'puede_ver', 'No tienes permiso para acceder a Puestos del Galpón.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('PUES', $peticion, [
        'registrar'             => 'puede_crear',
        'modificar'             => 'puede_editar',
        'cambiar_estado_fisico' => 'puede_editar',
        'eliminar'              => 'puede_eliminar',
    ]);

    try {
        $model = new PuestoTaller();

        if ($peticion === 'listar') {
            ejecutarTransaccion($model, 'listar');
        }

        if (in_array($peticion, ['obtener', 'eliminar'], true)) {
            $model->setIdPuesto(inputPost('id_puesto'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['eliminar'],
            ]);
        }

        if ($peticion === 'cambiar_estado_fisico') {
            $model->setIdPuesto(inputPost('id_puesto'));
            $model->setEstadoFisico(inputPost('estado_fisico', 'Disponible'));
            ejecutarTransaccion($model, 'cambiar_estado_fisico', [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['cambiar_estado_fisico'],
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $model->setIdPuesto(inputPost('id_puesto'));
            }
            $model->setCodigoPuesto(inputPost('codigo_puesto'));
            $model->setNombrePuesto(inputPost('nombre_puesto'));
            $model->setZona(inputPost('zona', 'Galpon'));
            $model->setEspecialidad(inputPost('especialidad_sugerida'));
            $model->setPosX((int) inputPost('pos_x', '1'));
            $model->setPosY((int) inputPost('pos_y', '1'));
            $model->setEstadoFisico(inputPost('estado_fisico', 'Disponible'));

            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['registrar', 'modificar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/puestos_taller', [
    'canCreate' => tienePermiso('PUES', 'puede_crear'),
    'canEdit'   => tienePermiso('PUES', 'puede_editar'),
    'canDelete' => tienePermiso('PUES', 'puede_eliminar'),
]);
