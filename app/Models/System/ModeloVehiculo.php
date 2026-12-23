<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.modelo_vehiculo (SRP).
 */
final class ModeloVehiculo extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $id = '';
    private string $idMarca = '';
    private string $nombreModelo = '';
    private int $estado = 1;

    public function setId(string $val): void { $this->id = $this->validarPatron($val, 'id', 'Modelo de vehículo'); }
    public function setIdMarca(string $val): void { $this->idMarca = $this->validarPatron($val, 'id', 'Marca de vehículo'); }
    public function setNombreModelo(string $val): void
    {
        $cap = $this->capitalizarTexto($val, false);
        $this->nombreModelo = mb_substr($this->validarPatron($cap, 'marca_modelo', 'Nombre del modelo'), 0, 60);
    }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'           => $this->listar(),
            'listar_activos'   => $this->listarActivos(),
            'buscar_por_marca' => $this->buscarPorMarca($peticion),
            'mapa_todos'       => $this->mapaTodos(),
            'conteos_por_marca'=> $this->conteosPorMarca(),
            'obtener'          => $this->obtenerPorId(),
            'validar_en_marca' => $this->validarEnMarca(),
            'registrar'        => $this->registrar(),
            'modificar'        => $this->modificar(),
            'eliminar'         => $this->eliminar(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_modelo, id_marca, nombre_modelo, estado, creado_en
             FROM modelo_vehiculo
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_modelo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_modelo, id_marca, nombre_modelo
             FROM modelo_vehiculo
             WHERE estado = 1 AND eliminado_en IS NULL
             ORDER BY nombre_modelo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    /**
     * Búsqueda acotada de modelos activos por marca para Lazy Select.
     *
     * @return array<string, mixed>
     */
    private function buscarPorMarca(array $peticion): array
    {
        $idMarca = trim((string) ($peticion['id_marca'] ?? ''));
        if ($idMarca === '') {
            return ['ok' => true, 'resultado' => 200, 'data' => []];
        }
        $idMarca = $this->validarPatron($idMarca, 'id', 'Marca de vehículo');
        $q = trim((string) ($peticion['q'] ?? ''));
        $limit = max(1, min(50, (int) ($peticion['limit'] ?? 25)));

        $pdo = $this->LlamarConexion('system');
        if ($q === '') {
            $stmt = $pdo->prepare(
                'SELECT id_modelo, id_marca, nombre_modelo
                 FROM modelo_vehiculo
                 WHERE id_marca = :m AND estado = 1 AND eliminado_en IS NULL
                 ORDER BY nombre_modelo ASC
                 LIMIT :lim'
            );
        } else {
            $stmt = $pdo->prepare(
                'SELECT id_modelo, id_marca, nombre_modelo
                 FROM modelo_vehiculo
                 WHERE id_marca = :m AND estado = 1 AND eliminado_en IS NULL
                   AND nombre_modelo LIKE :q
                 ORDER BY nombre_modelo ASC
                 LIMIT :lim'
            );
            $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR);
        }
        $stmt->bindValue(':m', $idMarca, PDO::PARAM_STR);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_modelo, id_marca, nombre_modelo, estado, eliminado_en FROM modelo_vehiculo')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_modelo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function conteosPorMarca(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_marca, COUNT(*) AS total
             FROM modelo_vehiculo
             WHERE eliminado_en IS NULL
             GROUP BY id_marca'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_marca']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, 'Modelo no encontrado');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function validarEnMarca(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_modelo, id_marca, nombre_modelo
             FROM modelo_vehiculo
             WHERE id_modelo = :id AND id_marca = :m AND estado = 1 AND eliminado_en IS NULL LIMIT 1'
        );
        $stmt->execute([':id' => $this->id, ':m' => $this->idMarca]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new RuntimeException('El modelo seleccionado no pertenece a la marca o está desactivado.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function asegurarUnicoEnMarca(\PDO $pdo, string $excluirId = ''): void
    {
        $sql = 'SELECT id_modelo, eliminado_en FROM modelo_vehiculo WHERE id_marca = :m AND LOWER(nombre_modelo) = LOWER(:nom)';
        $params = [':m' => $this->idMarca, ':nom' => $this->nombreModelo];
        if ($excluirId !== '') {
            $sql .= ' AND id_modelo <> :ex';
            $params[':ex'] = $excluirId;
        }
        $stmt = $pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        $dup = $stmt->fetch();
        if ($dup) {
            if (!empty($dup['eliminado_en'])) {
                throw new RuntimeException('Ese modelo ya existe en la Papelera para esa marca. Restáuralo desde ahí.');
            }
            throw new RuntimeException('Ese modelo ya está registrado para esta marca.');
        }
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarUnicoEnMarca($pdo);

            $this->id = self::generarIdPorEntidad('modelo_vehiculo');
            $pdo->prepare('INSERT INTO modelo_vehiculo (id_modelo, id_marca, nombre_modelo, estado) VALUES (:id, :m, :nom, 1)')
                ->execute([':id' => $this->id, ':m' => $this->idMarca, ':nom' => $this->nombreModelo]);

            $row = $this->buscarRegistroTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, 'Modelo');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Modelo registrado correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, 'Modelo no encontrado');
            $this->asegurarUnicoEnMarca($pdo, $this->id);

            $pdo->prepare('UPDATE modelo_vehiculo SET id_marca = :m, nombre_modelo = :nom, estado = :est WHERE id_modelo = :id AND eliminado_en IS NULL')
                ->execute([':id' => $this->id, ':m' => $this->idMarca, ':nom' => $this->nombreModelo, ':est' => $this->estado]);

            $row = $this->buscarRegistroTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, 'Modelo');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Modelo actualizado correctamente.', 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, 'Modelo no encontrado');
            $this->marcarEliminacionLogicaTabla($pdo, 'modelo_vehiculo', 'id_modelo', $this->id, true);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Modelo enviado a la Papelera.', 'data' => ['id_modelo' => $this->id]];
        });
    }
}
