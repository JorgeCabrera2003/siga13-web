<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

/**
 * Seeder de DATOS DE PRUEBA (Faker + Factories) para desarrollo y QA.
 * Genera mecánicos, proveedores, repuestos, clientes, vehículos, órdenes, ventas y pagos.
 */
return new class {
    public function run(PDO $securityPdo, PDO $systemPdo): int
    {
        $faker = FakerFactory::create('es_VE');
        $factoriesDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'factories' . DIRECTORY_SEPARATOR;

        $clienteFactory = require $factoriesDir . 'ClienteFactory.php';
        $vehiculoFactory = require $factoriesDir . 'VehiculoFactory.php';
        $proveedorFactory = require $factoriesDir . 'ProveedorFactory.php';
        $repuestoFactory = require $factoriesDir . 'RepuestoFactory.php';

        $count = 0;

        // 1. Trabajadores de taller de prueba (Persona + Trabajador normalizado)
        $mecanicos = [
            ['TRAB-JEF-001', 'V-17888901', 'José Gregorio Ramos',  'CARG-SEED-003', 'ESPE-SEED-006', 'sueldo_fijo', 120.00],
            ['TRAB-MEC-001', 'V-21456789', 'Luis Alberto Pérez',   'CARG-SEED-004', 'ESPE-SEED-003', '50_porciento', 0.00],
            ['TRAB-MEC-002', 'V-23901234', 'Carlos Eduardo Silva', 'CARG-SEED-004', 'ESPE-SEED-004', '50_porciento', 0.00],
            ['TRAB-AYU-001', 'V-26112233', 'Andrés Felipe Rojas',  'CARG-SEED-005', 'ESPE-SEED-005', 'sueldo_fijo', 60.00],
        ];
        $stmtPersTrab = $systemPdo->prepare(
            'INSERT IGNORE INTO persona (id_persona, cedula_rif, nombre_completo, telefono) VALUES (?, ?, ?, NULL)'
        );
        $stmtTrab = $systemPdo->prepare(
            'INSERT IGNORE INTO trabajador
             (id_trabajador, id_persona, id_cargo, id_especialidad, tipo_pago, monto_fijo_semanal_usd, estado)
             VALUES (?, ?, ?, ?, ?, ?, 1)'
        );
        foreach ($mecanicos as $m) {
            $idPers = 'PERS-' . substr(strtoupper(md5($m[1])), 0, 12);
            $stmtPersTrab->execute([$idPers, $m[1], $m[2]]);
            $stmtTrab->execute([$m[0], $idPers, $m[3], $m[4], $m[5], $m[6]]);
            $count += $stmtTrab->rowCount();
        }

        // 2. Proveedores (4)
        $proveedorIds = [];
        $stmtProv = $systemPdo->prepare(
            "INSERT IGNORE INTO proveedor (id_proveedor, rif, razon_social, telefono, correo, direccion, estado)
             VALUES (:id_proveedor, :rif, :razon_social, :telefono, :correo, :direccion, :estado)"
        );
        for ($i = 1; $i <= 4; $i++) {
            $p = $proveedorFactory->definition($i);
            $stmtProv->execute($p);
            if ($stmtProv->rowCount() > 0) {
                $proveedorIds[] = $p['id_proveedor'];
                $count++;
            }
        }
        if (empty($proveedorIds)) {
            $proveedorIds = $systemPdo->query("SELECT id_proveedor FROM proveedor LIMIT 4")->fetchAll(PDO::FETCH_COLUMN);
        }

        // 3. Repuestos (12)
        $catIds = $systemPdo->query("SELECT id_categoria FROM categoria_repuesto WHERE estado = 1")->fetchAll(PDO::FETCH_COLUMN);
        $nombresRep = [
            'Aceite Semi-Sintético 15W-40 Galón', 'Filtro de Aceite PH-3614', 'Pastillas de Freno Delanteras Cerámicas',
            'Disco de Freno Ventilado', 'Terminal de Dirección Izquierdo', 'Amortiguador Delantero Gas',
            'Bujía Iridium Punta Fina', 'Bobina de Encendido Seca', 'Sensor de Posición Cigüeñal CKP',
            'Correa de Tiempo 111 Dientes', 'Silicón Gris Alta Temperatura', 'Limpia Carburador Aerosol',
        ];
        $repuestoRows = [];
        $stmtRep = $systemPdo->prepare(
            "INSERT IGNORE INTO repuesto
             (id_repuesto, id_categoria, id_proveedor, codigo_sku, nombre, marca_repuesto, es_consumible, stock_actual, stock_minimo, precio_compra_usd, precio_venta_usd, ubicacion_estante, estado)
             VALUES (:id_repuesto, :id_categoria, :id_proveedor, :codigo_sku, :nombre, :marca_repuesto, :es_consumible, :stock_actual, :stock_minimo, :precio_compra_usd, :precio_venta_usd, :ubicacion_estante, :estado)"
        );
        foreach ($nombresRep as $idx => $nombreRep) {
            $r = $repuestoFactory->definition($idx + 1, [
                'id_categoria'  => $catIds[$idx % max(1, count($catIds))] ?? 'CATR-001',
                'id_proveedor'  => $proveedorIds[$idx % max(1, count($proveedorIds))] ?? null,
                'nombre'        => $nombreRep,
                'es_consumible' => $idx >= 10 ? 1 : 0,
            ]);
            $stmtRep->execute($r);
            if ($stmtRep->rowCount() > 0) {
                $repuestoRows[] = $r;
                $count++;
            }
        }
        if (empty($repuestoRows)) {
            $repuestoRows = $systemPdo->query("SELECT id_repuesto, precio_venta_usd FROM repuesto LIMIT 12")->fetchAll();
        }

        // 4. Clientes (8) y Vehículos (10)
        $modelosIds = $systemPdo->query("SELECT id_modelo FROM modelo_vehiculo WHERE estado = 1 AND eliminado_en IS NULL ORDER BY id_modelo ASC")->fetchAll(PDO::FETCH_COLUMN);
        $clientes = [];
        $stmtPersCli = $systemPdo->prepare(
            'INSERT IGNORE INTO persona (id_persona, cedula_rif, nombre_completo, telefono)
             VALUES (:id_persona, :cedula_rif, :nombre_completo, :telefono)'
        );
        $stmtCli = $systemPdo->prepare(
            'INSERT IGNORE INTO cliente (id_cliente, id_persona, tipo, es_confianza_credito, estado)
             VALUES (:id_cliente, :id_persona, :tipo, :es_confianza_credito, :estado)'
        );
        $vehiculos = [];
        $stmtVeh = $systemPdo->prepare(
            "INSERT IGNORE INTO vehiculo (id_vehiculo, id_cliente, placa, id_modelo, anio, color, serial_carroceria, tipo_combustible, kilometraje_actual, estado)
             VALUES (:id_vehiculo, :id_cliente, :placa, :id_modelo, :anio, :color, :serial_carroceria, :tipo_combustible, :kilometraje_actual, :estado)"
        );
        for ($i = 1; $i <= 8; $i++) {
            $c = $clienteFactory->definition($i);
            $stmtPersCli->execute([
                ':id_persona'      => $c['id_persona'],
                ':cedula_rif'      => $c['cedula_rif'],
                ':nombre_completo' => $c['nombre_completo'],
                ':telefono'        => $c['telefono'],
            ]);
            $stmtCli->execute([
                ':id_cliente'           => $c['id_cliente'],
                ':id_persona'           => $c['id_persona'],
                ':tipo'                 => $c['tipo'],
                ':es_confianza_credito' => $c['es_confianza_credito'],
                ':estado'               => $c['estado'],
            ]);
            if ($stmtCli->rowCount() > 0) {
                $clientes[] = $c;
                $count++;
                $idModelo = !empty($modelosIds) ? (string) $modelosIds[($i - 1) % count($modelosIds)] : 'MODV-001';
                $v = $vehiculoFactory->definition($i, ['id_cliente' => $c['id_cliente'], 'id_modelo' => $idModelo]);
                $stmtVeh->execute($v);
                if ($stmtVeh->rowCount() > 0) {
                    $vehiculos[] = $v;
                    $count++;
                }
            }
        }

        // 5. Órdenes de trabajo de prueba (3) con servicio, repuesto y pago
        $tasaId = (string) ($systemPdo->query("SELECT id_tasa FROM tasa_bcv ORDER BY hora_registro DESC, creado_en DESC LIMIT 1")->fetchColumn() ?: 'BCV-2026-001');
        $tasaValor = (float) ($systemPdo->query("SELECT tasa_bs_por_usd FROM tasa_bcv ORDER BY hora_registro DESC, creado_en DESC LIMIT 1")->fetchColumn() ?: 52.50);

        $stmtOrd = $systemPdo->prepare(
            "INSERT IGNORE INTO orden_trabajo
             (id_orden, codigo_orden, id_vehiculo, id_puesto, id_trabajador_jefe, falla_reportada, diagnostico_tecnico, estado_orden, fecha_entrega, total_mano_obra_usd, total_repuestos_usd, total_general_usd)
             VALUES (?, ?, ?, ?, 'TRAB-JEF-001', ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmtPago = $systemPdo->prepare(
            "INSERT IGNORE INTO pago_transaccion
             (id_pago, origen_tipo, id_origen, id_metodo_pago, id_tasa, moneda_pagada, monto_usd, monto_bs, referencia_pago)
             VALUES (?, 'orden', ?, ?, ?, ?, ?, ?, ?)"
        );

        $estados = ['En_Diagnostico', 'En_Reparacion', 'Entregada'];
        foreach (array_slice($vehiculos, 0, 3) as $k => $veh) {
            $idOrd = generarIdEntidad('orden_trabajo', 'ADMI', $k + 1);
            $codOrd = 'OT-' . date('Ymd') . '-' . str_pad((string) ($k + 1), 3, '0', STR_PAD_LEFT) . strtoupper(bin2hex(random_bytes(1)));
            $mo = 45.00;
            $repUsd = (float) ($repuestoRows[$k]['precio_venta_usd'] ?? 25.00);
            $tot = $mo + $repUsd;
            $esCerrada = $estados[$k] === 'Entregada';

            $stmtOrd->execute([
                $idOrd,
                $codOrd,
                $veh['id_vehiculo'],
                $esCerrada ? null : ('PUES-00' . ($k + 1)),
                $faker->randomElement([
                    'Ruido en tren delantero al girar',
                    'Falla de encendido y luz Check Engine',
                    'Vibración al frenar y cambio de aceite',
                ]),
                'Inspección completada en bahía asignada.',
                $estados[$k],
                $esCerrada ? date('Y-m-d H:i:s') : null,
                $mo,
                $repUsd,
                $tot,
            ]);
            if ($stmtOrd->rowCount() > 0) {
                $count++;
                if ($estados[$k] === 'Entregada') {
                    $stmtPago->execute([
                        generarIdEntidad('pago_transaccion', 'ADMI', $k + 1),
                        $idOrd,
                        'MPAG-005',
                        $tasaId,
                        'BS',
                        $tot,
                        round($tot * $tasaValor, 2),
                        $faker->numerify('PM-########'),
                    ]);
                    $count++;
                }
            }
        }

        return $count;
    }
};
