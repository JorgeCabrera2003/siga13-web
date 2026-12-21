<?php

declare(strict_types=1);

use App\Models\System\Papelera;

verificarSesion();
requerirPermiso('PAPE', 'puede_ver', 'No tienes permiso para acceder a la Papelera.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('PAPE', $peticion, [
        'restaurar'           => 'puede_editar',
        'eliminar_definitivo' => 'puede_eliminar',
    ]);

    try {
        $model = new Papelera();
        if (in_array($peticion, ['restaurar', 'eliminar_definitivo'], true)) {
            $model->setEntidad(inputPost('entidad'));
            $model->setIdRegistro(inputPost('id_registro'));
        }

        ejecutarTransaccion($model, $peticion, [
            'modulo'   => 'PAPE',
            'tabla'    => inputPost('entidad') ?: 'papelera',
            'pk'       => 'id_registro',
            'acciones' => ['restaurar', 'eliminar_definitivo'],
        ]);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/papelera', [
    'activePage' => 'Papelera',
    'pageTitle'  => 'Papelera de Reciclaje',
]);
