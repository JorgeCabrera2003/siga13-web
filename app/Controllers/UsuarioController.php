<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

verificarSesion();
requerirPermiso('USUA', 'puede_ver', 'No tienes permiso para gestionar Usuarios del Sistema.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('USUA', $peticion, [
        'registrar_admin' => 'puede_crear',
        'modificar_admin' => 'puede_editar',
        'eliminar_admin'  => 'puede_eliminar',
    ]);

    try {
        $model = new Usuario();

        if (in_array($peticion, ['listar_admin', 'empleados_disponibles'], true)) {
            ejecutarTransaccion($model, $peticion);
        }

        if (in_array($peticion, ['obtener_admin', 'eliminar_admin'], true)) {
            $model->setIdUsuario(inputPost('id_usuario'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'USUA',
                'tabla'    => 'usuario',
                'pk'       => 'id_usuario',
                'acciones' => ['eliminar_admin'],
            ]);
        }

        if ($peticion === 'registrar_admin') {
            $pass = inputPost('password');
            $conf = inputPost('password_confirmar');
            if ($conf !== '' && $pass !== $conf) {
                jsonError('La contraseña y su confirmación no coinciden.', 422);
            }
            $model->setIdTrabajador(inputPost('id_trabajador'));
            $model->setIdRol(inputPost('id_rol'));
            $model->setUsername(inputPost('username'));
            $model->setNombreCompleto(inputPost('nombre_completo'));
            $model->setCorreo(inputPost('correo'));
            $model->setPassword($pass);

            ejecutarTransaccion($model, 'registrar_admin', [
                'modulo'   => 'USUA',
                'tabla'    => 'usuario',
                'pk'       => 'id_usuario',
                'acciones' => ['registrar_admin'],
            ]);
        }

        if ($peticion === 'modificar_admin') {
            $passNueva = inputPost('password_nueva');
            $conf = inputPost('password_confirmar');
            if ($passNueva !== '' && $conf !== '' && $passNueva !== $conf) {
                jsonError('La nueva contraseña y su confirmación no coinciden.', 422);
            }
            $model->setIdUsuario(inputPost('id_usuario'));
            $model->setIdRol(inputPost('id_rol'));
            $model->setUsername(inputPost('username'));
            $model->setNombreCompleto(inputPost('nombre_completo'));
            $model->setCorreo(inputPost('correo'));
            $model->setEstado(inputPostInt('estado', 1));
            if ($passNueva !== '') {
                $model->setPasswordNueva($passNueva);
            }

            ejecutarTransaccion($model, 'modificar_admin', [
                'modulo'   => 'USUA',
                'tabla'    => 'usuario',
                'pk'       => 'id_usuario',
                'acciones' => ['modificar_admin'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/usuarios', [
    'activePage' => 'Usuario',
    'pageTitle'  => 'Usuarios del Sistema',
    'canCreate'  => tienePermiso('USUA', 'puede_crear'),
    'canEdit'    => tienePermiso('USUA', 'puede_editar'),
    'canDelete'  => tienePermiso('USUA', 'puede_eliminar'),
]);
