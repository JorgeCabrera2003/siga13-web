<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.modulo (SRP).
 */
final class Modulo extends Database
{
    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'           => $this->listarActivos(),
            'mapa_por_ids'     => $this->mapaPorIds(),
            'mapa_por_codigos' => $this->mapaPorCodigos(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listarActivos(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_modulo, codigo_modulo, nombre_modulo, ruta, orden
             FROM modulo WHERE estado = 1 ORDER BY orden ASC, nombre_modulo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaPorIds(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query('SELECT id_modulo, codigo_modulo, nombre_modulo, ruta, estado FROM modulo')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_modulo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function mapaPorCodigos(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query('SELECT id_modulo, codigo_modulo, nombre_modulo FROM modulo WHERE estado = 1 ORDER BY orden ASC')->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['codigo_modulo']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }
}
