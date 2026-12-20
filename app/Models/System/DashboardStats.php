<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use PDO;

final class DashboardStats
{
    private PDO $sysPdo;
    private PDO $secPdo;

    public function __construct(?PDO $sysPdo = null, ?PDO $secPdo = null)
    {
        $this->sysPdo = $sysPdo ?? Database::getConnection('system');
        $this->secPdo = $secPdo ?? Database::getConnection('security');
    }

    public function obtenerResumen(): array
    {
        $tasaRow = $this->sysPdo->query(
            'SELECT tasa_bs_por_usd, fecha_vigencia, fuente FROM tasa_bcv ORDER BY fecha_vigencia DESC LIMIT 1'
        )->fetch() ?: ['tasa_bs_por_usd' => 0, 'fecha_vigencia' => date('Y-m-d'), 'fuente' => 'N/D'];

        $totalCategorias = (int) $this->sysPdo->query('SELECT COUNT(*) FROM categoria_repuesto WHERE estado = 1')->fetchColumn();
        $totalMetodos = (int) $this->sysPdo->query('SELECT COUNT(*) FROM metodo_pago WHERE estado = 1')->fetchColumn();
        $totalPuestos = (int) $this->sysPdo->query("SELECT COUNT(*) FROM puesto_taller WHERE zona = 'Galpon'")->fetchColumn();
        $totalMigraciones = (int) $this->secPdo->query('SELECT COUNT(*) FROM migraciones')->fetchColumn();

        $bitacora = $this->secPdo->query(
            'SELECT b.accion, b.tabla_afectada, b.fecha_evento, u.nombre_completo, m.nombre_modulo
             FROM bitacora b
             INNER JOIN usuario u ON u.id_usuario = b.id_usuario
             INNER JOIN modulo m ON m.id_modulo = b.id_modulo
             ORDER BY b.fecha_evento DESC
             LIMIT 6'
        )->fetchAll();

        $puestos = $this->sysPdo->query(
            'SELECT codigo_puesto, nombre_puesto, zona, especialidad_sugerida, estado_fisico FROM puesto_taller ORDER BY pos_y, pos_x'
        )->fetchAll();

        return [
            'tasa_bcv' => $tasaRow,
            'categorias_activas' => $totalCategorias,
            'metodos_pago' => $totalMetodos,
            'puestos_galpon' => $totalPuestos,
            'migraciones_ejecutadas' => $totalMigraciones,
            'bitacora_reciente' => $bitacora,
            'puestos' => $puestos,
        ];
    }
}
