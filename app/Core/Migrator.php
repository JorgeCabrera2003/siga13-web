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

    public function createMigration(string $nombre): string
    {
        $slug = strtolower((string) preg_replace('/[^a-zA-Z0-9]+/', '_', trim($nombre)));
        $slug = trim($slug, '_');
        if ($slug === '') {
            throw new RuntimeException('Debes indicar un nombre válido para la migración.');
        }

        if (!is_dir($this->migrationsDir)) {
            mkdir($this->migrationsDir, 0775, true);
        }

        $filename = date('Y_m_d_His') . "_{$slug}.php";
        $path = $this->migrationsDir . DIRECTORY_SEPARATOR . $filename;
        $stub = <<<'PHP'
<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // Migración inmutable: agrega aquí tus sentencias DDL/DML.
    }
};

PHP;
        file_put_contents($path, $stub);
        return $path;
    }

    public function createSeeder(string $nombre): string
    {
        $class = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(str_replace(['_', '-'], ' ', trim($nombre))));
        if ($class === '' || $class === null) {
            throw new RuntimeException('Debes indicar un nombre válido para el seeder (ej. RepuestoSeeder).');
        }

        $dir = dirname($this->migrationsDir) . DIRECTORY_SEPARATOR . 'seeders';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . "{$class}.php";
        if (file_exists($path)) {
            throw new RuntimeException("El seeder '{$class}' ya existe.");
        }

        $stub = <<<'PHP'
<?php

declare(strict_types=1);

use App\Traits\IdGeneratorTrait;

return new class {
    use IdGeneratorTrait;

    public function run(PDO $securityPdo, PDO $systemPdo): int
    {
        $insertados = 0;
        // Implementa aquí la carga de datos y retorna la cantidad insertada.
        return $insertados;
    }
};

PHP;
        file_put_contents($path, $stub);
        return $path;
    }

    public function createFactory(string $nombre): string
    {
        $class = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(str_replace(['_', '-'], ' ', trim($nombre))));
        if ($class === '' || $class === null) {
            throw new RuntimeException('Debes indicar un nombre válido para el factory (ej. ClienteFactory).');
        }

        $dir = dirname($this->migrationsDir) . DIRECTORY_SEPARATOR . 'factories';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . "{$class}.php";
        if (file_exists($path)) {
            throw new RuntimeException("El factory '{$class}' ya existe.");
        }

        $stub = <<<'PHP'
<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');

        return array_merge([
            'id' => generarIdNomenclatura('ENT', null, $index),
            'nombre' => $faker->name(),
        ], $overrides);
    }
};

PHP;
        file_put_contents($path, $stub);
        return $path;
    }

    /**
     * Ejecuta seeders ('real', 'test', 'all' o clase específica).
     *
     * @return array<int, array{seeder:string, registros:int}>
     */
    public function seed(string $modo = 'all', ?string $clase = null): array
    {
        $this->ensureDatabasesAndHistoryTable();
        $secPdo = Database::getConnection('security');
        $sysPdo = Database::getConnection('system');
        $seedersDir = dirname($this->migrationsDir) . DIRECTORY_SEPARATOR . 'seeders';

        $targets = match (true) {
            $clase !== null && $clase !== '' => [$clase],
            $modo === 'real'                 => ['RealDataSeeder'],
            $modo === 'test'                 => ['TestDataSeeder'],
            default                          => ['RealDataSeeder', 'TestDataSeeder'],
        };

        $resultados = [];
        foreach ($targets as $name) {
            $name = preg_replace('/[^A-Za-z0-9_]/', '', $name) ?? '';
            $file = $seedersDir . DIRECTORY_SEPARATOR . "{$name}.php";
            if (!is_file($file)) {
                throw new RuntimeException("Seeder no encontrado: {$name}.php");
            }
            $seederObj = require $file;
            if (!is_object($seederObj) || !method_exists($seederObj, 'run')) {
                throw new RuntimeException("El seeder '{$name}' debe retornar una clase anónima con el método run(PDO \$securityPdo, PDO \$systemPdo).");
            }
            $count = (int) $seederObj->run($secPdo, $sysPdo);
            $resultados[] = ['seeder' => $name, 'registros' => $count];
        }

        return $resultados;
    }
}
