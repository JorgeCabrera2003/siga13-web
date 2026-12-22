<?php

declare(strict_types=1);

use App\Core\Database;
use App\Models\Security\Imagen;
use App\Models\Security\Usuario;
use App\Models\System\CargoTrabajador;
use App\Models\System\EspecialidadTrabajador;
use App\Models\System\Persona;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('TRAB', 'puede_ver', 'No tienes permiso para acceder al módulo de Trabajadores.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('TRAB', $peticion, [
        'registrar_cargo'        => 'puede_crear',
        'registrar_especialidad' => 'puede_crear',
    ]);

    try {
        $trabModel = new Trabajador();
        $persModel = new Persona();
        $cargoModel = new CargoTrabajador();
        $espModel = new EspecialidadTrabajador();
        $usuModel = new Usuario();
        $imgModel = new Imagen();

        if ($peticion === 'listar') {
            $trabajadores = $trabModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cargosActivos = $cargoModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsActivas = $espModel->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];

            foreach ($trabajadores as &$t) {
                $t = hidratarTrabajadorCompleto($t, $persMapa, $cargosMapa, $espsMapa);
                $idImg = (string) ($t['id_imagen'] ?? '');
                $t['foto_url'] = $idImg !== '' ? ($imgUrls[$idImg] ?? null) : null;
                $t['tiene_usuario'] = isset($vinculados[(string) $t['id_trabajador']]);
            }
            unset($t);

            usort($trabajadores, static function (array $a, array $b): int {
                $cmpEst = ((int) ($b['estado'] ?? 0)) <=> ((int) ($a['estado'] ?? 0));
                return $cmpEst !== 0 ? $cmpEst : strcasecmp((string) $a['nombre_completo'], (string) $b['nombre_completo']);
            });

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'trabajadores'   => $trabajadores,
                    'cargos'         => $cargosActivos,
                    'especialidades' => $espsActivas,
                ],
            ]);
        }

        if ($peticion === 'registrar_cargo') {
            $cargoModel->setNombreCargo(inputPost('nombre_cargo'));
            $cargoModel->setDescripcion(inputPost('descripcion'));
            $cargoModel->setEsOperativoTaller(inputPostInt('es_operativo_taller', 1));
            ejecutarTransaccion($cargoModel, 'registrar', [
                'modulo'   => 'CARG',
                'tabla'    => 'cargo_trabajador',
                'pk'       => 'id_cargo',
                'acciones' => ['registrar'],
            ]);
        }

        if ($peticion === 'registrar_especialidad') {
            $espModel->setNombreEspecialidad(inputPost('nombre_especialidad'));
            $espModel->setDescripcion(inputPost('descripcion'));
            ejecutarTransaccion($espModel, 'registrar', [
                'modulo'   => 'CARG',
                'tabla'    => 'especialidad_trabajador',
                'pk'       => 'id_especialidad',
                'acciones' => ['registrar'],
            ]);
        }

        if ($peticion === 'obtener') {
            $trabModel->setIdTrabajador(inputPost('id_trabajador'));
            $row = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
            $persMapa = $persModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $row = hidratarTrabajadorCompleto($row, $persMapa, $cargosMapa, $espsMapa);

            $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
            $idImg = (string) ($row['id_imagen'] ?? '');
            $row['foto_url'] = $idImg !== '' ? ($imgUrls[$idImg] ?? null) : null;
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $row]);
        }

        if ($peticion === 'eliminar') {
            $idTrab = inputPost('id_trabajador');
            $trabModel->setIdTrabajador($idTrab);
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            if (isset($vinculados[$idTrab])) {
                jsonError('Este trabajador tiene una cuenta de usuario vinculada. Desactiva o elimina primero su usuario en Seguridad.', 409);
            }

            ejecutarTransaccion($trabModel, 'eliminar', [
                'modulo' => 'TRAB',
                'tabla'  => 'trabajador',
                'pk'     => 'id_trabajador',
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            $tipoDoc = inputPost('cedula_tipo', 'V');
            $numDoc = inputPost('cedula_num');
            $cedulaCompleta = $numDoc !== ''
                ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula')
                : normalizarCedulaRif(inputPost('cedula'), '', 'Cédula');

            $idCargo = inputPost('id_cargo');
            if ($idCargo === '') {
                jsonError('Selecciona un cargo oficial del catálogo.', 422);
            }
            $cargoModel->setId($idCargo);
            $cargoRow = $cargoModel->Transaccion(['peticion' => 'validar_activo'])['data'];

            $idEsp = inputPost('id_especialidad');
            $espRow = null;
            if ($idEsp !== '') {
                $espModel->setId($idEsp);
                $espRow = $espModel->Transaccion(['peticion' => 'validar_activa'])['data'];
            }

            $persModel->setCedulaRif($cedulaCompleta);
            $persModel->setNombreCompleto(inputPost('nombre_completo'));
            $persModel->setTelefono(inputPost('telefono'));
            $persModel->setSoloGuardarSiVieneTelefono(1);

            $trabModel->setIdCargo($idCargo);
            $trabModel->setIdEspecialidad($idEsp !== '' ? $idEsp : null);
            $trabModel->setTipoPago(inputPost('tipo_pago', '50_porciento'));
            $trabModel->setMontoFijoSemanalUsd(inputPost('monto_fijo_semanal_usd', '0'));

            if ($peticion === 'modificar') {
                $trabModel->setIdTrabajador(inputPost('id_trabajador'));
                $trabModel->setEstado(inputPostInt('estado', 1));
            }

            $fotoUrl = null;
            if (!empty($_FILES['foto']['tmp_name'])) {
                $imgModel->setArchivo($_FILES['foto']);
                $imgModel->setCategoriaMedia('empleado', true);
                $imgModel->setTitulo('Foto de Ficha - ' . inputPost('nombre_completo', 'Empleado'));
                $imgModel->setMaxDim(800);
                $imgRes = $imgModel->Transaccion(['peticion' => 'registrar_subida']);
                $trabModel->setIdImagen((string) $imgRes['data']['id_imagen']);
                $fotoUrl = (string) ($imgRes['data']['url_acceso'] ?? '');
            }

            $res = Database::ejecutarEnTransaccion('system', static function () use ($peticion, $persModel, $trabModel): array {
                if ($peticion === 'registrar') {
                    $persRow = $persModel->Transaccion(['peticion' => 'guardar_por_cedula'])['data'];
                    $trabModel->setIdPersona((string) $persRow['id_persona']);
                    $trabRes = $trabModel->Transaccion(['peticion' => 'registrar']);
                    return ['res' => $trabRes, 'persona' => $persRow];
                }

                $actual = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
                $persModel->setIdPersona((string) $actual['id_persona']);
                $persRow = $persModel->Transaccion(['peticion' => 'modificar'])['data'];
                $trabModel->setIdPersona((string) $persRow['id_persona']);
                $trabRes = $trabModel->Transaccion(['peticion' => 'modificar']);
                return ['res' => $trabRes, 'persona' => $persRow];
            });

            $trabRes = $res['res'];
            $persRow = $res['persona'];
            $cargosMap = [$idCargo => $cargoRow];
            $espsMap = ($idEsp !== '' && $espRow) ? [$idEsp => $espRow] : [];
            $row = hidratarTrabajadorCompleto($trabRes['data'], [(string) $persRow['id_persona'] => $persRow], $cargosMap, $espsMap);

            if ($fotoUrl !== null) {
                $row['foto_url'] = $fotoUrl;
            } elseif (!empty($row['id_imagen'])) {
                $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
                $row['foto_url'] = $imgUrls[(string) $row['id_imagen']] ?? null;
            } else {
                $row['foto_url'] = null;
            }

            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $row['tiene_usuario'] = isset($vinculados[(string) $row['id_trabajador']]);

            registrarBitacora('TRAB', $peticion, 'trabajador', (string) $row['id_trabajador'], ['nombre' => $row['nombre_completo'], 'cargo' => $row['nombre_cargo']]);
            jsonResponse([
                'ok'        => true,
                'resultado' => $trabRes['resultado'],
                'mensaje'   => $trabRes['mensaje'],
                'data'      => $row,
            ], (int) $trabRes['resultado']);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/trabajadores', [
    'activePage' => 'Trabajador',
    'pageTitle'  => 'Trabajadores',
]);
