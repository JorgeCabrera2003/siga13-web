<?php

declare(strict_types=1);

use App\Core\Database;

function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isAjaxRequest(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function jsonResponse(array $payload, int $status = 200): never
{
    if (ob_get_length()) {
        ob_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $mensaje, int $status = 400, array $extra = []): never
{
    jsonResponse(array_merge(['ok' => false, 'resultado' => $status, 'mensaje' => $mensaje], $extra), $status);
}

function verificarSesion(): void
{
    iniciarSesionSegura();
    if (!empty($_SESSION['user']['id_usuario'])) {
        return;
    }
    if (isAjaxRequest()) {
        jsonError('Sesión expirada. Inicia sesión nuevamente.', 401);
    }
    header('Location: ' . BASE_URL . '?page=Login');
    exit;
}

function tienePermiso(string $codigoModulo, string $accion = 'puede_ver'): bool
{
    iniciarSesionSegura();
    return !empty($_SESSION['user']['permisos'][$codigoModulo][$accion]);
}

function registrarBitacora(
    string $codigoModulo,
    string $accion,
    string $tablaAfectada,
    ?string $idRegistro = null,
    ?array $detalle = null,
    ?string $codigoTransaccion = null
): void {
    try {
        iniciarSesionSegura();
        $idUsuario = $_SESSION['user']['id_usuario'] ?? null;
        if (!$idUsuario) {
            return;
        }
        $secPdo = Database::getConnection('security');
        $modStmt = $secPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :cod LIMIT 1');
        $modStmt->execute([':cod' => $codigoModulo]);
        $idModulo = $modStmt->fetchColumn();
        if (!$idModulo) {
            return;
        }
        $msRaw = number_format(microtime(true) * 1000, 0, '', '');
        $idBit = 'BITA' . substr($msRaw, -5) . date('YmdHis') . substr($msRaw, -4);

        $secPdo->prepare(
            'INSERT INTO bitacora (id_bitacora, id_usuario, id_modulo, codigo_transaccion, tabla_afectada, id_registro, accion, detalle_json, ip_origen)
             VALUES (:id, :usu, :mod, :cod_tx, :tabla, :reg, :acc, :det, :ip)'
        )->execute([
            ':id' => $idBit,
            ':usu' => $idUsuario,
            ':mod' => $idModulo,
            ':cod_tx' => $codigoTransaccion,
            ':tabla' => $tablaAfectada,
            ':reg' => $idRegistro,
            ':acc' => strtoupper($accion),
            ':det' => $detalle !== null ? json_encode($detalle, JSON_UNESCAPED_UNICODE) : null,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
        ]);
    } catch (Throwable $e) {
        error_log('[SIGA13 Bitacora] ' . $e->getMessage());
    }
}
