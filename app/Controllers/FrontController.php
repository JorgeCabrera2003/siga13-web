<?php

declare(strict_types=1);

$page = trim((string) ($_REQUEST['page'] ?? ''));
if ($page === '') {
    $page = !empty($_SESSION['user']['id_usuario']) ? 'Dashboard' : 'Login';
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
    http_response_code(404);
    require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'errors' . DS . '404.php';
    exit;
}

require_once $ruta;
