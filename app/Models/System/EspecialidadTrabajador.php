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
 * Modelo dueño exclusivo de la tabla siga13_sistema.especialidad_trabajador (SRP).
 */
final class EspecialidadTrabajador extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $nombreEspecialidad = '';
    private string $descripcion = '';
    private int $estado = 1;

    public function setId(string $val): void
    {
        $this->id = $this->validarPatron($val, 'id', 'Especialidad técnica');
    }

    public function setNombreEspecialidad(string $val): void
    {
        $cap = $this->capitalizarTexto($val, false);
        $this->nombreEspecialidad = mb_substr($this->validarPatron($cap, 'nombre_objeto', 'Nombre de la especialidad'), 0, 80);
    }

    public function setDescripcion(string $val): void
    {
        $this->descripcion = $this->validarPatron($val, 'descripcion', 'Descripción', false);
    }

    public function setEstado(int $val): void
    {
        $this->estado = $val === 1 ? 1 : 0;
    }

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
            'SELECT id_especialidad, nombre_especialidad, descripcion, estado, creado_en
             FROM especialidad_trabajador
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_especialidad ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivas(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_especialidad, nombre_especialidad, descripcion
             FROM especialidad_trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY nombre_especialidad ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_especialidad, nombre_especialidad, descripcion, estado, eliminado_en FROM especialidad_trabajador')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_especialidad']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, 'Especialidad no encontrada');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarActiva(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_especialidad, nombre_especialidad, descripcion FROM especialidad_trabajador WHERE id_especialidad = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->id]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('La especialidad seleccionada no existe o está desactivada.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'especialidad_trabajador', 'nombre_especialidad', $this->nombreEspecialidad, 'id_especialidad', '',
                'Ya existe una especialidad con ese nombre.',
                'Esa especialidad está en la Papelera de Reciclaje. Restáurala desde ahí.'
            );

            $this->id = self::generarIdPorEntidad('especialidad_trabajador');
            $pdo->prepare(
                'INSERT INTO especialidad_trabajador (id_especialidad, nombre_especialidad, descripcion, estado)
                 VALUES (:id, :nom, :desc, 1)'
            )->execute([
                ':id'   => $this->id,
                ':nom'  => $this->nombreEspecialidad,
                ':desc' => $this->descripcion !== '' ? $this->descripcion : null,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, 'Especialidad');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Especialidad registrada correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, 'Especialidad no encontrada');
            $this->asegurarValorUnicoTabla(
                $pdo, 'especialidad_trabajador', 'nombre_especialidad', $this->nombreEspecialidad, 'id_especialidad', $this->id,
                'Ya existe otra especialidad con ese nombre.',
                'Esa especialidad está en la Papelera de Reciclaje.'
            );

            $pdo->prepare(
                'UPDATE especialidad_trabajador
                 SET nombre_especialidad = :nom, descripcion = :desc, estado = :est
                 WHERE id_especialidad = :id AND eliminado_en IS NULL'
            )->execute([
                ':id'   => $this->id,
                ':nom'  => $this->nombreEspecialidad,
                ':desc' => $this->descripcion !== '' ? $this->descripcion : null,
                ':est'  => $this->estado,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, 'Especialidad');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Especialidad actualizada correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, 'Especialidad no encontrada');
            $this->marcarEliminacionLogicaTabla($pdo, 'especialidad_trabajador', 'id_especialidad', $this->id, true);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Especialidad enviada a la Papelera.', 'data' => ['id_especialidad' => $this->id]];
        });
    }
}
