<?php

declare(strict_types=1);

use App\Models\System\DashboardStats;

verificarSesion();

$res = (new DashboardStats())->Transaccion(['peticion' => 'resumen']);
$resumen = $res['data'];
$activePage = 'Dashboard';
$pageTitle = 'Dashboard General';

require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'dashboard' . DS . 'index.php';
