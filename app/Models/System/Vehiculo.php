<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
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
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idVehiculo = '';
    private string $idCliente = '';
    private string $placa = '';
    private string $idModelo = '';
    private int $anio = 2020;
    private string $color = 'Blanco';
    private string $serialCarroceria = '';
    private string $tipoCombustible = 'Gasolina';
    private int $kilometraje = 0;
    private int $estado = 1;

    public function setIdVehiculo(string $val): void { $this->idVehiculo = $this->validarPatron($val, 'id', 'Vehículo'); }
    public function setIdCliente(string $val): void { $this->idCliente = $this->validarPatron($val, 'id', 'Cliente propietario'); }
    public function setPlaca(string $val): void
    {
        $clean = strtoupper(preg_replace('/\s+/', '', $val) ?? '');
        $this->placa = $this->validarPatron($clean, 'placa', 'Placa del vehículo');
    }
    public function setIdModelo(string $val): void
    {
        $this->idModelo = $this->validarPatron($val, 'id', 'Modelo del vehículo');
    }
    public function setAnio(int $val): void
    {
        $max = (int) date('Y') + 1;
        if ($val < 1970 || $val > $max) {
            throw new InvalidArgumentException("El año del vehículo debe estar entre 1970 y {$max}.");
        }
        $this->anio = $val;
    }
    public function setColor(string $val): void
    {
        $c = $this->capitalizarTexto($val, true) ?: 'Blanco';
        if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]{3,35}$/u', $c)) {
            throw new InvalidArgumentException('El color seleccionado no es válido.');
        }
        $this->color = $c;
    }
    public function setSerialCarroceria(string $val): void
    {
        $clean = strtoupper(preg_replace('/[^A-Za-z0-9-]/', '', $val) ?? '');
        $this->serialCarroceria = mb_substr($clean, 0, 40);
    }
    public function setTipoCombustible(string $val): void
    {
        $this->tipoCombustible = in_array($val, ['Gasolina', 'Gas'], true) ? $val : 'Gasolina';
    }
    public function setKilometraje(int $val): void { $this->kilometraje = max(0, $val); }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'              => $this->listar(),
            'listar_activos'      => $this->listarActivos(),
            'obtener'             => $this->obtenerPorId(),
            'mapa_todos'          => $this->mapaTodos(),
            'conteos_por_cliente' => $this->conteosPorCliente(),
            'validar_activo'      => $this->validarActivo(),
            'buscar_por_placa'    => $this->buscarPorPlaca(),
            'registrar'           => $this->registrar(),
            'modificar'           => $this->modificar(),
            'actualizar_km'       => $this->actualizarKilometraje(),
            'eliminar'            => $this->eliminar(),
            default               => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_vehiculo, id_cliente, placa, id_modelo, anio, color, serial_carroceria, tipo_combustible, kilometraje_actual, estado, creado_en
             FROM vehiculo
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, placa ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_vehiculo, id_cliente, placa, id_modelo, anio, color, serial_carroceria, tipo_combustible, kilometraje_actual
             FROM vehiculo
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY placa ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo, 'Vehículo');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function conteosPorCliente(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cliente, COUNT(*) AS total
             FROM vehiculo
             WHERE eliminado_en IS NULL
             GROUP BY id_cliente'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_cliente']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_vehiculo, id_cliente, placa, id_modelo, anio, color, serial_carroceria, tipo_combustible, kilometraje_actual, estado FROM vehiculo'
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
        $stmt = $pdo->prepare('SELECT id_vehiculo, id_cliente, placa, kilometraje_actual FROM vehiculo WHERE id_vehiculo = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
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
        $stmt = $pdo->prepare('SELECT id_vehiculo, id_cliente, eliminado_en FROM vehiculo WHERE UPPER(placa) = UPPER(:pl) LIMIT 1');
        $stmt->execute([':pl' => $this->placa]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'vehiculo', 'placa', $this->placa, 'id_vehiculo', '',
                'Ya existe un vehículo registrado con esa placa.',
                'Esa placa está en la Papelera de Reciclaje. Restáurala desde Papelera en vez de registrarla de nuevo.'
            );

            $id = self::generarId('VEHI');
            $pdo->prepare(
                'INSERT INTO vehiculo (id_vehiculo, id_cliente, placa, id_modelo, anio, color, serial_carroceria, tipo_combustible, kilometraje_actual, estado)
                 VALUES (:id, :cli, :pl, :idmod, :anio, :col, :ser, :comb, :km, 1)'
            )->execute([
                ':id'    => $id,
                ':cli'   => $this->idCliente,
                ':pl'    => $this->placa,
                ':idmod' => $this->idModelo,
                ':anio'  => $this->anio,
                ':col'   => $this->color,
                ':ser'   => $this->serialCarroceria !== '' ? $this->serialCarroceria : null,
                ':comb'  => $this->tipoCombustible,
                ':km'    => $this->kilometraje,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $id, 'Vehículo');
            return [
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => 'Vehículo registrado correctamente.',
                'data'      => $row,
            ];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo, 'Vehículo');
            $this->asegurarValorUnicoTabla(
                $pdo, 'vehiculo', 'placa', $this->placa, 'id_vehiculo', $this->idVehiculo,
                'Ya existe otro vehículo con esa placa.',
                'Esa placa corresponde a un vehículo en Papelera.'
            );

            $pdo->prepare(
                'UPDATE vehiculo
                 SET id_cliente = :cli,
                     placa = :pl,
                     id_modelo = :idmod,
                     anio = :anio,
                     color = :col,
                     serial_carroceria = :ser,
                     tipo_combustible = :comb,
                     kilometraje_actual = :km,
                     estado = :est
                 WHERE id_vehiculo = :id'
            )->execute([
                ':cli'   => $this->idCliente,
                ':pl'    => $this->placa,
                ':idmod' => $this->idModelo,
                ':anio'  => $this->anio,
                ':col'   => $this->color,
                ':ser'   => $this->serialCarroceria !== '' ? $this->serialCarroceria : null,
                ':comb'  => $this->tipoCombustible,
                ':km'    => $this->kilometraje,
                ':est'   => $this->estado,
                ':id'    => $this->idVehiculo,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo, 'Vehículo');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Vehículo actualizado correctamente.', 'data' => $row];
        });
    }

    private function actualizarKilometraje(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo, 'Vehículo');
            $kmNuevo = max((int) ($actual['kilometraje_actual'] ?? 0), $this->kilometraje);
            $pdo->prepare('UPDATE vehiculo SET kilometraje_actual = :km WHERE id_vehiculo = :id')
                ->execute([':km' => $kmNuevo, ':id' => $this->idVehiculo]);
            return ['ok' => true, 'resultado' => 200, 'data' => ['kilometraje_actual' => $kmNuevo]];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo, 'Vehículo');
            $this->marcarEliminacionLogicaTabla($pdo, 'vehiculo', 'id_vehiculo', $this->idVehiculo);
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Vehículo enviado a la papelera.',
                'data'      => ['id_vehiculo' => $this->idVehiculo, 'placa' => $actual['placa']],
            ];
        });
    }
}
