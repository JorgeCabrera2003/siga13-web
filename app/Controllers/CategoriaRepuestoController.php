<?php

declare(strict_types=1);

use App\Models\System\CategoriaRepuesto;

verificarSesion();
requerirPermiso('CATR', 'puede_ver', 'No tienes permiso para acceder a Grupos de Repuestos.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('CATR', $peticion);

    try {
        $model = new CategoriaRepuesto();
        if (in_array($peticion, ['obtener', 'modificar', 'eliminar'], true)) {
            $model->setId(inputPost('id_categoria'));
        }
        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            $model->setNombre(inputPost('nombre_categoria'));
            $model->setTipo(inputPost('tipo'));
            $model->setDescripcion(inputPost('descripcion'));
        }
        if ($peticion === 'modificar') {
            $model->setEstado(inputPostInt('estado', 1));
        }

        ejecutarTransaccion($model, $peticion, [
            'modulo' => 'CATR',
            'tabla'  => 'categoria_repuesto',
            'pk'     => 'id_categoria',
        ]);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('auxiliares/categorias', [
    'activePage' => 'CategoriaRepuesto',
    'pageTitle'  => 'Grupos de Repuestos',
]);
