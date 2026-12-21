<?php

declare(strict_types=1);

use App\Core\Database;

/**
 * Helpers HTTP, sesión, autorización, vistas configurables, bitácora y despacho transaccional.
 */

function iniciarSesionSegura(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function usuarioActual(): ?array
{
    iniciarSesionSegura();
    return $_SESSION['user'] ?? null;
}

function estaAutenticado(): bool
{
    $user = usuarioActual();
    return !empty($user['id_usuario']);
}

function destruirSesionSegura(): void
{
    iniciarSesionSegura();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function isAjaxRequest(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function isPostRequest(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Valida que las peticiones operativas (?peticion=...) o verbos no estándar usen POST (405 Method Not Allowed).
 */
function exigirMetodoApiPost(): void
{
    $metodo = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    if (!in_array($metodo, ['GET', 'POST', 'HEAD'], true)) {
        header('Allow: GET, POST');
        jsonError("Método HTTP {$metodo} no permitido en este módulo. Usa POST.", 405);
    }
    if ($metodo === 'GET' && isset($_GET['peticion'])) {
        header('Allow: POST');
        jsonError('Las operaciones sobre datos requieren el método POST.', 405);
    }
}

function inputPost(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function inputPostInt(string $key, int $default = 0): int
{
    return isset($_POST[$key]) ? (int) $_POST[$key] : $default;
}

function inputRequest(string $key, string $default = ''): string
{
    return trim((string) ($_REQUEST[$key] ?? $default));
}

function jsonResponse(array $payload, int $status = 200): never
{
    if (ob_get_length()) {
        ob_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(string $mensaje, int $status = 400, array $extra = []): never
{
    jsonResponse(array_merge(['ok' => false, 'resultado' => $status, 'mensaje' => $mensaje], $extra), $status);
}

function redirectTo(string $page, array $params = []): never
{
    header('Location: ' . pageUrl($page, $params));
    exit;
}

/**
 * Carga y renderiza una vista de resources/views/ de forma configurable.
 * Ejemplo: renderView('auxiliares/categorias', ['activePage' => 'CategoriaRepuesto', 'pageTitle' => 'Grupos']);
 */
function renderView(string $vista, array $data = [], int $status = 200): never
{
    $relativa = str_replace(['/', '\\'], DS, trim($vista, '/\\'));
    $ruta = BASE_PATH . DS . 'resources' . DS . 'views' . DS . $relativa . '.php';

    if (!file_exists($ruta)) {
        http_response_code(500);
        echo 'Vista no encontrada: ' . e($vista);
        exit;
    }

    http_response_code($status);
    $GLOBALS['__s13_view_context'] = $data;
    if ($data !== []) {
        extract($data, EXTR_SKIP);
    }

    require $ruta;
    exit;
}

/**
 * Renderiza un bloque o parcial reutilizable de resources/views/ sin detener la ejecución.
 * Hereda el contexto compartido de renderView() salvo que se sobrescriba en $data.
 * Ejemplo: renderBlock('partials/crud_card_header', ['titulo' => '...', 'puedeCrear' => true]);
 */
function renderBlock(string $bloque, array $data = []): void
{
    $relativa = str_replace(['/', '\\'], DS, trim($bloque, '/\\'));
    $ruta = BASE_PATH . DS . 'resources' . DS . 'views' . DS . $relativa . '.php';

    if (!file_exists($ruta)) {
        echo '<!-- Bloque no encontrado: ' . e($bloque) . ' -->';
        return;
    }

    $shared = is_array($GLOBALS['__s13_view_context'] ?? null) ? $GLOBALS['__s13_view_context'] : [];
    $merged = array_merge($shared, $data);
    if ($merged !== []) {
        extract($merged, EXTR_SKIP);
    }

    require $ruta;
}

/**
 * Renderiza un modal desacoplado ubicado en resources/views/modals/.
 * Ejemplo: renderModal('auxiliares/categoria', ['titulo' => 'Agregar Grupo']);
 */
function renderModal(string $modal, array $data = []): void
{
    renderBlock('modals/' . ltrim(str_replace('\\', '/', $modal), '/'), $data);
}

function abortError(int $status = 404, string $mensaje = 'Recurso no encontrado.'): never
{
    if (isAjaxRequest()) {
        jsonError($mensaje, $status);
    }
    $vistaError = BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'errors' . DS . $status . '.php';
    $vista = file_exists($vistaError) ? "errors/{$status}" : 'errors/404';
    renderView($vista, ['errorMessage' => $mensaje, 'errorCode' => $status], $status);
}

function verificarSesion(): void
{
    exigirMetodoApiPost();
    if (estaAutenticado()) {
        return;
    }
    if (isAjaxRequest() || isPostRequest()) {
        jsonError('Sesión expirada o no autenticada. Inicia sesión nuevamente.', 401);
    }
    redirectTo('Login');
}

function tienePermiso(string $codigoModulo, string $accion = 'puede_ver'): bool
{
    $user = usuarioActual();
    if (!$user || empty($user['id_rol'])) {
        return false;
    }

    if (!isset($user['permisos'][$codigoModulo])) {
        try {
            $pdo = Database::getConnection('security');
            $stmt = $pdo->prepare(
                'SELECT m.codigo_modulo, m.nombre_modulo, m.ruta, p.puede_ver, p.puede_crear, p.puede_editar, p.puede_eliminar
                 FROM permiso p INNER JOIN modulo m ON m.id_modulo = p.id_modulo
                 WHERE p.id_rol = :rol AND m.codigo_modulo = :cod AND m.estado = 1 LIMIT 1'
            );
            $stmt->execute([':rol' => $user['id_rol'], ':cod' => $codigoModulo]);
            $p = $stmt->fetch();
            $_SESSION['user']['permisos'][$codigoModulo] = $p ? [
                'nombre'         => $p['nombre_modulo'],
                'ruta'           => $p['ruta'],
                'puede_ver'      => (int) $p['puede_ver'],
                'puede_crear'    => (int) $p['puede_crear'],
                'puede_editar'   => (int) $p['puede_editar'],
                'puede_eliminar' => (int) $p['puede_eliminar'],
            ] : ['puede_ver' => 0, 'puede_crear' => 0, 'puede_editar' => 0, 'puede_eliminar' => 0];
        } catch (Throwable) {
            return false;
        }
    }

    return !empty($_SESSION['user']['permisos'][$codigoModulo][$accion]);
}

function requerirPermiso(string $codigoModulo, string $accion = 'puede_ver', ?string $mensaje = null): void
{
    if (tienePermiso($codigoModulo, $accion)) {
        return;
    }
    abortError(403, $mensaje ?? 'No tienes permiso para acceder a este módulo.');
}

function verificarPermisoPeticion(
    string $codigoModulo,
    string $peticion,
    array $mapaPermisos = [
        'registrar' => 'puede_crear',
        'modificar' => 'puede_editar',
        'eliminar'  => 'puede_eliminar',
    ]
): void {
    $permisoRequerido = $mapaPermisos[$peticion] ?? null;
    if ($permisoRequerido !== null && !tienePermiso($codigoModulo, $permisoRequerido)) {
        jsonError("No tienes permiso para {$peticion} en este módulo.", 403);
    }
}

function registrarBitacora(
    string $codigoModulo,
    string $accion,
    string $tablaAfectada,
    ?string $idRegistro = null,
    ?array $detalle = null,
    ?string $codigoTransaccion = null
): void {
    try {
        $user = usuarioActual();
        $idUsuario = $user['id_usuario'] ?? null;
        if (!$idUsuario) {
            return;
        }

        Database::ejecutarEnTransaccion('security', function (PDO $secPdo) use (
            $idUsuario,
            $codigoModulo,
            $codigoTransaccion,
            $tablaAfectada,
            $idRegistro,
            $accion,
            $detalle
        ): void {
            $modStmt = $secPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :cod LIMIT 1');
            $modStmt->execute([':cod' => $codigoModulo]);
            $idModulo = $modStmt->fetchColumn();
            if (!$idModulo) {
                return;
            }

            $secPdo->prepare(
                'INSERT INTO bitacora (id_bitacora, id_usuario, id_modulo, codigo_transaccion, tabla_afectada, id_registro, accion, detalle_json, ip_origen)
                 VALUES (:id, :usu, :mod, :cod_tx, :tabla, :reg, :acc, :det, :ip)'
            )->execute([
                ':id'     => generarIdNomenclatura('BITA'),
                ':usu'    => $idUsuario,
                ':mod'    => $idModulo,
                ':cod_tx' => $codigoTransaccion,
                ':tabla'  => $tablaAfectada,
                ':reg'    => $idRegistro,
                ':acc'    => strtoupper($accion),
                ':det'    => $detalle !== null ? json_encode($detalle, JSON_UNESCAPED_UNICODE) : null,
                ':ip'     => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ]);
        });
    } catch (Throwable $e) {
        error_log('[SIGA13 Bitacora] ' . $e->getMessage());
    }
}

function mensajeErrorSeguro(Throwable $e): string
{
    if ($e instanceof PDOException || str_contains($e->getMessage(), 'SQLSTATE[')) {
        error_log('[SIGA13 SQL] ' . $e->getMessage());
        return 'Error interno al procesar los datos. Intenta nuevamente o contacta al administrador.';
    }
    return $e->getMessage();
}

/**
 * Verifica si un texto contiene al menos una subcadena de la lista (case-insensitive).
 *
 * @param string[] $agujas
 */
function contieneAlguna(string $texto, array $agujas): bool
{
    foreach ($agujas as $aguja) {
        if (str_contains($texto, $aguja)) {
            return true;
        }
    }
    return false;
}

/**
 * Resuelve el código de estado HTTP semántico (400/401/403/404/409/422/500) según la excepción.
 */
function resolverCodigoHttpError(Throwable $e, int $fallback = 422): int
{
    if ($e instanceof PDOException || str_contains($e->getMessage(), 'SQLSTATE[')) {
        return 500;
    }

    $msg = mb_strtolower($e->getMessage());

    return match (true) {
        contieneAlguna($msg, ['credenciales', 'no autenticad', 'sesión expirada']) => 401,
        contieneAlguna($msg, ['inactiva', 'permiso']) => 403,
        contieneAlguna($msg, ['no encontrado', 'no encontrada', 'no existe', 'no se encontró']) => 404,
        contieneAlguna($msg, [
            'ya existe', 'ya pertenece', 'ya tiene', 'ya está ocupado', 'ya se encuentra',
            'ya fue cerrada', 'ya fue liberada', 'mientras tenga', 'protegida', 'protegido',
            'vinculada', 'dañado', 'no supera', 'saca primero', 'no puede recibir vehículos',
            'no puede desactivarse', 'no puedes suspender', 'no puedes enviar', 'modelos activos',
        ]) => 409,
        $e instanceof InvalidArgumentException => 422,
        default => $fallback,
    };
}

/**
 * Ejecuta Transaccion() sobre un modelo, registra bitácora si corresponde y responde JSON.
 *
 * @param array{modulo: string, tabla: string, pk?: string, acciones?: string[]}|null $bitacora
 */
function ejecutarTransaccion(object $model, string $peticion, ?array $bitacora = null): never
{
    try {
        $res = $model->Transaccion(['peticion' => $peticion]);

        if (!empty($res['ok']) && $bitacora !== null) {
            $accionesAuditables = $bitacora['acciones'] ?? ['registrar', 'modificar', 'eliminar'];
            if (in_array($peticion, $accionesAuditables, true)) {
                $pk = $bitacora['pk'] ?? null;
                $idReg = ($pk !== null ? ($res['data'][$pk] ?? inputPost($pk)) : null) ?: null;
                registrarBitacora(
                    $bitacora['modulo'],
                    $peticion,
                    $bitacora['tabla'],
                    $idReg !== null ? (string) $idReg : null,
                    $res['data'] ?? null,
                    $bitacora['codigo_tx'] ?? null
                );
            }
        }

        jsonResponse($res, (int) ($res['resultado'] ?? 200));
    } catch (Throwable $e) {
        jsonError(mensajeErrorSeguro($e), resolverCodigoHttpError($e));
    }
}
