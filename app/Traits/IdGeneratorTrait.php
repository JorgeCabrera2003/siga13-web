<?php

declare(strict_types=1);

namespace App\Traits;

/**
 * Trait para generación dinámica de identificadores con nomenclatura sin AUTO_INCREMENT.
 * Formato: PREFIJO + CLAVE + FECHA (YmdHis) + MILISEGUNDOS (4 dígitos).
 */
trait IdGeneratorTrait
{
    public static function generarId(string $prefijo, ?string $clave = null, int $contador = 0): string
    {
        return generarIdNomenclatura($prefijo, $clave, $contador);
    }

    public static function obtenerPrefijoEntidad(string $entidad): string
    {
        return resolverPrefijoEntidad($entidad);
    }

    public static function generarIdPorEntidad(string $entidad, ?string $clave = null, int $contador = 0): string
    {
        return generarIdEntidad($entidad, $clave, $contador);
    }

    public static function descomponerId(string $id): ?array
    {
        return descomponerIdNomenclatura($id);
    }
}
