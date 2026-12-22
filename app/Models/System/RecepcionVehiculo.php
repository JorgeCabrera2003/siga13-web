<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.recepcion_vehiculo (SRP).
 */
final class RecepcionVehiculo extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private const NIVELES_COMBUSTIBLE = ['Reserva', '1/4', '1/2', '3/4', 'Lleno'];
    private const CHECKLIST_CLAVES = [
        'gato',
        'caucho_repuesto',
        'triangulo',
        'llave_cruz',
        'reproductor',
        'documentos',
        'luces',
        'herramientas',
    ];
    private const ZONAS_VEHICULO = [
        'frontal',
        'capo',
        'parabrisas',
        'techo',
        'lateral_izq',
        'lateral_der',
        'maleta',
        'llantas',
    ];

    private string $idRecepcion = '';
    private string $idOrden = '';
    private int $kilometrajeIngreso = 0;
    private string $nivelCombustible = '1/4';
    private array $checklist = [];
    private array $zonasDanio = [];
    private string $accesoriosNotas = '';
    private string $observacionesCliente = '';
    private string $recibidoPorTrabajador = '';

    public function setIdRecepcion(string $val): void { $this->idRecepcion = $this->validarPatron($val, 'id', 'Ficha de recepción'); }
    public function setIdOrden(string $val): void { $this->idOrden = $this->validarPatron($val, 'id', 'Orden de trabajo'); }
    public function setKilometrajeIngreso(int $val): void { $this->kilometrajeIngreso = max(0, $val); }

    public function setNivelCombustible(string $val): void
    {
        $clean = trim($val);
        if (!in_array($clean, self::NIVELES_COMBUSTIBLE, true)) {
            throw new InvalidArgumentException('Nivel de combustible no válido.');
        }
        $this->nivelCombustible = $clean;
    }

    public function setChecklist(array $items): void
    {
        $res = [];
        foreach (self::CHECKLIST_CLAVES as $k) {
            $res[$k] = !empty($items[$k]);
        }
        $this->checklist = $res;
    }

    public function setZonasDanio(array $zonas): void
    {
        $limpias = [];
        foreach ($zonas as $z) {
            $clave = trim((string) $z);
            if (in_array($clave, self::ZONAS_VEHICULO, true) && !in_array($clave, $limpias, true)) {
                $limpias[] = $clave;
            }
        }
        $this->zonasDanio = $limpias;
    }

    public function setAccesoriosNotas(string $val): void
    {
        $this->accesoriosNotas = mb_substr($this->limpiarTexto(strip_tags($val)), 0, 300);
    }

    public function setObservacionesCliente(string $val): void
    {
        $this->observacionesCliente = mb_substr($this->limpiarTexto(strip_tags($val)), 0, 300);
    }

    public function setRecibidoPorTrabajador(string $val): void
    {
        $clean = trim($val);
        $this->recibidoPorTrabajador = $clean !== '' ? $this->validarPatron($clean, 'id', 'Trabajador receptor') : '';
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'            => $this->listar(),
            'obtener'           => $this->obtenerPorId(),
            'obtener_por_orden' => $this->obtenerPorOrden(),
            'registrar'         => $this->registrar(),
            'modificar'         => $this->modificar(),
            default             => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_recepcion, id_orden, kilometraje_ingreso, nivel_combustible,
                    checklist_json, zonas_danio_json, accesorios_notas, observaciones_cliente,
                    recibido_por_trabajador, creado_en
             FROM recepcion_vehiculo
             ORDER BY creado_en DESC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'recepcion_vehiculo', 'id_recepcion', $this->idRecepcion, 'Ficha de recepción', false);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function obtenerPorOrden(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT * FROM recepcion_vehiculo WHERE id_orden = :ord LIMIT 1');
        $stmt->execute([':ord' => $this->idOrden]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'recepcion_vehiculo', 'id_orden', $this->idOrden, 'id_recepcion', '',
                'Ya existe una ficha de recepción registrada para esta orden.',
                null,
                false
            );

            $this->idRecepcion = self::generarId('RECV');
            $pdo->prepare(
                'INSERT INTO recepcion_vehiculo
                 (id_recepcion, id_orden, kilometraje_ingreso, nivel_combustible, checklist_json, zonas_danio_json, accesorios_notas, observaciones_cliente, recibido_por_trabajador)
                 VALUES (:id, :ord, :km, :comb, :chk, :danios, :acc, :obs, :trab)'
            )->execute([
                ':id'     => $this->idRecepcion,
                ':ord'    => $this->idOrden,
                ':km'     => $this->kilometrajeIngreso,
                ':comb'   => $this->nivelCombustible,
                ':chk'    => json_encode($this->checklist, JSON_UNESCAPED_UNICODE),
                ':danios' => json_encode($this->zonasDanio, JSON_UNESCAPED_UNICODE),
                ':acc'    => $this->accesoriosNotas !== '' ? $this->accesoriosNotas : null,
                ':obs'    => $this->observacionesCliente !== '' ? $this->observacionesCliente : null,
                ':trab'   => $this->recibidoPorTrabajador !== '' ? $this->recibidoPorTrabajador : null,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'recepcion_vehiculo', 'id_recepcion', $this->idRecepcion, 'Ficha de recepción', false);
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Ficha de recepción guardada.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'recepcion_vehiculo', 'id_recepcion', $this->idRecepcion, 'Ficha de recepción', false);

            $pdo->prepare(
                'UPDATE recepcion_vehiculo
                 SET kilometraje_ingreso = :km,
                     nivel_combustible = :comb,
                     checklist_json = :chk,
                     zonas_danio_json = :danios,
                     accesorios_notas = :acc,
                     observaciones_cliente = :obs,
                     recibido_por_trabajador = :trab
                 WHERE id_recepcion = :id'
            )->execute([
                ':km'     => $this->kilometrajeIngreso,
                ':comb'   => $this->nivelCombustible,
                ':chk'    => json_encode($this->checklist, JSON_UNESCAPED_UNICODE),
                ':danios' => json_encode($this->zonasDanio, JSON_UNESCAPED_UNICODE),
                ':acc'    => $this->accesoriosNotas !== '' ? $this->accesoriosNotas : null,
                ':obs'    => $this->observacionesCliente !== '' ? $this->observacionesCliente : null,
                ':trab'   => $this->recibidoPorTrabajador !== '' ? $this->recibidoPorTrabajador : null,
                ':id'     => $this->idRecepcion,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'recepcion_vehiculo', 'id_recepcion', $this->idRecepcion, 'Ficha de recepción', false);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Inspección actualizada correctamente.', 'data' => $row];
        });
    }
}
