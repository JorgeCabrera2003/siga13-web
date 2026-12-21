<?php

declare(strict_types=1);

use App\Models\Security\Modulo;
use App\Models\Security\Permiso;
use App\Models\Security\Rol;
use App\Models\Security\Usuario;

verificarSesion();
requerirPermiso('ROLE', 'puede_ver', 'No tienes permiso para gestionar Roles y Permisos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('ROLE', $peticion, [
        'registrar' => 'puede_crear',
        'modificar' => 'puede_editar',
        'eliminar'  => 'puede_eliminar',
    ]);

    try {
        $rolModel = new Rol();

        if ($peticion === 'listar') {
            $roles = $rolModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $modulos = (new Modulo())->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $usuariosPorRol = (new Usuario())->Transaccion(['peticion' => 'contar_por_roles'])['data'] ?? [];
            $modulosPorRol = (new Permiso())->Transaccion(['peticion' => 'contar_por_roles'])['data'] ?? [];

            foreach ($roles as &$r) {
                $idRol = (string) $r['id_rol'];
                $r['usuarios_count'] = $usuariosPorRol[$idRol] ?? 0;
                $r['modulos_count'] = $modulosPorRol[$idRol] ?? 0;
            }
            unset($r);

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => ['roles' => $roles, 'modulos' => $modulos]]);
        }

        if ($peticion === 'obtener') {
            $idRol = inputPost('id_rol');
            $rolModel->setIdRol($idRol);
            $rol = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];

            $modulos = (new Modulo())->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $permModel = new Permiso();
            $permModel->setIdRol($idRol);
            $perms = $permModel->Transaccion(['peticion' => 'listar_por_rol'])['data'] ?? [];

            $matriz = [];
            foreach ($modulos as $m) {
                $p = $perms[(string) $m['id_modulo']] ?? [];
                $matriz[] = [
                    'id_modulo'      => $m['id_modulo'],
                    'codigo_modulo'  => $m['codigo_modulo'],
                    'nombre_modulo'  => $m['nombre_modulo'],
                    'puede_ver'      => (int) ($p['puede_ver'] ?? 0),
                    'puede_crear'    => (int) ($p['puede_crear'] ?? 0),
                    'puede_editar'   => (int) ($p['puede_editar'] ?? 0),
                    'puede_eliminar' => (int) ($p['puede_eliminar'] ?? 0),
                ];
            }
            $rol['permisos'] = $matriz;
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $rol]);
        }

        if ($peticion === 'eliminar') {
            $idRol = inputPost('id_rol');
            $rolModel->setIdRol($idRol);
            $usuariosPorRol = (new Usuario())->Transaccion(['peticion' => 'contar_por_roles'])['data'] ?? [];
            if (($usuariosPorRol[$idRol] ?? 0) > 0) {
                jsonError('No puedes enviar este rol a la papelera mientras tenga usuarios asignados.', 409);
            }
            ejecutarTransaccion($rolModel, 'eliminar', [
                'modulo'   => 'ROLE',
                'tabla'    => 'rol',
                'pk'       => 'id_rol',
                'acciones' => ['eliminar'],
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $rolModel->setIdRol(inputPost('id_rol'));
            }
            $rolModel->setNombreRol(inputPost('nombre_rol'));
            $rolModel->setDescripcion(inputPost('descripcion'));
            $rolModel->setEstado(inputPostInt('estado', 1));

            $permModel = new Permiso();
            $permModel->setMatrizInput($_POST['permisos'] ?? '[]');
            $permModel->setModulosCatalogo((new Modulo())->Transaccion(['peticion' => 'listar'])['data'] ?? []);

            $res = $rolModel->Transaccion(['peticion' => $peticion]);
            $idRol = (string) $res['data']['id_rol'];

            $permModel->setIdRol($idRol);
            $permModel->Transaccion(['peticion' => 'guardar_matriz_rol']);

            registrarBitacora('ROLE', $peticion, 'rol', $idRol, $res['data']);
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/roles', [
    'activePage' => 'Rol',
    'pageTitle'  => 'Roles y Permisos',
    'canCreate'  => tienePermiso('ROLE', 'puede_crear'),
    'canEdit'    => tienePermiso('ROLE', 'puede_editar'),
    'canDelete'  => tienePermiso('ROLE', 'puede_eliminar'),
]);
