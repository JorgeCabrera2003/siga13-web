<?php

declare(strict_types=1);

use App\Models\Security\Notificacion;

verificarSesion();

$user = usuarioActual();
$idUsuario = (string) ($user['id_usuario'] ?? '');

if (isPostRequest()) {
    $peticion = inputPost('peticion');

    try {
        $model = new Notificacion();
        $model->setIdUsuario($idUsuario);

        if ($peticion === 'marcar_leida') {
            $model->setIdNotificacion(inputPost('id_notificacion'));
        }

        ejecutarTransaccion($model, $peticion);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

$model = new Notificacion();
$model->setIdUsuario($idUsuario);
$res = $model->Transaccion(['peticion' => 'listar']);

renderView('seguridad/notificaciones', [
    'notificaciones' => $res['data']['items'] ?? [],
    'noLeidas'       => (int) ($res['data']['no_leidas'] ?? 0),
    'activePage'     => 'Notificacion',
    'pageTitle'      => 'Centro de Notificaciones',
]);
