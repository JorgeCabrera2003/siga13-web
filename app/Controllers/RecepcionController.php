<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\Security\Imagen;
use App\Models\Security\Notificacion;
use App\Models\System\CargoTrabajador;
use App\Models\System\Cliente;
use App\Models\System\EspecialidadTrabajador;
use App\Models\System\MarcaVehiculo;
use App\Models\System\ModeloVehiculo;
use App\Models\System\MovimientoPuesto;
use App\Models\System\OrdenTrabajo;
use App\Models\System\Persona;
use App\Models\System\PuestoTaller;
use App\Models\System\RecepcionEvidencia;
use App\Models\System\RecepcionVehiculo;
use App\Models\System\Trabajador;
use App\Models\System\Vehiculo;

verificarSesion();
requerirPermiso('RECE', 'puede_ver', 'No tienes permiso para acceder a Recepción de Vehículos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('RECE', $peticion, [
        'listar'             => 'puede_ver',
        'detalle'            => 'puede_ver',
        'registrar'          => 'puede_crear',
        'modificar'          => 'puede_editar',
        'subir_evidencia'    => 'puede_editar',
        'eliminar_evidencia' => 'puede_eliminar',
        'registrar_marca'    => 'puede_crear',
        'registrar_modelo'   => 'puede_crear',
    ]);

    try {
        $ordenModel = new OrdenTrabajo();
        $recModel = new RecepcionVehiculo();
        $evModel = new RecepcionEvidencia();
        $vehModel = new Vehiculo();
        $cliModel = new Cliente();
        $persModel = new Persona();
        $trabModel = new Trabajador();
        $cargoModel = new CargoTrabajador();
        $espModel = new EspecialidadTrabajador();
        $puestoModel = new PuestoTaller();
        $movModel = new MovimientoPuesto();
        $marcaModel = new MarcaVehiculo();
        $modeloModel = new ModeloVehiculo();
        $imgModel = new Imagen();

        if ($peticion === 'listar') {
            $ordenes = $ordenModel->Transaccion(['peticion' => 'listar_historial'])['data'] ?? [];
            $fichas = $recModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $resumenFotos = $evModel->Transaccion(['peticion' => 'mapa_resumen'])['data'] ?? [];
            $imgEnrMap = [];
            if (!empty($resumenFotos)) {
                foreach ($imgModel->Transaccion(['peticion' => 'listar'])['data'] ?? [] as $imgRow) {
                    $imgEnrMap[(string) $imgRow['id_imagen']] = $imgRow;
                }
            }
            $vehMap = $vehModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cliMap = hidratarMapaClientes($cliModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa);
            $trabMap = hidratarMapaTrabajadores($trabModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa, $cargosMapa, $espsMapa);
            $puestoMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $marcaMap = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modeloMap = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            $fichasPorOrden = [];
            foreach ($fichas as $f) {
                $fichasPorOrden[(string) $f['id_orden']] = $f;
            }

            $vehiculosEnTaller = [];
            $puestosOcupados = [];
            $recepciones = [];
            $hoy = date('Y-m-d');
            $kpi = ['hoy' => 0, 'activas' => 0, 'sin_diagnostico' => 0, 'bahias_libres' => 0];

            foreach ($ordenes as $o) {
                $estado = (string) ($o['estado_orden'] ?? '');
                $esCerrada = in_array($estado, ['Entregada', 'Rechazada_Pagada'], true);
                if (!$esCerrada) {
                    $vehiculosEnTaller[(string) $o['id_vehiculo']] = true;
                    if (!empty($o['id_puesto'])) {
                        $puestosOcupados[(string) $o['id_puesto']] = true;
                    }
                    $kpi['activas']++;
                    if (in_array($estado, ['Recepcionada', 'En_Diagnostico'], true)) {
                        $kpi['sin_diagnostico']++;
                    }
                }
                if (substr((string) ($o['fecha_ingreso'] ?? ''), 0, 10) === $hoy) {
                    $kpi['hoy']++;
                }

                $f = $fichasPorOrden[(string) $o['id_orden']] ?? null;
                $v = $vehMap[(string) $o['id_vehiculo']] ?? [];
                $c = $v ? ($cliMap[(string) ($v['id_cliente'] ?? '')] ?? []) : [];
                $mod = !empty($v['id_modelo']) ? ($modeloMap[(string) $v['id_modelo']] ?? []) : [];
                $mar = !empty($mod['id_marca']) ? ($marcaMap[(string) $mod['id_marca']] ?? []) : [];
                $puesto = !empty($o['id_puesto']) ? ($puestoMap[(string) $o['id_puesto']] ?? []) : [];
                $mec = !empty($o['id_trabajador_jefe']) ? ($trabMap[(string) $o['id_trabajador_jefe']] ?? []) : [];
                $recPor = ($f && !empty($f['recibido_por_trabajador'])) ? ($trabMap[(string) $f['recibido_por_trabajador']] ?? []) : [];

                $danios = $f && !empty($f['zonas_danio_json']) ? (json_decode((string) $f['zonas_danio_json'], true) ?: []) : [];
                $idRec = $f['id_recepcion'] ?? '';
                $fotoInfo = $idRec !== '' ? ($resumenFotos[$idRec] ?? null) : null;
                $fotoPortada = $fotoInfo ? ($imgEnrMap[(string) $fotoInfo['id_imagen_portada']] ?? null) : null;

                $recepciones[] = [
                    'id_recepcion'        => $idRec,
                    'id_orden'            => $o['id_orden'],
                    'codigo_orden'        => $o['codigo_orden'],
                    'estado_orden'        => $estado,
                    'fecha_ingreso'       => $o['fecha_ingreso'],
                    'falla_reportada'     => $o['falla_reportada'],
                    'placa'               => $v['placa'] ?? 'SIN PLACA',
                    'marca'               => $mar['nombre_marca'] ?? 'Marca',
                    'modelo'              => $mod['nombre_modelo'] ?? 'Modelo',
                    'color'               => $v['color'] ?? '',
                    'anio'                => $v['anio'] ?? '',
                    'cliente_nombre'      => $c['nombre_completo'] ?? 'Cliente',
                    'cliente_cedula'      => $c['cedula_rif'] ?? '',
                    'cliente_telefono'    => $c['telefono'] ?? '',
                    'codigo_puesto'       => $puesto['codigo_puesto'] ?? null,
                    'nombre_puesto'       => $puesto['nombre_puesto'] ?? null,
                    'zona_puesto'         => $puesto['zona'] ?? null,
                    'mecanico_nombre'     => $mec['nombre_completo'] ?? null,
                    'recibido_por_nombre' => $recPor['nombre_completo'] ?? null,
                    'kilometraje_ingreso' => (int) ($f['kilometraje_ingreso'] ?? ($v['kilometraje_actual'] ?? 0)),
                    'nivel_combustible'   => $f['nivel_combustible'] ?? '1/4',
                    'danios_count'        => count($danios),
                    'fotos_count'         => (int) ($fotoInfo['total'] ?? 0),
                    'foto_portada_url'    => $fotoPortada['url_completa'] ?? null,
                    'foto_thumb_url'      => $fotoPortada['thumb_url'] ?? ($fotoPortada['url_completa'] ?? null),
                ];
            }

            // Catálogos para el Wizard
            $puestosTodos = $puestoModel->Transaccion(['peticion' => 'listar_mapa'])['data'] ?? [];
            $puestosLibres = [];
            foreach ($puestosTodos as $p) {
                $libre = ($p['estado_fisico'] ?? '') === 'Disponible' && empty($puestosOcupados[(string) $p['id_puesto']]);
                if ($libre) {
                    $puestosLibres[] = $p;
                }
            }
            $kpi['bahias_libres'] = count($puestosLibres);

            $vehiculosDisponibles = array_values(array_filter(
                $vehModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [],
                static fn(array $v): bool => empty($vehiculosEnTaller[(string) $v['id_vehiculo']])
            ));
            foreach ($vehiculosDisponibles as &$vd) {
                $c = $cliMap[(string) ($vd['id_cliente'] ?? '')] ?? [];
                $mod = $modeloMap[(string) ($vd['id_modelo'] ?? '')] ?? [];
                $mar = !empty($mod['id_marca']) ? ($marcaMap[(string) $mod['id_marca']] ?? []) : [];
                $vd['cliente_nombre'] = $c['nombre_completo'] ?? 'Cliente';
                $vd['cliente_cedula'] = $c['cedula_rif'] ?? '';
                $vd['nombre_marca'] = $mar['nombre_marca'] ?? '';
                $vd['nombre_modelo'] = $mod['nombre_modelo'] ?? '';
            }
            unset($vd);

            $marcasActivas = array_values(array_filter(
                array_values($marcaMap),
                static fn(array $m): bool => (int) ($m['estado'] ?? 0) === 1 && empty($m['eliminado_en'])
            ));
            usort($marcasActivas, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_marca'], (string) $b['nombre_marca']));

            $modelosActivos = array_values(array_filter(
                array_values($modeloMap),
                static fn(array $m): bool => (int) ($m['estado'] ?? 0) === 1 && empty($m['eliminado_en'])
            ));
            usort($modelosActivos, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_modelo'], (string) $b['nombre_modelo']));

            $trabActivos = array_map(
                static fn(array $t): array => hidratarTrabajadorCompleto($t, $persMapa, $cargosMapa, $espsMapa),
                $trabModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? []
            );
            usort($trabActivos, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_completo'], (string) $b['nombre_completo']));

            $idsOp = [];
            foreach ($cargosMapa as $idC => $cRow) {
                if ((int) ($cRow['es_operativo_taller'] ?? 0) === 1 && (int) ($cRow['estado'] ?? 0) === 1 && empty($cRow['eliminado_en'])) {
                    $idsOp[] = (string) $idC;
                }
            }
            $mecActivos = array_map(
                static fn(array $t): array => hidratarTrabajadorCompleto($t, $persMapa, $cargosMapa, $espsMapa),
                $trabModel->Transaccion(['peticion' => 'listar_mecanicos', 'ids_cargo_operativos' => $idsOp])['data'] ?? []
            );
            usort($mecActivos, static fn(array $a, array $b): int => strcasecmp((string) $a['nombre_completo'], (string) $b['nombre_completo']));

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'kpi'           => $kpi,
                    'recepciones'   => $recepciones,
                    'vehiculos'     => $vehiculosDisponibles,
                    'puestos'       => $puestosLibres,
                    'trabajadores'  => $trabActivos,
                    'mecanicos'     => $mecActivos,
                    'marcas'        => $marcasActivas,
                    'modelos'       => $modelosActivos,
                ],
            ]);
        }

        if ($peticion === 'detalle') {
            $idOrden = inputPost('id_orden');
            $ordenModel->setIdOrden($idOrden);
            $ordenes = $ordenModel->Transaccion(['peticion' => 'listar_historial'])['data'] ?? [];
            $orden = null;
            foreach ($ordenes as $o) {
                if ((string) $o['id_orden'] === $idOrden) {
                    $orden = $o;
                    break;
                }
            }
            if (!$orden) {
                jsonError('Orden de trabajo no encontrada.', 404);
            }

            $recModel->setIdOrden($idOrden);
            $ficha = $recModel->Transaccion(['peticion' => 'obtener_por_orden'])['data'] ?? null;

            $vehMap = $vehModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cliMap = hidratarMapaClientes($cliModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa);
            $trabMap = hidratarMapaTrabajadores($trabModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [], $persMapa, $cargosMapa, $espsMapa);
            $puestoMap = $puestoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $marcaMap = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $modeloMap = $modeloModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            $veh = $vehMap[(string) $orden['id_vehiculo']] ?? [];
            $cli = $veh ? ($cliMap[(string) ($veh['id_cliente'] ?? '')] ?? []) : [];
            $mod = !empty($veh['id_modelo']) ? ($modeloMap[(string) $veh['id_modelo']] ?? []) : [];
            $mar = !empty($mod['id_marca']) ? ($marcaMap[(string) $mod['id_marca']] ?? []) : [];
            $puesto = !empty($orden['id_puesto']) ? ($puestoMap[(string) $orden['id_puesto']] ?? []) : [];
            $mec = !empty($orden['id_trabajador_jefe']) ? ($trabMap[(string) $orden['id_trabajador_jefe']] ?? []) : [];
            $recPor = ($ficha && !empty($ficha['recibido_por_trabajador'])) ? ($trabMap[(string) $ficha['recibido_por_trabajador']] ?? []) : [];

            $evidencias = [];
            if ($ficha && !empty($ficha['id_recepcion'])) {
                $evModel->setIdRecepcion((string) $ficha['id_recepcion']);
                $evs = $evModel->Transaccion(['peticion' => 'listar_por_recepcion'])['data'] ?? [];
                if (!empty($evs)) {
                    $imgEnrMap = [];
                    foreach ($imgModel->Transaccion(['peticion' => 'listar'])['data'] ?? [] as $imgRow) {
                        $imgEnrMap[(string) $imgRow['id_imagen']] = $imgRow;
                    }
                    foreach ($evs as $ev) {
                        $imgRow = $imgEnrMap[(string) $ev['id_imagen']] ?? null;
                        if ($imgRow !== null) {
                            $ev['foto_url'] = $imgRow['url_completa'] ?? ($imgRow['url_acceso'] ?? '');
                            $ev['thumb_url'] = $imgRow['thumb_url'] ?? $ev['foto_url'];
                            $ev['ia_url'] = $imgRow['ia_url'] ?? $ev['foto_url'];
                            $evidencias[] = $ev;
                        }
                    }
                }
            }

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'orden'        => $orden,
                    'ficha'        => $ficha,
                    'vehiculo'     => array_merge($veh, [
                        'nombre_marca'  => $mar['nombre_marca'] ?? 'Marca',
                        'nombre_modelo' => $mod['nombre_modelo'] ?? 'Modelo',
                    ]),
                    'cliente'      => $cli,
                    'puesto'       => $puesto,
                    'mecanico'     => $mec,
                    'recibido_por' => $recPor,
                    'evidencias'   => $evidencias,
                ],
            ]);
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

        if ($peticion === 'registrar') {
            $modoRapido = inputPost('modo_rapido', '0') === '1';
            $idPuesto = trim(inputPost('id_puesto'));
            $idMecanico = trim(inputPost('id_trabajador_jefe'));
            $idReceptor = trim(inputPost('recibido_por_trabajador'));
            $kmIngreso = max(0, inputPostInt('kilometraje_ingreso', 0));
            $checklist = $_POST['checklist'] ?? [];
            $zonasDanio = $_POST['zonas_danio'] ?? [];

            if ($idReceptor !== '') {
                $trabModel->setIdTrabajador($idReceptor);
                $trabModel->Transaccion(['peticion' => 'validar_activo']);
            }
            if ($idMecanico !== '') {
                $trabModel->setIdTrabajador($idMecanico);
                $trabModel->Transaccion(['peticion' => 'validar_activo']);
            }

            $res = Database::ejecutarEnTransaccion('system', function () use (
                $modoRapido, $idPuesto, $idMecanico, $idReceptor, $kmIngreso, $checklist, $zonasDanio,
                $puestoModel, $vehModel, $persModel, $cliModel, $modeloModel, $ordenModel, $recModel, $movModel, $imgModel, $evModel
            ): array {
                if ($idPuesto !== '') {
                    $puestoModel->setIdPuesto($idPuesto);
                    $puestoModel->Transaccion(['peticion' => 'bloquear_disponible']);
                    $ordenModel->setIdPuesto($idPuesto);
                    $ocupado = $ordenModel->Transaccion(['peticion' => 'obtener_activa_puesto'])['data'];
                    if ($ocupado) {
                        throw new RuntimeException("La bahía seleccionada ya está ocupada por {$ocupado['codigo_orden']}.");
                    }
                }

                if ($modoRapido) {
                    $tipoDoc = inputPost('rap_cedula_tipo', 'V');
                    $numDoc = inputPost('rap_cedula_num');
                    $cedula = $numDoc !== ''
                        ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula / RIF')
                        : normalizarCedulaRif(inputPost('rap_cedula'), '', 'Cédula / RIF');

                    $placa = strtoupper(preg_replace('/\s+/', '', inputPost('rap_placa')) ?? '');
                    $idModelo = inputPost('rap_id_modelo');

                    $modeloModel->setId($idModelo);
                    $modRow = $modeloModel->Transaccion(['peticion' => 'obtener'])['data'];
                    if ((int) ($modRow['estado'] ?? 0) !== 1) {
                        throw new RuntimeException('El modelo seleccionado se encuentra inactivo.');
                    }

                    $vehModel->setPlaca($placa);
                    $yaVeh = $vehModel->Transaccion(['peticion' => 'buscar_por_placa'])['data'];
                    if ($yaVeh && !empty($yaVeh['eliminado_en'])) {
                        throw new RuntimeException("La placa {$placa} está en Papelera. Restáurala antes de recibirla.");
                    }

                    if ($yaVeh) {
                        $idVehiculo = (string) $yaVeh['id_vehiculo'];
                    } else {
                        $persModel->setCedulaRif($cedula);
                        $persModel->setNombreCompleto(inputPost('rap_cliente'));
                        $persModel->setTelefono(inputPost('rap_telefono'));
                        $persModel->setSoloGuardarSiVieneTelefono(1);
                        $idPersona = (string) $persModel->Transaccion(['peticion' => 'guardar_por_cedula'])['data']['id_persona'];

                        $cliModel->setIdPersona($idPersona);
                        $idCliente = (string) $cliModel->Transaccion(['peticion' => 'buscar_o_registrar'])['data']['id_cliente'];

                        $vehModel->setIdCliente($idCliente);
                        $vehModel->setIdModelo($idModelo);
                        $vehModel->setAnio(inputPostInt('rap_anio', (int) date('Y')));
                        $vehModel->setColor(inputPost('rap_color', 'Blanco'));
                        $vehModel->setTipoCombustible(inputPost('rap_combustible', 'Gasolina'));
                        $vehModel->setKilometraje($kmIngreso);
                        $idVehiculo = (string) $vehModel->Transaccion(['peticion' => 'registrar'])['data']['id_vehiculo'];
                    }
                } else {
                    $idVehiculo = inputPost('id_vehiculo');
                    $vehModel->setIdVehiculo($idVehiculo);
                    $vehModel->Transaccion(['peticion' => 'validar_activo']);
                }

                $ordenModel->setIdVehiculo($idVehiculo);
                $otraOrden = $ordenModel->Transaccion(['peticion' => 'obtener_activa_vehiculo'])['data'];
                if ($otraOrden) {
                    throw new RuntimeException("Este vehículo ya tiene la orden activa {$otraOrden['codigo_orden']} dentro del taller.");
                }

                // Actualizar kilometraje en ficha del vehículo
                $vehModel->setIdVehiculo($idVehiculo);
                $vehModel->setKilometraje($kmIngreso);
                $vehModel->Transaccion(['peticion' => 'actualizar_km']);

                // Crear orden de trabajo
                $ordenModel->setIdPuesto($idPuesto);
                $ordenModel->setIdTrabajadorJefe($idMecanico);
                $ordenModel->setFallaReportada(inputPost('falla_reportada'));
                $ordenModel->setEstadoOrden($idPuesto !== '' ? 'En_Diagnostico' : 'Recepcionada');
                $ordenModel->setFechaIngreso(inputPost('fecha_ingreso', date('Y-m-d')));
                $ordRes = $ordenModel->Transaccion(['peticion' => 'registrar'])['data'];
                $idOrden = (string) $ordRes['id_orden'];
                $codOrden = (string) $ordRes['codigo_orden'];

                // Crear ficha de recepción
                $recModel->setIdOrden($idOrden);
                $recModel->setKilometrajeIngreso($kmIngreso);
                $recModel->setNivelCombustible(inputPost('nivel_combustible', '1/4'));
                $recModel->setChecklist(is_array($checklist) ? $checklist : []);
                $recModel->setZonasDanio(is_array($zonasDanio) ? $zonasDanio : []);
                $recModel->setAccesoriosNotas(inputPost('accesorios_notas'));
                $recModel->setObservacionesCliente(inputPost('observaciones_cliente'));
                $recModel->setRecibidoPorTrabajador($idReceptor);
                $recRes = $recModel->Transaccion(['peticion' => 'registrar'])['data'];
                $idRecepcion = (string) $recRes['id_recepcion'];

                // Si se asignó bahía al recibir, registrar movimiento de entrada
                if ($idPuesto !== '') {
                    $movModel->setIdOrden($idOrden);
                    $movModel->setIdVehiculo($idVehiculo);
                    $movModel->setIdPuestoOrigen(null);
                    $movModel->setIdPuestoDestino($idPuesto);
                    $movModel->setTipoMovimiento('INGRESO');
                    $movModel->setMotivo("Recepción {$codOrden}: " . mb_substr(inputPost('falla_reportada'), 0, 120));
                    $movModel->Transaccion(['peticion' => 'registrar']);
                }

                // Evidencias fotográficas subidas durante el Wizard -> Galería/ImgProxy
                $fotosSubidas = 0;
                $files = $_FILES['fotos'] ?? null;
                if ($files && !empty($files['name']) && is_array($files['name'])) {
                    $zonasFotos = $_POST['foto_zonas'] ?? [];
                    $notasFotos = $_POST['foto_notas'] ?? [];
                    foreach ($files['name'] as $i => $origName) {
                        if (empty($files['tmp_name'][$i]) || (int) ($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                            continue;
                        }
                        $archivoUnico = [
                            'name'     => (string) $origName,
                            'type'     => (string) ($files['type'][$i] ?? ''),
                            'tmp_name' => (string) $files['tmp_name'][$i],
                            'error'    => (int) $files['error'][$i],
                            'size'     => (int) ($files['size'][$i] ?? 0),
                        ];
                        $zona = trim((string) ($zonasFotos[$i] ?? 'Recepcion'));
                        $nota = trim((string) ($notasFotos[$i] ?? ''));
                        $imgModel->setArchivo($archivoUnico);
                        $imgModel->setCategoriaMedia('vehiculo', true);
                        $imgModel->setTitulo("Recepción {$codOrden} - {$zona}");
                        $imgModel->setDescripcion($nota !== '' ? $nota : "Evidencia fotográfica de recepción ({$zona}).");
                        $imgModel->setMaxDim(1280);
                        $imgRes = $imgModel->Transaccion(['peticion' => 'registrar_subida']);
                        $idImagen = (string) $imgRes['data']['id_imagen'];

                        $evModel->setIdRecepcion($idRecepcion);
                        $evModel->setIdImagen($idImagen);
                        $evModel->setZonaVehiculo($zona);
                        $evModel->setNotaFoto($nota);
                        $evModel->Transaccion(['peticion' => 'registrar']);
                        $fotosSubidas++;
                    }
                }

                return [
                    'id_recepcion'  => $idRecepcion,
                    'id_orden'      => $idOrden,
                    'codigo_orden'  => $codOrden,
                    'fotos_subidas' => $fotosSubidas,
                ];
            });

            registrarBitacora('RECE', 'REGISTRAR', 'recepcion_vehiculo', $res['id_recepcion'], $res);

            // Notificación al usuario actual como confirmación operativa de orden recibida
            $idUsuarioActual = (string) (usuarioActual()['id_usuario'] ?? '');
            if ($idUsuarioActual !== '') {
                $notif = new Notificacion();
                $notif->setIdUsuario($idUsuarioActual);
                $notif->setTipo('orden');
                $notif->setTitulo("Vehículo recibido ({$res['codigo_orden']})");
                $notif->setMensaje('Se registró la ficha de inspección y orden de trabajo correctamente.');
                $notif->Transaccion(['peticion' => 'crear']);
            }

            jsonResponse([
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => "Vehículo recibido bajo orden {$res['codigo_orden']}.",
                'data'      => $res,
            ], 201);
        }

        if ($peticion === 'modificar') {
            $idRec = inputPost('id_recepcion');
            $kmIngreso = max(0, inputPostInt('kilometraje_ingreso', 0));
            $idReceptor = trim(inputPost('recibido_por_trabajador'));
            if ($idReceptor !== '') {
                $trabModel->setIdTrabajador($idReceptor);
                $trabModel->Transaccion(['peticion' => 'validar_activo']);
            }

            $recModel->setIdRecepcion($idRec);
            $actual = $recModel->Transaccion(['peticion' => 'obtener'])['data'];
            $recModel->setKilometrajeIngreso($kmIngreso);
            $recModel->setNivelCombustible(inputPost('nivel_combustible', '1/4'));
            $recModel->setChecklist(is_array($_POST['checklist'] ?? null) ? $_POST['checklist'] : []);
            $recModel->setZonasDanio(is_array($_POST['zonas_danio'] ?? null) ? $_POST['zonas_danio'] : []);
            $recModel->setAccesoriosNotas(inputPost('accesorios_notas'));
            $recModel->setObservacionesCliente(inputPost('observaciones_cliente'));
            $recModel->setRecibidoPorTrabajador($idReceptor);

            $res = $recModel->Transaccion(['peticion' => 'modificar']);
            registrarBitacora('RECE', 'MODIFICAR', 'recepcion_vehiculo', $idRec, ['id_orden' => $actual['id_orden'] ?? '']);
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        if ($peticion === 'subir_evidencia') {
            $idRec = inputPost('id_recepcion');
            $recModel->setIdRecepcion($idRec);
            $ficha = $recModel->Transaccion(['peticion' => 'obtener'])['data'];

            $zona = inputPost('zona_vehiculo', 'General');
            $nota = inputPost('nota_foto');

            $imgModel->setArchivo($_FILES['foto'] ?? []);
            $imgModel->setCategoriaMedia('vehiculo', true);
            $imgModel->setTitulo("Recepcion - {$zona}");
            $imgModel->setDescripcion($nota !== '' ? $nota : "Evidencia fotográfica ({$zona}).");
            $imgModel->setMaxDim(1280);
            $imgRes = $imgModel->Transaccion(['peticion' => 'registrar_subida']);

            $evModel->setIdRecepcion($idRec);
            $evModel->setIdImagen((string) $imgRes['data']['id_imagen']);
            $evModel->setZonaVehiculo($zona);
            $evModel->setNotaFoto($nota);
            $evRes = $evModel->Transaccion(['peticion' => 'registrar'])['data'];
            $evRes['foto_url'] = $imgRes['data']['url_acceso'] ?? '';

            registrarBitacora('RECE', 'MODIFICAR', 'recepcion_evidencia', (string) $evRes['id_evidencia'], ['id_recepcion' => $idRec, 'zona' => $zona]);
            jsonResponse(['ok' => true, 'resultado' => 201, 'mensaje' => 'Foto añadida a la recepción.', 'data' => $evRes], 201);
        }

        if ($peticion === 'eliminar_evidencia') {
            $evModel->setIdEvidencia(inputPost('id_evidencia'));
            ejecutarTransaccion($evModel, 'eliminar', [
                'modulo'   => 'RECE',
                'tabla'    => 'recepcion_evidencia',
                'pk'       => 'id_evidencia',
                'acciones' => ['eliminar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('taller/recepcion', [
    'activePage' => 'Recepcion',
    'pageTitle'  => 'Recepción de Vehículos',
]);
