<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.rol (SRP).
 */
final class Rol extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private const ROL_PRINCIPAL = 'ROL-GER-001';

    private string $idRol = '';
    private string $nombreRol = '';
    private string $descripcion = '';
    private int $estado = 1;

    public function setIdRol(string $val): void { $this->idRol = $this->validarPatron($val, 'id', 'Rol'); }
    public function setNombreRol(string $val): void { $this->nombreRol = $this->validarPatron($val, 'nombre_objeto', 'Nombre del rol'); }
    public function setDescripcion(string $val): void { $this->descripcion = $this->validarPatron($val, 'descripcion', 'Descripción', false); }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'        => $this->listar(),
            'listar_activos'=> $this->listarActivos(),
            'obtener'       => $this->obtenerPorId(),
            'registrar'     => $this->registrar(),
            'modificar'     => $this->modificar(),
            'eliminar'      => $this->eliminar(),
            'mapa_todos'    => $this->mapaTodos(),
            default         => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $roles = $pdo->query(
            "SELECT id_rol, nombre_rol, descripcion, estado
             FROM rol
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, (id_rol = 'ROL-GER-001') DESC, nombre_rol ASC"
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $roles];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('security');
        $roles = $pdo->query(
            'SELECT id_rol, nombre_rol, descripcion FROM rol WHERE eliminado_en IS NULL AND estado = 1 ORDER BY nombre_rol ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $roles];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query('SELECT id_rol, nombre_rol, descripcion, estado FROM rol')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_rol']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistroTabla($pdo, 'rol', 'id_rol', $this->idRol, 'Rol');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'rol', 'nombre_rol', $this->nombreRol, 'id_rol', '',
                'Ya existe un rol con ese nombre.',
                'Ya existe un rol con ese nombre en la Papelera. Restáuralo o usa otro nombre.'
            );

            $this->idRol = self::generarId('ROL');
            $pdo->prepare('INSERT INTO rol (id_rol, nombre_rol, descripcion, estado) VALUES (:id, :nom, :des, 1)')
                ->execute([
                    ':id'  => $this->idRol,
                    ':nom' => $this->nombreRol,
                    ':des' => $this->descripcion !== '' ? $this->descripcion : null,
                ]);

            $row = $this->buscarRegistroTabla($pdo, 'rol', 'id_rol', $this->idRol, 'Rol');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Rol y permisos creados correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        if ($this->idRol === self::ROL_PRINCIPAL && $this->estado === 0) {
            throw new RuntimeException('El rol Gerente General es el control principal del taller y no puede desactivarse.');
        }

        return $this->conTransaccion('security', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'rol', 'id_rol', $this->idRol, 'Rol');
            $this->asegurarValorUnicoTabla(
                $pdo, 'rol', 'nombre_rol', $this->nombreRol, 'id_rol', $this->idRol,
                'Ya existe un rol con ese nombre.',
                'Ya existe un rol con ese nombre en la Papelera. Restáuralo o usa otro nombre.'
            );

            $pdo->prepare('UPDATE rol SET nombre_rol = :nom, descripcion = :des, estado = :est WHERE id_rol = :id AND eliminado_en IS NULL')
                ->execute([
                    ':nom' => $this->nombreRol,
                    ':des' => $this->descripcion !== '' ? $this->descripcion : null,
                    ':est' => $this->estado,
                    ':id'  => $this->idRol,
                ]);

            $row = $this->buscarRegistroTabla($pdo, 'rol', 'id_rol', $this->idRol, 'Rol');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Rol y permisos actualizados correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        if ($this->idRol === self::ROL_PRINCIPAL) {
            throw new RuntimeException('El rol Gerente General está protegido y no puede enviarse a la papelera.');
        }

        return $this->conTransaccion('security', function (PDO $pdo): array {
            $row = $this->buscarRegistroTabla($pdo, 'rol', 'id_rol', $this->idRol, 'Rol');
            $this->marcarEliminacionLogicaTabla($pdo, 'rol', 'id_rol', $this->idRol, true);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Rol \"{$row['nombre_rol']}\" enviado a la papelera.",
                'data'      => ['id_rol' => $this->idRol, 'nombre_rol' => $row['nombre_rol']],
            ];
        });
    }
}
