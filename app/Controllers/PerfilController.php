<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Usuario;

verificarSesion();

$user = usuarioActual();
$idUsuario = (string) ($user['id_usuario'] ?? '');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $model = new Usuario();
        $model->setIdUsuario($idUsuario);

        if ($peticion === 'actualizar_perfil') {
            $model->setNombreCompleto(inputPost('nombre_completo'));
            $model->setCorreo(inputPost('correo'));
            $res = $model->Transaccion(['peticion' => 'actualizar_perfil']);
            if (!empty($res['ok'])) {
                $_SESSION['user']['nombre_completo'] = $res['data']['nombre_completo'];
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
            $model->setPasswordActual(inputPost('password_actual'));
            $model->setPasswordNueva($nueva);
            $res = $model->Transaccion(['peticion' => 'cambiar_password']);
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

            $model->setIdImagen((string) $imgRes['data']['id_imagen']);
            $model->setObjetivoFoto($objetivo);
            $res = $model->Transaccion(['peticion' => 'actualizar_foto']);

            if (!empty($res['ok'])) {
                if (in_array($objetivo, ['usuario', 'ambos'], true)) {
                    $_SESSION['user']['foto_url'] = $imgRes['data']['url_acceso'];
                }
                $res['data']['foto_url_completa'] = BASE_URL . ltrim((string) $imgRes['data']['url_acceso'], '/');
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario_imagen', $idUsuario, $res['data']);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        if ($peticion === 'quitar_foto') {
            $objetivo = inputPost('objetivo', 'ambos');
            $model->setObjetivoFoto($objetivo);
            $res = $model->Transaccion(['peticion' => 'quitar_foto']);
            if (!empty($res['ok'])) {
                if (in_array($objetivo, ['usuario', 'ambos'], true)) {
                    $_SESSION['user']['foto_url'] = null;
                }
                registrarBitacora('SEGU', 'MODIFICAR', 'usuario_imagen', $idUsuario, ['accion' => 'quitar_foto', 'objetivo' => $objetivo]);
            }
            jsonResponse($res, (int) ($res['resultado'] ?? 200));
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

$model = new Usuario();
$model->setIdUsuario($idUsuario);
$resPerfil = $model->Transaccion(['peticion' => 'obtener_perfil']);

renderView('auth/perfil', [
    'perfil'     => $resPerfil['data']['usuario'],
    'empleado'   => $resPerfil['data']['empleado'],
    'permisos'   => $user['permisos'] ?? [],
    'activePage' => 'Perfil',
    'pageTitle'  => 'Mi Perfil de Usuario',
]);
