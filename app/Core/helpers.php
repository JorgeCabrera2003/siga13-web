<?php

declare(strict_types=1);

/**
 * Helpers globales reutilizables (DRY / SOLID - Single Responsibility):
 * nomenclatura de IDs, expresiones regulares, validación, formato y utilidades de vista.
 */

function generarIdNomenclatura(string $prefijo, ?string $clave = null, int $contador = 0): string
{
    $prefijo = preg_replace('/[^A-Za-z0-9]/', '', $prefijo) ?? '';
    $prefijo = strtoupper(substr(trim($prefijo), 0, 5));

    $msRaw = number_format(microtime(true) * 1000, 0, '', '');
    $milisegundo = ((int) substr($msRaw, -4) + $contador) % 10000;
    $msStr = str_pad((string) $milisegundo, 4, '0', STR_PAD_LEFT);

    if ($clave === null || trim($clave) === '') {
        $clave = substr($msRaw, -5);
    } else {
        $clave = preg_replace('/[^A-Za-z0-9]/', '', $clave) ?? '';
        $clave = strtoupper(substr(trim($clave), 0, 5));
    }

    return $prefijo . $clave . date('YmdHis') . $msStr;
}

function resolverPrefijoEntidad(string $entidad): string
{
    static $mapa = null;
    if ($mapa === null) {
        $ruta = (defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2)) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'entities.php';
        $mapa = file_exists($ruta) ? (array) require $ruta : [];
    }

    $clave = strtolower(trim($entidad));
    if (isset($mapa[$clave])) {
        return (string) $mapa[$clave];
    }

    $limpia = preg_replace('/[^A-Za-z0-9]/', '', $clave) ?? '';
    $prefijo = strtoupper(substr($limpia, 0, 4));
    return str_pad($prefijo !== '' ? $prefijo : 'ENT', 3, 'X');
}

function generarIdEntidad(string $entidad, ?string $clave = null, int $contador = 0): string
{
    return generarIdNomenclatura(resolverPrefijoEntidad($entidad), $clave, $contador);
}

/**
 * Catálogo único de expresiones regulares del sistema (Single Source of Truth).
 *
 * @return array<string, string>
 */
function obtenerPatronesValidacion(): array
{
    return [
        'id'            => '/^[A-Za-z0-9\-]{3,35}$/',
        'usuario'       => '/^[0-9a-zA-Z_@.]{3,80}$/',
        'password'      => '/^.{6,100}$/',
        'nombre_objeto' => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,()\/]{3,80}$/u',
        'descripcion'   => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s\-.,():;\/]{0,180}$/u',
        'tipo_cat'      => '/^(repuesto|consumible)$/',
        'correo'        => '/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/',
        'telefono'      => '/^[0-9+\-\s()]{7,20}$/',
        'cedula_rif'    => '/^[VEJPGvejpg]\-?[0-9]{6,10}(\-[0-9])?$/',
        'placa'         => '/^[A-Z0-9\-]{5,10}$/i',
        'solo_numeros'  => '/^[0-9]+$/',
        'decimal'       => '/^[0-9]+(\.[0-9]{1,2})?$/',
    ];
}

function limpiarTexto(?string $valor): string
{
    return trim((string) $valor);
}

function esExpresionValida(string $valor, string $patronKey): bool
{
    $regex = obtenerPatronesValidacion()[$patronKey] ?? null;
    return $regex !== null && preg_match($regex, $valor) === 1;
}

function validarExpresion(string $valor, string $patronKey, string $campo, bool $requerido = true): string
{
    $valor = limpiarTexto($valor);
    if ($valor === '') {
        if ($requerido) {
            throw new InvalidArgumentException("El campo '{$campo}' es obligatorio.");
        }
        return '';
    }
    if (!esExpresionValida($valor, $patronKey)) {
        throw new InvalidArgumentException("El campo '{$campo}' no cumple con el formato o longitud permitida.");
    }
    return $valor;
}

function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function pageUrl(string $page, array $params = []): string
{
    $query = http_build_query(array_merge(['page' => $page], $params));
    return BASE_URL . '?' . $query;
}

function assetUrl(string $ruta): string
{
    return BASE_URL . 'assets/' . ltrim($ruta, '/');
}

function formatearFecha(?string $fecha, string $formato = 'd/m/Y H:i'): string
{
    if ($fecha === null || trim($fecha) === '') {
        return '—';
    }
    $ts = strtotime($fecha);
    return $ts === false ? $fecha : date($formato, $ts);
}

function formatearMoneda(float|int|string $monto, string $simbolo = '$'): string
{
    return $simbolo . ' ' . number_format((float) $monto, 2, '.', ',');
}
