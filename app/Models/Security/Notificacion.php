<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;
use RuntimeException;

final class Notificacion extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idNotificacion = '';
    private string $idUsuario = '';
    private string $titulo = '';
    private string $mensaje = '';
    private string $tipo = 'sistema';

    public function setIdNotificacion(string $val): void { $this->idNotificacion = $this->validarPatron($val, 'id', 'Notificación'); }
    public function setIdUsuario(string $val): void { $this->idUsuario = $this->validarPatron($val, 'id', 'Usuario'); }
    public function setTitulo(string $val): void { $this->titulo = $this->limpiarTexto($val); }
    public function setMensaje(string $val): void { $this->mensaje = $this->limpiarTexto($val); }
    public function setTipo(string $val): void
    {
        $this->tipo = in_array($val, ['stock', 'orden', 'deuda', 'aceite', 'sistema'], true) ? $val : 'sistema';
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'        => $this->listarPorUsuario(),
            'marcar_leida'  => $this->marcarLeida(),
            'marcar_todas'  => $this->marcarTodasLeidas(),
            'crear'         => $this->crear(),
            default         => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarPorUsuario(): array
    {
        $pdo = $this->LlamarConexion('security');
        $stmt = $pdo->prepare(
            'SELECT id_notificacion, titulo, mensaje, tipo, leida, fecha_creacion
             FROM notificacion WHERE id_usuario = :usu
             ORDER BY leida ASC, fecha_creacion DESC LIMIT 20'
        );
        $stmt->execute([':usu' => $this->idUsuario]);
        $rows = $stmt->fetchAll();

        $cStmt = $pdo->prepare('SELECT COUNT(*) FROM notificacion WHERE id_usuario = :usu AND leida = 0');
        $cStmt->execute([':usu' => $this->idUsuario]);
        $noLeidas = (int) $cStmt->fetchColumn();

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => ['items' => $rows, 'no_leidas' => $noLeidas]];
    }

    private function marcarLeida(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $chk = $pdo->prepare('SELECT id_notificacion FROM notificacion WHERE id_notificacion = :id AND id_usuario = :usu LIMIT 1');
            $chk->execute([':id' => $this->idNotificacion, ':usu' => $this->idUsuario]);
            if (!$chk->fetch()) {
                throw new RuntimeException('La notificación solicitada no existe.');
            }
            $pdo->prepare('UPDATE notificacion SET leida = 1 WHERE id_notificacion = :id AND id_usuario = :usu')
                ->execute([':id' => $this->idNotificacion, ':usu' => $this->idUsuario]);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Notificación marcada como leída.'];
        });
    }

    private function marcarTodasLeidas(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $pdo->prepare('UPDATE notificacion SET leida = 1 WHERE id_usuario = :usu AND leida = 0')
                ->execute([':usu' => $this->idUsuario]);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Todas las notificaciones fueron marcadas como leídas.'];
        });
    }

    private function crear(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $id = self::generarId('NOTI');
            $pdo->prepare(
                'INSERT INTO notificacion (id_notificacion, id_usuario, titulo, mensaje, tipo, leida)
                 VALUES (:id, :usu, :tit, :msg, :tip, 0)'
            )->execute([
                ':id'  => $id,
                ':usu' => $this->idUsuario,
                ':tit' => $this->titulo,
                ':msg' => $this->mensaje,
                ':tip' => $this->tipo,
            ]);
            return ['ok' => true, 'resultado' => 201, 'data' => ['id_notificacion' => $id]];
        });
    }
}
