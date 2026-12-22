<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.sesion (SRP).
 */
final class Sesion extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idUsuario = '';
    private string $tokenHash = '';

    public function setIdUsuario(string $val): void
    {
        $this->idUsuario = $this->validarPatron($val, 'id', 'Usuario');
    }

    public function setTokenHash(string $val): void
    {
        $this->tokenHash = trim($val);
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'abrir'  => $this->abrir(),
            'cerrar' => $this->cerrar(),
            default  => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function abrir(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $pdo->exec('UPDATE sesion SET activa = 0 WHERE activa = 1 AND expira_en < NOW()');
            $tokenHash = hash('sha256', bin2hex(random_bytes(32)));
            $pdo->prepare(
                'INSERT INTO sesion (id_sesion, id_usuario, token_hash, ip_origen, user_agent, fecha_inicio, expira_en, activa)
                 VALUES (:id, :usu, :tok, :ip, :ua, NOW(), DATE_ADD(NOW(), INTERVAL 8 HOUR), 1)'
            )->execute([
                ':id'  => self::generarId('SESI'),
                ':usu' => $this->idUsuario,
                ':tok' => $tokenHash,
                ':ip'  => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ':ua'  => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'CLI'), 0, 250),
            ]);

            return ['ok' => true, 'resultado' => 201, 'data' => ['token_hash' => $tokenHash]];
        });
    }

    private function cerrar(): array
    {
        if ($this->tokenHash !== '') {
            $this->conTransaccion('security', function (PDO $pdo): void {
                $pdo->prepare('UPDATE sesion SET activa = 0 WHERE token_hash = :tok')
                    ->execute([':tok' => $this->tokenHash]);
            });
        }
        return ['ok' => true, 'resultado' => 200];
    }
}
