<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\System\CargoTrabajador;
use App\Models\System\Cliente;
use App\Models\System\EspecialidadTrabajador;
use App\Models\System\MarcaVehiculo;
use App\Models\System\ModeloVehiculo;
use App\Models\System\MovimientoPuesto;
use App\Models\System\OrdenTrabajo;
use App\Models\System\Persona;
use App\Models\System\PuestoTaller;
use App\Models\System\Trabajador;
use App\Models\System\Vehiculo;

verificarSesion();
requerirPermiso('OCUP', 'puede_ver', 'No tienes permiso para acceder al Control de Bahías.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('OCUP', $peticion, [
        'ingresar'              => 'puede_crear',
        'ingresar_rapido'       => 'puede_crear',
        'registrar_marca'       => 'puede_crear',
        'registrar_modelo'      => 'puede_crear',
        'trasladar'             => 'puede_editar',
        'actualizar_orden'      => 'puede_editar',
        'liberar'               => 'puede_editar',
        'cambiar_estado_puesto' => 'puede_editar',
    ]);

    try {
        $puestoModel = new PuestoTaller();
        $ordenModel = new OrdenTrabajo();
        $vehModel = new Vehiculo();
        $cliModel = new Cliente();
        $persModel = new Persona();
        $trabModel = new Trabajador();
        $cargoModel = new CargoTrabajador();
        $espModel = new EspecialidadTrabajador();
        $movModel = new MovimientoPuesto();
        $marcaModel = new MarcaVehiculo();
        $modeloModel = new ModeloVehiculo();

        if ($peticion === 'mapa') {
            $puestos = $puestoModel->Transaccion(['peticion' => 'listar_mapa'])['data'] ?? [];
            $ordenesActivas = $ordenModel->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
            $vehMap = $vehModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cliMap = hidratarMapaClientes($cliModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa);
            $trabMap = hidratarMapaTrabajadores($trabModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa, $cargosMapa, $espsMapa);
            $puestoMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $ordCodMap = $ordenModel->Transaccion(['peticion' => 'mapa_codigos'])['data'] ?? [];
            $marcaMap = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modeloMap = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            $resolverMarcaModelo = static function (array $veh) use ($marcaMap, $modeloMap): array {
                $mod = !empty($veh['id_modelo']) ? ($modeloMap[(string) $veh['id_modelo']] ?? []) : [];
                $mar = !empty($mod['id_marca']) ? ($marcaMap[(string) $mod['id_marca']] ?? []) : [];
                return [$mar['nombre_marca'] ?? null, $mod['nombre_modelo'] ?? null];
            };

            $ordPorPuesto = [];
            $vehEnTaller = [];
            foreach ($ordenesActivas as $o) {
                if (!empty($o['id_puesto'])) {
                    $ordPorPuesto[(string) $o['id_puesto']] = $o;
                }
                $vehEnTaller[(string) $o['id_vehiculo']] = true;
            }

            $resumen = [
                'libres_galpon'   => 0,
                'ocupados_galpon' => 0,
                'total_galpon'    => 0,
                'libres_frente'   => 0,
                'ocupados_frente' => 0,
                'total_frente'    => 0,
                'mantenimiento'   => 0,
            ];

            foreach ($puestos as &$p) {
                $ord = $ordPorPuesto[(string) $p['id_puesto']] ?? null;
                $v = $ord ? ($vehMap[(string) $ord['id_vehiculo']] ?? []) : [];
                $c = $v ? ($cliMap[(string) ($v['id_cliente'] ?? '')] ?? []) : [];
                $t = ($ord && !empty($ord['id_trabajador_jefe'])) ? ($trabMap[(string) $ord['id_trabajador_jefe']] ?? []) : [];
                [$marcaNom, $modeloNom] = $v ? $resolverMarcaModelo($v) : [null, null];

                $p['id_orden'] = $ord['id_orden'] ?? null;
                $p['codigo_orden'] = $ord['codigo_orden'] ?? null;
                $p['estado_orden'] = $ord['estado_orden'] ?? null;
                $p['falla_reportada'] = $ord['falla_reportada'] ?? null;
                $p['diagnostico_tecnico'] = $ord['diagnostico_tecnico'] ?? null;
                $p['fecha_ingreso'] = $ord['fecha_ingreso'] ?? null;
                $p['fecha_ingreso_iso'] = null;
                $p['dias_en_taller'] = null;
                if (!empty($ord['fecha_ingreso'])) {
                    $fechaDia = substr((string) $ord['fecha_ingreso'], 0, 10);
                    $p['fecha_ingreso_iso'] = $fechaDia;
                    $dtIng = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaDia);
                    $dtHoy = new DateTimeImmutable('today');
                    if ($dtIng) {
                        $p['dias_en_taller'] = max(0, (int) $dtIng->diff($dtHoy)->format('%r%a'));
                    }
                }
                $p['id_trabajador_jefe'] = $ord['id_trabajador_jefe'] ?? null;
                $p['id_vehiculo'] = $v['id_vehiculo'] ?? null;
                $p['placa'] = $v['placa'] ?? null;
                $p['marca'] = $marcaNom;
                $p['modelo'] = $modeloNom;
                $p['anio'] = $v['anio'] ?? null;
                $p['color'] = $v['color'] ?? null;
                $p['kilometraje_actual'] = $v['kilometraje_actual'] ?? null;
                $p['id_cliente'] = $c['id_cliente'] ?? null;
                $p['cliente_nombre'] = $c['nombre_completo'] ?? null;
                $p['cliente_telefono'] = $c['telefono'] ?? null;
                $p['mecanico_nombre'] = $t['nombre_completo'] ?? null;

                $ocupado = !empty($p['id_orden']);
                $mant = $p['estado_fisico'] === 'Mantenimiento';
                if ($mant) {
                    $resumen['mantenimiento']++;
                }
                if ($p['zona'] === 'Espera_Frente') {
                    $resumen['total_frente']++;
                    if (!$mant) {
                        $ocupado ? $resumen['ocupados_frente']++ : $resumen['libres_frente']++;
                    }
                } else {
                    $resumen['total_galpon']++;
                    if (!$mant) {
                        $ocupado ? $resumen['ocupados_galpon']++ : $resumen['libres_galpon']++;
                    }
                }
            }
            unset($p);

            $vehiculosActivos = $vehModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $vehiculosDisp = [];
            foreach ($vehiculosActivos as $va) {
                if (isset($vehEnTaller[(string) $va['id_vehiculo']])) {
                    continue;
                }
                $c = $cliMap[(string) $va['id_cliente']] ?? [];
                [$marcaNom, $modeloNom] = $resolverMarcaModelo($va);
                $va['marca'] = $marcaNom ?? '';
                $va['modelo'] = $modeloNom ?? '';
                $va['cliente_nombre'] = $c['nombre_completo'] ?? 'Cliente';
                $va['cliente_telefono'] = $c['telefono'] ?? '';
                $vehiculosDisp[] = $va;
            }

            $mecanicosRaw = $trabModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $mecanicos = array_map(
                static fn(array $tr): array => hidratarTrabajadorCompleto($tr, $persMapa, $cargosMapa, $espsMapa),
                $mecanicosRaw
            );
            usort($mecanicos, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_completo'], (string) $b['nombre_completo']));
            $movRaw = $movModel->Transaccion(['peticion' => 'ultimos'])['data'] ?? [];
            $movimientos = [];
            foreach ($movRaw as $mv) {
                $v = $vehMap[(string) $mv['id_vehiculo']] ?? [];
                $po = !empty($mv['id_puesto_origen']) ? ($puestoMap[(string) $mv['id_puesto_origen']] ?? []) : [];
                $pd = !empty($mv['id_puesto_destino']) ? ($puestoMap[(string) $mv['id_puesto_destino']] ?? []) : [];
                [$marcaNom, $modeloNom] = $v ? $resolverMarcaModelo($v) : ['', ''];
                $movimientos[] = [
                    'id_movimiento'    => $mv['id_movimiento'],
                    'tipo_movimiento'  => $mv['tipo_movimiento'],
                    'motivo'           => $mv['motivo'],
                    'fecha_movimiento' => $mv['fecha_movimiento'],
                    'placa'            => $v['placa'] ?? '',
                    'marca'            => $marcaNom ?? '',
                    'modelo'           => $modeloNom ?? '',
                    'color'            => $v['color'] ?? '',
                    'puesto_origen'    => $po['codigo_puesto'] ?? null,
                    'puesto_destino'   => $pd['codigo_puesto'] ?? null,
                    'codigo_orden'     => !empty($mv['id_orden']) ? ($ordCodMap[(string) $mv['id_orden']] ?? null) : null,
                ];
            }

            $marcasActivas = $marcaModel->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
            $modelosActivos = $modeloModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'puestos'               => $puestos,
                    'vehiculos_disponibles' => $vehiculosDisp,
                    'mecanicos'             => $mecanicos,
                    'marcas'                => $marcasActivas,
                    'modelos'               => $modelosActivos,
                    'movimientos'           => $movimientos,
                    'resumen'               => $resumen,
                ],
            ]);
        }

        if ($peticion === 'registrar_marca') {
            $marcaModel->setNombreMarca(inputPost('nombre_marca'));
            ejecutarTransaccion($marcaModel, 'registrar', [
                'modulo'   => 'OCUP',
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
                'modulo'   => 'OCUP',
                'tabla'    => 'modelo_vehiculo',
                'pk'       => 'id_modelo',
                'acciones' => ['registrar'],
            ]);
        }

        if (in_array($peticion, ['ingresar', 'ingresar_rapido'], true)) {
            $idPuesto = inputPost('id_puesto');
            $idJefe = inputPost('id_trabajador_jefe');
            $estadoIni = inputPost('estado_orden', $peticion === 'ingresar_rapido' ? 'Recepcionada' : 'En_Diagnostico');
            $falla = inputPost('falla_reportada');

            $puestoModel->setIdPuesto($idPuesto);
            $ordenModel->setEstadoOrden($estadoIni);
            $ordenModel->setFallaReportada($falla);
            $ordenModel->setFechaIngreso(inputPost('fecha_ingreso', ''));
            if ($idJefe !== '') {
                $trabModel->setIdTrabajador($idJefe);
                $trabModel->Transaccion(['peticion' => 'validar_activo']);
                $ordenModel->setIdTrabajadorJefe($idJefe);
            }

            $resIngreso = Database::ejecutarEnTransaccion('system', function () use (
                $peticion,
                $idPuesto,
                $puestoModel,
                $ordenModel,
                $vehModel,
                $persModel,
                $cliModel,
                $marcaModel,
                $modeloModel,
                $movModel
            ): array {
                $puesto = $puestoModel->Transaccion(['peticion' => 'bloquear_disponible'])['data'];
                $ordenModel->setIdPuesto($idPuesto);
                if ($ordenModel->Transaccion(['peticion' => 'obtener_activa_puesto'])['data'] !== null) {
                    throw new RuntimeException("El puesto {$puesto['codigo_puesto']} ya está ocupado por otro vehículo.");
                }

                if ($peticion === 'ingresar_rapido') {
                    $vehModel->setPlaca(inputPost('placa'));
                    $vehExistente = $vehModel->Transaccion(['peticion' => 'buscar_por_placa'])['data'];
                    if ($vehExistente) {
                        $idCliente = (string) $vehExistente['id_cliente'];
                        $idVehiculo = (string) $vehExistente['id_vehiculo'];
                    } else {
                        $cedTipo = inputPost('cedula_tipo');
                        $cedNum = inputPost('cedula_num');
                        $cedulaRif = normalizarCedulaRif(
                            $cedTipo !== '' ? $cedTipo : inputPost('cedula_rif'),
                            $cedTipo !== '' ? $cedNum : ''
                        );

                        $idMarca = inputPost('id_marca');
                        $idModelo = inputPost('id_modelo');
                        $marcaModel->setId($idMarca);
                        $marcaRow = $marcaModel->Transaccion(['peticion' => 'validar_activa'])['data'];
                        $modeloModel->setId($idModelo);
                        $modeloModel->setIdMarca($idMarca);
                        $modeloRow = $modeloModel->Transaccion(['peticion' => 'validar_en_marca'])['data'];

                        $telInput = inputPost('telefono') !== '' ? inputPost('telefono') : inputPost('telefono_whatsapp');
                        $persModel->setCedulaRif($cedulaRif);
                        $persModel->setNombreCompleto(inputPost('nombre_cliente'));
                        $persModel->setTelefono($telInput);
                        $persModel->setSoloGuardarSiVieneTelefono(1);
                        $idPersona = (string) $persModel->Transaccion(['peticion' => 'guardar_por_cedula'])['data']['id_persona'];

                        $cliModel->setIdPersona($idPersona);
                        $idCliente = (string) $cliModel->Transaccion(['peticion' => 'buscar_o_registrar'])['data']['id_cliente'];

                        $vehModel->setIdCliente($idCliente);
                        $vehModel->setIdModelo((string) $modeloRow['id_modelo']);
                        $vehModel->setAnio((int) inputPost('anio', date('Y')));
                        $vehModel->setColor(inputPost('color', 'Blanco'));
                        $vehModel->setKilometraje((int) inputPost('kilometraje_actual', '0'));
                        $idVehiculo = (string) $vehModel->Transaccion(['peticion' => 'registrar'])['data']['id_vehiculo'];
                    }
                } else {
                    $vehModel->setIdVehiculo(inputPost('id_vehiculo'));
                    $vRow = $vehModel->Transaccion(['peticion' => 'validar_activo'])['data'];
                    $idVehiculo = (string) $vRow['id_vehiculo'];
                }

                $ordenModel->setIdVehiculo($idVehiculo);
                $ordAct = $ordenModel->Transaccion(['peticion' => 'obtener_activa_vehiculo'])['data'];
                if ($ordAct) {
                    $pMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
                    $codOcc = $pMap[(string) ($ordAct['id_puesto'] ?? '')]['codigo_puesto'] ?? 'otra orden activa';
                    throw new RuntimeException("Este vehículo ya se encuentra dentro del taller ({$codOcc}).");
                }

                if ($puesto['zona'] === 'Espera_Frente') {
                    $ordenModel->setEstadoOrden('Recepcionada');
                }
                $ordRes = $ordenModel->Transaccion(['peticion' => 'registrar'])['data'];

                $movModel->setIdOrden((string) $ordRes['id_orden']);
                $movModel->setIdVehiculo($idVehiculo);
                $movModel->setIdPuestoOrigen(null);
                $movModel->setIdPuestoDestino($idPuesto);
                $movModel->setTipoMovimiento('INGRESO');
                $movModel->setMotivo("Ingreso directo a {$puesto['codigo_puesto']}");
                $movModel->Transaccion(['peticion' => 'registrar']);

                return ['puesto' => $puesto, 'ordRes' => $ordRes];
            });

            $puesto = $resIngreso['puesto'];
            $ordRes = $resIngreso['ordRes'];

            $payload = ['id_orden' => $ordRes['id_orden'], 'id_puesto' => $idPuesto];
            registrarBitacora('OCUP', $peticion, 'movimiento_puesto', (string) $ordRes['id_orden'], $payload);
            jsonResponse([
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => "Vehículo estacionado en {$puesto['codigo_puesto']} ({$ordRes['codigo_orden']}).",
                'data'      => $payload,
            ], 201);
        }

        if ($peticion === 'trasladar') {
            $idOrden = inputPost('id_orden');
            $idOrigInput = inputPost('id_puesto_origen');
            $idDestino = inputPost('id_puesto_destino');
            if ($idOrigInput === $idDestino) {
                jsonError('Selecciona un puesto destino diferente al actual.', 422);
            }

            $ordenModel->setIdOrden($idOrden);
            $puestoModel->setIdPuesto($idDestino);

            $resTraslado = Database::ejecutarEnTransaccion('system', function () use (
                $ordenModel,
                $puestoModel,
                $movModel,
                $idOrden,
                $idOrigInput,
                $idDestino
            ): array {
                $ord = $ordenModel->Transaccion(['peticion' => 'obtener_activa_bloqueo'])['data'];
                $destino = $puestoModel->Transaccion(['peticion' => 'bloquear_disponible'])['data'];

                $ordenModel->setIdPuesto($idDestino);
                if ($ordenModel->Transaccion(['peticion' => 'obtener_activa_puesto'])['data'] !== null) {
                    throw new RuntimeException("El puesto {$destino['codigo_puesto']} ya está ocupado por otro vehículo.");
                }

                $origenId = (string) ($ord['id_puesto'] ?: $idOrigInput);
                $pMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
                $origenCod = (string) ($pMap[$origenId]['codigo_puesto'] ?? 'previo');

                $nuevoEstado = ($ord['estado_orden'] === 'Recepcionada' && $destino['zona'] === 'Galpon')
                    ? 'En_Diagnostico'
                    : (string) $ord['estado_orden'];

                $ordenModel->setIdPuestoDestino($idDestino);
                $ordenModel->setEstadoOrden($nuevoEstado);
                $ordenModel->Transaccion(['peticion' => 'trasladar']);

                $motivoRaw = trim(strip_tags(inputPost('motivo')));
                $motivo = $motivoRaw !== '' ? mb_substr($motivoRaw, 0, 180) : "Traslado de {$origenCod} a {$destino['codigo_puesto']}";

                $movModel->setIdOrden($idOrden);
                $movModel->setIdVehiculo((string) $ord['id_vehiculo']);
                $movModel->setIdPuestoOrigen($origenId);
                $movModel->setIdPuestoDestino($idDestino);
                $movModel->setTipoMovimiento('TRASLADO');
                $movModel->setMotivo($motivo);
                $movModel->Transaccion(['peticion' => 'registrar']);

                return ['destino' => $destino, 'origenId' => $origenId, 'origenCod' => $origenCod];
            });

            $destino = $resTraslado['destino'];
            $origenId = $resTraslado['origenId'];
            $origenCod = $resTraslado['origenCod'];

            $payload = ['id_orden' => $idOrden, 'id_puesto_origen' => $origenId, 'id_puesto_destino' => $idDestino];
            registrarBitacora('OCUP', 'trasladar', 'movimiento_puesto', $idOrden, $payload);
            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Vehículo trasladado de {$origenCod} a {$destino['codigo_puesto']}.",
                'data'      => $payload,
            ]);
        }

        if ($peticion === 'actualizar_orden') {
            $idJefe = inputPost('id_trabajador_jefe');
            if ($idJefe !== '') {
                $trabModel->setIdTrabajador($idJefe);
                $trabModel->Transaccion(['peticion' => 'validar_activo']);
                $ordenModel->setIdTrabajadorJefe($idJefe);
            }
            $ordenModel->setIdOrden(inputPost('id_orden'));
            $ordenModel->setEstadoOrden(inputPost('estado_orden', 'En_Diagnostico'));
            $ordenModel->setDiagnosticoTecnico(inputPost('diagnostico_tecnico'));
            $ordenModel->setFechaIngreso(inputPost('fecha_ingreso', ''));

            ejecutarTransaccion($ordenModel, 'actualizar_avance', [
                'modulo'   => 'OCUP',
                'tabla'    => 'orden_trabajo',
                'pk'       => 'id_orden',
                'acciones' => ['actualizar_avance'],
            ]);
        }

        if ($peticion === 'liberar') {
            $idOrden = inputPost('id_orden');
            $estadoSalida = inputPost('estado_salida', 'Entregada');
            $ordenModel->setIdOrden($idOrden);
            $ordenModel->setEstadoSalida($estadoSalida);

            $resSalida = Database::ejecutarEnTransaccion('system', function () use (
                $ordenModel,
                $puestoModel,
                $movModel,
                $idOrden,
                $estadoSalida
            ): array {
                $ord = $ordenModel->Transaccion(['peticion' => 'obtener_activa_bloqueo'])['data'];
                $pMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
                $puestoCod = (string) ($pMap[(string) $ord['id_puesto']]['codigo_puesto'] ?? 'taller');

                $ordenModel->Transaccion(['peticion' => 'cerrar_salida']);

                $motivoRaw = trim(strip_tags(inputPost('motivo')));
                $motivo = $motivoRaw !== ''
                    ? mb_substr($motivoRaw, 0, 180)
                    : ($estadoSalida === 'Entregada' ? "Salida por entrega desde {$puestoCod}" : "Retiro del taller desde {$puestoCod}");

                $movModel->setIdOrden($idOrden);
                $movModel->setIdVehiculo((string) $ord['id_vehiculo']);
                $movModel->setIdPuestoOrigen((string) $ord['id_puesto']);
                $movModel->setIdPuestoDestino(null);
                $movModel->setTipoMovimiento('SALIDA');
                $movModel->setMotivo($motivo);
                $movModel->Transaccion(['peticion' => 'registrar']);

                return ['ord' => $ord, 'puestoCod' => $puestoCod];
            });

            $ord = $resSalida['ord'];
            $puestoCod = $resSalida['puestoCod'];

            $payload = ['id_orden' => $idOrden, 'id_puesto' => $ord['id_puesto']];
            registrarBitacora('OCUP', 'liberar', 'movimiento_puesto', $idOrden, $payload);
            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Vehículo retirado de {$puestoCod}. El puesto quedó disponible.",
                'data'      => $payload,
            ]);
        }

        if ($peticion === 'cambiar_estado_puesto') {
            $idPuesto = inputPost('id_puesto');
            $estadoFisico = inputPost('estado_fisico', 'Disponible');
            if ($estadoFisico !== 'Disponible') {
                $conteos = $ordenModel->Transaccion(['peticion' => 'conteos_por_puesto'])['data'] ?? [];
                if (($conteos[$idPuesto] ?? 0) > 0) {
                    jsonError('Saca primero el vehículo de esta bahía antes de ponerla en mantenimiento.', 409);
                }
            }
            $puestoModel->setIdPuesto($idPuesto);
            $puestoModel->setEstadoFisico($estadoFisico);
            ejecutarTransaccion($puestoModel, 'cambiar_estado_fisico', [
                'modulo'   => 'OCUP',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['cambiar_estado_fisico'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/control_bahias', [
    'canCreate' => tienePermiso('OCUP', 'puede_crear'),
    'canEdit'   => tienePermiso('OCUP', 'puede_editar'),
]);
