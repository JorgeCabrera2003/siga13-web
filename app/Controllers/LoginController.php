<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

iniciarSesionSegura();
exigirMetodoApiPost();

if (isPostRequest()) {
    if (inputPost('peticion') !== 'autenticar') {
        jsonError('Petición de inicio de sesión no válida.', 400);
    }

    try {
        $usuario = new Usuario();
        $usuario->setIdentificador(inputPost('identificador'));
        $usuario->setPassword(inputPost('password'));

        $res = $usuario->Transaccion(['peticion' => 'autenticar']);
        $_SESSION['user'] = $res['datos'];

        registrarBitacora('SEGU', 'LOGIN', 'sesion', $res['datos']['id_usuario'], [
            'username' => $res['datos']['username'],
            'rol'      => $res['datos']['nombre_rol'],
        ]);

        jsonResponse([
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Bienvenido a SIGA13, ' . $res['datos']['nombre_completo'],
            'redirect'  => pageUrl('Dashboard'),
        ]);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e, 401));
    }
}

if (estaAutenticado()) {
    redirectTo('Dashboard');
}

renderView('auth/login');
