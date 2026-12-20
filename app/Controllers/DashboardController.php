<?php

declare(strict_types=1);

use App\Models\System\DashboardStats;

verificarSesion();

$res = (new DashboardStats())->Transaccion(['peticion' => 'resumen']);

renderView('dashboard/index', [
    'resumen'    => $res['data'],
    'activePage' => 'Dashboard',
    'pageTitle'  => 'Dashboard General',
]);
