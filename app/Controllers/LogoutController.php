<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Security\Usuario;
use App\Traits\AuthSessionTrait;
use App\Traits\BitacoraTrait;

final class LogoutController
{
    use AuthSessionTrait;
    use BitacoraTrait;

    public function handle(): void
    {
        $this->iniciarSesionSegura();
        if (!empty($_SESSION['user']['id_usuario'])) {
            $this->registrarBitacora('SEGU', 'LOGOUT', 'sesion', $_SESSION['user']['id_usuario']);
            if (!empty($_SESSION['user']['token_hash'])) {
                (new Usuario())->cerrarSesion((string) $_SESSION['user']['token_hash']);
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
    }
}
