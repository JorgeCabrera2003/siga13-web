<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.puesto_taller (SRP).
 */
final class PuestoTaller extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idPuesto = '';
    private string $codigoPuesto = '';
    private string $nombrePuesto = '';
    private string $zona = 'Galpon';
    private string $especialidadSugerida = '';
    private int $posX = 1;
    private int $posY = 1;
    private string $estadoFisico = 'Disponible';

    public function setIdPuesto(string $val): void { $this->idPuesto = $this->validarPatron($val, 'id', 'Puesto de taller'); }
    public function setCodigoPuesto(string $val): void
    {
        $clean = strtoupper(trim($val));
        if (!preg_match('/^[A-Z0-9\-]{2,15}$/', $clean)) {
            throw new InvalidArgumentException('El código del puesto debe tener 2 a 15 caracteres alfanuméricos (ej. B-09 o ESP-03).');
        }
        $this->codigoPuesto = $clean;
    }
    public function setNombrePuesto(string $val): void { $this->nombrePuesto = $this->validarPatron($val, 'nombre_objeto', 'Nombre del puesto'); }
    public function setZona(string $val): void { $this->zona = $val === 'Espera_Frente' ? 'Espera_Frente' : 'Galpon'; }
    public function setEspecialidadSugerida(string $val): void
    {
        $this->especialidadSugerida = $this->validarPatron($val, 'nombre_objeto', 'Especialidad sugerida', false);
    }
    public function setPosX(int $val): void { $this->posX = max(1, min(12, $val)); }
    public function setPosY(int $val): void { $this->posY = max(1, min(12, $val)); }
    public function setEstadoFisico(string $val): void
    {
        $this->estadoFisico = in_array($val, ['Disponible', 'Mantenimiento', 'Inactivo'], true) ? $val : 'Disponible';
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'                => $this->listar(),
            'listar_mapa'           => $this->listarParaMapa(),
            'mapa_todos'            => $this->mapaTodos(),
            'contar_galpon'         => $this->contarGalponActivos(),
            'obtener'               => $this->obtenerPorId(),
            'bloquear_disponible'   => $this->bloquearDisponible(),
            'registrar'             => $this->registrar(),
            'modificar'             => $this->modificar(),
            'cambiar_estado_fisico' => $this->cambiarEstadoFisico(),
            'eliminar'              => $this->eliminar(),
            default                 => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y, estado_fisico
             FROM puesto_taller
             WHERE eliminado_en IS NULL
             ORDER BY zona ASC, pos_y ASC, pos_x ASC, codigo_puesto ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function listarParaMapa(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            "SELECT id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y, estado_fisico
             FROM puesto_taller
             WHERE eliminado_en IS NULL AND estado_fisico <> 'Inactivo'
             ORDER BY zona ASC, pos_y ASC, pos_x ASC, codigo_puesto ASC"
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query('SELECT id_puesto, codigo_puesto, nombre_puesto, zona FROM puesto_taller')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_puesto']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function contarGalponActivos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $cnt = (int) $pdo->query("SELECT COUNT(*) FROM puesto_taller WHERE zona = 'Galpon' AND eliminado_en IS NULL AND estado_fisico <> 'Inactivo'")->fetchColumn();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => ['total' => $cnt]];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, 'Puesto');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function bloquearDisponible(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id AND eliminado_en IS NULL LIMIT 1 FOR UPDATE');
        $stmt->execute([':id' => $this->idPuesto]);
        $puesto = $stmt->fetch();
        $this->DestruirConexion();
        if (!$puesto) {
            throw new RuntimeException('El puesto seleccionado no existe.');
        }
        if ($puesto['estado_fisico'] !== 'Disponible') {
            throw new RuntimeException("El puesto {$puesto['codigo_puesto']} está en {$puesto['estado_fisico']} y no puede recibir vehículos.");
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $puesto];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'puesto_taller', 'codigo_puesto', $this->codigoPuesto, 'id_puesto', '',
                "Ya existe un puesto con el código {$this->codigoPuesto}.", null, false
            );

            $id = self::generarId('PUES');
            $pdo->prepare(
                'INSERT INTO puesto_taller (id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y, estado_fisico)
                 VALUES (:id, :cod, :nom, :zona, :esp, :x, :y, :est)'
            )->execute([
                ':id'   => $id,
                ':cod'  => $this->codigoPuesto,
                ':nom'  => $this->nombrePuesto,
                ':zona' => $this->zona,
                ':esp'  => $this->especialidadSugerida ?: 'General',
                ':x'    => $this->posX,
                ':y'    => $this->posY,
                ':est'  => $this->estadoFisico,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $id, 'Puesto');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => "Puesto {$this->codigoPuesto} creado.", 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, 'Puesto');
            $this->asegurarValorUnicoTabla(
                $pdo, 'puesto_taller', 'codigo_puesto', $this->codigoPuesto, 'id_puesto', $this->idPuesto,
                "Ya existe otro puesto con el código {$this->codigoPuesto}.", null, false
            );

            $pdo->prepare(
                'UPDATE puesto_taller
                 SET codigo_puesto = :cod, nombre_puesto = :nom, zona = :zona, especialidad_sugerida = :esp, pos_x = :x, pos_y = :y, estado_fisico = :est
                 WHERE id_puesto = :id AND eliminado_en IS NULL'
            )->execute([
                ':id'   => $this->idPuesto,
                ':cod'  => $this->codigoPuesto,
                ':nom'  => $this->nombrePuesto,
                ':zona' => $this->zona,
                ':esp'  => $this->especialidadSugerida ?: 'General',
                ':x'    => $this->posX,
                ':y'    => $this->posY,
                ':est'  => $this->estadoFisico,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, 'Puesto');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => "Puesto {$this->codigoPuesto} actualizado.", 'data' => $row];
        });
    }

    private function cambiarEstadoFisico(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, 'Puesto');
            $pdo->prepare('UPDATE puesto_taller SET estado_fisico = :est WHERE id_puesto = :id AND eliminado_en IS NULL')
                ->execute([':est' => $this->estadoFisico, ':id' => $this->idPuesto]);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => "Estado del puesto cambiado a {$this->estadoFisico}."];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, 'Puesto');
            $this->marcarEliminacionLogicaTabla($pdo, 'puesto_taller', 'id_puesto', $this->idPuesto, false);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Puesto enviado a la papelera.', 'data' => ['id_puesto' => $this->idPuesto]];
        });
    }
}
