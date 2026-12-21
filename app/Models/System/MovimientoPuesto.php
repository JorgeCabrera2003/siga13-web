<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.movimiento_puesto (SRP).
 */
final class MovimientoPuesto extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idOrden = '';
    private string $idVehiculo = '';
    private ?string $idPuestoOrigen = null;
    private ?string $idPuestoDestino = null;
    private string $tipoMovimiento = 'INGRESO';
    private string $motivo = '';

    public function setIdOrden(string $val): void { $this->idOrden = $this->validarPatron($val, 'id', 'Orden'); }
    public function setIdVehiculo(string $val): void { $this->idVehiculo = $this->validarPatron($val, 'id', 'Vehículo'); }
    public function setIdPuestoOrigen(?string $val): void
    {
        $this->idPuestoOrigen = ($val === null || trim($val) === '') ? null : $this->validarPatron($val, 'id', 'Puesto origen');
    }
    public function setIdPuestoDestino(?string $val): void
    {
        $this->idPuestoDestino = ($val === null || trim($val) === '') ? null : $this->validarPatron($val, 'id', 'Puesto destino');
    }
    public function setTipoMovimiento(string $val): void
    {
        $this->tipoMovimiento = in_array($val, ['INGRESO', 'TRASLADO', 'SALIDA'], true) ? $val : 'INGRESO';
    }
    public function setMotivo(string $val): void { $this->motivo = mb_substr(trim(strip_tags($val)), 0, 180); }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'registrar' => $this->registrar(),
            'ultimos'   => $this->ultimos(),
            default     => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $idMov = self::generarId('MOVP');
            $actor = $_SESSION['user']['id_usuario'] ?? null;
            $pdo->prepare(
                'INSERT INTO movimiento_puesto (id_movimiento, id_orden, id_vehiculo, id_puesto_origen, id_puesto_destino, tipo_movimiento, motivo, id_usuario_registro)
                 VALUES (:id, :ord, :veh, :ori, :des, :tipo, :mot, :usr)'
            )->execute([
                ':id'   => $idMov,
                ':ord'  => $this->idOrden !== '' ? $this->idOrden : null,
                ':veh'  => $this->idVehiculo,
                ':ori'  => $this->idPuestoOrigen,
                ':des'  => $this->idPuestoDestino,
                ':tipo' => $this->tipoMovimiento,
                ':mot'  => $this->motivo,
                ':usr'  => $actor,
            ]);
            return ['ok' => true, 'resultado' => 201, 'data' => ['id_movimiento' => $idMov]];
        });
    }

    private function ultimos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_movimiento, id_orden, id_vehiculo, id_puesto_origen, id_puesto_destino, tipo_movimiento, motivo, fecha_movimiento
             FROM movimiento_puesto
             ORDER BY fecha_movimiento DESC
             LIMIT 25'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }
}
