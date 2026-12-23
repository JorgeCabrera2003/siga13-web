<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Supertipo Persona — dueño exclusivo de siga13_sistema.persona (SRP).
 * Centraliza cédula/RIF, nombre completo y número telefónico para evitar redundancias
 * entre trabajadores y clientes.
 */
final class Persona extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idPersona = '';
    private string $cedulaRif = '';
    private string $nombreCompleto = '';
    private ?string $telefono = null;
    private int $soloGuardarSiVieneTelefono = 0;

    public function setIdPersona(string $val): void
    {
        $this->idPersona = $this->validarPatron($val, 'id', 'Persona');
    }

    public function setCedulaRif(string $val): void
    {
        $this->cedulaRif = $this->normalizarCedulaRif($val, '', 'Cédula / RIF');
    }

    public function setNombreCompleto(string $val): void
    {
        $cap = $this->capitalizarTexto($val, true);
        $this->nombreCompleto = $this->validarPatron($cap, 'nombre_objeto', 'Nombre o razón social');
    }

    public function setTelefono(?string $val): void
    {
        $clean = trim((string) ($val ?? ''));
        if ($clean === '') {
            $this->telefono = null;
            return;
        }
        $this->telefono = $this->validarPatron($clean, 'telefono', 'Número telefónico', false);
    }

    public function setSoloGuardarSiVieneTelefono(int $val): void
    {
        $this->soloGuardarSiVieneTelefono = $val === 1 ? 1 : 0;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'             => $this->listar(),
            'obtener'            => $this->obtenerPorId(),
            'buscar_por_cedula'  => $this->buscarPorCedula(),
            'buscar_termino'     => $this->buscarTermino($peticion),
            'mapa_todos'         => $this->mapaTodos(),
            'guardar_por_cedula' => $this->guardarPorCedula(),
            'registrar'          => $this->registrar(),
            'modificar'          => $this->modificar(),
            'actualizar_nombre'  => $this->actualizarNombre(),
            default              => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_persona, cedula_rif, nombre_completo, telefono, creado_en
             FROM persona
             WHERE eliminado_en IS NULL
             ORDER BY nombre_completo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    /**
     * Búsqueda acotada por nombre o cédula/RIF para selects perezosos (Lazy Select).
     *
     * @return array<string, mixed>
     */
    private function buscarTermino(array $peticion): array
    {
        $q = trim((string) ($peticion['q'] ?? ''));
        $limit = max(1, min(100, (int) ($peticion['limit'] ?? 40)));

        $pdo = $this->LlamarConexion('system');
        if ($q === '') {
            $stmt = $pdo->prepare(
                'SELECT id_persona, cedula_rif, nombre_completo, telefono
                 FROM persona
                 WHERE eliminado_en IS NULL
                 ORDER BY nombre_completo ASC
                 LIMIT :lim'
            );
        } else {
            $stmt = $pdo->prepare(
                'SELECT id_persona, cedula_rif, nombre_completo, telefono
                 FROM persona
                 WHERE eliminado_en IS NULL
                   AND (nombre_completo LIKE :q1 OR cedula_rif LIKE :q2)
                 ORDER BY nombre_completo ASC
                 LIMIT :lim'
            );
            $like = '%' . $q . '%';
            $stmt->bindValue(':q1', $like, PDO::PARAM_STR);
            $stmt->bindValue(':q2', $like, PDO::PARAM_STR);
        }
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function buscarPorCedula(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_persona, cedula_rif, nombre_completo, telefono, eliminado_en
             FROM persona
             WHERE UPPER(cedula_rif) = UPPER(:ced)
             LIMIT 1'
        );
        $stmt->execute([':ced' => $this->cedulaRif]);
        $row = $stmt->fetch() ?: null;
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_persona, cedula_rif, nombre_completo, telefono, eliminado_en
             FROM persona'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_persona']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    /**
     * Busca por cédula/RIF; si ya existe (ej. empleado que también viene como cliente o viceversa),
     * la reactiva si estaba en papelera, actualiza sus datos de contacto sin duplicar identidad,
     * o registra una Persona nueva.
     */
    private function guardarPorCedula(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $stmt = $pdo->prepare(
                'SELECT id_persona, telefono, eliminado_en
                 FROM persona
                 WHERE UPPER(cedula_rif) = UPPER(:ced)
                 LIMIT 1'
            );
            $stmt->execute([':ced' => $this->cedulaRif]);
            $existe = $stmt->fetch();

            if ($existe) {
                $this->idPersona = (string) $existe['id_persona'];
                $telFinal = $this->telefono ?? ($this->soloGuardarSiVieneTelefono === 1 ? ($existe['telefono'] ?? null) : null);

                $pdo->prepare(
                    'UPDATE persona
                     SET cedula_rif = :ced, nombre_completo = :nom, telefono = :tel,
                         eliminado_en = NULL, eliminado_por = NULL
                     WHERE id_persona = :id'
                )->execute([
                    ':ced' => $this->cedulaRif,
                    ':nom' => $this->nombreCompleto,
                    ':tel' => $telFinal,
                    ':id'  => $this->idPersona,
                ]);

                $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
                return ['ok' => true, 'resultado' => 200, 'data' => $row];
            }

            $this->idPersona = self::generarIdPorEntidad('persona');
            $pdo->prepare(
                'INSERT INTO persona (id_persona, cedula_rif, nombre_completo, telefono)
                 VALUES (:id, :ced, :nom, :tel)'
            )->execute([
                ':id'  => $this->idPersona,
                ':ced' => $this->cedulaRif,
                ':nom' => $this->nombreCompleto,
                ':tel' => $this->telefono,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            return ['ok' => true, 'resultado' => 201, 'data' => $row];
        });
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->asegurarValorUnicoTabla(
                $pdo, 'persona', 'cedula_rif', $this->cedulaRif, 'id_persona', '',
                'Ya existe una persona registrada con esa cédula / RIF.',
                'Esa cédula / RIF pertenece a un registro en Papelera.'
            );

            $this->idPersona = self::generarIdPorEntidad('persona');
            $pdo->prepare(
                'INSERT INTO persona (id_persona, cedula_rif, nombre_completo, telefono)
                 VALUES (:id, :ced, :nom, :tel)'
            )->execute([
                ':id'  => $this->idPersona,
                ':ced' => $this->cedulaRif,
                ':nom' => $this->nombreCompleto,
                ':tel' => $this->telefono,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            return ['ok' => true, 'resultado' => 201, 'mensaje' => 'Persona registrada correctamente.', 'data' => $row];
        });
    }

    private function modificar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $actual = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            $this->asegurarValorUnicoTabla(
                $pdo, 'persona', 'cedula_rif', $this->cedulaRif, 'id_persona', $this->idPersona,
                'Ya existe otra persona registrada con esa cédula / RIF.',
                'Esa cédula / RIF pertenece a un registro en Papelera.'
            );

            $telFinal = ($this->telefono === null && $this->soloGuardarSiVieneTelefono === 1)
                ? ($actual['telefono'] ?? null)
                : $this->telefono;

            $pdo->prepare(
                'UPDATE persona
                 SET cedula_rif = :ced, nombre_completo = :nom, telefono = :tel
                 WHERE id_persona = :id'
            )->execute([
                ':ced' => $this->cedulaRif,
                ':nom' => $this->nombreCompleto,
                ':tel' => $telFinal,
                ':id'  => $this->idPersona,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Datos personales actualizados.', 'data' => $row];
        });
    }

    private function actualizarNombre(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            $pdo->prepare('UPDATE persona SET nombre_completo = :nom WHERE id_persona = :id')
                ->execute([':nom' => $this->nombreCompleto, ':id' => $this->idPersona]);
            $row = $this->buscarRegistroTabla($pdo, 'persona', 'id_persona', $this->idPersona, 'Persona');
            return ['ok' => true, 'resultado' => 200, 'data' => $row];
        });
    }
}
