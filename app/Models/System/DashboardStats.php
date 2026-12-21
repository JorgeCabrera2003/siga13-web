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
        $tasaModel = new TasaBcv();
        $tasaRes = $tasaModel->Transaccion(['peticion' => 'vigente', 'auto_sync' => true]);
        $tasa = $tasaRes['data'] ?? ['tasa_bs_por_usd' => 0, 'tasa_usdt' => null, 'fecha_vigencia' => date('Y-m-d'), 'fuente' => 'N/D'];

        $sysPdo = $this->LlamarConexion('system');
        $secPdo = $this->LlamarConexion('security');

        $puestos = $sysPdo->query(
            "SELECT p.codigo_puesto, p.nombre_puesto, p.zona, p.especialidad_sugerida, p.estado_fisico,
                    o.estado_orden, v.placa, v.marca, v.modelo
             FROM puesto_taller p
             LEFT JOIN orden_trabajo o
               ON o.id_puesto = p.id_puesto
              AND o.estado_orden IN ('Recepcionada','En_Diagnostico','Presupuestada','En_Reparacion','Listo_Entrega')
             LEFT JOIN vehiculo v ON v.id_vehiculo = o.id_vehiculo
             WHERE p.eliminado_en IS NULL AND p.estado_fisico <> 'Inactivo'
             ORDER BY p.zona ASC, p.pos_y ASC, p.pos_x ASC, p.codigo_puesto ASC"
        )->fetchAll();

        $ocupados = 0;
        $libres = 0;
        $mantenimiento = 0;
        foreach ($puestos as $p) {
            if (($p['estado_fisico'] ?? '') === 'Mantenimiento') {
                $mantenimiento++;
            } elseif (!empty($p['placa'])) {
                $ocupados++;
            } else {
                $libres++;
            }
        }

        $data = [
            'tasa_bcv'               => $tasa,
            'categorias_activas'     => (int) $sysPdo->query('SELECT COUNT(*) FROM categoria_repuesto WHERE estado = 1 AND eliminado_en IS NULL')->fetchColumn(),
            'metodos_pago'           => (int) $sysPdo->query('SELECT COUNT(*) FROM metodo_pago WHERE estado = 1 AND eliminado_en IS NULL')->fetchColumn(),
            'puestos_galpon'         => (int) $sysPdo->query("SELECT COUNT(*) FROM puesto_taller WHERE zona = 'Galpon' AND eliminado_en IS NULL AND estado_fisico <> 'Inactivo'")->fetchColumn(),
            'puestos_ocupados'       => $ocupados,
            'puestos_libres'         => $libres,
            'puestos_mantenimiento'  => $mantenimiento,
            'migraciones_ejecutadas' => (int) $secPdo->query('SELECT COUNT(*) FROM migraciones')->fetchColumn(),
            'puestos'                => $puestos,
        ];

        $this->DestruirConexion();
        return ['ok' => true, 'data' => $data];
    }
}
