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
    protected function limpiarTexto(?string $valor): string
    {
        return limpiarTexto($valor);
    }

    protected function capitalizarTexto(?string $valor, bool $forzarDesdeMinusculas = true): string
    {
        return capitalizarTexto($valor, $forzarDesdeMinusculas);
    }

    protected function validarPatron(string $valor, string $patronKey, string $campo, bool $requerido = true): string
    {
        return validarExpresion($valor, $patronKey, $campo, $requerido);
    }

    protected function normalizarCedulaRif(string $tipoOCompleto, string $numero = '', string $campo = 'Cédula / RIF'): string
    {
        return normalizarCedulaRif($tipoOCompleto, $numero, $campo);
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
