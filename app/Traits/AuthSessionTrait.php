<?php

declare(strict_types=1);

namespace App\Traits;

trait AuthSessionTrait
{
    protected function iniciarSesionSegura(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    protected function verificarSesion(): void
    {
        $this->iniciarSesionSegura();
        if (empty($_SESSION['user']['id_usuario'])) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'resultado' => 401, 'mensaje' => 'Sesión expirada. Inicia sesión nuevamente.'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            header('Location: ' . BASE_URL . '?page=Login');
            exit;
        }
    }

    protected function tienePermiso(string $codigoModulo, string $accion = 'puede_ver'): bool
    {
        $this->iniciarSesionSegura();
        $permisos = $_SESSION['user']['permisos'] ?? [];
        return !empty($permisos[$codigoModulo][$accion]);
    }
}
