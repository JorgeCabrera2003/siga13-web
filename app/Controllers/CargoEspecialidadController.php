<?php

declare(strict_types=1);

use App\Models\System\CargoTrabajador;
use App\Models\System\EspecialidadTrabajador;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('CARG', 'puede_ver', 'No tienes permiso para acceder a Cargos y Especialidades.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('CARG', $peticion, [
        'listar'                => 'puede_ver',
        'obtener_cargo'         => 'puede_ver',
        'obtener_especialidad'  => 'puede_ver',
        'registrar_cargo'       => 'puede_crear',
        'registrar_especialidad'=> 'puede_crear',
        'modificar_cargo'       => 'puede_editar',
        'modificar_especialidad'=> 'puede_editar',
        'eliminar_cargo'        => 'puede_eliminar',
        'eliminar_especialidad' => 'puede_eliminar',
    ]);

    try {
        $cargoModel = new CargoTrabajador();
        $espModel = new EspecialidadTrabajador();
        $trabModel = new Trabajador();

        if ($peticion === 'listar') {
            $cargos = $cargoModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $esps = $espModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $cntCargos = $trabModel->Transaccion(['peticion' => 'conteos_por_cargo'])['data'] ?? [];
            $cntEsps = $trabModel->Transaccion(['peticion' => 'conteos_por_especialidad'])['data'] ?? [];

            foreach ($cargos as &$c) {
                $c['trabajadores_count'] = $cntCargos[(string) $c['id_cargo']] ?? 0;
            }
            unset($c);

            foreach ($esps as &$e) {
                $e['trabajadores_count'] = $cntEsps[(string) $e['id_especialidad']] ?? 0;
            }
            unset($e);

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'cargos'         => $cargos,
                    'especialidades' => $esps,
                ],
            ]);
        }

        if ($peticion === 'obtener_cargo') {
            $cargoModel->setId(inputPost('id_cargo'));
            ejecutarTransaccion($cargoModel, 'obtener');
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

        if ($peticion === 'modificar_cargo') {
            $cargoModel->setId(inputPost('id_cargo'));
            $cargoModel->setNombreCargo(inputPost('nombre_cargo'));
            $cargoModel->setDescripcion(inputPost('descripcion'));
            $cargoModel->setEsOperativoTaller(inputPostInt('es_operativo_taller', 1));
            $cargoModel->setEstado(inputPostInt('estado', 1));
            ejecutarTransaccion($cargoModel, 'modificar', [
                'modulo'   => 'CARG',
                'tabla'    => 'cargo_trabajador',
                'pk'       => 'id_cargo',
                'acciones' => ['modificar'],
            ]);
        }

        if ($peticion === 'eliminar_cargo') {
            $idCargo = inputPost('id_cargo');
            $cargoModel->setId($idCargo);
            $cnt = $trabModel->Transaccion(['peticion' => 'conteos_por_cargo'])['data'] ?? [];
            if (($cnt[$idCargo] ?? 0) > 0) {
                jsonError("Este cargo tiene {$cnt[$idCargo]} trabajador(es) asignados. Reasigna primero a esos trabajadores.", 409);
            }
            ejecutarTransaccion($cargoModel, 'eliminar', [
                'modulo'   => 'CARG',
                'tabla'    => 'cargo_trabajador',
                'pk'       => 'id_cargo',
                'acciones' => ['eliminar'],
            ]);
        }

        if ($peticion === 'obtener_especialidad') {
            $espModel->setId(inputPost('id_especialidad'));
            ejecutarTransaccion($espModel, 'obtener');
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

        if ($peticion === 'modificar_especialidad') {
            $espModel->setId(inputPost('id_especialidad'));
            $espModel->setNombreEspecialidad(inputPost('nombre_especialidad'));
            $espModel->setDescripcion(inputPost('descripcion'));
            $espModel->setEstado(inputPostInt('estado', 1));
            ejecutarTransaccion($espModel, 'modificar', [
                'modulo'   => 'CARG',
                'tabla'    => 'especialidad_trabajador',
                'pk'       => 'id_especialidad',
                'acciones' => ['modificar'],
            ]);
        }

        if ($peticion === 'eliminar_especialidad') {
            $idEsp = inputPost('id_especialidad');
            $espModel->setId($idEsp);
            $cnt = $trabModel->Transaccion(['peticion' => 'conteos_por_especialidad'])['data'] ?? [];
            if (($cnt[$idEsp] ?? 0) > 0) {
                jsonError("Esta especialidad tiene {$cnt[$idEsp]} trabajador(es) asignados. Reasigna primero su especialidad.", 409);
            }
            ejecutarTransaccion($espModel, 'eliminar', [
                'modulo'   => 'CARG',
                'tabla'    => 'especialidad_trabajador',
                'pk'       => 'id_especialidad',
                'acciones' => ['eliminar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/cargos_especialidades', [
    'activePage' => 'CargoEspecialidad',
    'pageTitle'  => 'Cargos y Especialidades',
    'canCreate'  => tienePermiso('CARG', 'puede_crear'),
    'canEdit'    => tienePermiso('CARG', 'puede_editar'),
    'canDelete'  => tienePermiso('CARG', 'puede_eliminar'),
]);
