<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use PDO;

/**
 * Modelo dueño exclusivo de la tabla siga13_sistema.recepcion_evidencia (SRP).
 */
final class RecepcionEvidencia extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idEvidencia = '';
    private string $idRecepcion = '';
    private string $idImagen = '';
    private string $zonaVehiculo = 'General';
    private string $notaFoto = '';

    public function setIdEvidencia(string $val): void { $this->idEvidencia = $this->validarPatron($val, 'id', 'Evidencia'); }
    public function setIdRecepcion(string $val): void { $this->idRecepcion = $this->validarPatron($val, 'id', 'Ficha de recepción'); }
    public function setIdImagen(string $val): void { $this->idImagen = $this->validarPatron($val, 'id', 'Imagen'); }

    public function setZonaVehiculo(string $val): void
    {
        $clean = $this->limpiarTexto(strip_tags($val));
        $this->zonaVehiculo = $clean !== '' ? mb_substr($clean, 0, 60) : 'General';
    }

    public function setNotaFoto(string $val): void
    {
        $this->notaFoto = mb_substr($this->limpiarTexto(strip_tags($val)), 0, 140);
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar_por_recepcion' => $this->listarPorRecepcion(),
            'mapa_conteos'         => $this->mapaConteos(),
            'mapa_resumen'         => $this->mapaResumen(),
            'registrar'            => $this->registrar(),
            'eliminar'             => $this->eliminar(),
            default                => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarPorRecepcion(): array
    {
        $pdo = $this->LlamarConexion('system');
        $stmt = $pdo->prepare(
            'SELECT id_evidencia, id_recepcion, id_imagen, zona_vehiculo, nota_foto, creado_en
             FROM recepcion_evidencia
             WHERE id_recepcion = :rec
             ORDER BY creado_en ASC'
        );
        $stmt->execute([':rec' => $this->idRecepcion]);
        $rows = $stmt->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaConteos(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_recepcion, COUNT(*) AS total
             FROM recepcion_evidencia
             GROUP BY id_recepcion'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_recepcion']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    /**
     * Resumen por recepción: total de fotos e imagen portada (primera subida).
     *
     * @return array<string, mixed>
     */
    private function mapaResumen(): array
    {
        $pdo = $this->LlamarConexion('system');
        $rows = $pdo->query(
            'SELECT id_recepcion, id_imagen
             FROM recepcion_evidencia
             ORDER BY creado_en ASC'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $idRec = (string) $r['id_recepcion'];
            if (!isset($map[$idRec])) {
                $map[$idRec] = [
                    'total'             => 0,
                    'id_imagen_portada' => (string) $r['id_imagen'],
                ];
            }
            $map[$idRec]['total']++;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function registrar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->idEvidencia = self::generarId('REVE');
            $pdo->prepare(
                'INSERT INTO recepcion_evidencia (id_evidencia, id_recepcion, id_imagen, zona_vehiculo, nota_foto)
                 VALUES (:id, :rec, :img, :zona, :nota)'
            )->execute([
                ':id'   => $this->idEvidencia,
                ':rec'  => $this->idRecepcion,
                ':img'  => $this->idImagen,
                ':zona' => $this->zonaVehiculo,
                ':nota' => $this->notaFoto !== '' ? $this->notaFoto : null,
            ]);

            $row = $this->buscarRegistroTabla($pdo, 'recepcion_evidencia', 'id_evidencia', $this->idEvidencia, 'Evidencia fotográfica', false);
            return ['ok' => true, 'resultado' => 201, 'data' => $row];
        });
    }

    private function eliminar(): array
    {
        return $this->conTransaccion('system', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'recepcion_evidencia', 'id_evidencia', $this->idEvidencia, 'Evidencia fotográfica', false);
            $pdo->prepare('DELETE FROM recepcion_evidencia WHERE id_evidencia = :id')
                ->execute([':id' => $this->idEvidencia]);
            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Foto desvinculada de la recepción.'];
        });
    }
}
