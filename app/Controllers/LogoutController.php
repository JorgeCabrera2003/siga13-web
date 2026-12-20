<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

iniciarSesionSegura();

if (!empty($_SESSION['user']['id_usuario'])) {
    registrarBitacora('SEGU', 'LOGOUT', 'sesion', $_SESSION['user']['id_usuario']);
    if (!empty($_SESSION['user']['token_hash'])) {
        $usuario = new Usuario();
        $usuario->setTokenHash((string) $_SESSION['user']['token_hash']);
        $usuario->Transaccion(['peticion' => 'cerrar_sesion']);
    }
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

header('Location: ' . BASE_URL . '?page=Login');
exit;
