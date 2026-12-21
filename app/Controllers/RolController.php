<?php

declare(strict_types=1);

use App\Models\Security\Rol;

verificarSesion();
requerirPermiso('ROLE', 'puede_ver', 'No tienes permiso para gestionar Roles y Permisos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('ROLE', $peticion, [
        'registrar' => 'puede_crear',
        'modificar' => 'puede_editar',
        'eliminar'  => 'puede_eliminar',
    ]);

    try {
        $model = new Rol();

        if ($peticion === 'listar') {
            ejecutarTransaccion($model, 'listar');
        }

        if (in_array($peticion, ['obtener', 'eliminar'], true)) {
            $model->setIdRol(inputPost('id_rol'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'ROLE',
                'tabla'    => 'rol',
                'pk'       => 'id_rol',
                'acciones' => ['eliminar'],
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $model->setIdRol(inputPost('id_rol'));
            }
            $model->setNombreRol(inputPost('nombre_rol'));
            $model->setDescripcion(inputPost('descripcion'));
            $model->setEstado(inputPostInt('estado', 1));
            $model->setPermisos($_POST['permisos'] ?? '[]');

            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'ROLE',
                'tabla'    => 'rol',
                'pk'       => 'id_rol',
                'acciones' => ['registrar', 'modificar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/roles', [
    'activePage' => 'Rol',
    'pageTitle'  => 'Roles y Permisos',
    'canCreate'  => tienePermiso('ROLE', 'puede_crear'),
    'canEdit'    => tienePermiso('ROLE', 'puede_editar'),
    'canDelete'  => tienePermiso('ROLE', 'puede_eliminar'),
]);
