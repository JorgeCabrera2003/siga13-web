<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.cargo_trabajador (SRP).
 */
final class CargoTrabajador extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $nombreCargo = '';
    private string $descripcion = '';
    private int $esOperativoTaller = 1;
    private int $estado = 1;

    public function setId(string $val): void
    {
        $this->id = $this->validarPatron($val, 'id', 'Cargo del taller');
    }

    public function setNombreCargo(string $val): void
    {
        $cap = $this->capitalizarTexto($val, false);
        $this->nombreCargo = mb_substr($this->validarPatron($cap, 'nombre_objeto', 'Nombre del cargo'), 0, 80);
    }

    public function setDescripcion(string $val): void
    {
        $this->descripcion = $this->validarPatron($val, 'descripcion', 'Descripción', false);
    }

    public function setEsOperativoTaller(int $val): void
    {
        $this->esOperativoTaller = $val === 1 ? 1 : 0;
    }

    public function setEstado(int $val): void
    {
        $this->estado = $val === 1 ? 1 : 0;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'         => $this->listar(),
            'listar_activos' => $this->listarActivos(),
            'mapa_todos'     => $this->mapaTodos(),
            'obtener'        => $this->obtenerPorId(),
            'validar_activo' => $this->validarActivo(),
            'registrar'      => $this->registrar(),
            'modificar'      => $this->modificar(),
            'eliminar'       => $this->eliminar(),
            default          => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cargo, nombre_cargo, descripcion, es_operativo_taller, estado, creado_en
             FROM cargo_trabajador
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, es_operativo_taller DESC, nombre_cargo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_cargo, nombre_cargo, descripcion, es_operativo_taller
             FROM cargo_trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY es_operativo_taller DESC, nombre_cargo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_cargo, nombre_cargo, descripcion, es_operativo_taller, estado, eliminado_en FROM cargo_trabajador')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_cargo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, 'Cargo no encontrado');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarActivo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_cargo, nombre_cargo, descripcion, es_operativo_taller FROM cargo_trabajador WHERE id_cargo = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->id]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('El cargo seleccionado no existe o está desactivado.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'cargo_trabajador', 'nombre_cargo', $this->nombreCargo, 'id_cargo', '',
                'Ya existe un cargo con ese nombre.',
                'Ese cargo está en la Papelera de Reciclaje. Restáuralo desde ahí.'
            );

            $this->id = self::generarIdPorEntidad('cargo_trabajador');
            $pdo->prepare(
                'INSERT INTO cargo_trabajador (id_cargo, nombre_cargo, descripcion, es_operativo_taller, estado)
                 VALUES (:id, :nom, :desc, :op, 1)'
            )->execute([
                ':id'   => $this->id,
                ':nom'  => $this->nombreCargo,
                ':desc' => $this->descripcion !== '' ? $this->descripcion : null,
                ':op'   => $this->esOperativoTaller,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, 'Cargo');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Cargo registrado correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, 'Cargo no encontrado');
            $this->asegurarValorUnicoTabla(
                $pdo, 'cargo_trabajador', 'nombre_cargo', $this->nombreCargo, 'id_cargo', $this->id,
                'Ya existe otro cargo con ese nombre.',
                'Ese cargo está en la Papelera de Reciclaje.'
            );

            $pdo->prepare(
                'UPDATE cargo_trabajador
                 SET nombre_cargo = :nom, descripcion = :desc, es_operativo_taller = :op, estado = :est
                 WHERE id_cargo = :id AND eliminado_en IS NULL'
            )->execute([
                ':id'   => $this->id,
                ':nom'  => $this->nombreCargo,
                ':desc' => $this->descripcion !== '' ? $this->descripcion : null,
                ':op'   => $this->esOperativoTaller,
                ':est'  => $this->estado,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, 'Cargo');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Cargo actualizado correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, 'Cargo no encontrado');
            $this->marcarEliminacionLogicaTabla($pdo, 'cargo_trabajador', 'id_cargo', $this->id, true);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Cargo enviado a la Papelera.', 'data' => ['id_cargo' => $this->id]];
        });
    }
}
