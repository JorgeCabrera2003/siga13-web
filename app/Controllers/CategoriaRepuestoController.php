<?php

declare(strict_types=1);

use App\Models\System\CategoriaRepuesto;

verificarSesion();

if (!tienePermiso('CATR', 'puede_ver')) {
    if (isAjaxRequest()) {
        jsonError('No tienes permiso para acceder a Grupos de Repuestos.', 403);
    }
    http_response_code(403);
    require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'errors' . DS . '404.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peticion = (string) ($_POST['peticion'] ?? '');
    $permisoRequerido = match ($peticion) {
        'registrar' => 'puede_crear',
        'modificar' => 'puede_editar',
        'eliminar'  => 'puede_eliminar',
        default     => null,
    };

    if ($permisoRequerido !== null && !tienePermiso('CATR', $permisoRequerido)) {
        jsonError("No tienes permiso para {$peticion} grupos.", 403);
    }

    try {
        $model = new CategoriaRepuesto();
        if (in_array($peticion, ['obtener', 'modificar', 'eliminar'], true)) {
            $model->setId((string) ($_POST['id_categoria'] ?? ''));
        }
        if (in_array($peticion, ['registrar', 'modificar'], true)) {
            $model->setNombre((string) ($_POST['nombre_categoria'] ?? ''));
            $model->setTipo((string) ($_POST['tipo'] ?? ''));
            $model->setDescripcion((string) ($_POST['descripcion'] ?? ''));
        }
        if ($peticion === 'modificar') {
            $model->setEstado((int) ($_POST['estado'] ?? 1));
        }

        $res = $model->Transaccion(['peticion' => $peticion]);
        if (!empty($res['ok']) && in_array($peticion, ['registrar', 'modificar', 'eliminar'], true)) {
            $idReg = $res['data']['id_categoria'] ?? ($_POST['id_categoria'] ?? null);
            registrarBitacora('CATR', strtoupper($peticion), 'categoria_repuesto', $idReg, $res['data'] ?? null);
        }

        jsonResponse($res, (int) ($res['resultado'] ?? 200));
    } catch (Throwable $e) {
        jsonError($e->getMessage(), 400);
    }
}

$activePage = 'CategoriaRepuesto';
$pageTitle = 'Grupos de Repuestos';
require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'auxiliares' . DS . 'categorias.php';
