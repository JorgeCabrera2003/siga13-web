<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\System\CategoriaRepuesto;
use App\Traits\AuthSessionTrait;
use App\Traits\BitacoraTrait;
use App\Traits\ResponseTrait;
use Throwable;

final class CategoriaRepuestoController
{
    use AuthSessionTrait;
    use BitacoraTrait;
    use ResponseTrait;

    public function handle(): void
    {
        $this->verificarSesion();
        if (!$this->tienePermiso('CATR', 'puede_ver')) {
            if ($this->isAjax()) {
                $this->jsonError('No tienes permiso para acceder a Categorías de Repuestos.', 403);
            }
            http_response_code(403);
            require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'errors' . DS . '404.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $peticion = (string) ($_POST['peticion'] ?? '');
            $model = new CategoriaRepuesto();

            try {
                if ($peticion === 'listar') {
                    $this->jsonResponse(['ok' => true, 'data' => $model->listar()]);
                }

                if ($peticion === 'obtener') {
                    $row = $model->obtenerPorId((string) ($_POST['id_categoria'] ?? ''));
                    $this->jsonResponse(['ok' => true, 'data' => $row]);
                }

                if ($peticion === 'registrar') {
                    if (!$this->tienePermiso('CATR', 'puede_crear')) {
                        $this->jsonError('No tienes permiso para crear categorías.', 403);
                    }
                    $creada = $model->registrar(
                        (string) ($_POST['nombre_categoria'] ?? ''),
                        (string) ($_POST['tipo'] ?? ''),
                        (string) ($_POST['descripcion'] ?? '')
                    );
                    $this->registrarBitacora('CATR', 'REGISTRAR', 'categoria_repuesto', $creada['id_categoria'], $creada);
                    $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría registrada correctamente.', 'data' => $creada], 201);
                }

                if ($peticion === 'modificar') {
                    if (!$this->tienePermiso('CATR', 'puede_editar')) {
                        $this->jsonError('No tienes permiso para modificar categorías.', 403);
                    }
                    $actualizada = $model->modificar(
                        (string) ($_POST['id_categoria'] ?? ''),
                        (string) ($_POST['nombre_categoria'] ?? ''),
                        (string) ($_POST['tipo'] ?? ''),
                        (string) ($_POST['descripcion'] ?? ''),
                        (int) ($_POST['estado'] ?? 1)
                    );
                    $this->registrarBitacora('CATR', 'MODIFICAR', 'categoria_repuesto', $actualizada['id_categoria'], $actualizada);
                    $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría actualizada correctamente.', 'data' => $actualizada]);
                }

                if ($peticion === 'eliminar') {
                    if (!$this->tienePermiso('CATR', 'puede_eliminar')) {
                        $this->jsonError('No tienes permiso para eliminar categorías.', 403);
                    }
                    $id = (string) ($_POST['id_categoria'] ?? '');
                    $model->eliminar($id);
                    $this->registrarBitacora('CATR', 'ELIMINAR', 'categoria_repuesto', $id);
                    $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría eliminada correctamente.']);
                }

                $this->jsonError('Petición no reconocida.', 400);
            } catch (Throwable $e) {
                $this->jsonError($e->getMessage(), 400);
            }
        }

        $activePage = 'CategoriaRepuesto';
        $pageTitle = 'Categorías de Repuestos';
        require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'auxiliares' . DS . 'categorias.php';
    }
}
