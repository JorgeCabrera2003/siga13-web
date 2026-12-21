<?php

declare(strict_types=1);

use App\Models\Security\Sesion;

exigirMetodoApiPost();
$user = usuarioActual();

if (!empty($user['id_usuario'])) {
    registrarBitacora('SEGU', 'LOGOUT', 'sesion', (string) $user['id_usuario']);
    if (!empty($user['token_hash'])) {
        $sesion = new Sesion();
        $sesion->setTokenHash((string) $user['token_hash']);
        $sesion->Transaccion(['peticion' => 'cerrar']);
    }
}

destruirSesionSegura();
redirectTo('Login');
