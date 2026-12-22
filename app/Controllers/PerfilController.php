<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Rol;
use App\Models\Security\Usuario;
use App\Models\System\CargoTrabajador;
use App\Models\System\EspecialidadTrabajador;
use App\Models\System\Persona;
use App\Models\System\Trabajador;

verificarSesion();

$user = usuarioActual();
$idUsuario = (string) ($user['id_usuario'] ?? '');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $usuModel = new Usuario();
        $usuModel->setIdUsuario($idUsuario);

        if ($peticion === 'actualizar_perfil') {
            $usuRow = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];
            $nombreNuevo = inputPost('nombre_completo');
            $nombreFinal = (string) ($user['nombre_completo'] ?? $usuRow['username']);
            if ($nombreNuevo !== '' && !empty($usuRow['id_trabajador'])) {
                $trabModel = new Trabajador();
                $trabModel->setIdTrabajador((string) $usuRow['id_trabajador']);
                $tRow = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
                $persModel = new Persona();
                $persModel->setIdPersona((string) $tRow['id_persona']);
                $persModel->setNombreCompleto($nombreNuevo);
                $persRes = $persModel->Transaccion(['peticion' => 'actualizar_nombre']);
                $nombreFinal = (string) $persRes['data']['nombre_completo'];
            }

            $usuModel->setCorreo(inputPost('correo'));
            $res = $usuModel->Transaccion(['peticion' => 'actualizar_perfil']);
            if (!empty($res['ok'])) {
                $res['data']['nombre_completo'] = $nombreFinal;
                $_SESSION['user']['nombre_completo'] = $nombreFinal;
                $_SESSION['user']['correo'] = $res['data']['correo'];
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario', $idUsuario, $res['data']);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        if ($peticion === 'cambiar_password') {
            $nueva = inputPost('password_nueva');
            $confirmar = inputPost('password_confirmar');
            if ($confirmar !== '' && $nueva !== $confirmar) {
                jsonError('La nueva contraseña y su confirmación no coinciden.', 422);
            }
            $usuModel->setPasswordActual(inputPost('password_actual'));
            $usuModel->setPasswordNueva($nueva);
            $res = $usuModel->Transaccion(['peticion' => 'cambiar_password']);
            if (!empty($res['ok'])) {
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario', $idUsuario, ['accion' => 'cambio_clave']);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        if ($peticion === 'subir_foto') {
            $objetivo = inputPost('objetivo', 'ambos');
            $imgModel = new Imagen();
            $imgModel->setArchivo($_FILES['foto'] ?? []);
            $imgModel->setCategoriaMedia($objetivo === 'empleado' ? 'empleado' : 'usuario', true);
            $imgModel->setTitulo(
                ($objetivo === 'empleado' ? 'Foto de Ficha — ' : 'Foto de Perfil — ') . ($user['nombre_completo'] ?? 'Personal')
            );
            $imgRes = $imgModel->Transaccion(['peticion' => 'registrar_subida']);
            $idImg = (string) $imgRes['data']['id_imagen'];
            $urlAcceso = (string) $imgRes['data']['url_acceso'];

            $usuRow = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];

            if (in_array($objetivo, ['usuario', 'ambos'], true)) {
                $usuModel->setIdImagen($idImg);
                $usuModel->Transaccion(['peticion' => 'actualizar_foto']);
                $_SESSION['user']['foto_url'] = $urlAcceso;
            }
            if (in_array($objetivo, ['empleado', 'ambos'], true) && !empty($usuRow['id_trabajador'])) {
                $trabModel = new Trabajador();
                $trabModel->setIdTrabajador((string) $usuRow['id_trabajador']);
                $trabModel->setIdImagen($idImg);
                $trabModel->Transaccion(['peticion' => 'actualizar_foto']);
            }

            $payload = [
                'id_imagen'         => $idImg,
                'foto_url'          => $urlAcceso,
                'foto_url_completa' => BASE_URL . ltrim($urlAcceso, '/'),
                'objetivo'          => $objetivo,
            ];
            registrarBitacora('SEGU', 'MODIFICAR', 'usuario_imagen', $idUsuario, $payload);
            jsonResponse([
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => match ($objetivo) {
                    'usuario'  => 'Foto de perfil de usuario actualizada.',
                    'empleado' => 'Foto de la ficha de empleado actualizada.',
                    default    => 'Foto de usuario y ficha de empleado actualizada.',
                },
                'data' => $payload,
            ]);
        }

        if ($peticion === 'quitar_foto') {
            $objetivo = inputPost('objetivo', 'ambos');
            $usuRow = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];

            if (in_array($objetivo, ['usuario', 'ambos'], true)) {
                $usuModel->setIdImagen(null);
                $usuModel->Transaccion(['peticion' => 'actualizar_foto']);
                $_SESSION['user']['foto_url'] = null;
            }
            if (in_array($objetivo, ['empleado', 'ambos'], true) && !empty($usuRow['id_trabajador'])) {
                $trabModel = new Trabajador();
                $trabModel->setIdTrabajador((string) $usuRow['id_trabajador']);
                $trabModel->setIdImagen(null);
                $trabModel->Transaccion(['peticion' => 'actualizar_foto']);
            }

            registrarBitacora('SEGU', 'MODIFICAR', 'usuario_imagen', $idUsuario, ['accion' => 'quitar_foto', 'objetivo' => $objetivo]);
            jsonResponse(['ok' => true, 'resultado' => 200, 'mensaje' => 'Foto eliminada del perfil.', 'data' => ['objetivo' => $objetivo]]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

$usuModel = new Usuario();
$usuModel->setIdUsuario($idUsuario);
$perfil = $usuModel->Transaccion(['peticion' => 'obtener'])['data'];

$rolModel = new Rol();
$rolModel->setIdRol((string) $perfil['id_rol']);
$rolInfo = $rolModel->Transaccion(['peticion' => 'obtener'])['data'];

$imgUrls = (new Imagen())->Transaccion(['peticion' => 'mapa_urls'])['data'] ?? [];
$perfil['nombre_rol'] = $rolInfo['nombre_rol'];
$perfil['rol_descripcion'] = $rolInfo['descripcion'] ?? '';
$perfil['foto_url'] = !empty($perfil['id_imagen']) ? ($imgUrls[(string) $perfil['id_imagen']] ?? null) : null;

$empleado = null;
if (!empty($perfil['id_trabajador'])) {
    $trabModel = new Trabajador();
    $trabModel->setIdTrabajador((string) $perfil['id_trabajador']);
    $empleadoRaw = $trabModel->Transaccion(['peticion' => 'obtener'])['data'];
    $persMapa = (new Persona())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
    $cargosMapa = (new CargoTrabajador())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
    $espsMapa = (new EspecialidadTrabajador())->Transaccion(['peticion' => 'mapa_todos'])['data'] ?? [];
    $empleado = hidratarTrabajadorCompleto($empleadoRaw, $persMapa, $cargosMapa, $espsMapa);
    $empleado['foto_url'] = !empty($empleado['id_imagen']) ? ($imgUrls[(string) $empleado['id_imagen']] ?? null) : null;
    $perfil['nombre_completo'] = $empleado['nombre_completo'];
    $perfil['cedula'] = $empleado['cedula_rif'];
    $_SESSION['user']['nombre_completo'] = $empleado['nombre_completo'];
    $_SESSION['user']['cedula'] = $empleado['cedula_rif'];
} else {
    $perfil['nombre_completo'] = $perfil['username'];
    $perfil['cedula'] = '';
}

renderView('auth/perfil', [
    'perfil'     => $perfil,
    'empleado'   => $empleado,
    'permisos'   => $user['permisos'] ?? [],
    'activePage' => 'Perfil',
    'pageTitle'  => 'Mi Perfil de Usuario',
]);
