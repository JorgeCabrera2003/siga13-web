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
 * Modelo dueño exclusivo de la tabla siga13_sistema.marca_vehiculo (SRP).
 */
final class MarcaVehiculo extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $nombreMarca = '';
    private int $estado = 1;

    public function setId(string $val): void { $this->id = $this->validarPatron($val, 'id', 'Marca de vehículo'); }
    public function setNombreMarca(string $val): void
    {
        $cap = $this->capitalizarTexto($val, false);
        $this->nombreMarca = mb_substr($this->validarPatron($cap, 'marca_modelo', 'Nombre de la marca'), 0, 50);
    }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'         => $this->listar(),
            'listar_activas' => $this->listarActivas(),
            'mapa_todos'     => $this->mapaTodos(),
            'obtener'        => $this->obtenerPorId(),
            'validar_activa' => $this->validarActiva(),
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
            'SELECT id_marca, nombre_marca, estado, creado_en
             FROM marca_vehiculo
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_marca ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivas(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_marca, nombre_marca
             FROM marca_vehiculo
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY nombre_marca ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_marca, nombre_marca, estado, eliminado_en FROM marca_vehiculo')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_marca']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, 'Marca no encontrada');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarActiva(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_marca, nombre_marca FROM marca_vehiculo WHERE id_marca = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->id]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('La marca seleccionada no existe o está desactivada.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'marca_vehiculo', 'nombre_marca', $this->nombreMarca, 'id_marca', '',
                'Esa marca ya está registrada.',
                'Esa marca está en la Papelera de Reciclaje. Restáurala desde ahí.'
            );

            $this->id = self::generarIdPorEntidad('marca_vehiculo');
            $pdo->prepare('INSERT INTO marca_vehiculo (id_marca, nombre_marca, estado) VALUES (:id, :nom, 1)')
                ->execute([':id' => $this->id, ':nom' => $this->nombreMarca]);

            $row = $this->buscarRegistroTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, 'Marca');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Marca registrada correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, 'Marca no encontrada');
            $this->asegurarValorUnicoTabla(
                $pdo, 'marca_vehiculo', 'nombre_marca', $this->nombreMarca, 'id_marca', $this->id,
                'Ya existe otra marca con ese nombre.',
                'Esa marca está en la Papelera de Reciclaje.'
            );

            $pdo->prepare('UPDATE marca_vehiculo SET nombre_marca = :nom, estado = :est WHERE id_marca = :id AND eliminado_en IS NULL')
                ->execute([':id' => $this->id, ':nom' => $this->nombreMarca, ':est' => $this->estado]);

            $row = $this->buscarRegistroTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, 'Marca');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Marca actualizada correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, 'Marca no encontrada');
            $this->marcarEliminacionLogicaTabla($pdo, 'marca_vehiculo', 'id_marca', $this->id, true);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Marca enviada a la Papelera.', 'data' => ['id_marca' => $this->id]];
        });
    }
}
