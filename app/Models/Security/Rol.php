<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo de gestión de Roles y Matriz de Permisos (RBAC).
 */
final class Rol extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private const ROL_PRINCIPAL = 'ROL-GER-001';

    private string $idRol = '';
    private string $nombreRol = '';
    private string $descripcion = '';
    private int $estado = 1;
    /** @var array<string, array{ver:int,crear:int,editar:int,eliminar:int}> */
    private array $permisos = [];

    public function setIdRol(string $val): void
    {
        $this->idRol = $this->validarPatron($val, 'id', 'Rol');
    }

    public function setNombreRol(string $val): void
    {
        $this->nombreRol = $this->validarPatron($val, 'nombre_objeto', 'Nombre del rol');
    }

    public function setDescripcion(string $val): void
    {
        $this->descripcion = $this->validarPatron($val, 'descripcion', 'Descripción', false);
    }

    public function setEstado(int $val): void
    {
        $this->estado = $val === 1 ? 1 : 0;
    }

    /**
     * @param mixed $raw Matriz enviada como JSON o array por id_modulo.
     */
    public function setPermisos(mixed $raw): void
    {
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($raw)) {
            throw new InvalidArgumentException('El formato de permisos no es válido.');
        }

        $limpios = [];
        foreach ($raw as $idModulo => $acciones) {
            $idMod = $this->validarPatron((string) $idModulo, 'id', 'Módulo');
            if (!is_array($acciones)) {
                continue;
            }
            $limpios[$idMod] = [
                'ver'      => !empty($acciones['ver']) || !empty($acciones['puede_ver']) ? 1 : 0,
                'crear'    => !empty($acciones['crear']) || !empty($acciones['puede_crear']) ? 1 : 0,
                'editar'   => !empty($acciones['editar']) || !empty($acciones['puede_editar']) ? 1 : 0,
                'eliminar' => !empty($acciones['eliminar']) || !empty($acciones['puede_eliminar']) ? 1 : 0,
            ];
        }
        $this->permisos = $limpios;
    }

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
        $pdo = $this->LlamarConexion('security');
        $roles = $pdo->query(
            'SELECT r.id_rol, r.nombre_rol, r.descripcion, r.estado,
                    (SELECT COUNT(*) FROM usuario u WHERE u.id_rol = r.id_rol AND u.eliminado_en IS NULL) AS usuarios_count,
                    (SELECT COUNT(*) FROM permiso p INNER JOIN modulo m ON m.id_modulo = p.id_modulo
                     WHERE p.id_rol = r.id_rol AND p.puede_ver = 1 AND m.estado = 1) AS modulos_count
             FROM rol r
             WHERE r.eliminado_en IS NULL
             ORDER BY r.estado DESC, (r.id_rol = \'ROL-GER-001\') DESC, r.nombre_rol ASC'
        )->fetchAll();

        $modulos = $pdo->query(
            'SELECT id_modulo, codigo_modulo, nombre_modulo, ruta, orden
             FROM modulo WHERE estado = 1 ORDER BY orden ASC, nombre_modulo ASC'
        )->fetchAll();

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'data'      => [
                'roles'   => $roles,
                'modulos' => $modulos,
            ],
        ];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarActivo($pdo, $this->idRol);

        $stmtPerm = $pdo->prepare(
            'SELECT m.id_modulo, m.codigo_modulo, m.nombre_modulo,
                    COALESCE(p.puede_ver, 0) AS puede_ver,
                    COALESCE(p.puede_crear, 0) AS puede_crear,
                    COALESCE(p.puede_editar, 0) AS puede_editar,
                    COALESCE(p.puede_eliminar, 0) AS puede_eliminar
             FROM modulo m
             LEFT JOIN permiso p ON p.id_modulo = m.id_modulo AND p.id_rol = :rol
             WHERE m.estado = 1
             ORDER BY m.orden ASC, m.nombre_modulo ASC'
        );
        $stmtPerm->execute([':rol' => $this->idRol]);
        $row['permisos'] = $stmtPerm->fetchAll();

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $this->verificarNombreUnico($pdo, $this->nombreRol);

        $this->idRol = self::generarId('ROL');

        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO rol (id_rol, nombre_rol, descripcion, estado) VALUES (:id, :nom, :des, 1)'
            )->execute([
                ':id'  => $this->idRol,
                ':nom' => $this->nombreRol,
                ':des' => $this->descripcion !== '' ? $this->descripcion : null,
            ]);

            $this->guardarPermisos($pdo, $this->idRol);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->DestruirConexion();
            throw $e;
        }

        $row = $this->buscarActivo($pdo, $this->idRol);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Rol y permisos creados correctamente.', 'data' => $row];
    }

    private function modificar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $this->buscarActivo($pdo, $this->idRol);
        $this->verificarNombreUnico($pdo, $this->nombreRol, $this->idRol);

        if ($this->idRol === self::ROL_PRINCIPAL && $this->estado === 0) {
            $this->DestruirConexion();
            throw new RuntimeException('El rol Gerente General es el control principal del taller y no puede desactivarse.');
        }

        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE rol SET nombre_rol = :nom, descripcion = :des, estado = :est WHERE id_rol = :id AND eliminado_en IS NULL'
            )->execute([
                ':nom' => $this->nombreRol,
                ':des' => $this->descripcion !== '' ? $this->descripcion : null,
                ':est' => $this->estado,
                ':id'  => $this->idRol,
            ]);

            $this->guardarPermisos($pdo, $this->idRol);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->DestruirConexion();
            throw $e;
        }

        $row = $this->buscarActivo($pdo, $this->idRol);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Rol y permisos actualizados correctamente.', 'data' => $row];
    }

    private function eliminar(): array
    {
        if ($this->idRol === self::ROL_PRINCIPAL) {
            throw new RuntimeException('El rol Gerente General está protegido y no puede enviarse a la papelera.');
        }

        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarActivo($pdo, $this->idRol);

        $chkUsu = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE id_rol = :id AND eliminado_en IS NULL');
        $chkUsu->execute([':id' => $this->idRol]);
        if ((int) $chkUsu->fetchColumn() > 0) {
            $this->DestruirConexion();
            throw new RuntimeException('No puedes enviar este rol a la papelera mientras tenga usuarios asignados.');
        }

        $usuarioElimina = $_SESSION['user']['username'] ?? 'sistema';
        $pdo->prepare(
            'UPDATE rol SET eliminado_en = NOW(), eliminado_por = :usu, estado = 0 WHERE id_rol = :id AND eliminado_en IS NULL'
        )->execute([
            ':id'  => $this->idRol,
            ':usu' => substr((string) $usuarioElimina, 0, 35),
        ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Rol \"{$row['nombre_rol']}\" enviado a la papelera.",
            'data'      => ['id_rol' => $this->idRol, 'nombre_rol' => $row['nombre_rol']],
        ];
    }

    private function guardarPermisos(PDO $pdo, string $idRol): void
    {
        $modulos = $pdo->query('SELECT id_modulo, codigo_modulo FROM modulo WHERE estado = 1')->fetchAll();
        $modulosCriticos = ['DASH', 'ROLE', 'USUA', 'BITA'];

        $stmtCheck = $pdo->prepare('SELECT id_permiso FROM permiso WHERE id_rol = :r AND id_modulo = :m LIMIT 1');
        $stmtUpd = $pdo->prepare(
            'UPDATE permiso SET puede_ver = :v, puede_crear = :c, puede_editar = :e, puede_eliminar = :d
             WHERE id_permiso = :id'
        );
        $stmtIns = $pdo->prepare(
            'INSERT INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
             VALUES (:id, :r, :m, :v, :c, :e, :d)'
        );

        foreach ($modulos as $mod) {
            $idMod = (string) $mod['id_modulo'];
            $codMod = (string) $mod['codigo_modulo'];
            $flags = $this->permisos[$idMod] ?? ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0];

            // Evita que Gerente General se bloquee accidentalmente a sí mismo fuera de Seguridad
            if ($idRol === self::ROL_PRINCIPAL && in_array($codMod, $modulosCriticos, true)) {
                $flags = ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 1];
            }

            // Si tiene crear/editar/eliminar, debe tener permiso de ver
            if ($flags['crear'] || $flags['editar'] || $flags['eliminar']) {
                $flags['ver'] = 1;
            }

            $stmtCheck->execute([':r' => $idRol, ':m' => $idMod]);
            $existeId = $stmtCheck->fetchColumn();

            if ($existeId) {
                $stmtUpd->execute([
                    ':v'  => $flags['ver'],
                    ':c'  => $flags['crear'],
                    ':e'  => $flags['editar'],
                    ':d'  => $flags['eliminar'],
                    ':id' => $existeId,
                ]);
            } else {
                $stmtIns->execute([
                    ':id' => self::generarId('PERM'),
                    ':r'  => $idRol,
                    ':m'  => $idMod,
                    ':v'  => $flags['ver'],
                    ':c'  => $flags['crear'],
                    ':e'  => $flags['editar'],
                    ':d'  => $flags['eliminar'],
                ]);
            }
        }
    }

    private function buscarActivo(PDO $pdo, string $id): array
    {
        $stmt = $pdo->prepare('SELECT id_rol, nombre_rol, descripcion, estado FROM rol WHERE id_rol = :id AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Rol no encontrado.');
        }
        return $row;
    }

    private function verificarNombreUnico(PDO $pdo, string $nombre, string $excluirId = ''): void
    {
        $sql = 'SELECT id_rol, eliminado_en FROM rol WHERE LOWER(nombre_rol) = LOWER(:nom)';
        $params = [':nom' => $nombre];
        if ($excluirId !== '') {
            $sql .= ' AND id_rol <> :id';
            $params[':id'] = $excluirId;
        }
        $stmt = $pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $dup = $stmt->fetch();
        if ($dup) {
            $msg = !empty($dup['eliminado_en'])
                ? 'Ya existe un rol con ese nombre en la Papelera. Restáuralo o usa otro nombre.'
                : 'Ya existe un rol con ese nombre.';
            throw new RuntimeException($msg);
        }
    }
}
