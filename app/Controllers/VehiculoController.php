<?php

declare(strict_types=1);

use App\Models\System\Cliente;
use App\Models\System\MarcaVehiculo;
use App\Models\System\ModeloVehiculo;
use App\Models\System\OrdenTrabajo;
use App\Models\System\Persona;
use App\Models\System\PuestoTaller;
use App\Models\System\Vehiculo;

verificarSesion();
requerirPermiso('VEHI', 'puede_ver', 'No tienes permiso para acceder al módulo de Vehículos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('VEHI', $peticion, [
        'detalle'          => 'puede_ver',
        'buscar_clientes'  => 'puede_ver',
        'buscar_modelos'   => 'puede_ver',
        'registrar_marca'  => 'puede_crear',
        'registrar_modelo' => 'puede_crear',
    ]);

    try {
        $vehModel = new Vehiculo();
        $cliModel = new Cliente();
        $persModel = new Persona();
        $marcaModel = new MarcaVehiculo();
        $modeloModel = new ModeloVehiculo();

        if ($peticion === 'listar') {
            $vehiculos = $vehModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $clientesMapa = hidratarMapaClientes(
                $cliModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [],
                $persMapa
            );
            $marcasMapa = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modelosMapa = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            $marcasActivas = array_values(array_filter(
                array_values($marcasMapa),
                static fn(array $m): bool => (int) ($m['estado'] ?? 0) === 1 && empty($m['eliminado_en'])
            ));
            usort($marcasActivas, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_marca'], (string) $b['nombre_marca']));

            foreach ($vehiculos as &$v) {
                $cli = $clientesMapa[(string) ($v['id_cliente'] ?? '')] ?? [];
                $mod = $modelosMapa[(string) ($v['id_modelo'] ?? '')] ?? [];
                $mar = !empty($mod['id_marca']) ? ($marcasMapa[(string) $mod['id_marca']] ?? []) : [];
                $v['id_marca'] = $mod['id_marca'] ?? '';
                $v['nombre_marca'] = $mar['nombre_marca'] ?? 'Sin marca';
                $v['nombre_modelo'] = $mod['nombre_modelo'] ?? 'Modelo';
                $v['cliente_nombre'] = $cli['nombre_completo'] ?? 'Cliente';
                $v['cliente_cedula'] = $cli['cedula_rif'] ?? '';
                $v['cliente_telefono'] = $cli['telefono'] ?? '';
            }
            unset($v);

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'vehiculos' => $vehiculos,
                    'marcas'    => $marcasActivas,
                ],
            ]);
        }

        if ($peticion === 'buscar_clientes') {
            $q = trim(inputPost('q'));
            $limit = max(1, min(30, inputPostInt('limit', 25)));
            $cliPorPersona = $cliModel->Transaccion(['peticion' => 'mapa_activos_persona'])['data'] ?? [];
            $personas = $persModel->Transaccion([
                'peticion' => 'buscar_termino',
                'q'        => $q,
                'limit'    => $limit * 2,
            ])['data'] ?? [];

            $items = [];
            foreach ($personas as $p) {
                $idP = (string) ($p['id_persona'] ?? '');
                if (!isset($cliPorPersona[$idP])) {
                    continue;
                }
                $c = $cliPorPersona[$idP];
                $items[] = [
                    'id'      => (string) $c['id_cliente'],
                    'text'    => (string) ($p['nombre_completo'] ?? ''),
                    'subtext' => (string) ($p['cedula_rif'] ?? ''),
                    'tipo'    => (string) ($c['tipo'] ?? 'Particular'),
                ];
                if (count($items) >= $limit) {
                    break;
                }
            }

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $items]);
        }

        if ($peticion === 'buscar_modelos') {
            $idMarca = trim(inputPost('id_marca'));
            $q = trim(inputPost('q'));
            $limit = max(1, min(30, inputPostInt('limit', 25)));
            $rows = $modeloModel->Transaccion([
                'peticion' => 'buscar_por_marca',
                'id_marca' => $idMarca,
                'q'        => $q,
                'limit'    => $limit,
            ])['data'] ?? [];

            $items = array_map(static fn(array $m): array => [
                'id'       => (string) $m['id_modelo'],
                'text'     => (string) $m['nombre_modelo'],
                'id_marca' => (string) $m['id_marca'],
            ], $rows);

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $items]);
        }

        if ($peticion === 'registrar_marca') {
            $marcaModel->setNombreMarca(inputPost('nombre_marca'));
            ejecutarTransaccion($marcaModel, 'registrar', [
                'modulo'   => 'MVEH',
                'tabla'    => 'marca_vehiculo',
                'pk'       => 'id_marca',
                'acciones' => ['registrar'],
            ]);
        }

        if ($peticion === 'registrar_modelo') {
            $idMarca = inputPost('id_marca');
            $marcaModel->setId($idMarca);
            $marcaModel->Transaccion(['peticion' => 'validar_activa']);
            $modeloModel->setIdMarca($idMarca);
            $modeloModel->setNombreModelo(inputPost('nombre_modelo'));
            ejecutarTransaccion($modeloModel, 'registrar', [
                'modulo'   => 'MVEH',
                'tabla'    => 'modelo_vehiculo',
                'pk'       => 'id_modelo',
                'acciones' => ['registrar'],
            ]);
        }

        if ($peticion === 'obtener') {
            $vehModel->setIdVehiculo(inputPost('id_vehiculo'));
            $res = $vehModel->Transaccion(['peticion' => 'obtener']);
            $row = $res['data'];
            $modelosMapa = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $mod = $modelosMapa[(string) ($row['id_modelo'] ?? '')] ?? [];
            $row['id_marca'] = $mod['id_marca'] ?? '';
            $row['nombre_modelo'] = $mod['nombre_modelo'] ?? '';

            $cliModel->setIdCliente((string) ($row['id_cliente'] ?? ''));
            $cliRow = $cliModel->Transaccion(['peticion' => 'obtener'])['data'] ?? [];
            $persRow = [];
            if (!empty($cliRow['id_persona'])) {
                $persModel->setIdPersona((string) $cliRow['id_persona']);
                $persRow = $persModel->Transaccion(['peticion' => 'obtener'])['data'] ?? [];
            }
            $row['cliente_nombre'] = (string) ($persRow['nombre_completo'] ?? '');
            $row['cliente_cedula'] = (string) ($persRow['cedula_rif'] ?? '');

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $row]);
        }

        if ($peticion === 'detalle') {
            $idVeh = inputPost('id_vehiculo');
            $vehModel->setIdVehiculo($idVeh);
            $row = $vehModel->Transaccion(['peticion' => 'obtener'])['data'];

            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cliMapa = hidratarMapaClientes(
                $cliModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [],
                $persMapa
            );
            $marMapa = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modMapa = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            $cli = $cliMapa[(string) ($row['id_cliente'] ?? '')] ?? [];
            $mod = $modMapa[(string) ($row['id_modelo'] ?? '')] ?? [];
            $mar = !empty($mod['id_marca']) ? ($marMapa[(string) $mod['id_marca']] ?? []) : [];

            $row['id_marca'] = $mod['id_marca'] ?? '';
            $row['nombre_marca'] = $mar['nombre_marca'] ?? 'Sin marca';
            $row['nombre_modelo'] = $mod['nombre_modelo'] ?? 'Modelo';

            $ordenModel = new OrdenTrabajo();
            $puestoModel = new PuestoTaller();
            $puestosMapa = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $todasOrdenes = $ordenModel->Transaccion(['peticion' => 'listar_historial'])['data'] ?? [];

            $historial = [];
            $ubicacionActual = null;
            foreach ($todasOrdenes as $ord) {
                if ((string) ($ord['id_vehiculo'] ?? '') !== $idVeh) {
                    continue;
                }
                $puesto = !empty($ord['id_puesto']) ? ($puestosMapa[(string) $ord['id_puesto']] ?? null) : null;
                $enTaller = !in_array((string) ($ord['estado_orden'] ?? ''), ['Entregada', 'Rechazada_Pagada'], true);
                if ($enTaller && $ubicacionActual === null) {
                    $ubicacionActual = [
                        'codigo_orden' => $ord['codigo_orden'],
                        'estado_orden' => $ord['estado_orden'],
                        'codigo_puesto' => $puesto['codigo_puesto'] ?? '',
                        'nombre_puesto' => $puesto['nombre_puesto'] ?? 'En cola',
                    ];
                }
                if (count($historial) < 5) {
                    $historial[] = [
                        'codigo_orden'   => $ord['codigo_orden'],
                        'fecha_ingreso'  => $ord['fecha_ingreso'],
                        'falla_reportada'=> $ord['falla_reportada'],
                        'estado_orden'   => $ord['estado_orden'],
                        'puesto_texto'   => $puesto ? ($puesto['codigo_puesto'] . ' · ' . $puesto['nombre_puesto']) : 'Sin bahía',
                    ];
                }
            }

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'vehiculo'         => $row,
                    'cliente'          => $cli,
                    'ubicacion_actual' => $ubicacionActual,
                    'historial'        => $historial,
                ],
            ]);
        }

        if ($peticion === 'eliminar') {
            $idVeh = inputPost('id_vehiculo');
            $vehModel->setIdVehiculo($idVeh);

            $ordenModel = new OrdenTrabajo();
            $ordenModel->setIdVehiculo($idVeh);
            $activa = $ordenModel->Transaccion(['peticion' => 'obtener_activa_vehiculo'])['data'] ?? null;
            if ($activa) {
                jsonError("El vehículo tiene la orden activa {$activa['codigo_orden']} en el taller. Dale salida primero.", 409);
            }

            ejecutarTransaccion($vehModel, 'eliminar', [
                'modulo' => 'VEHI',
                'tabla'  => 'vehiculo',
                'pk'     => 'id_vehiculo',
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $vehModel->setIdVehiculo(inputPost('id_vehiculo'));
                $vehModel->setEstado(inputPostInt('estado', 1));
            }

            $idCli = inputPost('id_cliente');
            $cliModel->setIdCliente($idCli);
            $cliRaw = $cliModel->Transaccion(['peticion' => 'validar_activo'])['data'];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cli = hidratarClientePersona($cliRaw, $persMapa);

            $idMod = inputPost('id_modelo');
            $modeloModel->setId($idMod);
            $mod = $modeloModel->Transaccion(['peticion' => 'obtener'])['data'];
            if ((int) ($mod['estado'] ?? 0) !== 1) {
                jsonError('El modelo de vehículo seleccionado está inactivo.', 422);
            }
            $marcasMapa = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $mar = $marcasMapa[(string) ($mod['id_marca'] ?? '')] ?? [];

            $vehModel->setIdCliente($idCli);
            $vehModel->setPlaca(inputPost('placa'));
            $vehModel->setIdModelo($idMod);
            $vehModel->setAnio(inputPostInt('anio', (int) date('Y')));
            $vehModel->setColor(inputPost('color', 'Blanco'));
            $vehModel->setSerialCarroceria(inputPost('serial_carroceria'));
            $vehModel->setTipoCombustible(inputPost('tipo_combustible', 'Gasolina'));
            $vehModel->setKilometraje(inputPostInt('kilometraje_actual', 0));

            $res = $vehModel->Transaccion(['peticion' => $peticion]);
            $row = $res['data'];
            $row['id_marca'] = $mod['id_marca'] ?? '';
            $row['nombre_marca'] = $mar['nombre_marca'] ?? 'Marca';
            $row['nombre_modelo'] = $mod['nombre_modelo'] ?? 'Modelo';
            $row['cliente_nombre'] = $cli['nombre_completo'] ?? 'Cliente';
            $row['cliente_cedula'] = $cli['cedula_rif'] ?? '';
            $row['cliente_telefono'] = $cli['telefono'] ?? '';

            registrarBitacora('VEHI', $peticion, 'vehiculo', (string) $row['id_vehiculo'], ['placa' => $row['placa'], 'id_cliente' => $row['id_cliente'] ?? '']);
            jsonResponse([
                'ok'        => true,
                'resultado' => $res['resultado'],
                'mensaje'   => $res['mensaje'],
                'data'      => $row,
            ], (int) $res['resultado']);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/vehiculos', [
    'activePage' => 'Vehiculo',
    'pageTitle'  => 'Vehículos',
]);
