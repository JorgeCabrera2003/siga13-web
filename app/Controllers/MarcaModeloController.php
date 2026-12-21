<?php

declare(strict_types=1);

use App\Models\System\MarcaVehiculo;
use App\Models\System\ModeloVehiculo;

verificarSesion();
requerirPermiso('MVEH', 'puede_ver', 'No tienes permiso para acceder a Marcas y Modelos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('MVEH', $peticion, [
        'listar'           => 'puede_ver',
        'obtener_marca'    => 'puede_ver',
        'obtener_modelo'   => 'puede_ver',
        'registrar_marca'  => 'puede_crear',
        'registrar_modelo' => 'puede_crear',
        'modificar_marca'  => 'puede_editar',
        'modificar_modelo' => 'puede_editar',
        'eliminar_marca'   => 'puede_eliminar',
        'eliminar_modelo'  => 'puede_eliminar',
    ]);

    try {
        $marcaModel = new MarcaVehiculo();
        $modeloModel = new ModeloVehiculo();

        if ($peticion === 'listar') {
            $marcas = $marcaModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $modelos = $modeloModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $conteos = $modeloModel->Transaccion(['peticion' => 'conteos_por_marca'])['data'] ?? [];
            $mapaMarcas = $marcaModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];

            foreach ($marcas as &$ma) {
                $ma['modelos_count'] = $conteos[(string) $ma['id_marca']] ?? 0;
            }
            unset($ma);

            foreach ($modelos as &$mo) {
                $mRow = $mapaMarcas[(string) $mo['id_marca']] ?? [];
                $mo['nombre_marca'] = $mRow['nombre_marca'] ?? 'Marca';
            }
            unset($mo);

            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'marcas'  => $marcas,
                    'modelos' => $modelos,
                ],
            ]);
        }

        if ($peticion === 'obtener_marca') {
            $marcaModel->setId(inputPost('id_marca'));
            ejecutarTransaccion($marcaModel, 'obtener');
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

        if ($peticion === 'modificar_marca') {
            $marcaModel->setId(inputPost('id_marca'));
            $marcaModel->setNombreMarca(inputPost('nombre_marca'));
            $marcaModel->setEstado(inputPostInt('estado', 1));
            ejecutarTransaccion($marcaModel, 'modificar', [
                'modulo'   => 'MVEH',
                'tabla'    => 'marca_vehiculo',
                'pk'       => 'id_marca',
                'acciones' => ['modificar'],
            ]);
        }

        if ($peticion === 'eliminar_marca') {
            $idMarca = inputPost('id_marca');
            $marcaModel->setId($idMarca);
            $conteos = $modeloModel->Transaccion(['peticion' => 'conteos_por_marca'])['data'] ?? [];
            if (($conteos[$idMarca] ?? 0) > 0) {
                jsonError("Esta marca tiene {$conteos[$idMarca]} modelos activos asignados. Elimina o mueve sus modelos primero.", 409);
            }
            ejecutarTransaccion($marcaModel, 'eliminar', [
                'modulo'   => 'MVEH',
                'tabla'    => 'marca_vehiculo',
                'pk'       => 'id_marca',
                'acciones' => ['eliminar'],
            ]);
        }

        if ($peticion === 'obtener_modelo') {
            $modeloModel->setId(inputPost('id_modelo'));
            ejecutarTransaccion($modeloModel, 'obtener');
        }

        if (in_array($peticion, ['registrar_modelo', 'modificar_modelo'], true)) {
            if ($peticion === 'modificar_modelo') {
                $modeloModel->setId(inputPost('id_modelo'));
                $modeloModel->setEstado(inputPostInt('estado', 1));
            }
            $idMarca = inputPost('id_marca');
            $marcaModel->setId($idMarca);
            $marcaModel->Transaccion(['peticion' => 'validar_activa']);

            $modeloModel->setIdMarca($idMarca);
            $modeloModel->setNombreModelo(inputPost('nombre_modelo'));
            $accion = $peticion === 'registrar_modelo' ? 'registrar' : 'modificar';

            ejecutarTransaccion($modeloModel, $accion, [
                'modulo'   => 'MVEH',
                'tabla'    => 'modelo_vehiculo',
                'pk'       => 'id_modelo',
                'acciones' => [$accion],
            ]);
        }

        if ($peticion === 'eliminar_modelo') {
            $modeloModel->setId(inputPost('id_modelo'));
            ejecutarTransaccion($modeloModel, 'eliminar', [
                'modulo'   => 'MVEH',
                'tabla'    => 'modelo_vehiculo',
                'pk'       => 'id_modelo',
                'acciones' => ['eliminar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/marcas_modelos', [
    'activePage' => 'MarcaModelo',
    'pageTitle'  => 'Marcas y Modelos de Vehículos',
    'canCreate'  => tienePermiso('MVEH', 'puede_crear'),
    'canEdit'    => tienePermiso('MVEH', 'puede_editar'),
    'canDelete'  => tienePermiso('MVEH', 'puede_eliminar'),
]);
