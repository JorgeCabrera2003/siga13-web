<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

final class CategoriaRepuesto extends Database
{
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
            'SELECT id_categoria, nombre_categoria, tipo, descripcion, estado, creado_en
             FROM categoria_repuesto
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_categoria ASC'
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

        $row = $this->buscarActivo($pdo, $this->id);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Grupo registrado correctamente.', 'data' => $row];
    }

    private function modificar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $this->buscarActivo($pdo, $this->id);
        $this->verificarNombreUnico($pdo, $this->nombre, $this->id);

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

        $row = $this->buscarActivo($pdo, $this->id);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Grupo actualizado correctamente.', 'data' => $row];
    }

    private function eliminar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarActivo($pdo, $this->id);

        $usuarioElimina = $_SESSION['user']['username'] ?? 'sistema';
        $pdo->prepare(
            'UPDATE categoria_repuesto
             SET eliminado_en = NOW(), eliminado_por = :usu, estado = 0
             WHERE id_categoria = :id AND eliminado_en IS NULL'
        )->execute([
            ':id'  => $this->id,
            ':usu' => substr((string) $usuarioElimina, 0, 35),
        ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Grupo \"{$row['nombre_categoria']}\" enviado a la papelera.",
            'data'      => ['id_categoria' => $this->id],
        ];
    }

    private function buscarActivo(PDO $pdo, string $id): array
    {
        $stmt = $pdo->prepare('SELECT * FROM categoria_repuesto WHERE id_categoria = :id AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new InvalidArgumentException('No se encontró ese grupo de repuestos.');
        }
        return $row;
    }

    private function verificarNombreUnico(PDO $pdo, string $nombre, ?string $excludeId = null): void
    {
        $stmt = $pdo->prepare('SELECT id_categoria, eliminado_en FROM categoria_repuesto WHERE nombre_categoria = :nom LIMIT 1');
        $stmt->execute([':nom' => $nombre]);
        $dup = $stmt->fetch();
        if (!$dup || ($excludeId !== null && $dup['id_categoria'] === $excludeId)) {
            return;
        }
        if ($dup['eliminado_en'] !== null) {
            throw new InvalidArgumentException("El grupo \"{$nombre}\" está en la Papelera de Reciclaje. Puedes restaurarlo desde allí.");
        }
        throw new InvalidArgumentException("Ya existe un grupo llamado \"{$nombre}\".");
    }
}
