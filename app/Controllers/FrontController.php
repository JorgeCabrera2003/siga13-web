<?php

declare(strict_types=1);

$page = inputRequest('page');
if ($page === '') {
    $page = estaAutenticado() ? 'Dashboard' : 'Login';
}

$archivo = match ($page) {
    'Login'             => 'LoginController.php',
    'Logout'            => 'LogoutController.php',
    'Dashboard'         => 'DashboardController.php',
    'CategoriaRepuesto' => 'CategoriaRepuestoController.php',
    default             => null,
};

$ruta = $archivo !== null ? BASE_PATH . DS . 'app' . DS . 'Controllers' . DS . $archivo : null;
if ($ruta === null || !file_exists($ruta)) {
    abortError(404, 'La página solicitada no existe.');
}

require_once $ruta;
