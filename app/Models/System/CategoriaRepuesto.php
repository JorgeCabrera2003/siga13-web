<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.categoria_repuesto (SRP).
 */
final class CategoriaRepuesto extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $nombre = '';
    private string $tipo = 'repuesto';
    private string $descripcion = '';
    private int $estado = 1;

    public function setId(string $val): void { $this->id = $this->validarPatron($val, 'id', 'ID de Categoría'); }
    public function setNombre(string $val): void { $this->nombre = $this->validarPatron($val, 'nombre_objeto', 'Nombre del grupo'); }
    public function setTipo(string $val): void { $this->tipo = $this->validarPatron($val, 'tipo_cat', 'Tipo'); }
    public function setDescripcion(string $val): void { $this->descripcion = $this->validarPatron($val, 'descripcion', 'Nota corta', false); }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'        => $this->listar(),
            'contar_activos'=> $this->contarActivos(),
            'obtener'       => $this->obtenerPorId(),
            'registrar'     => $this->registrar(),
            'modificar'     => $this->modificar(),
            'eliminar'      => $this->eliminar(),
            default         => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_categoria, nombre_categoria, tipo, descripcion, estado, creado_en
             FROM categoria_repuesto
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_categoria ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function contarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $total = (int) $pdo->query('SELECT COUNT(*) FROM categoria_repuesto WHERE estado = 1 AND eliminado_en IS NULL')->fetchColumn();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => ['total' => $total]];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, 'No se encontró ese grupo de repuestos');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'categoria_repuesto', 'nombre_categoria', $this->nombre, 'id_categoria', '',
                'Ya existe un grupo con ese nombre.',
                'Ya existe un grupo con ese nombre en la Papelera de Reciclaje. Restáuralo desde ahí o usa otro nombre.'
            );

            $this->id = self::generarId('CATR');
            $pdo->prepare(
                'INSERT INTO categoria_repuesto (id_categoria, nombre_categoria, tipo, descripcion, estado)
                 VALUES (:id, :nombre, :tipo, :desc, 1)'
            )->execute([
                ':id'     => $this->id,
                ':nombre' => $this->nombre,
                ':tipo'   => $this->tipo,
                ':desc'   => $this->descripcion !== '' ? $this->descripcion : null,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, 'Grupo de repuestos');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Grupo registrado correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, 'No se encontró ese grupo de repuestos');
            $this->asegurarValorUnicoTabla(
                $pdo, 'categoria_repuesto', 'nombre_categoria', $this->nombre, 'id_categoria', $this->id,
                'Ya existe un grupo con ese nombre.',
                'Ya existe un grupo con ese nombre en la Papelera de Reciclaje. Restáuralo desde ahí o usa otro nombre.'
            );

            $pdo->prepare(
                'UPDATE categoria_repuesto
                 SET nombre_categoria = :nombre, tipo = :tipo, descripcion = :desc, estado = :estado
                 WHERE id_categoria = :id AND eliminado_en IS NULL'
            )->execute([
                ':id'     => $this->id,
                ':nombre' => $this->nombre,
                ':tipo'   => $this->tipo,
                ':desc'   => $this->descripcion !== '' ? $this->descripcion : null,
                ':estado' => $this->estado,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, 'No se encontró ese grupo de repuestos');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Grupo actualizado correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $row = $this->buscarRegistroTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, 'No se encontró ese grupo de repuestos');
            $this->marcarEliminacionLogicaTabla($pdo, 'categoria_repuesto', 'id_categoria', $this->id, true);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Grupo \"{$row['nombre_categoria']}\" enviado a la papelera.",
                'data'      => ['id_categoria' => $this->id],
            ];
        });
    }
}
