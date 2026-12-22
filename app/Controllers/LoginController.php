<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Modulo;
use App\Models\Security\Permiso;
use App\Models\Security\Rol;
use App\Models\Security\Sesion;
use App\Models\Security\Usuario;
use App\Models\System\Persona;
use App\Models\System\Trabajador;

iniciarSesionSegura();
exigirMetodoApiPost();

if (isPostRequest()) {
    if (inputPost('peticion') !== 'autenticar') {
        jsonError('Petición de inicio de sesión no válida.', 400);
    }

    try {
        $usuario = new Usuario();
        $usuario->setIdentificador(inputPost('identificador'));
        $usuario->setPassword(inputPost('password'));
        $res = $usuario->Transaccion(['peticion' => 'autenticar']);
        $userData = $res['data'];

        if (!empty($userData['id_trabajador'])) {
            $trabModel = new Trabajador();
            $trabModel->setIdTrabajador((string) $userData['id_trabajador']);
            $trab = $trabModel->Transaccion(['peticion' => 'obtener'])['data'] ?? [];
            $persMapa = (new Persona())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
            $trab = hidratarTrabajadorCompleto($trab, $persMapa);
            $userData['nombre_completo'] = $trab['nombre_completo'] ?: $userData['username'];
            $userData['cedula'] = $trab['cedula_rif'] ?? '';
        } else {
            $userData['nombre_completo'] = $userData['username'];
            $userData['cedula'] = '';
        }

        // Orquestar Rol + Permisos + Módulo + Imagen + Sesión desde modelos dedicados
        $rolModel = new Rol();
        $rolModel->setIdRol((string) $userData['id_rol']);
        $rolInfo = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];
        $userData['nombre_rol'] = $rolInfo['nombre_rol'];

        $modulos = (new Modulo())->Transaccion(['peticion' => 'mapa_por_ids'])['data'] ?? [];
        $permModel = new Permiso();
        $permModel->setIdRol((string) $userData['id_rol']);
        $permsPorMod = $permModel->Transaccion(['peticion' => 'listar_por_rol'])['data'] ?? [];

        $permisos = [];
        foreach ($modulos as $idMod => $mod) {
            if ((int) ($mod['estado'] ?? 0) !== 1) {
                continue;
            }
            $p = $permsPorMod[$idMod] ?? null;
            if (!$p) {
                continue;
            }
            $permisos[(string) $mod['codigo_modulo']] = [
                'nombre'         => $mod['nombre_modulo'],
                'ruta'           => $mod['ruta'],
                'puede_ver'      => (int) $p['puede_ver'],
                'puede_crear'    => (int) $p['puede_crear'],
                'puede_editar'   => (int) $p['puede_editar'],
                'puede_eliminar' => (int) $p['puede_eliminar'],
            ];
        }
        $userData['permisos'] = $permisos;

        $userData['foto_url'] = null;
        if (!empty($userData['id_imagen'])) {
            $imgUrls = (new Imagen())->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
            $userData['foto_url'] = $imgUrls[(string) $userData['id_imagen']] ?? null;
        }

        $sesionModel = new Sesion();
        $sesionModel->setIdUsuario((string) $userData['id_usuario']);
        $sesRes = $sesionModel->Transaccion(['peticion' => 'abrir']);
        $userData['token_hash'] = $sesRes['data']['token_hash'];

        $_SESSION['user'] = $userData;

        registrarBitacora('SEGU', 'LOGIN', 'sesion', (string) $userData['id_usuario'], [
            'username' => $userData['username'],
            'rol'      => $userData['nombre_rol'],
        ]);

        jsonResponse([
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Bienvenido a SIGA13, ' . $userData['nombre_completo'],
            'redirect'  => pageUrl('Dashboard'),
        ]);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e, 401));
    }
}

if (estaAutenticado()) {
    redirectTo('Dashboard');
}

renderView('auth/login');
