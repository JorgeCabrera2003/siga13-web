<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

verificarSesion();

$user = usuarioActual();
$idUsuario = (string) ($user['id_usuario'] ?? '');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $model = new Usuario();
        $model->setIdUsuario($idUsuario);

        if ($peticion === 'actualizar_perfil') {
            $model->setNombreCompleto(inputPost('nombre_completo'));
            $model->setCorreo(inputPost('correo'));
            $res = $model->Transaccion(['peticion' => 'actualizar_perfil']);
            if (!empty($res['ok'])) {
                $_SESSION['user']['nombre_completo'] = $res['data']['nombre_completo'];
                $_SESSION['user']['correo'] = $res['data']['correo'];
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario', $idUsuario, $res['data']);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        if ($peticion === 'cambiar_password') {
            $model->setPasswordActual(inputPost('password_actual'));
            $model->setPasswordNueva(inputPost('password_nueva'));
            $res = $model->Transaccion(['peticion' => 'cambiar_password']);
            if (!empty($res['ok'])) {
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario', $idUsuario, ['accion' => 'cambio_clave']);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError($e->getMessage(), 400);
    }
}

$model = new Usuario();
$model->setIdUsuario($idUsuario);
$resPerfil = $model->Transaccion(['peticion' => 'obtener_perfil']);

renderView('auth/perfil', [
    'perfil'     => $resPerfil['data']['usuario'],
    'empleado'   => $resPerfil['data']['empleado'],
    'permisos'   => $user['permisos'] ?? [],
    'activePage' => 'Perfil',
    'pageTitle'  => 'Mi Perfil de Usuario',
]);
