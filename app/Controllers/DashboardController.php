<?php

declare(strict_types=1);

use App\Core\Migrator;
use App\Models\System\CategoriaRepuesto;
use App\Models\System\MarcaVehiculo;
use App\Models\System\MetodoPago;
use App\Models\System\ModeloVehiculo;
use App\Models\System\OrdenTrabajo;
use App\Models\System\PuestoTaller;
use App\Models\System\TasaBcv;
use App\Models\System\Vehiculo;

verificarSesion();

$tasa = (new TasaBcv())->Transaccion(['peticion' => 'vigente', 'auto_sync' => true])['data']
    ?? ['tasa_bs_por_usd' => 0, 'tasa_usdt' => null, 'fecha_vigencia' => date('Y-m-d'), 'fuente' => 'N/D'];

$categoriasActivas = (int) ((new CategoriaRepuesto())->Transaccion(['peticion' => 'contar_activos'])['data']['total'] ?? 0);
$metodosLista = (new MetodoPago())->Transaccion(['peticion' => 'listar'])['data'] ?? [];
$metodosActivosNombres = [];
foreach ($metodosLista as $mp) {
    if ((int) ($mp['estado'] ?? 0) === 1 && !empty($mp['nombre'])) {
        $metodosActivosNombres[] = (string) $mp['nombre'];
    }
}
$metodosPago = count($metodosActivosNombres);
$puestosGalpon = (int) ((new PuestoTaller())->Transaccion(['peticion' => 'contar_galpon'])['data']['total'] ?? 0);

$puestos = (new PuestoTaller())->Transaccion(['peticion' => 'listar_mapa'])['data'] ?? [];
$ordenesActivas = (new OrdenTrabajo())->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
$vehiculosMapa = (new Vehiculo())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
$marcasMapa = (new MarcaVehiculo())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
$modelosMapa = (new ModeloVehiculo())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

$ordPorPuesto = [];
foreach ($ordenesActivas as $o) {
    if (!empty($o['id_puesto'])) {
        $ordPorPuesto[(string) $o['id_puesto']] = $o;
    }
}

$ocupados = 0;
$libres = 0;
$mantenimiento = 0;
foreach ($puestos as &$p) {
    $ord = $ordPorPuesto[(string) $p['id_puesto']] ?? null;
    $v = $ord ? ($vehiculosMapa[(string) $ord['id_vehiculo']] ?? []) : [];
    $mod = !empty($v['id_modelo']) ? ($modelosMapa[(string) $v['id_modelo']] ?? []) : [];
    $mar = !empty($mod['id_marca']) ? ($marcasMapa[(string) $mod['id_marca']] ?? []) : [];
    $p['estado_orden'] = $ord['estado_orden'] ?? null;
    $p['placa'] = $v['placa'] ?? null;
    $p['marca'] = $mar['nombre_marca'] ?? null;
    $p['modelo'] = $mod['nombre_modelo'] ?? null;

    if (($p['estado_fisico'] ?? '') === 'Mantenimiento') {
        $mantenimiento++;
    } elseif (!empty($p['placa'])) {
        $ocupados++;
    } else {
        $libres++;
    }
}
unset($p);

$totalPuestos = count($puestos);
$ocupacionPct = $totalPuestos > 0 ? (int) round(($ocupados / $totalPuestos) * 100) : 0;

$migraciones = (new Migrator())->status();
$migracionesEjecutadas = count(array_filter($migraciones, static fn(array $m): bool => ($m['estado'] ?? '') === 'EJECUTADA'));

renderView('dashboard/index', [
    'resumen'    => [
        'tasa_bcv'               => $tasa,
        'categorias_activas'     => $categoriasActivas,
        'metodos_pago'           => $metodosPago,
        'metodos_pago_nombres'   => $metodosActivosNombres,
        'puestos_galpon'         => $puestosGalpon,
        'puestos_total'          => $totalPuestos,
        'puestos_ocupados'       => $ocupados,
        'puestos_libres'         => $libres,
        'puestos_mantenimiento'  => $mantenimiento,
        'ocupacion_pct'          => $ocupacionPct,
        'migraciones_ejecutadas' => $migracionesEjecutadas,
        'puestos'                => $puestos,
    ],
    'activePage' => 'Dashboard',
    'pageTitle'  => 'Dashboard General',
]);
