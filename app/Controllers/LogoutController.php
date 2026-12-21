<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

exigirMetodoApiPost();
$user = usuarioActual();

if (!empty($user['id_usuario'])) {
    registrarBitacora('SEGU', 'LOGOUT', 'sesion', $user['id_usuario']);
    if (!empty($user['token_hash'])) {
        $usuario = new Usuario();
        $usuario->setTokenHash((string) $user['token_hash']);
        $usuario->Transaccion(['peticion' => 'cerrar_sesion']);
    }
}

destruirSesionSegura();
redirectTo('Login');
