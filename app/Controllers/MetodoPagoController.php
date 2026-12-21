<?php

declare(strict_types=1);

use App\Models\System\MetodoPago;

verificarSesion();
requerirPermiso('MPAG', 'puede_ver', 'No tienes permiso para acceder a Métodos de Pago.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('MPAG', $peticion, [
        'registrar' => 'puede_crear',
        'modificar' => 'puede_editar',
        'eliminar'  => 'puede_eliminar',
    ]);

    try {
        $model = new MetodoPago();

        if ($peticion === 'listar') {
            ejecutarTransaccion($model, 'listar');
        }

        if (in_array($peticion, ['obtener', 'eliminar'], true)) {
            $model->setId(inputPost('id_metodo_pago'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'MPAG',
                'tabla'    => 'metodo_pago',
                'pk'       => 'id_metodo_pago',
                'acciones' => ['eliminar'],
            ]);
        }

        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            if ($peticion === 'modificar') {
                $model->setId(inputPost('id_metodo_pago'));
            }
            $model->setNombre(inputPost('nombre'));
            $model->setMonedaBase(inputPost('moneda_base', 'USD'));
            $model->setEsCreditoCuotas(inputPostInt('es_credito_cuotas', 0));
            $model->setEstado(inputPostInt('estado', 1));

            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'MPAG',
                'tabla'    => 'metodo_pago',
                'pk'       => 'id_metodo_pago',
                'acciones' => ['registrar', 'modificar'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/metodos_pago', [
    'activePage' => 'MetodoPago',
    'pageTitle'  => 'Métodos de Pago',
    'canCreate'  => tienePermiso('MPAG', 'puede_crear'),
    'canEdit'    => tienePermiso('MPAG', 'puede_editar'),
    'canDelete'  => tienePermiso('MPAG', 'puede_eliminar'),
]);
