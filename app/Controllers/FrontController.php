<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * FrontController único con clase (basado en SabrinaC19/frontcontroller_2025),
 * adaptado para SIGA13 con validación estricta de rutas y guardia de sesión.
 */
final class FrontController
{
    private string $dir;
    private string $controller;
    private string $url;

    public function __construct()
    {
        $this->dir = BASE_PATH . DS . 'app' . DS . 'Controllers' . DS;
        $this->controller = 'Controller.php';

        $ruta = inputRequest('page');
        if ($ruta === '') {
            $ruta = inputRequest('url');
        }
        if ($ruta === '') {
            $ruta = estaAutenticado() ? 'Dashboard' : 'Login';
        }

        $this->url = $ruta;
        $this->getURL();
    }

    private function getURL(): void
    {
        if (!preg_match('/^[A-Z][A-Za-z0-9]{1,40}$/', $this->url)) {
            abortError(404, 'La ruta solicitada no es válida.');
        }

        $routesConfig = require BASE_PATH . DS . 'config' . DS . 'routes.php';
        $publicRoutes = $routesConfig['public'] ?? ['Login', 'Logout'];

        if (!in_array($this->url, $publicRoutes, true)) {
            verificarSesion();
        }

        $archivo = $routesConfig['aliases'][$this->url] ?? ($this->url . $this->controller);
        $baseDir = realpath($this->dir);
        $rutaArchivo = $baseDir !== false ? realpath($baseDir . DS . $archivo) : false;

        if ($rutaArchivo === false || $baseDir === false || !str_starts_with($rutaArchivo, $baseDir . DS) || !is_file($rutaArchivo)) {
            abortError(404, 'La página solicitada no existe.');
        }

        require_once $rutaArchivo;
    }
}
