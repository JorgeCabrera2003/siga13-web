<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.trabajador (SRP).
 * Subtipo 1:1 de `persona` + referencias normalizadas a `cargo_trabajador` y `especialidad_trabajador`.
 */
final class Trabajador extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private const TIPOS_PAGO = ['50_porciento', 'sueldo_fijo', 'gerencia'];

    private string $idTrabajador = '';
    private string $idPersona = '';
    private ?string $idImagen = null;
    private string $idCargo = '';
    private ?string $idEspecialidad = null;
    private string $tipoPago = '50_porciento';
    private float $montoFijoSemanalUsd = 0.0;
    private int $estado = 1;

    public function setIdTrabajador(string $val): void
    {
        $this->idTrabajador = $this->validarPatron($val, 'id', 'Empleado');
    }

    public function setIdPersona(string $val): void
    {
        $this->idPersona = $this->validarPatron($val, 'id', 'Persona');
    }

    public function setIdImagen(?string $val): void
    {
        $this->idImagen = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Imagen');
    }

    public function setIdCargo(string $val): void
    {
        $this->idCargo = $this->validarPatron($val, 'id', 'Cargo');
    }

    public function setIdEspecialidad(?string $val): void
    {
        $this->idEspecialidad = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Especialidad');
    }

    public function setTipoPago(string $val): void
    {
        $clean = trim($val);
        if (!in_array($clean, self::TIPOS_PAGO, true)) {
            throw new InvalidArgumentException('Modalidad de pago no válida.');
        }
        $this->tipoPago = $clean;
    }

    public function setMontoFijoSemanalUsd(float|int|string $val): void
    {
        $num = is_numeric($val) ? (float) $val : 0.0;
        if ($num < 0 || $num > 50000) {
            throw new InvalidArgumentException('El monto semanal debe ser un valor válido.');
        }
        $this->montoFijoSemanalUsd = round($num, 2);
    }

    public function setEstado(int $val): void
    {
        $this->estado = $val === 1 ? 1 : 0;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'                    => $this->listar(),
            'obtener'                   => $this->obtenerPorId(),
            'validar_activo'            => $this->validarActivo(),
            'listar_activos'            => $this->listarActivos(),
            'listar_mecanicos'          => $this->listarMecanicos($peticion['ids_cargo_operativos'] ?? null),
            'conteos_por_cargo'         => $this->conteosPorColumna('id_cargo'),
            'conteos_por_especialidad'  => $this->conteosPorColumna('id_especialidad'),
            'mapa_todos'                => $this->mapaTodos(),
            'registrar'                 => $this->registrar(),
            'modificar'                 => $this->modificar(),
            'eliminar'                  => $this->eliminar(),
            'actualizar_foto'           => $this->actualizarFoto(),
            'ids_imagenes_en_uso'       => $this->idsImagenesEnUso(),
            default                     => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_persona, id_imagen, id_cargo, id_especialidad, tipo_pago, monto_fijo_semanal_usd, estado
             FROM trabajador
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, id_trabajador ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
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
        $stmt = $pdo->prepare('SELECT id_trabajador, id_persona, id_cargo, id_especialidad FROM trabajador WHERE id_trabajador = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idTrabajador]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('El trabajador seleccionado no existe o ya no está activo en el taller.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function conteosPorColumna(string $col): array
    {
        if (!in_array($col, ['id_cargo', 'id_especialidad'], true)) {
            return ['ok' => true, 'resultado' => 200, 'data' => []];
        }
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            "SELECT {$col} AS k, COUNT(*) AS total
             FROM trabajador
             WHERE eliminado_en IS NULL AND {$col} IS NOT NULL AND {$col} <> ''
             GROUP BY {$col}"
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['k']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_persona, id_imagen, id_cargo, id_especialidad, tipo_pago, monto_fijo_semanal_usd, estado
             FROM trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY id_trabajador ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarMecanicos(?array $idsCargoOperativos = null): array
    {
        $pdo = $this->LlamarConexion('system');
        if (is_array($idsCargoOperativos) && $idsCargoOperativos !== []) {
            $placeholders = implode(',', array_fill(0, count($idsCargoOperativos), '?'));
            $stmt = $pdo->prepare(
                "SELECT id_trabajador, id_persona, id_cargo, id_especialidad
                 FROM trabajador
                 WHERE estado = 1 AND eliminado_en IS NULL AND id_cargo IN ({$placeholders})
                 ORDER BY id_trabajador ASC"
            );
            $stmt->execute(array_values($idsCargoOperativos));
            $rows = $stmt->fetchAll();
        } else {
            $rows = $pdo->query(
                'SELECT id_trabajador, id_persona, id_cargo, id_especialidad
                 FROM trabajador
                 WHERE estado = 1 AND eliminado_en IS NULL
                 ORDER BY id_trabajador ASC'
            )->fetchAll();
        }
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_persona, id_imagen, id_cargo, id_especialidad, tipo_pago, monto_fijo_semanal_usd, estado
             FROM trabajador'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_trabajador']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $stmt = $pdo->prepare('SELECT id_trabajador, eliminado_en FROM trabajador WHERE id_persona = :p LIMIT 1');
            $stmt->execute([':p' => $this->idPersona]);
            if ($dup = $stmt->fetch()) {
                throw new InvalidArgumentException(
                    !empty($dup['eliminado_en'])
                        ? 'Esa persona pertenece a un trabajador en la Papelera de Reciclaje. Restáuralo desde Papelera.'
                        : 'Ya existe un trabajador registrado con esa cédula.'
                );
            }

            $monto = $this->tipoPago === 'sueldo_fijo' ? $this->montoFijoSemanalUsd : 0.00;
            $this->idTrabajador = self::generarId('TRAB');
            $pdo->prepare(
                'INSERT INTO trabajador
                 (id_trabajador, id_persona, id_imagen, id_cargo, id_especialidad, tipo_pago, monto_fijo_semanal_usd, estado)
                 VALUES (:id, :pers, :img, :cargo, :idesp, :tp, :monto, 1)'
            )->execute([
                ':id'    => $this->idTrabajador,
                ':pers'  => $this->idPersona,
                ':img'   => $this->idImagen,
                ':cargo' => $this->idCargo,
                ':idesp' => $this->idEspecialidad,
                ':tp'    => $this->tipoPago,
                ':monto' => $monto,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Trabajador');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Trabajador registrado correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Trabajador');
            $stmt = $pdo->prepare('SELECT id_trabajador, eliminado_en FROM trabajador WHERE id_persona = :p AND id_trabajador <> :id LIMIT 1');
            $stmt->execute([':p' => $this->idPersona, ':id' => $this->idTrabajador]);
            if ($dup = $stmt->fetch()) {
                throw new InvalidArgumentException(
                    !empty($dup['eliminado_en'])
                        ? 'Esa cédula pertenece a un trabajador en Papelera.'
                        : 'Ya existe otro trabajador registrado con esa cédula.'
                );
            }

            $imgFinal = $this->idImagen ?? ($actual['id_imagen'] ?? null);
            $monto = $this->tipoPago === 'sueldo_fijo' ? $this->montoFijoSemanalUsd : 0.00;

            $pdo->prepare(
                'UPDATE trabajador
                 SET id_persona = :pers,
                     id_imagen = :img,
                     id_cargo = :cargo,
                     id_especialidad = :idesp,
                     tipo_pago = :tp,
                     monto_fijo_semanal_usd = :monto,
                     estado = :est
                 WHERE id_trabajador = :id'
            )->execute([
                ':pers'  => $this->idPersona,
                ':img'   => $imgFinal,
                ':cargo' => $this->idCargo,
                ':idesp' => $this->idEspecialidad,
                ':tp'    => $this->tipoPago,
                ':monto' => $monto,
                ':est'   => $this->estado,
                ':id'    => $this->idTrabajador,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Trabajador');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Datos del trabajador actualizados.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Trabajador');
            $this->marcarEliminacionLogicaTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador);
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Trabajador enviado a la papelera.',
                'data'      => ['id_trabajador' => $this->idTrabajador, 'id_persona' => $actual['id_persona']],
            ];
        });
    }

    private function actualizarFoto(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'trabajador', 'id_trabajador', $this->idTrabajador, 'Empleado');
            $pdo->prepare('UPDATE trabajador SET id_imagen = :img WHERE id_trabajador = :id AND eliminado_en IS NULL')
                ->execute([':img' => $this->idImagen, ':id' => $this->idTrabajador]);

            return ['ok' => true, 'resultado' => 200, 'data' => ['id_imagen' => $this->idImagen]];
        });
    }

    private function idsImagenesEnUso(): array
    {
        $pdo = $this->LlamarConexion('system');
        $ids = $pdo->query('SELECT DISTINCT id_imagen FROM trabajador WHERE id_imagen IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => array_values(array_map('strval', $ids))];
    }
}
