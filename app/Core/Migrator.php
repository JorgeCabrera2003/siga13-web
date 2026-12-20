<?php

declare(strict_types=1);

namespace App\Core;

use App\Traits\IdGeneratorTrait;
use PDO;
use RuntimeException;

/**
 * Motor de migraciones inmutables estilo Laravel para arquitectura dual (BD Seguridad + BD Sistema).
 * Las migraciones ya ejecutadas quedan registradas con su checksum SHA-256 y no deben modificarse.
 */
final class Migrator
{
    use IdGeneratorTrait;

    private string $migrationsDir;

    public function __construct(?string $migrationsDir = null)
    {
        $this->migrationsDir = $migrationsDir ?? dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'migrations';
    }

    public function ensureDatabasesAndHistoryTable(): void
    {
        $raw = Database::getRawConnection();
        $secDb = Database::getSecurityDbName();
        $sysDb = Database::getSystemDbName();

        $raw->exec("CREATE DATABASE IF NOT EXISTS `{$secDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $raw->exec("CREATE DATABASE IF NOT EXISTS `{$sysDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $secPdo = Database::getConnection('security');
        $secPdo->exec(
            "CREATE TABLE IF NOT EXISTS migraciones (
                id_migracion VARCHAR(35) NOT NULL PRIMARY KEY,
                migracion VARCHAR(190) NOT NULL UNIQUE,
                lote INT NOT NULL,
                checksum CHAR(64) NOT NULL,
                ejecutada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }

    /**
     * @return array<int, string>
     */
    private function getMigrationFiles(): array
    {
        if (!is_dir($this->migrationsDir)) {
            return [];
        }
        $files = glob($this->migrationsDir . DIRECTORY_SEPARATOR . '*.php') ?: [];
        sort($files, SORT_STRING);
        return $files;
    }

    /**
     * @return array<string, array{lote:int, checksum:string, ejecutada_en:string}>
     */
    private function getExecutedMap(PDO $secPdo): array
    {
        $rows = $secPdo->query('SELECT migracion, lote, checksum, ejecutada_en FROM migraciones ORDER BY lote ASC, migracion ASC')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['migracion']] = [
                'lote' => (int) $row['lote'],
                'checksum' => (string) $row['checksum'],
                'ejecutada_en' => (string) $row['ejecutada_en'],
            ];
        }
        return $map;
    }

    /**
     * @return array<int, array{migracion:string, estado:string, lote:int|null, ejecutada_en:string|null}>
     */
    public function status(): array
    {
        $this->ensureDatabasesAndHistoryTable();
        $secPdo = Database::getConnection('security');
        $executed = $this->getExecutedMap($secPdo);
        $result = [];

        foreach ($this->getMigrationFiles() as $file) {
            $name = basename($file, '.php');
            $hash = hash_file('sha256', $file) ?: '';
            if (isset($executed[$name])) {
                $estado = ($executed[$name]['checksum'] === $hash) ? 'EJECUTADA' : 'ALTERADA (BLOQUEADA)';
                $result[] = [
                    'migracion' => $name,
                    'estado' => $estado,
                    'lote' => $executed[$name]['lote'],
                    'ejecutada_en' => $executed[$name]['ejecutada_en'],
                ];
            } else {
                $result[] = [
                    'migracion' => $name,
                    'estado' => 'PENDIENTE',
                    'lote' => null,
                    'ejecutada_en' => null,
                ];
            }
        }
        return $result;
    }

    /**
     * @return array<int, string> Nombres de migraciones ejecutadas en esta corrida
     */
    public function migrate(): array
    {
        $this->ensureDatabasesAndHistoryTable();
        $secPdo = Database::getConnection('security');
        $sysPdo = Database::getConnection('system');
        $executed = $this->getExecutedMap($secPdo);

        // Verificar inmutabilidad de migraciones pasadas
        foreach ($this->getMigrationFiles() as $file) {
            $name = basename($file, '.php');
            if (isset($executed[$name])) {
                $hash = hash_file('sha256', $file) ?: '';
                if ($executed[$name]['checksum'] !== $hash) {
                    throw new RuntimeException(
                        "Violación de inmutabilidad: la migración '{$name}' ya fue ejecutada y su archivo fue modificado. Crea una nueva migración."
                    );
                }
            }
        }

        $maxBatch = (int) ($secPdo->query('SELECT COALESCE(MAX(lote), 0) FROM migraciones')->fetchColumn() ?: 0);
        $batch = $maxBatch + 1;
        $ran = [];

        $insertStmt = $secPdo->prepare(
            'INSERT INTO migraciones (id_migracion, migracion, lote, checksum) VALUES (:id, :migracion, :lote, :checksum)'
        );

        foreach ($this->getMigrationFiles() as $index => $file) {
            $name = basename($file, '.php');
            if (isset($executed[$name])) {
                continue;
            }

            $migrationObj = require $file;
            if (!is_object($migrationObj) || !method_exists($migrationObj, 'up')) {
                throw new RuntimeException("La migración '{$name}' debe retornar una clase anónima con el método up(PDO \$securityPdo, PDO \$systemPdo).");
            }

            $migrationObj->up($secPdo, $sysPdo);
            $hash = hash_file('sha256', $file) ?: '';
            $insertStmt->execute([
                ':id' => self::generarId('MIGR', null, $index),
                ':migracion' => $name,
                ':lote' => $batch,
                ':checksum' => $hash,
            ]);
            $ran[] = $name;
        }

        return $ran;
    }
}
