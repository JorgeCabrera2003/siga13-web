<?php

declare(strict_types=1);

/**
 * Helpers globales reutilizables (DRY / SOLID - Single Responsibility):
 * nomenclatura de IDs, expresiones regulares, validación, formato y utilidades de vista.
 */

function resolverTagUsuario(?string $clave = null): string
{
    if ($clave !== null && trim($clave) !== '') {
        $limpia = preg_replace('/[^A-Za-z0-9]/', '', $clave) ?? '';
        return str_pad(strtoupper(substr($limpia !== '' ? $limpia : 'USR', 0, 4)), 4, '0');
    }

    if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['user'])) {
        $fuente = (string) ($_SESSION['user']['username'] ?? $_SESSION['user']['id_usuario'] ?? 'USR');
        $limpia = preg_replace('/[^A-Za-z0-9]/', '', $fuente) ?? '';
        return str_pad(strtoupper(substr($limpia !== '' ? $limpia : 'USR', 0, 4)), 4, '0');
    }

    return 'SYS0';
}

/**
 * Nomenclatura trazable y anti-adivinanza (<= 33 caracteres, apta para VARCHAR(35)):
 * PREF-USR4-YYYYMMDDHHMMSS-MS4R4
 * - PREF: código de entidad (3-4 chars)
 * - USR4: código del usuario que registra (auto-detectado de sesión o SYS0 en CLI)
 * - YYYYMMDDHHMMSS: fecha y hora exacta al segundo
 * - MS4R4: 4 dígitos de milisegundos+contador + 4 hex criptográficos (random_bytes)
 */
function generarIdNomenclatura(string $prefijo, ?string $clave = null, int $contador = 0): string
{
    $prefijo = preg_replace('/[^A-Za-z0-9]/', '', $prefijo) ?? '';
    $prefijo = strtoupper(substr(trim($prefijo), 0, 4));
    if ($prefijo === '') {
        $prefijo = 'ENT';
    }

    $tagUsuario = resolverTagUsuario($clave);
    $msRaw = number_format(microtime(true) * 1000, 0, '', '');
    $milisegundo = ((int) substr($msRaw, -4) + $contador) % 10000;
    $msStr = str_pad((string) $milisegundo, 4, '0', STR_PAD_LEFT);
    $entropia = strtoupper(bin2hex(random_bytes(2)));

    return "{$prefijo}-{$tagUsuario}-" . date('YmdHis') . "-{$msStr}{$entropia}";
}

/**
 * Extrae metadatos de trazabilidad desde un ID generado con generarIdNomenclatura().
 *
 * @return array{prefijo:string, usuario_tag:string, fecha_hora:string, secuencia:string, entropia:string}|null
 */
function descomponerIdNomenclatura(string $id): ?array
{
    if (!preg_match('/^([A-Z0-9]{2,4})-([A-Z0-9]{4})-(\d{14})-(\d{4})([A-F0-9]{4})$/', $id, $m)) {
        return null;
    }

    return [
        'prefijo'     => $m[1],
        'usuario_tag' => $m[2],
        'fecha_hora'  => substr($m[3], 0, 4) . '-' . substr($m[3], 4, 2) . '-' . substr($m[3], 6, 2)
            . ' ' . substr($m[3], 8, 2) . ':' . substr($m[3], 10, 2) . ':' . substr($m[3], 12, 2),
        'secuencia'   => $m[4],
        'entropia'    => $m[5],
    ];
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
 * Catálogo único de expresiones regulares del sistema (Single Source of Truth DRY/SOLID).
 * Todas las expresiones son compatibles con PCRE (PHP) y RegExp (JS).
 *
 * @return array<string, string>
 */
function obtenerPatronesValidacion(): array
{
    return [
        'id'             => '/^[A-Za-z0-9-]{3,35}$/',
        'usuario'        => '/^[0-9a-zA-Z_@.]{3,80}$/',
        'nombre_usuario' => '/^[0-9a-zA-Z_]{4,25}$/',
        'password'       => '/^.{4,100}$/',
        'nombre_persona' => '/^[A-Za-zÁÉÍÓÚÜáéíóúüñÑçÇ\s\'.-]{3,80}$/u',
        'nombre_objeto'  => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s.,()\/-]{2,80}$/u',
        'marca_modelo'   => '/^[0-9A-Za-zÁÉÍÓÚÜáéíóúüñÑçÇ\s.\/-]{2,60}$/u',
        'descripcion'    => '/^[0-9a-zA-ZÁÉÍÓÚÜáéíóúüñÑçÇ\s.,():;\/-]{0,180}$/u',
        'tipo_cat'       => '/^(repuesto|consumible)$/',
        'correo'         => '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/',
        'telefono'       => '/^[0-9+\-\s()]{7,20}$/',
        'telefono_ve'    => '/^(?:04(?:12|14|16|22|24|26)|02[0-9]{2})-[0-9]{7}$/',
        'cedula_tipo'    => '/^[VEJPG]$/',
        'cedula_num'     => '/^[0-9]{6,10}(?:-[0-9])?$/',
        'cedula_rif'     => '/^[VEJPG]-[0-9]{6,10}(?:-[0-9])?$/i',
        'placa'          => '/^[A-Z0-9]{5,8}(?:-[A-Z0-9]{1,3})?$/i',
        'solo_numeros'   => '/^[0-9]+$/',
        'decimal'        => '/^[0-9]+(\.[0-9]{1,2})?$/',
    ];
}

function limpiarTexto(?string $valor): string
{
    return trim((string) (preg_replace('/\s+/u', ' ', trim((string) $valor)) ?? trim((string) $valor)));
}

/**
 * Capitaliza la primera letra de cada palabra (ej. "carlos pérez" -> "Carlos Pérez").
 */
function capitalizarTexto(?string $valor, bool $forzarDesdeMinusculas = true): string
{
    $limpio = limpiarTexto($valor);
    if ($limpio === '') {
        return '';
    }

    if ($forzarDesdeMinusculas) {
        return mb_convert_case($limpio, MB_CASE_TITLE, 'UTF-8');
    }

    $palabras = preg_split('/(\s+)/u', $limpio, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
    return implode('', array_map(static function (string $seg): string {
        if (trim($seg) === '') {
            return $seg;
        }
        $primera = mb_strtoupper(mb_substr($seg, 0, 1, 'UTF-8'), 'UTF-8');
        return $primera . mb_substr($seg, 1, null, 'UTF-8');
    }, $palabras));
}

function renderPatronesValidacionJs(): string
{
    $mapa = [];
    foreach (obtenerPatronesValidacion() as $clave => $pcre) {
        if (preg_match('/^\/(.*)\/([a-z]*)$/s', $pcre, $m)) {
            $mapa[$clave] = ['source' => $m[1], 'flags' => $m[2]];
        }
    }
    return '<script>window.SIGA13_PATTERNS = ' . json_encode($mapa, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';</script>';
}

function esExpresionValida(string $valor, string $patronKey): bool
{
    $regex = obtenerPatronesValidacion()[$patronKey] ?? null;
    return $regex !== null && preg_match($regex, $valor) === 1;
}

/**
 * Normaliza y valida Cédula/RIF conservando siempre su prefijo de nacionalidad/tipo (V-, E-, J-, G-, P-)
 * para diferenciar identidades con igual número (ej. V-12345678 vs E-12345678).
 */
function normalizarCedulaRif(string $tipoOCompleto, string $numero = '', string $campo = 'Cédula / RIF'): string
{
    $base = trim($numero) !== ''
        ? (trim($tipoOCompleto) . '-' . trim($numero))
        : trim($tipoOCompleto);
    $limpio = strtoupper((string) preg_replace('/\s+/', '', $base));
    return validarExpresion($limpio, 'cedula_rif', $campo);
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
    $limpia = ltrim($ruta, '/');
    $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);
    $archivo = $base . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $limpia);
    $ver = is_file($archivo) ? ('?v=' . filemtime($archivo)) : '';
    return BASE_URL . 'assets/' . $limpia . $ver;
}

/**
 * Genera un <script type="importmap"> con versionado filemtime para todos los módulos ES en public/assets/js/.
 */
function renderJsImportMap(): string
{
    $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);
    $jsRoot = $base . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js';
    if (!is_dir($jsRoot)) {
        return '';
    }

    $imports = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($jsRoot, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if ($file->isFile() && strtolower($file->getExtension()) === 'js') {
            $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($jsRoot) + 1));
            $plainUrl = BASE_URL . 'assets/js/' . $rel;
            $imports[$plainUrl] = $plainUrl . '?v=' . $file->getMTime();
        }
    }

    $json = json_encode(['imports' => $imports], JSON_UNESCAPED_SLASHES);
    return '<script type="importmap">' . $json . '</script>';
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

function hidratarClientePersona(array $c, array $persMapa): array
{
    $p = $persMapa[(string) ($c['id_persona'] ?? '')] ?? [];
    $c['cedula_rif'] = (string) ($p['cedula_rif'] ?? ($c['cedula_rif'] ?? ''));
    $c['nombre_completo'] = (string) ($p['nombre_completo'] ?? ($c['nombre_completo'] ?? 'Cliente'));
    $c['nombre_razon_social'] = $c['nombre_completo'];
    $c['telefono'] = $p['telefono'] ?? ($c['telefono'] ?? null);
    return $c;
}

function hidratarMapaClientes(array $cliMap, array $persMapa): array
{
    foreach ($cliMap as $k => $c) {
        $cliMap[$k] = hidratarClientePersona($c, $persMapa);
    }
    return $cliMap;
}

function hidratarTrabajadorCompleto(array $t, array $persMapa, array $cargosMapa = [], array $espsMapa = []): array
{
    $p = $persMapa[(string) ($t['id_persona'] ?? '')] ?? [];
    $c = !empty($t['id_cargo']) ? ($cargosMapa[(string) $t['id_cargo']] ?? []) : [];
    $e = !empty($t['id_especialidad']) ? ($espsMapa[(string) $t['id_especialidad']] ?? []) : [];

    $t['cedula_rif'] = (string) ($p['cedula_rif'] ?? ($t['cedula_rif'] ?? ''));
    $t['cedula'] = $t['cedula_rif'];
    $t['nombre_completo'] = (string) ($p['nombre_completo'] ?? ($t['nombre_completo'] ?? 'Empleado'));
    $t['telefono'] = $p['telefono'] ?? ($t['telefono'] ?? null);

    $t['nombre_cargo'] = (string) ($c['nombre_cargo'] ?? ($t['nombre_cargo'] ?? 'Personal'));
    $t['rol_oficial'] = $t['nombre_cargo'];
    $t['cargo_descripcion'] = (string) ($c['descripcion'] ?? '');
    $t['es_operativo_taller'] = (int) ($c['es_operativo_taller'] ?? 1);

    $t['nombre_especialidad'] = (string) ($e['nombre_especialidad'] ?? '');
    $t['especialidad_principal'] = $t['nombre_especialidad'];
    $t['especialidad_descripcion'] = (string) ($e['descripcion'] ?? '');
    return $t;
}

function hidratarMapaTrabajadores(array $trabMap, array $persMapa, array $cargosMapa = [], array $espsMapa = []): array
{
    foreach ($trabMap as $k => $t) {
        $trabMap[$k] = hidratarTrabajadorCompleto($t, $persMapa, $cargosMapa, $espsMapa);
    }
    return $trabMap;
}
