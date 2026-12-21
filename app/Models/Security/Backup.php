<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use ZipArchive;

/**
 * Motor especializado de Respaldo y Recuperación (Dual DB + Media + Verificación SHA-256).
 */
final class Backup extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private const DIR_RELATIVA = 'storage/backups';
    private const MAX_UPLOAD_BYTES = 67108864; // 64 MB
    private const RETENER_ULTIMOS = 5;

    private string $idRespaldo = '';
    private string $alcance = 'completo';
    private int $incluyeMedia = 1;
    private string $nota = '';
    private string $origen = 'manual';
    /** @var array<string, mixed> */
    private array $archivoSubido = [];

    public function setIdRespaldo(string $val): void
    {
        $this->idRespaldo = $this->validarPatron($val, 'id', 'Respaldo');
    }

    public function setAlcance(string $val): void
    {
        $val = strtolower(trim($val));
        if (!in_array($val, ['completo', 'sistema', 'seguridad'], true)) {
            throw new InvalidArgumentException('El alcance del respaldo debe ser Completo, Sistema o Seguridad.');
        }
        $this->alcance = $val;
    }

    public function setIncluyeMedia(int $val): void
    {
        $this->incluyeMedia = $val === 1 ? 1 : 0;
    }

    public function setNota(string $val): void
    {
        $this->nota = $this->validarPatron($val, 'descripcion', 'Nota del respaldo', false);
    }

    public function setOrigen(string $val): void
    {
        $val = strtolower(trim($val));
        $this->origen = in_array($val, ['manual', 'automatico', 'pre_restauracion', 'subido'], true) ? $val : 'manual';
    }

    /** @param array<string, mixed> $file */
    public function setArchivoSubido(array $file): void
    {
        $this->archivoSubido = $file;
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'listar'           => $this->listar(),
            'crear'            => $this->crearRespaldo(),
            'subir'            => $this->subirRespaldo(),
            'restaurar'        => $this->restaurar(),
            'eliminar'         => $this->eliminar(),
            'limpiar_antiguos' => $this->limpiarAntiguos(),
            'preparar_descarga'=> $this->prepararDescarga(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function basePath(): string
    {
        return defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 3);
    }

    private function backupDir(): string
    {
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $dir = $this->basePath() . $ds . 'storage' . $ds . 'backups';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('No se pudo preparar la carpeta de respaldos.');
        }
        return $dir;
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_respaldo, nombre_archivo, ruta_relativa, alcance, incluye_media,
                    tamano_bytes, sha256, nota, origen, usuario_tag, creado_en
             FROM respaldo
             ORDER BY creado_en DESC'
        )->fetchAll();
        $this->DestruirConexion();

        $totalBytes = 0;
        $integros = 0;
        foreach ($rows as &$r) {
            $abs = $this->resolverRutaSegura((string) $r['nombre_archivo']);
            $existe = is_file($abs);
            $integro = $existe && hash_equals((string) $r['sha256'], (string) @hash_file('sha256', $abs));
            $r['archivo_existe'] = $existe;
            $r['integro'] = $integro;
            $r['incluye_media'] = (int) $r['incluye_media'];
            $r['tamano_bytes'] = (int) $r['tamano_bytes'];
            if ($existe) {
                $totalBytes += $r['tamano_bytes'];
            }
            if ($integro) {
                $integros++;
            }
        }
        unset($r);

        $ultimo = $rows[0] ?? null;

        return [
            'ok'        => true,
            'resultado' => 200,
            'data'      => [
                'items'   => $rows,
                'resumen' => [
                    'total_copias'       => count($rows),
                    'copias_integras'    => $integros,
                    'tamano_total_bytes' => $totalBytes,
                    'ultimo_creado_en'   => $ultimo['creado_en'] ?? null,
                    'ultimo_integro'     => (bool) ($ultimo['integro'] ?? false),
                    'puede_limpiar'      => count($rows) > self::RETENER_ULTIMOS,
                ],
            ],
        ];
    }

    private function crearRespaldo(): array
    {
        $registro = $this->generarArchivoRespaldo(
            $this->alcance,
            $this->incluyeMedia === 1,
            $this->nota !== '' ? $this->nota : 'Copia de seguridad del taller',
            $this->origen
        );

        return [
            'ok'        => true,
            'resultado' => 201,
            'mensaje'   => 'Respaldo generado y verificado correctamente.',
            'data'      => $registro,
        ];
    }

    private function generarArchivoRespaldo(string $alcance, bool $incluyeMedia, string $nota, string $origen): array
    {
        $dir = $this->backupDir();
        $id = self::generarId('RESP');
        $stamp = date('Ymd_His');
        $nombreArchivo = "SIGA13_{$alcance}_{$stamp}_{$id}.zip";
        $rutaRelativa = self::DIR_RELATIVA . '/' . $nombreArchivo;
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $rutaDestino = $dir . $ds . $nombreArchivo;
        $rutaTempZip = $rutaDestino . '.tmp';

        $usuarioActual = $_SESSION['user'] ?? null;
        $idUsuario = is_array($usuarioActual) ? ($usuarioActual['id_usuario'] ?? null) : null;
        $usuarioTag = is_array($usuarioActual) ? (string) ($usuarioActual['username'] ?? 'sistema') : 'cli-sistema';

        $zip = new ZipArchive();
        if ($zip->open($rutaTempZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('No se pudo crear el paquete comprimido de respaldo.');
        }

        $basesMeta = [];
        $tmpFiles = [];

        try {
            $dumper = $this->detectarBinario(['mariadb-dump', 'mysqldump']);
            $defaultsFile = $this->crearArchivoCredencialesTemp();
            if ($defaultsFile !== null) {
                $tmpFiles[] = $defaultsFile;
            }

            if (in_array($alcance, ['completo', 'seguridad'], true)) {
                $secDb = self::getSecurityDbName();
                $secSql = $this->volcarBaseDatos($secDb, $dumper, $defaultsFile);
                $tmpFiles[] = $secSql;
                $zip->addFile($secSql, 'sql/seguridad.sql');
                $basesMeta['security'] = [
                    'db'      => $secDb,
                    'archivo' => 'sql/seguridad.sql',
                    'sha256'  => hash_file('sha256', $secSql),
                    'bytes'   => filesize($secSql) ?: 0,
                ];
            }

            if (in_array($alcance, ['completo', 'sistema'], true)) {
                $sysDb = self::getSystemDbName();
                $sysSql = $this->volcarBaseDatos($sysDb, $dumper, $defaultsFile);
                $tmpFiles[] = $sysSql;
                $zip->addFile($sysSql, 'sql/sistema.sql');
                $basesMeta['system'] = [
                    'db'      => $sysDb,
                    'archivo' => 'sql/sistema.sql',
                    'sha256'  => hash_file('sha256', $sysSql),
                    'bytes'   => filesize($sysSql) ?: 0,
                ];
            }

            $mediaCount = 0;
            $mediaBytes = 0;
            if ($incluyeMedia) {
                [$mediaCount, $mediaBytes] = $this->agregarCarpetaUploadsAlZip($zip);
            }

            $manifest = [
                'sistema'       => 'SIGA13 — Auto 2013 C.A.',
                'version'       => '2.0',
                'id_respaldo'   => $id,
                'creado_en'     => date('c'),
                'creado_por'    => $usuarioTag,
                'alcance'       => $alcance,
                'incluye_media' => $incluyeMedia,
                'nota'          => $nota,
                'origen'        => $origen,
                'bases_datos'   => $basesMeta,
                'media'         => [
                    'archivos' => $mediaCount,
                    'bytes'    => $mediaBytes,
                ],
            ];

            $zip->addFromString(
                'manifest.json',
                (string) json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );
            $zip->close();

            if (!@rename($rutaTempZip, $rutaDestino)) {
                throw new RuntimeException('No se pudo finalizar el guardado del respaldo.');
            }

            $sha256 = (string) hash_file('sha256', $rutaDestino);
            $tamano = (int) (filesize($rutaDestino) ?: 0);

            return $this->conTransaccion('security', function (PDO $pdo) use (
                $id,
                $nombreArchivo,
                $rutaRelativa,
                $alcance,
                $incluyeMedia,
                $tamano,
                $sha256,
                $nota,
                $origen,
                $idUsuario,
                $usuarioTag
            ): array {
                $pdo->prepare(
                    'INSERT INTO respaldo
                     (id_respaldo, nombre_archivo, ruta_relativa, alcance, incluye_media, tamano_bytes, sha256, nota, origen, id_usuario_registro, usuario_tag)
                     VALUES (:id, :nom, :ruta, :alc, :med, :tam, :sha, :nota, :ori, :usu, :tag)'
                )->execute([
                    ':id'   => $id,
                    ':nom'  => $nombreArchivo,
                    ':ruta' => $rutaRelativa,
                    ':alc'  => $alcance,
                    ':med'  => $incluyeMedia ? 1 : 0,
                    ':tam'  => $tamano,
                    ':sha'  => $sha256,
                    ':nota' => $nota,
                    ':ori'  => $origen,
                    ':usu'  => $idUsuario,
                    ':tag'  => substr($usuarioTag, 0, 50),
                ]);

                $row = $pdo->prepare('SELECT * FROM respaldo WHERE id_respaldo = :id LIMIT 1');
                $row->execute([':id' => $id]);
                return $row->fetch() ?: ['id_respaldo' => $id, 'nombre_archivo' => $nombreArchivo];
            });
        } catch (\Throwable $e) {
            @$zip->close();
            if (is_file($rutaTempZip)) {
                @unlink($rutaTempZip);
            }
            throw $e;
        } finally {
            foreach ($tmpFiles as $tmp) {
                if (is_string($tmp) && is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    private function subirRespaldo(): array
    {
        if (empty($this->archivoSubido['tmp_name']) || (int) ($this->archivoSubido['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Selecciona un archivo de respaldo (.zip) válido.');
        }

        $tamano = (int) ($this->archivoSubido['size'] ?? 0);
        if ($tamano <= 0 || $tamano > self::MAX_UPLOAD_BYTES) {
            throw new InvalidArgumentException('El archivo de respaldo debe pesar menos de 64 MB.');
        }

        $tmpPath = (string) $this->archivoSubido['tmp_name'];
        $manifest = $this->validarPaqueteZip($tmpPath);

        $dir = $this->backupDir();
        $id = self::generarId('RESP');
        $alcance = in_array($manifest['alcance'] ?? 'completo', ['completo', 'sistema', 'seguridad'], true)
            ? (string) $manifest['alcance']
            : 'completo';
        $incluyeMedia = !empty($manifest['incluye_media']) ? 1 : 0;
        $nombreArchivo = 'SIGA13_subido_' . date('Ymd_His') . "_{$id}.zip";
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $rutaRelativa = self::DIR_RELATIVA . '/' . $nombreArchivo;
        $rutaDestino = $dir . $ds . $nombreArchivo;

        if (!@move_uploaded_file($tmpPath, $rutaDestino) && !@copy($tmpPath, $rutaDestino)) {
            throw new RuntimeException('No se pudo almacenar el archivo de respaldo subido.');
        }

        $sha256 = (string) hash_file('sha256', $rutaDestino);
        $nota = $this->nota !== ''
            ? $this->nota
            : (string) ($manifest['nota'] ?? 'Copia externa cargada manualmente');
        $usuarioActual = $_SESSION['user'] ?? [];

        return $this->conTransaccion('security', function (PDO $pdo) use (
            $id,
            $nombreArchivo,
            $rutaRelativa,
            $alcance,
            $incluyeMedia,
            $rutaDestino,
            $tamano,
            $sha256,
            $nota,
            $usuarioActual
        ): array {
            $pdo->prepare(
                'INSERT INTO respaldo
                 (id_respaldo, nombre_archivo, ruta_relativa, alcance, incluye_media, tamano_bytes, sha256, nota, origen, id_usuario_registro, usuario_tag)
                 VALUES (:id, :nom, :ruta, :alc, :med, :tam, :sha, :nota, :ori, :usu, :tag)'
            )->execute([
                ':id'   => $id,
                ':nom'  => $nombreArchivo,
                ':ruta' => $rutaRelativa,
                ':alc'  => $alcance,
                ':med'  => $incluyeMedia,
                ':tam'  => (int) (filesize($rutaDestino) ?: $tamano),
                ':sha'  => $sha256,
                ':nota' => mb_substr($nota, 0, 180),
                ':ori'  => 'subido',
                ':usu'  => $usuarioActual['id_usuario'] ?? null,
                ':tag'  => substr((string) ($usuarioActual['username'] ?? 'admin'), 0, 50),
            ]);

            return [
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => 'Copia de seguridad verificada y cargada al historial.',
                'data'      => ['id_respaldo' => $id, 'nombre_archivo' => $nombreArchivo],
            ];
        });
    }

    private function restaurar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistro($pdo, $this->idRespaldo);
        $absZip = $this->resolverRutaSegura((string) $row['nombre_archivo']);

        if (!is_file($absZip)) {
            $this->DestruirConexion();
            throw new RuntimeException('El archivo físico del respaldo ya no existe en el servidor.');
        }

        if (!hash_equals((string) $row['sha256'], (string) @hash_file('sha256', $absZip))) {
            $this->DestruirConexion();
            throw new RuntimeException('El respaldo está dañado o fue modificado y no puede restaurarse.');
        }

        $manifest = $this->validarPaqueteZip($absZip);

        // 1. Punto de seguridad preventivo automático antes de sobrescribir tablas
        $preventivo = $this->generarArchivoRespaldo(
            'completo',
            true,
            'Punto automático previo a restaurar ' . (string) $row['nombre_archivo'],
            'pre_restauracion'
        );

        $tmpFiles = [];
        try {
            $zip = new ZipArchive();
            if ($zip->open($absZip) !== true) {
                throw new RuntimeException('No se pudo abrir el paquete de respaldo.');
            }

            $clienteBin = $this->detectarBinario(['mariadb', 'mysql']);
            $defaultsFile = $this->crearArchivoCredencialesTemp();
            if ($defaultsFile !== null) {
                $tmpFiles[] = $defaultsFile;
            }

            // 2. Restaurar bases de datos SQL contenidas en el paquete
            if (!empty($manifest['bases_datos']['security']['archivo'])) {
                $secSqlContent = $zip->getFromName((string) $manifest['bases_datos']['security']['archivo']);
                if (!is_string($secSqlContent) || trim($secSqlContent) === '') {
                    throw new RuntimeException('El volcado de seguridad del respaldo está vacío.');
                }
                $this->ejecutarSqlRestauracion(self::getSecurityDbName(), $secSqlContent, $clienteBin, $defaultsFile, $tmpFiles);
            }

            if (!empty($manifest['bases_datos']['system']['archivo'])) {
                $sysSqlContent = $zip->getFromName((string) $manifest['bases_datos']['system']['archivo']);
                if (!is_string($sysSqlContent) || trim($sysSqlContent) === '') {
                    throw new RuntimeException('El volcado operativo del taller está vacío.');
                }
                $this->ejecutarSqlRestauracion(self::getSystemDbName(), $sysSqlContent, $clienteBin, $defaultsFile, $tmpFiles);
            }

            // 3. Restaurar fotos si el respaldo las incluye
            if (!empty($manifest['incluye_media'])) {
                $this->restaurarUploadsDesdeZip($zip);
            }

            $zip->close();

            // 4. Reconciliar el catálogo en tabla respaldo para no perder visibilidad del punto preventivo recién creado
            $this->reconciliarCatalogoEnDisco();
        } finally {
            foreach ($tmpFiles as $tmp) {
                if (is_string($tmp) && is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Sistema restaurado correctamente. Se guardó un respaldo preventivo previo por seguridad.',
            'data'      => [
                'id_respaldo'     => $this->idRespaldo,
                'id_preventivo'   => $preventivo['id_respaldo'] ?? null,
                'nombre_archivo'  => $row['nombre_archivo'],
            ],
        ];
    }

    private function eliminar(): array
    {
        $res = $this->conTransaccion('security', function (PDO $pdo): array {
            $row = $this->buscarRegistro($pdo, $this->idRespaldo);
            $abs = $this->resolverRutaSegura((string) $row['nombre_archivo']);
            $pdo->prepare('DELETE FROM respaldo WHERE id_respaldo = :id')->execute([':id' => $this->idRespaldo]);
            return ['row' => $row, 'abs' => $abs];
        });

        if (is_file($res['abs'])) {
            @unlink($res['abs']);
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Respaldo eliminado correctamente.',
            'data'      => ['id_respaldo' => $this->idRespaldo, 'nombre_archivo' => $res['row']['nombre_archivo']],
        ];
    }

    private function limpiarAntiguos(): array
    {
        $res = $this->conTransaccion('security', function (PDO $pdo): array {
            $rows = $pdo->query(
                'SELECT id_respaldo, nombre_archivo FROM respaldo ORDER BY creado_en DESC'
            )->fetchAll();

            if (count($rows) <= self::RETENER_ULTIMOS) {
                return ['total' => count($rows), 'rutas' => []];
            }

            $aBorrar = array_slice($rows, self::RETENER_ULTIMOS);
            $delStmt = $pdo->prepare('DELETE FROM respaldo WHERE id_respaldo = :id');
            $rutas = [];

            foreach ($aBorrar as $r) {
                $delStmt->execute([':id' => $r['id_respaldo']]);
                $rutas[] = $this->resolverRutaSegura((string) $r['nombre_archivo']);
            }

            return ['total' => count($rows), 'rutas' => $rutas];
        });

        if ($res['rutas'] === []) {
            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'No hay copias antiguas para limpiar; se conservan los últimos ' . $res['total'] . ' respaldos.',
                'data'      => ['eliminados' => 0],
            ];
        }

        foreach ($res['rutas'] as $abs) {
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
        $count = count($res['rutas']);

        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Se eliminaron {$count} copias antiguas y se conservaron las " . self::RETENER_ULTIMOS . ' más recientes.',
            'data'      => ['eliminados' => $count],
        ];
    }

    private function prepararDescarga(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistro($pdo, $this->idRespaldo);
        $this->DestruirConexion();

        $abs = $this->resolverRutaSegura((string) $row['nombre_archivo']);
        if (!is_file($abs)) {
            throw new RuntimeException('El archivo de respaldo no se encontró en el servidor.');
        }

        return [
            'ok'        => true,
            'resultado' => 200,
            'data'      => [
                'ruta_absoluta'  => $abs,
                'nombre_archivo' => (string) $row['nombre_archivo'],
                'tamano_bytes'   => (int) (filesize($abs) ?: 0),
            ],
        ];
    }

    private function buscarRegistro(PDO $pdo, string $id): array
    {
        $stmt = $pdo->prepare('SELECT * FROM respaldo WHERE id_respaldo = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Respaldo no encontrado.');
        }
        return $row;
    }

    private function resolverRutaSegura(string $nombreArchivo): string
    {
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $baseName = basename($nombreArchivo);
        return $this->backupDir() . $ds . $baseName;
    }

    private function detectarBinario(array $candidatos): ?string
    {
        foreach ($candidatos as $bin) {
            $out = [];
            $code = 1;
            $cmd = DIRECTORY_SEPARATOR === '\\' ? "where {$bin} 2>NUL" : "command -v {$bin} 2>/dev/null";
            @exec($cmd, $out, $code);
            if ($code === 0 && !empty($out[0])) {
                return trim((string) $out[0]);
            }
        }
        return null;
    }

    private function crearArchivoCredencialesTemp(): ?string
    {
        $tmp = @tempnam(sys_get_temp_dir(), 's13_my_');
        if ($tmp === false) {
            return null;
        }
        $host = self::env('DB_HOST', '127.0.0.1');
        $port = self::env('DB_PORT', '3306');
        $user = self::env('DB_USER', 'root');
        $pass = self::env('DB_PASS', 'root', true);

        $contenido = "[client]\nhost=\"{$host}\"\nport={$port}\nuser=\"{$user}\"\npassword=\"{$pass}\"\n";
        file_put_contents($tmp, $contenido);
        @chmod($tmp, 0600);
        return $tmp;
    }

    private function volcarBaseDatos(string $dbName, ?string $dumper, ?string $defaultsFile): string
    {
        $tmpSql = @tempnam(sys_get_temp_dir(), 's13_sql_');
        if ($tmpSql === false) {
            throw new RuntimeException('No se pudo asignar archivo temporal para el volcado SQL.');
        }

        if ($dumper !== null && $defaultsFile !== null) {
            $cmd = escapeshellarg($dumper)
                . ' --defaults-extra-file=' . escapeshellarg($defaultsFile)
                . ' --single-transaction --routines --triggers --events --hex-blob --quick'
                . ' --default-character-set=utf8mb4 --skip-lock-tables --add-drop-table'
                . ' ' . escapeshellarg($dbName)
                . ' > ' . escapeshellarg($tmpSql) . ' 2>&1';
            $out = [];
            $code = 1;
            @exec($cmd, $out, $code);
            if ($code === 0 && is_file($tmpSql) && (filesize($tmpSql) ?: 0) > 50) {
                return $tmpSql;
            }
        }

        // Fallback seguro vía PDO si mariadb-dump no está disponible
        $this->volcarPorPdo($dbName, $tmpSql);
        return $tmpSql;
    }

    private function volcarPorPdo(string $dbName, string $tmpSql): void
    {
        $type = $dbName === self::getSecurityDbName() ? 'security' : 'system';
        $pdo = self::getConnection($type);
        $fh = fopen($tmpSql, 'wb');
        if (!$fh) {
            throw new RuntimeException('No se pudo escribir el respaldo SQL en disco.');
        }

        fwrite($fh, "-- SIGA13 Respaldo SQL PDO ({$dbName})\nSET FOREIGN_KEY_CHECKS=0;\n");
        $tablas = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tablas as $tabla) {
            $tSafe = str_replace('`', '``', (string) $tabla);
            $createRow = $pdo->query("SHOW CREATE TABLE `{$tSafe}`")->fetch(PDO::FETCH_NUM);
            fwrite($fh, "\nDROP TABLE IF EXISTS `{$tSafe}`;\n{$createRow[1]};\n");

            $stmt = $pdo->query("SELECT * FROM `{$tSafe}`");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $cols = array_map(static fn(string $c): string => '`' . str_replace('`', '``', $c) . '`', array_keys($row));
                $vals = array_map(static fn($v): string => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                fwrite($fh, 'INSERT INTO `' . $tSafe . '` (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ");\n");
            }
        }
        fwrite($fh, "\nSET FOREIGN_KEY_CHECKS=1;\n");
        fclose($fh);
    }

    /** @return array{0:int, 1:int} */
    private function agregarCarpetaUploadsAlZip(ZipArchive $zip): array
    {
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $uploadsDir = $this->basePath() . $ds . 'public' . $ds . 'uploads';
        if (!is_dir($uploadsDir)) {
            return [0, 0];
        }
        $count = 0;
        $bytes = 0;
        $iter = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($uploadsDir, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iter as $file) {
            /** @var \SplFileInfo $file */
            if (!$file->isFile() || $file->getFilename() === '.gitkeep') {
                continue;
            }
            $abs = $file->getPathname();
            $rel = ltrim(str_replace(['\\', str_replace('\\', '/', $uploadsDir)], ['/', ''], str_replace('\\', '/', $abs)), '/');
            $zip->addFile($abs, 'uploads/' . $rel);
            $count++;
            $bytes += (int) $file->getSize();
        }
        return [$count, $bytes];
    }

    /** @return array<string, mixed> */
    private function validarPaqueteZip(string $zipPath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new InvalidArgumentException('El archivo seleccionado no es un paquete ZIP válido.');
        }

        $manifestRaw = $zip->getFromName('manifest.json');
        if (!is_string($manifestRaw)) {
            $zip->close();
            throw new InvalidArgumentException('El archivo no pertenece a SIGA13 (falta manifest.json).');
        }

        $manifest = json_decode($manifestRaw, true);
        if (!is_array($manifest) || empty($manifest['bases_datos']) || !is_array($manifest['bases_datos'])) {
            $zip->close();
            throw new InvalidArgumentException('La estructura del respaldo no es válida o está dañada.');
        }

        foreach ($manifest['bases_datos'] as $dbMeta) {
            $archivoSql = (string) ($dbMeta['archivo'] ?? '');
            $hashEsperado = (string) ($dbMeta['sha256'] ?? '');
            if ($archivoSql === '' || $hashEsperado === '') {
                $zip->close();
                throw new InvalidArgumentException('Metadatos de respaldo incompletos.');
            }
            $contenido = $zip->getFromName($archivoSql);
            if (!is_string($contenido) || !hash_equals($hashEsperado, hash('sha256', $contenido))) {
                $zip->close();
                throw new RuntimeException('El contenido SQL del respaldo no supera la verificación de integridad.');
            }
        }

        $zip->close();
        return $manifest;
    }

    /** @param array<int, string> $tmpFiles */
    private function ejecutarSqlRestauracion(string $dbName, string $sqlContent, ?string $clienteBin, ?string $defaultsFile, array &$tmpFiles): void
    {
        $wrappedSql = "SET FOREIGN_KEY_CHECKS=0;\n" . $sqlContent . "\nSET FOREIGN_KEY_CHECKS=1;\n";

        if ($clienteBin !== null && $defaultsFile !== null) {
            $tmpSql = @tempnam(sys_get_temp_dir(), 's13_rst_');
            if ($tmpSql === false) {
                throw new RuntimeException('No se pudo preparar archivo temporal de restauración.');
            }
            $tmpFiles[] = $tmpSql;
            file_put_contents($tmpSql, $wrappedSql);

            $cmd = escapeshellarg($clienteBin)
                . ' --defaults-extra-file=' . escapeshellarg($defaultsFile)
                . ' --default-character-set=utf8mb4 '
                . escapeshellarg($dbName)
                . ' < ' . escapeshellarg($tmpSql) . ' 2>&1';
            $out = [];
            $code = 1;
            @exec($cmd, $out, $code);
            if ($code === 0) {
                return;
            }
        }

        // Fallback PDO
        $type = $dbName === self::getSecurityDbName() ? 'security' : 'system';
        $pdo = self::getConnection($type);
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $pdo->exec($sqlContent);
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    }

    private function restaurarUploadsDesdeZip(ZipArchive $zip): void
    {
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $uploadsBase = $this->basePath() . $ds . 'public' . $ds . 'uploads';
        if (!is_dir($uploadsBase)) {
            @mkdir($uploadsBase, 0775, true);
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = (string) $zip->getNameIndex($i);
            if (!str_starts_with($entry, 'uploads/') || str_ends_with($entry, '/') || str_contains($entry, '..')) {
                continue;
            }
            $rel = substr($entry, 8);
            if ($rel === '' || $rel === '.gitkeep') {
                continue;
            }
            $destino = $uploadsBase . $ds . str_replace('/', $ds, $rel);
            $dirDestino = dirname($destino);
            if (!is_dir($dirDestino)) {
                @mkdir($dirDestino, 0775, true);
            }
            $data = $zip->getFromIndex($i);
            if (is_string($data)) {
                file_put_contents($destino, $data);
            }
        }
    }

    private function reconciliarCatalogoEnDisco(): void
    {
        $ds = defined('DS') ? DS : DIRECTORY_SEPARATOR;
        $dir = $this->backupDir();

        $this->conTransaccion('security', function (PDO $pdo) use ($dir, $ds): void {
            $ins = $pdo->prepare(
                'INSERT IGNORE INTO respaldo
                 (id_respaldo, nombre_archivo, ruta_relativa, alcance, incluye_media, tamano_bytes, sha256, nota, origen, usuario_tag, creado_en)
                 VALUES (:id, :nom, :ruta, :alc, :med, :tam, :sha, :nota, :ori, :tag, :cre)'
            );

            foreach (glob($dir . $ds . '*.zip') ?: [] as $zipFile) {
                $nombre = basename($zipFile);
                $zip = new ZipArchive();
                if ($zip->open($zipFile) !== true) {
                    continue;
                }
                $raw = $zip->getFromName('manifest.json');
                $zip->close();
                $m = is_string($raw) ? json_decode($raw, true) : null;
                if (!is_array($m) || empty($m['id_respaldo'])) {
                    continue;
                }
                $creado = !empty($m['creado_en']) ? date('Y-m-d H:i:s', strtotime((string) $m['creado_en'])) : date('Y-m-d H:i:s', filemtime($zipFile) ?: time());
                $ins->execute([
                    ':id'   => substr((string) $m['id_respaldo'], 0, 35),
                    ':nom'  => substr($nombre, 0, 120),
                    ':ruta' => self::DIR_RELATIVA . '/' . $nombre,
                    ':alc'  => in_array($m['alcance'] ?? 'completo', ['completo', 'sistema', 'seguridad'], true) ? $m['alcance'] : 'completo',
                    ':med'  => !empty($m['incluye_media']) ? 1 : 0,
                    ':tam'  => (int) (filesize($zipFile) ?: 0),
                    ':sha'  => (string) hash_file('sha256', $zipFile),
                    ':nota' => mb_substr((string) ($m['nota'] ?? 'Respaldo en disco'), 0, 180),
                    ':ori'  => in_array($m['origen'] ?? 'manual', ['manual', 'automatico', 'pre_restauracion', 'subido'], true) ? $m['origen'] : 'manual',
                    ':tag'  => substr((string) ($m['creado_por'] ?? 'sistema'), 0, 50),
                    ':cre'  => $creado,
                ]);
            }

            // Purgar filas cuya copia física ya no existe tras restaurar un punto anterior
            $rows = $pdo->query('SELECT id_respaldo, nombre_archivo FROM respaldo')->fetchAll();
            $del = $pdo->prepare('DELETE FROM respaldo WHERE id_respaldo = :id');
            foreach ($rows as $r) {
                if (!is_file($dir . $ds . basename((string) $r['nombre_archivo']))) {
                    $del->execute([':id' => $r['id_respaldo']]);
                }
            }
        });
    }
}
