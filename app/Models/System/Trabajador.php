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
 */
final class Trabajador extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private const TIPOS_PAGO = ['50_porciento', 'sueldo_fijo', 'gerencia'];

    private string $idTrabajador = '';
    private ?string $idImagen = null;
    private ?string $idCargo = null;
    private ?string $idEspecialidad = null;
    private string $cedula = '';
    private string $nombreCompleto = '';
    private string $rolOficial = 'Mecánico General';
    private string $especialidadPrincipal = '';
    private string $tipoPago = '50_porciento';
    private float $montoFijoSemanalUsd = 0.0;
    private int $estado = 1;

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

    public function setIdCargo(?string $val): void
    {
        $this->idCargo = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Cargo');
    }

    public function setIdEspecialidad(?string $val): void
    {
        $this->idEspecialidad = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Especialidad');
    }

    public function setCedula(string $val): void
    {
        $this->cedula = $this->normalizarCedulaRif($val, '', 'Cédula');
    }

    public function setNombreCompleto(string $val): void
    {
        $cap = $this->capitalizarTexto($val, true);
        $this->nombreCompleto = $this->validarPatron($cap, 'nombre_persona', 'Nombre completo');
    }

    public function setRolOficial(string $val): void
    {
        $clean = trim($val);
        $this->rolOficial = mb_substr($this->validarPatron($clean, 'nombre_objeto', 'Cargo oficial'), 0, 80);
    }

    public function setEspecialidadPrincipal(string $val): void
    {
        $cap = $this->capitalizarTexto($val, false);
        $this->especialidadPrincipal = $cap !== ''
            ? $this->validarPatron($cap, 'nombre_objeto', 'Especialidad', false)
            : '';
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
            'listar_mecanicos'          => $this->listarMecanicos(),
            'conteos_por_cargo'         => $this->conteosPorColumna('id_cargo'),
            'conteos_por_especialidad'  => $this->conteosPorColumna('id_especialidad'),
            'mapa_todos'                => $this->mapaTodos(),
            'registrar'                 => $this->registrar(),
            'modificar'                 => $this->modificar(),
            'eliminar'                  => $this->eliminar(),
            'actualizar_nombre'         => $this->actualizarNombre(),
            'actualizar_foto'           => $this->actualizarFoto(),
            'ids_imagenes_en_uso'       => $this->idsImagenesEnUso(),
            default                     => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_imagen, id_cargo, id_especialidad, cedula, nombre_completo, rol_oficial,
                    especialidad_principal, tipo_pago, monto_fijo_semanal_usd, estado
             FROM trabajador
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_completo ASC'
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
        $stmt = $pdo->prepare('SELECT id_trabajador, nombre_completo, rol_oficial FROM trabajador WHERE id_trabajador = :id AND estado = 1 AND eliminado_en IS NULL LIMIT 1');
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
            'SELECT id_trabajador, id_imagen, id_cargo, id_especialidad, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, monto_fijo_semanal_usd, estado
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
            "SELECT id_trabajador, id_cargo, id_especialidad, nombre_completo, rol_oficial, especialidad_principal
             FROM trabajador
             WHERE estado = 1 AND eliminado_en IS NULL
               AND rol_oficial NOT LIKE '%Administr%'
               AND rol_oficial NOT LIKE '%Almacen%'
               AND rol_oficial NOT LIKE '%Recepcion%'
             ORDER BY FIELD(rol_oficial,'Jefe de Mecánica','Mecánico General','Ayudante de Mecánica','Gerente General'), nombre_completo ASC"
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_trabajador, id_imagen, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, monto_fijo_semanal_usd, estado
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
            $this->asegurarValorUnicoTabla(
                $pdo, 'trabajador', 'cedula', $this->cedula, 'id_trabajador', '',
                'Ya existe un trabajador registrado con esa cédula.',
                'Esa cédula pertenece a un trabajador en la Papelera de Reciclaje. Restáuralo desde Papelera.'
            );

            $monto = $this->tipoPago === 'sueldo_fijo' ? $this->montoFijoSemanalUsd : 0.00;
            $this->idTrabajador = self::generarId('TRAB');
            $pdo->prepare(
                'INSERT INTO trabajador
                 (id_trabajador, id_imagen, id_cargo, id_especialidad, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, monto_fijo_semanal_usd, estado)
                 VALUES (:id, :img, :cargo, :idesp, :ced, :nom, :rol, :esp, :tp, :monto, 1)'
            )->execute([
                ':id'    => $this->idTrabajador,
                ':img'   => $this->idImagen,
                ':cargo' => $this->idCargo,
                ':idesp' => $this->idEspecialidad,
                ':ced'   => $this->cedula,
                ':nom'   => $this->nombreCompleto,
                ':rol'   => $this->rolOficial,
                ':esp'   => $this->especialidadPrincipal !== '' ? $this->especialidadPrincipal : null,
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
            $this->asegurarValorUnicoTabla(
                $pdo, 'trabajador', 'cedula', $this->cedula, 'id_trabajador', $this->idTrabajador,
                'Ya existe otro trabajador registrado con esa cédula.',
                'Esa cédula pertenece a un trabajador en Papelera.'
            );

            $imgFinal = $this->idImagen ?? ($actual['id_imagen'] ?? null);
            $monto = $this->tipoPago === 'sueldo_fijo' ? $this->montoFijoSemanalUsd : 0.00;

            $pdo->prepare(
                'UPDATE trabajador
                 SET id_imagen = :img,
                     id_cargo = :cargo,
                     id_especialidad = :idesp,
                     cedula = :ced,
                     nombre_completo = :nom,
                     rol_oficial = :rol,
                     especialidad_principal = :esp,
                     tipo_pago = :tp,
                     monto_fijo_semanal_usd = :monto,
                     estado = :est
                 WHERE id_trabajador = :id'
            )->execute([
                ':img'   => $imgFinal,
                ':cargo' => $this->idCargo,
                ':idesp' => $this->idEspecialidad,
                ':ced'   => $this->cedula,
                ':nom'   => $this->nombreCompleto,
                ':rol'   => $this->rolOficial,
                ':esp'   => $this->especialidadPrincipal !== '' ? $this->especialidadPrincipal : null,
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
                'data'      => ['id_trabajador' => $this->idTrabajador, 'nombre_completo' => $actual['nombre_completo']],
            ];
        });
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
