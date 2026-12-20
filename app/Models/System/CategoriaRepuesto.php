<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Modelo auxiliar: Categorías de Repuestos y Consumibles (CRUD con validación estricta).
 */
final class CategoriaRepuesto
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection('system');
    }

    public function listar(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id_categoria, nombre_categoria, tipo, descripcion, estado, creado_en
             FROM categoria_repuesto
             ORDER BY estado DESC, nombre_categoria ASC'
        );
        return $stmt->fetchAll();
    }

    public function obtenerPorId(string $id): array
    {
        $id = $this->validarPatron($id, 'id', 'ID de Categoría');
        return $this->assertRecordExists($this->pdo, 'categoria_repuesto', 'id_categoria', $id, 'Categoría');
    }

    public function registrar(string $nombre, string $tipo, string $descripcion = ''): array
    {
        $nombre = $this->validarPatron($nombre, 'nombre_objeto', 'Nombre de Categoría');
        $tipo = $this->validarPatron($tipo, 'tipo_cat', 'Tipo');
        $descripcion = $this->validarPatron($descripcion, 'descripcion', 'Descripción', false);

        $this->assertUnique($this->pdo, 'categoria_repuesto', 'nombre_categoria', $nombre, null, null, 'categoría');

        $id = self::generarId('CATR');
        $stmt = $this->pdo->prepare(
            'INSERT INTO categoria_repuesto (id_categoria, nombre_categoria, tipo, descripcion, estado)
             VALUES (:id, :nombre, :tipo, :desc, 1)'
        );
        $stmt->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':tipo' => $tipo,
            ':desc' => $descripcion !== '' ? $descripcion : null,
        ]);

        return $this->obtenerPorId($id);
    }

    public function modificar(string $id, string $nombre, string $tipo, string $descripcion = '', int $estado = 1): array
    {
        $id = $this->validarPatron($id, 'id', 'ID de Categoría');
        $this->assertRecordExists($this->pdo, 'categoria_repuesto', 'id_categoria', $id, 'Categoría');

        $nombre = $this->validarPatron($nombre, 'nombre_objeto', 'Nombre de Categoría');
        $tipo = $this->validarPatron($tipo, 'tipo_cat', 'Tipo');
        $descripcion = $this->validarPatron($descripcion, 'descripcion', 'Descripción', false);

        $this->assertUnique($this->pdo, 'categoria_repuesto', 'nombre_categoria', $nombre, 'id_categoria', $id, 'categoría');

        $stmt = $this->pdo->prepare(
            'UPDATE categoria_repuesto
             SET nombre_categoria = :nombre, tipo = :tipo, descripcion = :desc, estado = :estado
             WHERE id_categoria = :id'
        );
        $stmt->execute([
            ':id' => $id,
            ':nombre' => $nombre,
            ':tipo' => $tipo,
            ':desc' => $descripcion !== '' ? $descripcion : null,
            ':estado' => $estado === 1 ? 1 : 0,
        ]);

        return $this->obtenerPorId($id);
    }

    public function eliminar(string $id): void
    {
        $id = $this->validarPatron($id, 'id', 'ID de Categoría');
        $this->assertRecordExists($this->pdo, 'categoria_repuesto', 'id_categoria', $id, 'Categoría');

        $stmt = $this->pdo->prepare('DELETE FROM categoria_repuesto WHERE id_categoria = :id');
        $stmt->execute([':id' => $id]);
    }
}
