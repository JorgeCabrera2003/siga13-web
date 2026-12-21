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

        $data = [
            'tasa_bcv'               => $tasa,
            'categorias_activas'     => (int) $sysPdo->query('SELECT COUNT(*) FROM categoria_repuesto WHERE estado = 1 AND eliminado_en IS NULL')->fetchColumn(),
            'metodos_pago'           => (int) $sysPdo->query('SELECT COUNT(*) FROM metodo_pago WHERE estado = 1')->fetchColumn(),
            'puestos_galpon'         => (int) $sysPdo->query("SELECT COUNT(*) FROM puesto_taller WHERE zona = 'Galpon'")->fetchColumn(),
            'migraciones_ejecutadas' => (int) $secPdo->query('SELECT COUNT(*) FROM migraciones')->fetchColumn(),
            'puestos'                => $sysPdo->query('SELECT codigo_puesto, nombre_puesto, zona, especialidad_sugerida, estado_fisico FROM puesto_taller ORDER BY pos_y, pos_x')->fetchAll(),
        ];

        $this->DestruirConexion();
        return ['ok' => true, 'data' => $data];
    }
}
