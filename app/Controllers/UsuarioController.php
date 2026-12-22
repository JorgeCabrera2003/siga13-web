<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Rol;
use App\Models\Security\Usuario;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('USUA', 'puede_ver', 'No tienes permiso para gestionar Usuarios del Sistema.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('USUA', $peticion, [
        'registrar_admin' => 'puede_crear',
        'modificar_admin' => 'puede_editar',
        'eliminar_admin'  => 'puede_eliminar',
    ]);

    try {
        $usuModel = new Usuario();
        $trabModel = new Trabajador();
        $rolModel = new Rol();

        if ($peticion === 'listar_admin') {
            $usuarios = $usuModel->Transaccion(['peticion' => 'listar'])['data'] ?? [];
            $rolesActivos = $rolModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $rolesMapa = $rolModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $trabMapa = $trabModel->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $imgUrls = (new Imagen())->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];

            foreach ($usuarios as &$u) {
                $r = $rolesMapa[(string) $u['id_rol']] ?? [];
                $t = $trabMapa[(string) ($u['id_trabajador'] ?? '')] ?? [];
                $u['nombre_completo'] = $t['nombre_completo'] ?? ('@' . $u['username']);
                $u['cedula'] = $t['cedula'] ?? '';
                $u['nombre_rol'] = $r['nombre_rol'] ?? 'Sin rol';
                $u['rol_oficial'] = $t['rol_oficial'] ?? 'Empleado';
                $u['especialidad_principal'] = $t['especialidad_principal'] ?? '';
                $u['foto_url'] = !empty($u['id_imagen']) ? ($imgUrls[(string) $u['id_imagen']] ?? null) : null;
            }
            unset($u);

            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => ['usuarios' => $usuarios, 'roles' => $rolesActivos]]);
        }

        if ($peticion === 'empleados_disponibles') {
            $activos = $trabModel->Transaccion(['peticion' => 'listar_activos'])['data'] ?? [];
            $vinculados = array_flip($usuModel->Transaccion(['peticion' => 'trabajadores_vinculados'])['data'] ?? []);
            $disponibles = array_values(array_filter(
                $activos,
                static fn(array $t): bool => !isset($vinculados[(string) $t['id_trabajador']])
            ));
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $disponibles]);
        }

        if ($peticion === 'obtener_admin') {
            $usuModel->setIdUsuario(inputPost('id_usuario'));
            $u = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];

            $rolModel->setIdRol((string) $u['id_rol']);
            $r = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];
            $u['nombre_rol'] = $r['nombre_rol'];

            if (!empty($u['id_trabajador'])) {
                $trabModel->setIdTrabajador((string) $u['id_trabajador']);
                $t = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
                $u['nombre_completo'] = $t['nombre_completo'] ?? ('@' . $u['username']);
                $u['cedula'] = $t['cedula'] ?? '';
                $u['rol_oficial'] = $t['rol_oficial'];
                $u['especialidad_principal'] = $t['especialidad_principal'];
            } else {
                $u['nombre_completo'] = '@' . $u['username'];
                $u['cedula'] = '';
            }
            jsonResponse(['ok' => true, 'resultado' => 200, 'data' => $u]);
        }

        if ($peticion === 'eliminar_admin') {
            $usuModel->setIdUsuario(inputPost('id_usuario'));
            ejecutarTransaccion($usuModel, 'eliminar_admin', [
                'modulo'   => 'USUA',
                'tabla'    => 'usuario',
                'pk'       => 'id_usuario',
                'acciones' => ['eliminar_admin'],
            ]);
        }

        if ($peticion === 'registrar_admin') {
            $pass = inputPost('password');
            $conf = inputPost('password_confirmar');
            if ($conf !== '' && $pass !== $conf) {
                jsonError('La contraseña y su confirmación no coinciden.', 422);
            }

            $idTrab = inputPost('id_trabajador');
            $trabModel->setIdTrabajador($idTrab);
            $trab = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
            if ((int) ($trab['estado'] ?? 0) !== 1) {
                jsonError('El empleado seleccionado está inactivo.', 409);
            }

            $idRol = inputPost('id_rol');
            $rolModel->setIdRol($idRol);
            $rol = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];
            if ((int) ($rol['estado'] ?? 0) !== 1) {
                jsonError('El rol seleccionado está suspendido.', 409);
            }

            $nombreReq = inputPost('nombre_completo');
            if ($nombreReq !== '' && $nombreReq !== (string) $trab['nombre_completo']) {
                $trabModel->setNombreCompleto($nombreReq);
                $trabModel->Transaccion(['peticion' => 'actualizar_nombre']);
            }

            $usuModel->setIdTrabajador($idTrab);
            $usuModel->setIdRol($idRol);
            $usuModel->setUsername(inputPost('username'));
            $usuModel->setCorreo(inputPost('correo'));
            $usuModel->setPassword($pass);

            $res = $usuModel->Transaccion(['peticion' => 'registrar']);
            $nuevoId = (string) $res['data']['id_usuario'];

            registrarBitacora('USUA', 'registrar_admin', 'usuario', $nuevoId, $res['data']);
            jsonResponse($res, (int) ($res['resultado'] ?? 201));
        }

        if ($peticion === 'modificar_admin') {
            $passNueva = inputPost('password_nueva');
            $conf = inputPost('password_confirmar');
            if ($passNueva !== '' && $conf !== '' && $passNueva !== $conf) {
                jsonError('La nueva contraseña y su confirmación no coinciden.', 422);
            }

            $idRol = inputPost('id_rol');
            $rolModel->setIdRol($idRol);
            $rol = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];
            if ((int) ($rol['estado'] ?? 0) !== 1) {
                jsonError('El rol seleccionado está suspendido.', 409);
            }

            $usuModel->setIdUsuario(inputPost('id_usuario'));
            $uActual = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];
            $nombreReq = inputPost('nombre_completo');
            if ($nombreReq !== '' && !empty($uActual['id_trabajador'])) {
                $trabModel->setIdTrabajador((string) $uActual['id_trabajador']);
                $trabModel->setNombreCompleto($nombreReq);
                $trabModel->Transaccion(['peticion' => 'actualizar_nombre']);
            }

            $usuModel->setIdRol($idRol);
            $usuModel->setUsername(inputPost('username'));
            $usuModel->setCorreo(inputPost('correo'));
            $usuModel->setEstado(inputPostInt('estado', 1));
            if ($passNueva !== '') {
                $usuModel->setPasswordNueva($passNueva);
            }

            ejecutarTransaccion($usuModel, 'modificar_admin', [
                'modulo'   => 'USUA',
                'tabla'    => 'usuario',
                'pk'       => 'id_usuario',
                'acciones' => ['modificar_admin'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/usuarios', [
    'activePage' => 'Usuario',
    'pageTitle'  => 'Usuarios del Sistema',
    'canCreate'  => tienePermiso('USUA', 'puede_crear'),
    'canEdit'    => tienePermiso('USUA', 'puede_editar'),
    'canDelete'  => tienePermiso('USUA', 'puede_eliminar'),
]);
