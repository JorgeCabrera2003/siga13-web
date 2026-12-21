<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.permiso (SRP).
 */
final class Permiso extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idRol = '';
    /** @var array<int, array<string, mixed>> */
    private array $modulosCatalogo = [];
    /** @var array<string, array{ver:int,crear:int,editar:int,eliminar:int}> */
    private array $matrizInput = [];

    public function setIdRol(string $val): void
    {
        $this->idRol = $this->validarPatron($val, 'id', 'Rol');
    }

    /** @param array<int, array<string, mixed>> $modulos */
    public function setModulosCatalogo(array $modulos): void
    {
        $this->modulosCatalogo = $modulos;
    }

    public function setMatrizInput(mixed $raw): void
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
        $this->matrizInput = $limpios;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar_por_rol'     => $this->listarPorRol(),
            'contar_por_roles'   => $this->contarVisiblesPorRoles(),
            'guardar_matriz_rol' => $this->guardarMatrizRol(),
            default              => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarPorRol(): array
    {
        $pdo = $this->LlamarConexion('security');
        $stmt = $pdo->prepare(
            'SELECT id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar
             FROM permiso WHERE id_rol = :rol'
        );
        $stmt->execute([':rol' => $this->idRol]);
        $rows = $stmt->fetchAll();
        $this->DestruirConexion();

        $mapa = [];
        foreach ($rows as $r) {
            $mapa[(string) $r['id_modulo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $mapa];
    }

    private function contarVisiblesPorRoles(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_rol, COUNT(*) AS total FROM permiso WHERE puede_ver = 1 GROUP BY id_rol'
        )->fetchAll();
        $this->DestruirConexion();

        $mapa = [];
        foreach ($rows as $r) {
            $mapa[(string) $r['id_rol']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $mapa];
    }

    private function guardarMatrizRol(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $modulosCriticos = ['DASH', 'ROLE', 'USUA', 'BITA', 'BACK'];

            $stmtCheck = $pdo->prepare('SELECT id_permiso FROM permiso WHERE id_rol = :r AND id_modulo = :m LIMIT 1');
            $stmtUpd = $pdo->prepare(
                'UPDATE permiso SET puede_ver = :v, puede_crear = :c, puede_editar = :e, puede_eliminar = :d WHERE id_permiso = :id'
            );
            $stmtIns = $pdo->prepare(
                'INSERT INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                 VALUES (:id, :r, :m, :v, :c, :e, :d)'
            );

            foreach ($this->modulosCatalogo as $mod) {
                $idMod = (string) $mod['id_modulo'];
                $codMod = (string) $mod['codigo_modulo'];
                $flags = $this->matrizInput[$idMod] ?? ['ver' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0];

                if ($this->idRol === 'ROL-GER-001' && in_array($codMod, $modulosCriticos, true)) {
                    $flags = ['ver' => 1, 'crear' => 1, 'editar' => 1, 'eliminar' => 1];
                }
                if ($flags['crear'] || $flags['editar'] || $flags['eliminar']) {
                    $flags['ver'] = 1;
                }

                $stmtCheck->execute([':r' => $this->idRol, ':m' => $idMod]);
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
                        ':r'  => $this->idRol,
                        ':m'  => $idMod,
                        ':v'  => $flags['ver'],
                        ':c'  => $flags['crear'],
                        ':e'  => $flags['editar'],
                        ':d'  => $flags['eliminar'],
                    ]);
                }
            }

            return ['ok' => true, 'resultado' => 200];
        });
    }
}
