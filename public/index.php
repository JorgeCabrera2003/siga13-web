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
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use App\Controllers\FrontController;

try {
    (new FrontController())->dispatch();
} catch (Throwable $e) {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if ($isAjax) {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => false,
            'resultado' => 500,
            'mensaje' => 'Error interno del servidor',
            'detalle' => $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(500);
    echo '<h1>Error en SIGA13</h1><p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
}
