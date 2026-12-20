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
            $this->procesarPeticion((string) ($_POST['peticion'] ?? ''));
            return;
        }

        $activePage = 'CategoriaRepuesto';
        $pageTitle = 'Categorías de Repuestos';
        require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'auxiliares' . DS . 'categorias.php';
    }

    private function procesarPeticion(string $peticion): void
    {
        $model = new CategoriaRepuesto();
        $permisoRequerido = match ($peticion) {
            'registrar' => 'puede_crear',
            'modificar' => 'puede_editar',
            'eliminar'  => 'puede_eliminar',
            default     => null,
        };

        if ($permisoRequerido !== null && !$this->tienePermiso('CATR', $permisoRequerido)) {
            $this->jsonError("No tienes permiso para {$peticion} categorías.", 403);
        }

        try {
            match ($peticion) {
                'listar' => $this->jsonResponse(['ok' => true, 'data' => $model->listar()]),
                'obtener' => $this->jsonResponse(['ok' => true, 'data' => $model->obtenerPorId((string) ($_POST['id_categoria'] ?? ''))]),
                'registrar' => $this->registrar($model),
                'modificar' => $this->modificar($model),
                'eliminar' => $this->eliminar($model),
                default => $this->jsonError('Petición no reconocida.', 400),
            };
        } catch (Throwable $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    private function registrar(CategoriaRepuesto $model): void
    {
        $row = $model->registrar((string) ($_POST['nombre_categoria'] ?? ''), (string) ($_POST['tipo'] ?? ''), (string) ($_POST['descripcion'] ?? ''));
        $this->registrarBitacora('CATR', 'REGISTRAR', 'categoria_repuesto', $row['id_categoria'], $row);
        $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría registrada correctamente.', 'data' => $row], 201);
    }

    private function modificar(CategoriaRepuesto $model): void
    {
        $row = $model->modificar((string) ($_POST['id_categoria'] ?? ''), (string) ($_POST['nombre_categoria'] ?? ''), (string) ($_POST['tipo'] ?? ''), (string) ($_POST['descripcion'] ?? ''), (int) ($_POST['estado'] ?? 1));
        $this->registrarBitacora('CATR', 'MODIFICAR', 'categoria_repuesto', $row['id_categoria'], $row);
        $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría actualizada correctamente.', 'data' => $row]);
    }

    private function eliminar(CategoriaRepuesto $model): void
    {
        $id = (string) ($_POST['id_categoria'] ?? '');
        $model->eliminar($id);
        $this->registrarBitacora('CATR', 'ELIMINAR', 'categoria_repuesto', $id);
        $this->jsonResponse(['ok' => true, 'mensaje' => 'Categoría eliminada correctamente.']);
    }
}
