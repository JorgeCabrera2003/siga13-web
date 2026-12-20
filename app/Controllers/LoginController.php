<?php

declare(strict_types=1);

use App\Models\Security\Usuario;

iniciarSesionSegura();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['peticion'] ?? '') === 'autenticar') {
    try {
        $usuario = new Usuario();
        $usuario->setIdentificador((string) ($_POST['identificador'] ?? ''));
        $usuario->setPassword((string) ($_POST['password'] ?? ''));

        $res = $usuario->Transaccion(['peticion' => 'autenticar']);
        $_SESSION['user'] = $res['datos'];

        registrarBitacora('SEGU', 'LOGIN', 'sesion', $res['datos']['id_usuario'], [
            'username' => $res['datos']['username'],
            'rol'      => $res['datos']['nombre_rol'],
        ]);

        jsonResponse([
            'ok'       => true,
            'resultado'=> 200,
            'mensaje'  => 'Bienvenido a SIGA13, ' . $res['datos']['nombre_completo'],
            'redirect' => BASE_URL . '?page=Dashboard',
        ]);
    } catch (Throwable $e) {
        jsonError($e->getMessage(), 401);
    }
}

if (!empty($_SESSION['user']['id_usuario'])) {
    header('Location: ' . BASE_URL . '?page=Dashboard');
    exit;
}

require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'auth' . DS . 'login.php';
