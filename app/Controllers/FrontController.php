<?php

declare(strict_types=1);

/**
 * FrontController dinámico por convención (Convention over Configuration):
 * ?page=NombreModulo -> app/Controllers/NombreModuloController.php
 * Protegido contra Path Traversal y con guardia de sesión automática.
 */
$page = inputRequest('page');
if ($page === '') {
    $page = inputRequest('url');
}
if ($page === '') {
    $page = estaAutenticado() ? 'Dashboard' : 'Login';
}

if (!preg_match('/^[A-Z][A-Za-z0-9]{1,40}$/', $page)) {
    abortError(404, 'La ruta solicitada no es válida.');
}

$routesConfig = require BASE_PATH . DS . 'config' . DS . 'routes.php';
$publicRoutes = $routesConfig['public'] ?? ['Login', 'Logout'];

if (!in_array($page, $publicRoutes, true)) {
    verificarSesion();
}

$archivo = $routesConfig['aliases'][$page] ?? "{$page}Controller.php";
$controllersDir = realpath(BASE_PATH . DS . 'app' . DS . 'Controllers');
$ruta = $controllersDir !== false ? realpath($controllersDir . DS . $archivo) : false;

if ($ruta === false || $controllersDir === false || !str_starts_with($ruta, $controllersDir . DS) || !is_file($ruta)) {
    abortError(404, 'La página solicitada no existe.');
}

require_once $ruta;
