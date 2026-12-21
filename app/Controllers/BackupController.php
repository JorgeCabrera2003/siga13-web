<?php

declare(strict_types=1);

use App\Models\Security\Backup;

verificarSesion();
requerirPermiso('BACK', 'puede_ver', 'No tienes permiso para acceder a Respaldos del Sistema.');

if (!isPostRequest() && isset($_GET['descargar'])) {
    try {
        $model = new Backup();
        $model->setIdRespaldo((string) $_GET['descargar']);
        $res = $model->Transaccion(['peticion' => 'preparar_descarga']);
        $info = $res['data'];

        registrarBitacora('BACK', 'DESCARGAR', 'respaldo', (string) $_GET['descargar'], [
            'nombre_archivo' => $info['nombre_archivo'],
        ]);

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename((string) $info['nombre_archivo']) . '"');
        header('Content-Length: ' . (string) $info['tamano_bytes']);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        readfile((string) $info['ruta_absoluta']);
        exit;
    } catch (Throwable $e) {
        abortError(resolverCodigoHttpError($e, 404), mensajeErrorSeguro($e));
    }
}

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('BACK', $peticion, [
        'crear'            => 'puede_crear',
        'subir'            => 'puede_crear',
        'restaurar'        => 'puede_editar',
        'eliminar'         => 'puede_eliminar',
        'limpiar_antiguos' => 'puede_eliminar',
    ]);

    try {
        $model = new Backup();

        if ($peticion === 'listar') {
            ejecutarTransaccion($model, 'listar');
        }

        if ($peticion === 'crear') {
            $model->setAlcance(inputPost('alcance', 'completo'));
            $model->setIncluyeMedia(inputPostInt('incluye_media', 1));
            $model->setNota(inputPost('nota'));
            $model->setOrigen('manual');
            ejecutarTransaccion($model, 'crear', [
                'modulo'   => 'BACK',
                'tabla'    => 'respaldo',
                'pk'       => 'id_respaldo',
                'acciones' => ['crear'],
            ]);
        }

        if ($peticion === 'subir') {
            $model->setArchivoSubido($_FILES['archivo_zip'] ?? []);
            $model->setNota(inputPost('nota'));
            ejecutarTransaccion($model, 'subir', [
                'modulo'   => 'BACK',
                'tabla'    => 'respaldo',
                'pk'       => 'id_respaldo',
                'acciones' => ['subir'],
            ]);
        }

        if (in_array($peticion, ['restaurar', 'eliminar'], true)) {
            $model->setIdRespaldo(inputPost('id_respaldo'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'BACK',
                'tabla'    => 'respaldo',
                'pk'       => 'id_respaldo',
                'acciones' => ['restaurar', 'eliminar'],
            ]);
        }

        if ($peticion === 'limpiar_antiguos') {
            ejecutarTransaccion($model, 'limpiar_antiguos', [
                'modulo'   => 'BACK',
                'tabla'    => 'respaldo',
                'acciones' => ['limpiar_antiguos'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/backup', [
    'activePage' => 'Backup',
    'pageTitle'  => 'Respaldos del Sistema',
    'canCreate'  => tienePermiso('BACK', 'puede_crear'),
    'canEdit'    => tienePermiso('BACK', 'puede_editar'),
    'canDelete'  => tienePermiso('BACK', 'puede_eliminar'),
]);
