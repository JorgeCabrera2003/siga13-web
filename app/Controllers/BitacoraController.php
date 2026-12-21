<?php

declare(strict_types=1);

use App\Models\Security\Bitacora;

verificarSesion();
requerirPermiso('BITA', 'puede_ver', 'No tienes permiso para acceder a la Bitácora y Auditoría.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $model = new Bitacora();

        if ($peticion === 'listar') {
            $model->setCodigoModulo(inputPost('codigo_modulo'));
            $model->setAccion(inputPost('accion'));
            $model->setFechaDesde(inputPost('fecha_desde'));
            $model->setFechaHasta(inputPost('fecha_hasta'));
            ejecutarTransaccion($model, 'listar');
        }

        if ($peticion === 'obtener') {
            $model->setIdBitacora(inputPost('id_bitacora'));
            ejecutarTransaccion($model, 'obtener');
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/bitacora', [
    'activePage' => 'Bitacora',
    'pageTitle'  => 'Bitácora y Auditoría',
]);
