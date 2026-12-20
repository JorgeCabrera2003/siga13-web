<?php

declare(strict_types=1);

namespace App\Controllers;

final class FrontController
{
    private const ROUTES = [
        'Login'             => LoginController::class,
        'Logout'            => LogoutController::class,
        'Dashboard'         => DashboardController::class,
        'CategoriaRepuesto' => CategoriaRepuestoController::class,
    ];

    public function dispatch(): void
    {
        $page = trim((string) ($_REQUEST['page'] ?? ''));
        if ($page === '') {
            $page = !empty($_SESSION['user']['id_usuario']) ? 'Dashboard' : 'Login';
        }

        $controllerClass = self::ROUTES[$page] ?? null;
        if ($controllerClass === null || !class_exists($controllerClass)) {
            http_response_code(404);
            require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'errors' . DS . '404.php';
            exit;
        }

        $controller = new $controllerClass();
        $controller->handle();
    }
}
