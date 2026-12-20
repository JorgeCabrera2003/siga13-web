<?php

declare(strict_types=1);

namespace App\Traits;

use App\Core\Database;

trait BitacoraTrait
{
    use IdGeneratorTrait;

    protected function registrarBitacora(
        string $codigoModulo,
        string $accion,
        string $tablaAfectada,
        ?string $idRegistro = null,
        ?array $detalle = null,
        ?string $codigoTransaccion = null
    ): void {
        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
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

            $stmt = $secPdo->prepare(
                'INSERT INTO bitacora (id_bitacora, id_usuario, id_modulo, codigo_transaccion, tabla_afectada, id_registro, accion, detalle_json, ip_origen)
                 VALUES (:id, :usu, :mod, :cod_tx, :tabla, :reg, :acc, :det, :ip)'
            );
            $stmt->execute([
                ':id' => self::generarId('BITA'),
                ':usu' => $idUsuario,
                ':mod' => $idModulo,
                ':cod_tx' => $codigoTransaccion,
                ':tabla' => $tablaAfectada,
                ':reg' => $idRegistro,
                ':acc' => strtoupper($accion),
                ':det' => $detalle !== null ? json_encode($detalle, JSON_UNESCAPED_UNICODE) : null,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ]);
        } catch (\Throwable $e) {
            // No interrumpir flujo principal si falla auditoría
            error_log('[SIGA13 BitacoraTrait] ' . $e->getMessage());
        }
    }
}
