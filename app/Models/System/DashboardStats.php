<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;

final class DashboardStats extends Database
{
    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'resumen' => $this->obtenerResumen(),
            default   => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function obtenerResumen(): array
    {
        $sysPdo = self::getConnection('system');
        $secPdo = self::getConnection('security');

        $tasa = $sysPdo->query('SELECT tasa_bs_por_usd, fecha_vigencia, fuente FROM tasa_bcv ORDER BY fecha_vigencia DESC LIMIT 1')->fetch()
            ?: ['tasa_bs_por_usd' => 0, 'fecha_vigencia' => date('Y-m-d'), 'fuente' => 'N/D'];

        return [
            'ok' => true,
            'data' => [
                'tasa_bcv'               => $tasa,
                'categorias_activas'     => (int) $sysPdo->query('SELECT COUNT(*) FROM categoria_repuesto WHERE estado = 1')->fetchColumn(),
                'metodos_pago'           => (int) $sysPdo->query('SELECT COUNT(*) FROM metodo_pago WHERE estado = 1')->fetchColumn(),
                'puestos_galpon'         => (int) $sysPdo->query("SELECT COUNT(*) FROM puesto_taller WHERE zona = 'Galpon'")->fetchColumn(),
                'migraciones_ejecutadas' => (int) $secPdo->query('SELECT COUNT(*) FROM migraciones')->fetchColumn(),
                'puestos'                => $sysPdo->query('SELECT codigo_puesto, nombre_puesto, zona, especialidad_sugerida, estado_fisico FROM puesto_taller ORDER BY pos_y, pos_x')->fetchAll(),
                'bitacora_reciente'      => $secPdo->query(
                    'SELECT b.accion, b.tabla_afectada, b.fecha_evento, u.nombre_completo, m.nombre_modulo
                     FROM bitacora b INNER JOIN usuario u ON u.id_usuario = b.id_usuario INNER JOIN modulo m ON m.id_modulo = b.id_modulo
                     ORDER BY b.fecha_evento DESC LIMIT 6'
                )->fetchAll(),
            ],
        ];
    }
}
