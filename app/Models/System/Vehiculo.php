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
 * Modelo dueño exclusivo de la tabla siga13_sistema.vehiculo (SRP).
 */
final class Vehiculo extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idVehiculo = '';
    private string $idCliente = '';
    private string $placa = '';
    private string $idModelo = '';
    private int $anio = 2020;
    private string $color = 'Blanco';
    private int $kilometraje = 0;

    public function setIdVehiculo(string $val): void { $this->idVehiculo = $this->validarPatron($val, 'id', 'Vehículo'); }
    public function setIdCliente(string $val): void { $this->idCliente = $this->validarPatron($val, 'id', 'Cliente'); }
    public function setPlaca(string $val): void
    {
        $clean = strtoupper(preg_replace('/\s+/', '', $val) ?? '');
        $this->placa = $this->validarPatron($clean, 'placa', 'Placa del vehículo');
    }
    public function setIdModelo(string $val): void
    {
        $this->idModelo = $this->validarPatron($val, 'id', 'Modelo del vehículo');
    }
    public function setAnio(int $val): void { $this->anio = max(1970, min((int) date('Y') + 1, $val)); }
    public function setColor(string $val): void
    {
        $c = trim($val) ?: 'Blanco';
        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]{3,35}$/u', $c)) {
            throw new InvalidArgumentException('El color seleccionado no es válido.');
        }
        $this->color = $c;
    }
    public function setKilometraje(int $val): void { $this->kilometraje = max(0, $val); }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar_activos'  => $this->listarActivos(),
            'mapa_todos'      => $this->mapaTodos(),
            'validar_activo'  => $this->validarActivo(),
            'buscar_por_placa'=> $this->buscarPorPlaca(),
            'registrar'       => $this->registrar(),
            default           => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_vehiculo, id_cliente, placa, id_modelo, anio, color, kilometraje_actual
             FROM vehiculo
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY placa ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_vehiculo, id_cliente, placa, id_modelo, anio, color, kilometraje_actual FROM vehiculo'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_vehiculo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function validarActivo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_vehiculo, id_cliente FROM vehiculo WHERE id_vehiculo = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idVehiculo]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('Vehículo no encontrado o inactivo.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function buscarPorPlaca(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_vehiculo, id_cliente FROM vehiculo WHERE placa = :pl LIMIT 1');
        $stmt->execute([':pl' => $this->placa]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $id = self::generarId('VEHI');
            $pdo->prepare(
                'INSERT INTO vehiculo (id_vehiculo, id_cliente, placa, id_modelo, anio, color, tipo_combustible, kilometraje_actual, estado)
                 VALUES (:id, :cli, :pl, :idmod, :anio, :col, :comb, :km, 1)'
            )->execute([
                ':id'    => $id,
                ':cli'   => $this->idCliente,
                ':pl'    => $this->placa,
                ':idmod' => $this->idModelo,
                ':anio'  => $this->anio,
                ':col'   => $this->color,
                ':comb'  => 'Gasolina',
                ':km'    => $this->kilometraje,
            ]);
            return ['ok' => true, 'resultado' => 201, 'data' => ['id_vehiculo' => $id, 'id_cliente' => $this->idCliente]];
        });
    }
}
