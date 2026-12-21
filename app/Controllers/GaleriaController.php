<?php

declare(strict_types=1);

use App\Models\Security\Imagen;
use App\Models\Security\Usuario;
use App\Models\System\Trabajador;

verificarSesion();
requerirPermiso('GALE', 'puede_ver', 'No tienes permiso para acceder a la Galería.');

if (isPostRequest()) {
    $peticion = inputPost('peticion');
    verificarPermisoPeticion('GALE', $peticion, [
        'subir'               => 'puede_crear',
        'modificar'           => 'puede_editar',
        'manipular'           => 'puede_editar',
        'restaurar'           => 'puede_editar',
        'eliminar'            => 'puede_eliminar',
        'eliminar_definitivo' => 'puede_eliminar',
    ]);

    try {
        $model = new Imagen();
        $model->setIdsUsoUsuario((new Usuario())->Transaccion(['peticion' => 'ids_imagenes_en_uso'])['data'] ?? []);
        $model->setIdsUsoEmpleado((new Trabajador())->Transaccion(['peticion' => 'ids_imagenes_en_uso'])['data'] ?? []);

        if ($peticion === 'listar') {
            $model->setFiltroEstado(inputPost('estado_vista', 'activas'));
            ejecutarTransaccion($model, 'listar');
        }

        if (in_array($peticion, ['obtener', 'eliminar', 'restaurar', 'eliminar_definitivo'], true)) {
            $model->setIdImagen(inputPost('id_imagen'));
            ejecutarTransaccion($model, $peticion, [
                'modulo'   => 'GALE',
                'tabla'    => 'imagen',
                'pk'       => 'id_imagen',
                'acciones' => ['eliminar', 'restaurar', 'eliminar_definitivo'],
            ]);
        }

        if ($peticion === 'subir') {
            $model->setArchivo($_FILES['foto'] ?? []);
            $model->setTitulo(inputPost('titulo'));
            $model->setCategoriaMedia(inputPost('categoria_media', 'general'), true);
            $model->setDescripcion(inputPost('descripcion'));
            $model->setMaxDim(1200);
            ejecutarTransaccion($model, 'registrar_subida', [
                'modulo'   => 'GALE',
                'tabla'    => 'imagen',
                'pk'       => 'id_imagen',
                'acciones' => ['registrar_subida'],
            ]);
        }

        if ($peticion === 'modificar') {
            $model->setIdImagen(inputPost('id_imagen'));
            $model->setTitulo(inputPost('titulo'));
            $model->setCategoriaMedia(inputPost('categoria_media', 'otro'));
            $model->setDescripcion(inputPost('descripcion'));
            if (!empty($_FILES['foto']['tmp_name'])) {
                $model->setArchivo($_FILES['foto']);
                $model->setMaxDim(1200);
            }
            ejecutarTransaccion($model, 'modificar', [
                'modulo' => 'GALE',
                'tabla'  => 'imagen',
                'pk'     => 'id_imagen',
            ]);
        }

        if ($peticion === 'manipular') {
            $model->setIdImagen(inputPost('id_imagen'));
            $model->setAccionManipular(inputPost('accion', 'rotar_der'));
            ejecutarTransaccion($model, 'manipular', [
                'modulo'   => 'GALE',
                'tabla'    => 'imagen',
                'pk'       => 'id_imagen',
                'acciones' => ['manipular'],
            ]);
        }

        jsonError('Petición no válida.', 400);
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}

renderView('seguridad/galeria', [
    'activePage' => 'Galeria',
    'pageTitle'  => 'Galería Multimedia',
]);
