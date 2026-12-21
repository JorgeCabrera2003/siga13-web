<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo de Catálogo de Métodos de Pago (Bimoneda USD / Bs y Cashea).
 */
final class MetodoPago extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $nombre = '';
    private string $monedaBase = 'USD';
    private int $esCreditoCuotas = 0;
    private int $estado = 1;

    public function setId(string $val): void { $this->id = $this->validarPatron($val, 'id', 'Método de pago'); }
    public function setNombre(string $val): void { $this->nombre = $this->validarPatron($val, 'nombre_objeto', 'Nombre del método'); }
    public function setMonedaBase(string $val): void
    {
        $val = strtoupper(trim($val));
        if (!in_array($val, ['USD', 'BS'], true)) {
            throw new InvalidArgumentException('La moneda base debe ser USD o BS.');
        }
        $this->monedaBase = $val;
    }
    public function setEsCreditoCuotas(int $val): void { $this->esCreditoCuotas = $val === 1 ? 1 : 0; }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'    => $this->listar(),
            'obtener'   => $this->obtenerPorId(),
            'registrar' => $this->registrar(),
            'modificar' => $this->modificar(),
            'eliminar'  => $this->eliminar(),
            default     => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_metodo_pago, nombre, moneda_base, es_credito_cuotas, estado
             FROM metodo_pago
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, moneda_base DESC, nombre ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarActivo($pdo, $this->id);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $this->verificarNombreUnico($pdo, $this->nombre);

        $this->id = self::generarId('MPAG');
        $pdo->prepare(
            'INSERT INTO metodo_pago (id_metodo_pago, nombre, moneda_base, es_credito_cuotas, estado)
             VALUES (:id, :nom, :mon, :cred, 1)'
        )->execute([
            ':id'   => $this->id,
            ':nom'  => $this->nombre,
            ':mon'  => $this->monedaBase,
            ':cred' => $this->esCreditoCuotas,
        ]);

        $row = $this->buscarActivo($pdo, $this->id);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Método de pago registrado correctamente.', 'data' => $row];
    }

    private function modificar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $this->buscarActivo($pdo, $this->id);
        $this->verificarNombreUnico($pdo, $this->nombre, $this->id);

        $pdo->prepare(
            'UPDATE metodo_pago
             SET nombre = :nom, moneda_base = :mon, es_credito_cuotas = :cred, estado = :est
             WHERE id_metodo_pago = :id AND eliminado_en IS NULL'
        )->execute([
            ':id'   => $this->id,
            ':nom'  => $this->nombre,
            ':mon'  => $this->monedaBase,
            ':cred' => $this->esCreditoCuotas,
            ':est'  => $this->estado,
        ]);

        $row = $this->buscarActivo($pdo, $this->id);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Método de pago actualizado correctamente.', 'data' => $row];
    }

    private function eliminar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarActivo($pdo, $this->id);

        $usuarioElimina = $_SESSION['user']['username'] ?? 'sistema';
        $pdo->prepare(
            'UPDATE metodo_pago SET eliminado_en = NOW(), eliminado_por = :usu, estado = 0
             WHERE id_metodo_pago = :id AND eliminado_en IS NULL'
        )->execute([
            ':id'  => $this->id,
            ':usu' => substr((string) $usuarioElimina, 0, 35),
        ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Método \"{$row['nombre']}\" enviado a la papelera.",
            'data'      => ['id_metodo_pago' => $this->id, 'nombre' => $row['nombre']],
        ];
    }

    private function buscarActivo(PDO $pdo, string $id): array
    {
        $stmt = $pdo->prepare(
            'SELECT id_metodo_pago, nombre, moneda_base, es_credito_cuotas, estado
             FROM metodo_pago WHERE id_metodo_pago = :id AND eliminado_en IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Método de pago no encontrado.');
        }
        return $row;
    }

    private function verificarNombreUnico(PDO $pdo, string $nombre, string $excluirId = ''): void
    {
        $sql = 'SELECT id_metodo_pago, eliminado_en FROM metodo_pago WHERE LOWER(nombre) = LOWER(:nom)';
        $params = [':nom' => $nombre];
        if ($excluirId !== '') {
            $sql .= ' AND id_metodo_pago <> :id';
            $params[':id'] = $excluirId;
        }
        $stmt = $pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $dup = $stmt->fetch();
        if ($dup) {
            $msg = !empty($dup['eliminado_en'])
                ? 'Ya existe un método de pago con ese nombre en la Papelera.'
                : 'Ya existe un método de pago con ese nombre.';
            throw new RuntimeException($msg);
        }
    }
}
