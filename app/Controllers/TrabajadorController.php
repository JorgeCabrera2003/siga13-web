<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Usuario;
use App\Models\System\CargoTrabajador;
use App\Models\System\EspecialidadTrabajador;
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
        $cargoModel = new CargoTrabajador();
        $espModel = new EspecialidadTrabajador();
        $usuModel = new Usuario();
        $imgModel = new Imagen();

        if ($peticion === 'listar') {
            $trabajadores = $trabModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $cargosActivos = $cargoModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $cargosMapa = $cargoModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $espsActivas = $espModel->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $imgUrls = $imgModel->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];

            foreach ($trabajadores as &$t) {
                $idImg = (string) ($t['id_imagen'] ?? '');
                $t['foto_url'] = $idImg !== '' ? ($imgUrls[$idImg] ?? null) : null;
                $t['tiene_usuario'] = isset($vinculados[(string) $t['id_trabajador']]);
                $cargoRow = !empty($t['id_cargo']) ? ($cargosMapa[(string) $t['id_cargo']] ?? null) : null;
                $espRow = !empty($t['id_especialidad']) ? ($espsMapa[(string) $t['id_especialidad']] ?? null) : null;
                if ($cargoRow) {
                    $t['rol_oficial'] = $cargoRow['nombre_cargo'];
                    $t['cargo_descripcion'] = $cargoRow['descripcion'] ?? '';
                }
                if ($espRow) {
                    $t['especialidad_principal'] = $espRow['nombre_especialidad'];
                    $t['especialidad_descripcion'] = $espRow['descripcion'] ?? '';
                } else {
                    $t['especialidad_descripcion'] = '';
                }
            }
            unset($t);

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
            $res = $trabModel->Transaccion(['peticion' => 'obtener']);
            $row = $res['data'];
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
            if ($peticion === 'modificar') {
                $trabModel->setIdTrabajador(inputPost('id_trabajador'));
                $trabModel->setEstado(inputPostInt('estado', 1));
            }

            $tipoDoc = inputPost('cedula_tipo', 'V');
            $numDoc = inputPost('cedula_num');
            $cedulaCompleta = $numDoc !== ''
                ? normalizarCedulaRif($tipoDoc, $numDoc, 'Cédula')
                : normalizarCedulaRif(inputPost('cedula'), '', 'Cédula');

            $trabModel->setCedula($cedulaCompleta);
            $trabModel->setNombreCompleto(inputPost('nombre_completo'));
            $idCargo = inputPost('id_cargo');
            $cargoDesc = '';
            if ($idCargo !== '') {
                $cargoModel->setId($idCargo);
                $cargoRow = $cargoModel->Transaccion(['peticion' => 'validar_activo'])['data'];
                $trabModel->setIdCargo($idCargo);
                $trabModel->setRolOficial((string) $cargoRow['nombre_cargo']);
                $cargoDesc = (string) ($cargoRow['descripcion'] ?? '');
            } else {
                $trabModel->setIdCargo(null);
                $trabModel->setRolOficial(inputPost('rol_oficial', 'Mecánico General'));
            }

            $idEsp = inputPost('id_especialidad');
            $espDesc = '';
            if ($idEsp !== '') {
                $espModel->setId($idEsp);
                $espRow = $espModel->Transaccion(['peticion' => 'validar_activa'])['data'];
                $trabModel->setIdEspecialidad($idEsp);
                $trabModel->setEspecialidadPrincipal((string) $espRow['nombre_especialidad']);
                $espDesc = (string) ($espRow['descripcion'] ?? '');
            } else {
                $trabModel->setIdEspecialidad(null);
                $trabModel->setEspecialidadPrincipal(inputPost('especialidad_principal'));
            }
            $trabModel->setTipoPago(inputPost('tipo_pago', '50_porciento'));
            $trabModel->setMontoFijoSemanalUsd(inputPost('monto_fijo_semanal_usd', '0'));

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

            $res = $trabModel->Transaccion(['peticion' => $peticion]);
            $row = $res['data'];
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
            $row['cargo_descripcion'] = $cargoDesc;
            $row['especialidad_descripcion'] = $espDesc;

            registrarBitacora('TRAB', $peticion, 'trabajador', (string) $row['id_trabajador'], ['nombre' => $row['nombre_completo'], 'rol' => $row['rol_oficial'] ?? '']);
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

renderView('seguridad/trabajadores', [
    'activePage' => 'Trabajador',
    'pageTitle'  => 'Trabajadores',
]);
