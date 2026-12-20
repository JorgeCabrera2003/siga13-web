<?php

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

define('DS', DIRECTORY_SEPARATOR);
define('BASE_PATH', dirname(__DIR__));

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/\\');
define('BASE_URL', rtrim($protocol . $host . $scriptDir, '/\\') . '/');

date_default_timezone_set('America/Caracas');
iniciarSesionSegura();

try {
    require_once BASE_PATH . DS . 'app' . DS . 'Controllers' . DS . 'FrontController.php';
} catch (Throwable $e) {
    if (isAjaxRequest()) {
        jsonError('Error interno del servidor: ' . $e->getMessage(), 500);
    }
    http_response_code(500);
    echo '<h1>Error en SIGA13</h1><p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}
