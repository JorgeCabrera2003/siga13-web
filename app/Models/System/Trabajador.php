<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\ValidationTrait;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.trabajador (SRP).
 */
final class Trabajador extends Database
{
    use CrudEntityTrait;
    use ValidationTrait;

    private string $idTrabajador = '';
    private ?string $idImagen = null;
    private string $nombreCompleto = '';

    public function setIdTrabajador(string $val): void
    {
        $this->idTrabajador = $this->validarPatron($val, 'id', 'Empleado');
    }

    public function setIdImagen(?string $val): void
    {
        $this->idImagen = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Imagen');
    }

    public function setNombreCompleto(string $val): void
    {
        $cap = $this->capitalizarTexto($val, true);
        $this->nombreCompleto = $this->validarPatron($cap, 'nombre_persona', 'Nombre completo');
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'obtener'               => $this->obtenerPorId(),
            'validar_activo'        => $this->validarActivo(),
            'listar_activos'        => $this->listarActivos(),
            'listar_mecanicos'      => $this->listarMecanicos(),
            'mapa_todos'            => $this->mapaTodos(),
            'actualizar_nombre'     => $this->actualizarNombre(),
            'actualizar_foto'       => $this->actualizarFoto(),
            'ids_imagenes_en_uso'   => $this->idsImagenesEnUso(),
            default                 => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Empleado', false);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarActivo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_trabajador, nombre_completo, rol_oficial FROM trabajador WHERE id_trabajador = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idTrabajador]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('El mecánico seleccionado no existe o ya no está activo en el taller.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_imagen, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, estado
             FROM trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY nombre_completo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarMecanicos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            "SELECT id_trabajador, nombre_completo, rol_oficial, especialidad_principal
             FROM trabajador
             WHERE estado = 1 AND eliminado_en IS NULL AND rol_oficial IN ('Jefe de Mecánica','Mecánico General','Gerente General')
             ORDER BY FIELD(rol_oficial,'Jefe de Mecánica','Mecánico General','Gerente General'), nombre_completo ASC"
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_imagen, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, estado
             FROM trabajador'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_trabajador']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function actualizarNombre(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $row = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Empleado', false);
            if ((int) $row['estado'] !== 1) {
                throw new RuntimeException('El empleado seleccionado está inactivo.');
            }

            $pdo->prepare('UPDATE trabajador SET nombre_completo = :nom WHERE id_trabajador = :t')
                ->execute([':nom' => $this->nombreCompleto, ':t' => $this->idTrabajador]);
            return ['ok' => true, 'resultado' => 200, 'data' => ['nombre_completo' => $this->nombreCompleto]];
        });
    }

    private function actualizarFoto(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Empleado', false);
            $pdo->prepare('UPDATE trabajador SET id_imagen = :img WHERE id_trabajador = :t')
                ->execute([':img' => $this->idImagen, ':t' => $this->idTrabajador]);
            return ['ok' => true, 'resultado' => 200];
        });
    }

    private function idsImagenesEnUso(): array
    {
        $pdo = $this->LlamarConexion('system');
        $ids = $pdo->query('SELECT DISTINCT id_imagen FROM trabajador WHERE id_imagen IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $ids ?: []];
    }
}
