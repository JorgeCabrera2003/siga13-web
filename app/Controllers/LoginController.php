<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Security\Usuario;
use App\Traits\AuthSessionTrait;
use App\Traits\BitacoraTrait;
use App\Traits\ResponseTrait;
use Throwable;

final class LoginController
{
    use AuthSessionTrait;
    use BitacoraTrait;
    use ResponseTrait;

    public function handle(): void
    {
        $this->iniciarSesionSegura();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['peticion'] ?? '') === 'autenticar') {
            try {
                $usuario = new Usuario();
                $datos = $usuario->autenticar(
                    (string) ($_POST['identificador'] ?? ''),
                    (string) ($_POST['password'] ?? '')
                );
                $_SESSION['user'] = $datos;
                $this->registrarBitacora('SEGU', 'LOGIN', 'sesion', $datos['id_usuario'], [
                    'username' => $datos['username'],
                    'rol' => $datos['nombre_rol'],
                ]);

                $this->jsonResponse([
                    'ok' => true,
                    'resultado' => 200,
                    'mensaje' => 'Bienvenido a SIGA13, ' . $datos['nombre_completo'],
                    'redirect' => BASE_URL . '?page=Dashboard',
                ]);
            } catch (Throwable $e) {
                $this->jsonError($e->getMessage(), 401);
            }
        }

        if (!empty($_SESSION['user']['id_usuario'])) {
            header('Location: ' . BASE_URL . '?page=Dashboard');
            exit;
        }

        require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'auth' . DS . 'login.php';
    }
}
