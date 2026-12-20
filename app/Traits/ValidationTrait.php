<?php

declare(strict_types=1);

namespace App\Traits;

use InvalidArgumentException;
use PDO;

/**
 * Validaciones centralizadas (DRY): regex, límites de longitud y verificación de existencia en BD.
 */
trait ValidationTrait
{
    private const PATRONES = [
        'id'            => '/^[A-Za-z0-9\-]{3,35}$/',
        'usuario'       => '/^[0-9a-zA-Z_@.]{3,80}$/',
        'password'      => '/^.{6,100}$/',
        'nombre_objeto' => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,()\/]{3,80}$/u',
        'descripcion'   => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,():;\/]{0,180}$/u',
        'tipo_cat'      => '/^(repuesto|consumible)$/',
    ];

    protected function limpiarTexto(?string $valor): string
    {
        return trim((string) $valor);
    }

    protected function validarPatron(string $valor, string $patronKey, string $campo, bool $requerido = true): string
    {
        $valor = $this->limpiarTexto($valor);
        if ($valor === '') {
            if ($requerido) {
                throw new InvalidArgumentException("El campo '{$campo}' es obligatorio.");
            }
            return '';
        }
        $regex = self::PATRONES[$patronKey] ?? null;
        if ($regex === null || !preg_match($regex, $valor)) {
            throw new InvalidArgumentException("El campo '{$campo}' no cumple con el formato o longitud permitida.");
        }
        return $valor;
    }

    /**
     * Verifica mediante SELECT que el registro exista en la tabla antes de operar sobre él.
     */
    protected function assertRecordExists(PDO $pdo, string $table, string $column, string $value, string $label = 'Registro'): array
    {
        $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE `{$column}` = :val LIMIT 1");
        $stmt->execute([':val' => $value]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new InvalidArgumentException("{$label} no encontrado en la base de datos.");
        }
        return $row;
    }

    /**
     * Verifica mediante SELECT que no exista duplicado en un campo único.
     */
    protected function assertUnique(PDO $pdo, string $table, string $column, string $value, ?string $excludePkCol = null, ?string $excludePkVal = null, string $label = 'Registro'): void
    {
        if ($excludePkCol !== null && $excludePkVal !== null) {
            $stmt = $pdo->prepare("SELECT 1 FROM `{$table}` WHERE `{$column}` = :val AND `{$excludePkCol}` <> :ex LIMIT 1");
            $stmt->execute([':val' => $value, ':ex' => $excludePkVal]);
        } else {
            $stmt = $pdo->prepare("SELECT 1 FROM `{$table}` WHERE `{$column}` = :val LIMIT 1");
            $stmt->execute([':val' => $value]);
        }
        if ($stmt->fetchColumn()) {
            throw new InvalidArgumentException("Ya existe un {$label} con el mismo valor '{$value}'.");
        }
    }
}
