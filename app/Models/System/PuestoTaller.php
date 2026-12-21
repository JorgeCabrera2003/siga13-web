<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Módulo Auxiliar: Puestos del Galpón y Espera Frontal (puesto_taller).
 */
final class PuestoTaller extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idPuesto = '';
    private string $codigoPuesto = '';
    private string $nombrePuesto = '';
    private string $zona = 'Galpon';
    private string $especialidad = '';
    private int $posX = 1;
    private int $posY = 1;
    private string $estadoFisico = 'Disponible';

    public function setIdPuesto(string $val): void { $this->idPuesto = $this->validarPatron($val, 'id', 'ID de Puesto'); }

    public function setCodigoPuesto(string $val): void
    {
        $clean = strtoupper(trim($val));
        if (!preg_match('/^[A-Z0-9-]{2,15}$/', $clean)) {
            throw new InvalidArgumentException('El código del puesto debe tener 2 a 15 caracteres alfanuméricos (ej. B-09 o ESP-03).');
        }
        $this->codigoPuesto = $clean;
    }

    public function setNombrePuesto(string $val): void
    {
        $this->nombrePuesto = $this->validarPatron($val, 'nombre_objeto', 'Nombre del puesto');
    }

    public function setZona(string $val): void
    {
        if (!in_array($val, ['Galpon', 'Espera_Frente'], true)) {
            throw new InvalidArgumentException('La zona seleccionada no es válida.');
        }
        $this->zona = $val;
    }

    public function setEspecialidad(string $val): void
    {
        $this->especialidad = $this->validarPatron($val, 'descripcion', 'Especialidad sugerida', false);
    }

    public function setPosX(int $val): void { $this->posX = max(1, min(20, $val)); }
    public function setPosY(int $val): void { $this->posY = max(1, min(20, $val)); }

    public function setEstadoFisico(string $val): void
    {
        if (!in_array($val, ['Disponible', 'Mantenimiento', 'Inactivo'], true)) {
            throw new InvalidArgumentException('Estado físico no válido.');
        }
        $this->estadoFisico = $val;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'                => $this->listar(),
            'obtener'               => $this->obtenerPorId(),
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
            "SELECT p.id_puesto, p.codigo_puesto, p.nombre_puesto, p.zona, p.especialidad_sugerida, p.pos_x, p.pos_y, p.estado_fisico,
                    (SELECT COUNT(*) FROM orden_trabajo o WHERE o.id_puesto = p.id_puesto AND o.estado_orden NOT IN ('Entregada','Rechazada_Pagada')) AS vehiculos_activos
             FROM puesto_taller p
             WHERE p.eliminado_en IS NULL
             ORDER BY p.zona ASC, p.pos_y ASC, p.pos_x ASC, p.codigo_puesto ASC"
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idPuesto]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new InvalidArgumentException('Puesto no encontrado.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmtDup = $pdo->prepare('SELECT id_puesto FROM puesto_taller WHERE codigo_puesto = :cod LIMIT 1');
        $stmtDup->execute([':cod' => $this->codigoPuesto]);
        if ($stmtDup->fetch()) {
            $this->DestruirConexion();
            throw new InvalidArgumentException("Ya existe un puesto con el código {$this->codigoPuesto}.");
        }

        $id = self::generarId('PUES');
        $pdo->prepare(
            'INSERT INTO puesto_taller (id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y, estado_fisico)
             VALUES (:id, :cod, :nom, :zona, :esp, :x, :y, :est)'
        )->execute([
            ':id'   => $id,
            ':cod'  => $this->codigoPuesto,
            ':nom'  => $this->nombrePuesto,
            ':zona' => $this->zona,
            ':esp'  => $this->especialidad !== '' ? $this->especialidad : null,
            ':x'    => $this->posX,
            ':y'    => $this->posY,
            ':est'  => $this->estadoFisico,
        ]);

        $stmt = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 201, 'mensaje' => "Puesto {$this->codigoPuesto} creado correctamente.", 'data' => $row];
    }

    private function modificar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmtEx = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id AND eliminado_en IS NULL LIMIT 1');
        $stmtEx->execute([':id' => $this->idPuesto]);
        if (!$stmtEx->fetch()) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('Puesto no encontrado.');
        }

        $stmtDup = $pdo->prepare('SELECT id_puesto FROM puesto_taller WHERE codigo_puesto = :cod AND id_puesto <> :id LIMIT 1');
        $stmtDup->execute([':cod' => $this->codigoPuesto, ':id' => $this->idPuesto]);
        if ($stmtDup->fetch()) {
            $this->DestruirConexion();
            throw new InvalidArgumentException("El código {$this->codigoPuesto} ya pertenece a otro puesto.");
        }

        if ($this->estadoFisico !== 'Disponible' && $this->tieneVehiculoActivo($pdo, $this->idPuesto)) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('No puedes desactivar o poner en mantenimiento un puesto mientras tenga un vehículo adentro.');
        }

        $pdo->prepare(
            'UPDATE puesto_taller
             SET codigo_puesto = :cod, nombre_puesto = :nom, zona = :zona, especialidad_sugerida = :esp, pos_x = :x, pos_y = :y, estado_fisico = :est
             WHERE id_puesto = :id'
        )->execute([
            ':id'   => $this->idPuesto,
            ':cod'  => $this->codigoPuesto,
            ':nom'  => $this->nombrePuesto,
            ':zona' => $this->zona,
            ':esp'  => $this->especialidad !== '' ? $this->especialidad : null,
            ':x'    => $this->posX,
            ':y'    => $this->posY,
            ':est'  => $this->estadoFisico,
        ]);

        $stmt = $pdo->prepare('SELECT * FROM puesto_taller WHERE id_puesto = :id LIMIT 1');
        $stmt->execute([':id' => $this->idPuesto]);
        $row = $stmt->fetch();
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => "Puesto {$this->codigoPuesto} actualizado.", 'data' => $row];
    }

    private function cambiarEstadoFisico(): array
    {
        $pdo = $this->LlamarConexion('system');
        if ($this->estadoFisico !== 'Disponible' && $this->tieneVehiculoActivo($pdo, $this->idPuesto)) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('Saca primero el vehículo de esta bahía antes de ponerla en mantenimiento.');
        }

        $pdo->prepare('UPDATE puesto_taller SET estado_fisico = :est WHERE id_puesto = :id AND eliminado_en IS NULL')
            ->execute([':est' => $this->estadoFisico, ':id' => $this->idPuesto]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => "Estado del puesto cambiado a {$this->estadoFisico}."];
    }

    private function eliminar(): array
    {
        $pdo = $this->LlamarConexion('system');
        if ($this->tieneVehiculoActivo($pdo, $this->idPuesto)) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('Este puesto tiene un vehículo estacionado actualmente. Libéralo primero en Control de Bahías.');
        }

        $actor = $_SESSION['user']['id_usuario'] ?? null;
        $pdo->prepare('UPDATE puesto_taller SET eliminado_en = NOW(), eliminado_por = :actor WHERE id_puesto = :id AND eliminado_en IS NULL')
            ->execute([':actor' => $actor, ':id' => $this->idPuesto]);
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Puesto enviado a la papelera.', 'data' => ['id_puesto' => $this->idPuesto]];
    }

    private function tieneVehiculoActivo(PDO $pdo, string $idPuesto): bool
    {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM orden_trabajo
             WHERE id_puesto = :id AND estado_orden NOT IN ('Entregada','Rechazada_Pagada')"
        );
        $stmt->execute([':id' => $idPuesto]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
