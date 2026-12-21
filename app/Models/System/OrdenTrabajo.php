<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.orden_trabajo (SRP).
 */
final class OrdenTrabajo extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private const ESTADOS_ACTIVOS = "('Recepcionada','En_Diagnostico','Presupuestada','En_Reparacion','Listo_Entrega')";

    private string $idOrden = '';
    private string $idVehiculo = '';
    private string $idCliente = '';
    private string $idPuesto = '';
    private string $idPuestoDestino = '';
    private string $idTrabajadorJefe = '';
    private string $estadoOrden = 'Recepcionada';
    private string $estadoSalida = 'Entregada';
    private string $fallaReportada = '';
    private string $diagnosticoTecnico = '';

    public function setIdOrden(string $val): void { $this->idOrden = $this->validarPatron($val, 'id', 'Orden de trabajo'); }
    public function setIdVehiculo(string $val): void { $this->idVehiculo = $this->validarPatron($val, 'id', 'Vehículo'); }
    public function setIdCliente(string $val): void { $this->idCliente = $this->validarPatron($val, 'id', 'Cliente'); }
    public function setIdPuesto(string $val): void { $this->idPuesto = $this->validarPatron($val, 'id', 'Puesto de taller'); }
    public function setIdPuestoDestino(string $val): void { $this->idPuestoDestino = $this->validarPatron($val, 'id', 'Puesto destino'); }

    public function setIdTrabajadorJefe(string $val): void
    {
        $val = trim($val);
        $this->idTrabajadorJefe = $val !== '' ? $this->validarPatron($val, 'id', 'Mecánico asignado') : '';
    }

    public function setEstadoOrden(string $val): void
    {
        $permitidos = ['Recepcionada', 'En_Diagnostico', 'Presupuestada', 'En_Reparacion', 'Listo_Entrega'];
        if (!in_array($val, $permitidos, true)) {
            throw new InvalidArgumentException('Estado de orden no válido.');
        }
        $this->estadoOrden = $val;
    }

    public function setEstadoSalida(string $val): void
    {
        $this->estadoSalida = in_array($val, ['Entregada', 'Rechazada_Pagada'], true) ? $val : 'Entregada';
    }

    public function setFallaReportada(string $val): void
    {
        $clean = trim(strip_tags($val));
        if (mb_strlen($clean) < 3) {
            throw new InvalidArgumentException('Describe brevemente el motivo o falla de ingreso (mínimo 3 caracteres).');
        }
        $this->fallaReportada = mb_substr($clean, 0, 500);
    }

    public function setDiagnosticoTecnico(string $val): void
    {
        $this->diagnosticoTecnico = mb_substr(trim(strip_tags($val)), 0, 800);
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar_activas'         => $this->listarActivas(),
            'conteos_por_puesto'     => $this->conteosActivosPorPuesto(),
            'mapa_codigos'           => $this->mapaCodigos(),
            'obtener_activa_puesto'  => $this->obtenerActivaPorPuesto(),
            'obtener_activa_vehiculo'=> $this->obtenerActivaPorVehiculo(),
            'obtener_activa_bloqueo' => $this->obtenerActivaParaBloqueo(),
            'registrar'              => $this->registrar(),
            'trasladar'              => $this->trasladar(),
            'actualizar_avance'      => $this->actualizarAvance(),
            'cerrar_salida'          => $this->cerrarSalida(),
            default                  => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarActivas(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_orden, codigo_orden, id_vehiculo, id_cliente, id_puesto, id_trabajador_jefe,
                    falla_reportada, diagnostico_tecnico, estado_orden, fecha_ingreso
             FROM orden_trabajo
             WHERE estado_orden IN ' . self::ESTADOS_ACTIVOS
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function conteosActivosPorPuesto(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            "SELECT id_puesto, COUNT(*) AS total
             FROM orden_trabajo
             WHERE id_puesto IS NOT NULL AND estado_orden NOT IN ('Entregada','Rechazada_Pagada')
             GROUP BY id_puesto"
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_puesto']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function mapaCodigos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_orden, codigo_orden FROM orden_trabajo')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_orden']] = (string) $r['codigo_orden'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerActivaPorPuesto(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_orden, codigo_orden, id_vehiculo, estado_orden
             FROM orden_trabajo
             WHERE id_puesto = :id AND estado_orden IN ' . self::ESTADOS_ACTIVOS . ' LIMIT 1 FOR UPDATE'
        );
        $stmt->execute([':id' => $this->idPuesto]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function obtenerActivaPorVehiculo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_orden, id_puesto, codigo_orden
             FROM orden_trabajo
             WHERE id_vehiculo = :v AND estado_orden IN ' . self::ESTADOS_ACTIVOS . ' LIMIT 1'
        );
        $stmt->execute([':v' => $this->idVehiculo]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function obtenerActivaParaBloqueo(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_orden, id_vehiculo, id_puesto, estado_orden, codigo_orden
             FROM orden_trabajo
             WHERE id_orden = :id AND estado_orden IN ' . self::ESTADOS_ACTIVOS . ' LIMIT 1 FOR UPDATE'
        );
        $stmt->execute([':id' => $this->idOrden]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('La orden seleccionada ya fue cerrada o no existe.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $idOrden = self::generarId('ORDE');
        $codOrden = 'OT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $pdo->prepare(
            'INSERT INTO orden_trabajo (id_orden, codigo_orden, id_vehiculo, id_cliente, id_puesto, id_trabajador_jefe, falla_reportada, estado_orden, fecha_ingreso)
             VALUES (:id, :cod, :veh, :cli, :puesto, :mec, :falla, :est, NOW())'
        )->execute([
            ':id'     => $idOrden,
            ':cod'    => $codOrden,
            ':veh'    => $this->idVehiculo,
            ':cli'    => $this->idCliente,
            ':puesto' => $this->idPuesto,
            ':mec'    => $this->idTrabajadorJefe !== '' ? $this->idTrabajadorJefe : null,
            ':falla'  => $this->fallaReportada,
            ':est'    => $this->estadoOrden,
        ]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 201, 'data' => ['id_orden' => $idOrden, 'codigo_orden' => $codOrden]];
    }

    private function trasladar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $pdo->prepare('UPDATE orden_trabajo SET id_puesto = :dest, estado_orden = :est WHERE id_orden = :id')
            ->execute([':dest' => $this->idPuestoDestino, ':est' => $this->estadoOrden, ':id' => $this->idOrden]);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200];
    }

    private function actualizarAvance(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT id_orden FROM orden_trabajo WHERE id_orden = :id AND estado_orden IN ' . self::ESTADOS_ACTIVOS . ' LIMIT 1');
        $stmt->execute([':id' => $this->idOrden]);
        if (!$stmt->fetch()) {
            $this->DestruirConexion();
            throw new RuntimeException('La orden ya fue cerrada o no existe.');
        }

        $pdo->prepare(
            'UPDATE orden_trabajo
             SET estado_orden = :est, id_trabajador_jefe = :mec, diagnostico_tecnico = :diag
             WHERE id_orden = :id'
        )->execute([
            ':est'  => $this->estadoOrden,
            ':mec'  => $this->idTrabajadorJefe !== '' ? $this->idTrabajadorJefe : null,
            ':diag' => $this->diagnosticoTecnico !== '' ? $this->diagnosticoTecnico : null,
            ':id'   => $this->idOrden,
        ]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Avance del vehículo actualizado.', 'data' => ['id_orden' => $this->idOrden]];
    }

    private function cerrarSalida(): array
    {
        $pdo = $this->LlamarConexion('system');
        $pdo->prepare('UPDATE orden_trabajo SET estado_orden = :est, fecha_entrega = NOW(), id_puesto = NULL WHERE id_orden = :id')
            ->execute([':est' => $this->estadoSalida, ':id' => $this->idOrden]);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200];
    }
}
