<?php

declare(strict_types=1);

use App\Models\System\EspecialidadTrabajador;
use App\Models\System\OrdenTrabajo;
use App\Models\System\PuestoTaller;

verificarSesion();
requerirPermiso('PUES', 'puede_ver', 'No tienes permiso para acceder a Puestos del Galpón.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('PUES', $peticion, [
        'registrar'              => 'puede_crear',
        'modificar'              => 'puede_editar',
        'cambiar_estado_fisico'  => 'puede_editar',
        'registrar_especialidad' => 'puede_crear',
        'eliminar'               => 'puede_eliminar',
    ]);

    try {
        $puestoModel = new PuestoTaller();
        $ordenModel = new OrdenTrabajo();
        $espModel = new EspecialidadTrabajador();

        if ($peticion === 'listar') {
            $puestos = $puestoModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $conteos = $ordenModel->Transaccion(['peticion' => 'conteos_por_puesto'])['data'] ?? [];
            $esps = $espModel->Transaccion(['peticion' => 'listar_activas'])['data'] ?? [];
            $espsMapa = $espModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            foreach ($puestos as &$p) {
                $p['vehiculos_activos'] = $conteos[(string) $p['id_puesto']] ?? 0;
                $esp = !empty($p['id_especialidad']) ? ($espsMapa[(string) $p['id_especialidad']] ?? null) : null;
                $p['especialidad_sugerida'] = $esp['nombre_especialidad'] ?? 'General / Multiuso';
            }
            unset($p);
            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'data'      => [
                    'puestos'        => $puestos,
                    'especialidades' => $esps,
                ],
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
            $puestoModel->setIdPuesto(inputPost('id_puesto'));
            ejecutarTransaccion($puestoModel, 'obtener');
        }

        if ($peticion === 'eliminar') {
            $idPuesto = inputPost('id_puesto');
            $puestoModel->setIdPuesto($idPuesto);
            $conteos = $ordenModel->Transaccion(['peticion' => 'conteos_por_puesto'])['data'] ?? [];
            if (($conteos[$idPuesto] ?? 0) > 0) {
                jsonError('Este puesto tiene un vehículo estacionado actualmente. Libéralo primero en Control de Bahías.', 409);
            }
            ejecutarTransaccion($puestoModel, 'eliminar', [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['eliminar'],
            ]);
        }

        if ($peticion === 'cambiar_estado_fisico') {
            $idPuesto = inputPost('id_puesto');
            $estadoFisico = inputPost('estado_fisico', 'Disponible');
            $puestoModel->setIdPuesto($idPuesto);
            $puestoModel->setEstadoFisico($estadoFisico);

            if ($estadoFisico !== 'Disponible') {
                $conteos = $ordenModel->Transaccion(['peticion' => 'conteos_por_puesto'])['data'] ?? [];
                if (($conteos[$idPuesto] ?? 0) > 0) {
                    jsonError('Saca primero el vehículo de esta bahía antes de ponerla en mantenimiento.', 409);
                }
            }

            ejecutarTransaccion($puestoModel, 'cambiar_estado_fisico', [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['cambiar_estado_fisico'],
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $puestoModel->setIdPuesto(inputPost('id_puesto'));
            }
            $idEsp = inputPost('id_especialidad');
            if ($idEsp !== '') {
                $espModel->setId($idEsp);
                $espModel->Transaccion(['peticion' => 'validar_activa']);
            }
            $puestoModel->setCodigoPuesto(inputPost('codigo_puesto'));
            $puestoModel->setNombrePuesto(inputPost('nombre_puesto'));
            $puestoModel->setZona(inputPost('zona', 'Galpon'));
            $puestoModel->setIdEspecialidad($idEsp !== '' ? $idEsp : null);
            $puestoModel->setPosX((int) inputPost('pos_x', '1'));
            $puestoModel->setPosY((int) inputPost('pos_y', '1'));
            $puestoModel->setEstadoFisico(inputPost('estado_fisico', 'Disponible'));

            ejecutarTransaccion($puestoModel, $peticion, [
                'modulo'   => 'PUES',
                'tabla'    => 'puesto_taller',
                'pk'       => 'id_puesto',
                'acciones' => ['registrar', 'modificar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/puestos_taller', [
    'canCreate' => tienePermiso('PUES', 'puede_crear'),
    'canEdit'   => tienePermiso('PUES', 'puede_editar'),
    'canDelete' => tienePermiso('PUES', 'puede_eliminar'),
]);
