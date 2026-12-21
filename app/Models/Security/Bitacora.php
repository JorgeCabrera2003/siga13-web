<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.bitacora (SRP).
 */
final class Bitacora extends Database
{
    use CrudEntityTrait;
    use ValidationTrait;

    private string $idBitacora = '';
    private string $idModulo = '';
    private string $accion = '';
    private string $fechaDesde = '';
    private string $fechaHasta = '';

    public function setIdBitacora(string $val): void
    {
        $this->idBitacora = $this->validarPatron($val, 'id', 'Movimiento de bitácora');
    }

    public function setIdModulo(string $val): void
    {
        $val = trim($val);
        $this->idModulo = $val !== '' ? $this->validarPatron($val, 'id', 'Módulo') : '';
    }

    public function setAccion(string $val): void
    {
        $val = strtoupper(trim($val));
        if ($val === '') {
            $this->accion = '';
            return;
        }
        if (!preg_match('/^[A-Z0-9_]{2,40}$/', $val)) {
            throw new InvalidArgumentException('El tipo de acción para filtrar no es válido.');
        }
        $this->accion = $val;
    }

    public function setFechaDesde(string $val): void
    {
        $this->fechaDesde = $this->validarFechaOpcional($val, 'Fecha inicial');
    }

    public function setFechaHasta(string $val): void
    {
        $this->fechaHasta = $this->validarFechaOpcional($val, 'Fecha final');
    }

    private function validarFechaOpcional(string $val, string $campo): string
    {
        $val = trim($val);
        if ($val === '') {
            return '';
        }
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $val, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            throw new InvalidArgumentException("El campo '{$campo}' debe tener una fecha válida (YYYY-MM-DD).");
        }
        return $val;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'  => $this->listar(),
            'obtener' => $this->obtenerPorId(),
            default   => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        if ($this->fechaDesde !== '' && $this->fechaHasta !== '' && $this->fechaDesde > $this->fechaHasta) {
            throw new InvalidArgumentException('La fecha inicial no puede ser mayor que la fecha final.');
        }

        $pdo = $this->LlamarConexion('security');
        $where = [];
        $params = [];

        if ($this->idModulo !== '') {
            $where[] = 'id_modulo = :mod';
            $params[':mod'] = $this->idModulo;
        }
        if ($this->accion !== '') {
            $where[] = 'UPPER(accion) = :acc';
            $params[':acc'] = $this->accion;
        }
        if ($this->fechaDesde !== '') {
            $where[] = 'DATE(fecha_evento) >= :fdesde';
            $params[':fdesde'] = $this->fechaDesde;
        }
        if ($this->fechaHasta !== '') {
            $where[] = 'DATE(fecha_evento) <= :fhasta';
            $params[':fhasta'] = $this->fechaHasta;
        }

        $sqlWhere = $where !== [] ? ('WHERE ' . implode(' AND ', $where)) : '';

        $stmt = $pdo->prepare(
            "SELECT id_bitacora, id_usuario, id_modulo, codigo_transaccion, tabla_afectada, id_registro,
                    accion, detalle_json, ip_origen, fecha_evento
             FROM bitacora
             {$sqlWhere}
             ORDER BY fecha_evento DESC
             LIMIT 300"
        );
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        foreach ($items as &$item) {
            $decoded = !empty($item['detalle_json']) ? json_decode((string) $item['detalle_json'], true) : null;
            $item['detalle'] = is_array($decoded) ? $decoded : null;
            unset($item['detalle_json']);
        }
        unset($item);

        $resumen = $pdo->query(
            "SELECT COUNT(*) AS total_eventos,
                    SUM(CASE WHEN DATE(fecha_evento) = CURDATE() AND UPPER(accion) = 'LOGIN' THEN 1 ELSE 0 END) AS accesos_hoy,
                    SUM(CASE WHEN DATE(fecha_evento) = CURDATE() AND UPPER(accion) NOT IN ('LOGIN', 'LOGOUT') THEN 1 ELSE 0 END) AS cambios_hoy,
                    COUNT(DISTINCT CASE WHEN DATE(fecha_evento) = CURDATE() THEN id_usuario ELSE NULL END) AS usuarios_hoy
             FROM bitacora"
        )->fetch() ?: ['total_eventos' => 0, 'accesos_hoy' => 0, 'cambios_hoy' => 0, 'usuarios_hoy' => 0];

        $acciones = $pdo->query('SELECT DISTINCT UPPER(accion) AS accion FROM bitacora ORDER BY accion ASC')->fetchAll(\PDO::FETCH_COLUMN);
        $this->DestruirConexion();

        return [
            'ok'        => true,
            'resultado' => 200,
            'data'      => [
                'items'   => $items,
                'resumen' => [
                    'total_eventos' => (int) ($resumen['total_eventos'] ?? 0),
                    'accesos_hoy'   => (int) ($resumen['accesos_hoy'] ?? 0),
                    'cambios_hoy'   => (int) ($resumen['cambios_hoy'] ?? 0),
                    'usuarios_hoy'  => (int) ($resumen['usuarios_hoy'] ?? 0),
                ],
                'acciones' => $acciones ?: [],
            ],
        ];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistroTabla($pdo, 'bitacora', 'id_bitacora', $this->idBitacora, 'Movimiento de bitácora', false);
        $this->DestruirConexion();

        $decoded = !empty($row['detalle_json']) ? json_decode((string) $row['detalle_json'], true) : null;
        $row['detalle'] = is_array($decoded) ? $decoded : null;
        unset($row['detalle_json']);

        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }
}
