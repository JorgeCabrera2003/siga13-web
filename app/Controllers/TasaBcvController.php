<?php

declare(strict_types=1);

use App\Models\System\TasaBcv;

verificarSesion();
requerirPermiso('BCV', 'puede_ver', 'No tienes permiso para acceder a Tasa BCV.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('BCV', $peticion, [
        'sincronizar_api'  => 'puede_crear',
        'registrar_manual' => 'puede_crear',
    ]);

    try {
        $model = new TasaBcv();

        if ($peticion === 'listar' || $peticion === 'vigente') {
            ejecutarTransaccion($model, $peticion);
        }

        if ($peticion === 'sincronizar_api') {
            ejecutarTransaccion($model, 'sincronizar_api', [
                'modulo'   => 'BCV',
                'tabla'    => 'tasa_bcv',
                'pk'       => 'id_tasa',
                'acciones' => ['sincronizar_api'],
            ]);
        }

        if ($peticion === 'registrar_manual') {
            $model->setTasaBcv((float) str_replace(',', '.', inputPost('tasa_bs_por_usd', '0')));
            $usdtRaw = trim(inputPost('tasa_usdt'));
            $model->setTasaUsdt($usdtRaw !== '' ? (float) str_replace(',', '.', $usdtRaw) : null);
            $fecha = trim(inputPost('fecha_vigencia'));
            if ($fecha !== '') {
                $model->setFechaVigencia($fecha);
            }
            $model->setFuente('Registro Manual Taller');
            ejecutarTransaccion($model, 'registrar_manual', [
                'modulo'   => 'BCV',
                'tabla'    => 'tasa_bcv',
                'pk'       => 'id_tasa',
                'acciones' => ['registrar_manual'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/tasas_bcv', [
    'canWrite' => tienePermiso('BCV', 'puede_crear') || tienePermiso('BCV', 'puede_editar'),
]);
