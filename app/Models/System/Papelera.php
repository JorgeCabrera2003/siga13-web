<?php

declare(strict_types=1);

namespace App\Models\System;

use App\Core\Database;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

/**
 * Modelo centralizado de Papelera de Reciclaje (Eliminación Lógica / Soft Delete).
 */
final class Papelera extends Database
{
    use ValidationTrait;

    private const ENTIDADES = [
        'categoria_repuesto' => [
            'etiqueta' => 'Grupos de Repuestos',
            'pk'       => 'id_categoria',
            'nombre'   => 'nombre_categoria',
            'detalle'  => 'COALESCE(descripcion, tipo)',
        ],
    ];

    private string $entidad = '';
    private string $idRegistro = '';

    public function setEntidad(string $val): void
    {
        $val = trim($val);
        if (!isset(self::ENTIDADES[$val])) {
            throw new InvalidArgumentException('Tipo de elemento no válido en la papelera.');
        }
        $this->entidad = $val;
    }

    public function setIdRegistro(string $val): void
    {
        $this->idRegistro = $this->validarPatron($val, 'id', 'Identificador del elemento');
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'              => $this->listar(),
            'restaurar'           => $this->restaurar(),
            'eliminar_definitivo' => $this->eliminarDefinitivo(),
            default               => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('system');
        $items = [];

        foreach (self::ENTIDADES as $tabla => $cfg) {
            $sql = "SELECT '{$tabla}' AS entidad,
                           '{$cfg['etiqueta']}' AS modulo_nombre,
                           `{$cfg['pk']}` AS id_registro,
                           `{$cfg['nombre']}` AS nombre_elemento,
                           {$cfg['detalle']} AS detalle_elemento,
                           eliminado_por,
                           eliminado_en
                    FROM `{$tabla}`
                    WHERE eliminado_en IS NOT NULL
                    ORDER BY eliminado_en DESC";
            foreach ($pdo->query($sql)->fetchAll() as $row) {
                $items[] = $row;
            }
        }

        usort($items, static fn(array $a, array $b): int => strcmp((string) $b['eliminado_en'], (string) $a['eliminado_en']));
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $items];
    }

    private function restaurar(): array
    {
        $cfg = self::ENTIDADES[$this->entidad];
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarEnPapelera($pdo, $this->entidad, $cfg['pk'], $this->idRegistro);

        $pdo->prepare(
            "UPDATE `{$this->entidad}` SET eliminado_en = NULL, eliminado_por = NULL, estado = 1 WHERE `{$cfg['pk']}` = :id"
        )->execute([':id' => $this->idRegistro]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Se restauró \"{$row[$cfg['nombre']]}\" correctamente.",
            'data'      => ['entidad' => $this->entidad, 'id_registro' => $this->idRegistro],
        ];
    }

    private function eliminarDefinitivo(): array
    {
        $cfg = self::ENTIDADES[$this->entidad];
        $pdo = $this->LlamarConexion('system');
        $row = $this->buscarEnPapelera($pdo, $this->entidad, $cfg['pk'], $this->idRegistro);

        try {
            $pdo->prepare("DELETE FROM `{$this->entidad}` WHERE `{$cfg['pk']}` = :id AND eliminado_en IS NOT NULL")
                ->execute([':id' => $this->idRegistro]);
        } catch (\Throwable $e) {
            $this->DestruirConexion();
            throw new InvalidArgumentException("No se puede borrar definitivamente \"{$row[$cfg['nombre']]}\" porque tiene movimientos históricos vinculados.");
        }

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Se borró definitivamente \"{$row[$cfg['nombre']]}\".",
            'data'      => ['entidad' => $this->entidad, 'id_registro' => $this->idRegistro],
        ];
    }

    private function buscarEnPapelera(PDO $pdo, string $tabla, string $pk, string $id): array
    {
        $stmt = $pdo->prepare("SELECT * FROM `{$tabla}` WHERE `{$pk}` = :id AND eliminado_en IS NOT NULL LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new InvalidArgumentException('El elemento ya no se encuentra en la papelera.');
        }
        return $row;
    }
}
