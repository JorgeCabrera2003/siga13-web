<?php

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

use App\Core\Migrator;
use App\Models\Security\Backup;
use App\Models\System\TasaBcv;

$command = $argv[1] ?? 'migrate';
$arg = $argv[2] ?? '';
$migrator = new Migrator();

try {
    match ($command) {
        'status', 'migrate:status' => (static function () use ($migrator): void {
            $rows = $migrator->status();
            if (empty($rows)) {
                echo "No hay migraciones en database/migrations/.\n";
                return;
            }
            foreach ($rows as $r) {
                $lote = $r['lote'] !== null ? "Lote {$r['lote']}" : '-';
                $fecha = $r['ejecutada_en'] ?? '-';
                echo sprintf("[%-20s] %-58s (%s | %s)\n", $r['estado'], $r['migracion'], $lote, $fecha);
            }
        })(),
        'migrate' => (static function () use ($migrator): void {
            $ran = $migrator->migrate();
            if (empty($ran)) {
                echo "Nada por migrar. Todas las migraciones están al día.\n";
                return;
            }
            foreach ($ran as $name) {
                echo "Migrada: {$name}\n";
            }
        })(),
        'make:migration' => (static function () use ($migrator, $arg): void {
            $path = $migrator->createMigration($arg);
            echo "Migración creada: {$path}\n";
        })(),
        'make:seeder' => (static function () use ($migrator, $arg): void {
            $path = $migrator->createSeeder($arg);
            echo "Seeder creado: {$path}\n";
        })(),
        'make:factory' => (static function () use ($migrator, $arg): void {
            $path = $migrator->createFactory($arg);
            echo "Factory creado: {$path}\n";
        })(),
        'db:seed' => (static function () use ($migrator, $argv): void {
            $modo = 'all';
            $clase = null;
            foreach (array_slice($argv, 2) as $opt) {
                if ($opt === '--real') {
                    $modo = 'real';
                } elseif ($opt === '--test') {
                    $modo = 'test';
                } elseif (str_starts_with($opt, '--class=')) {
                    $clase = substr($opt, 8);
                }
            }
            $res = $migrator->seed($modo, $clase);
            foreach ($res as $row) {
                echo "Seeder ejecutado: {$row['seeder']} ({$row['registros']} registros procesados)\n";
            }
        })(),
        'tasas:sync' => (static function (): void {
            $tasa = new TasaBcv();
            $res = $tasa->Transaccion(['peticion' => 'sincronizar_api']);
            echo ($res['mensaje'] ?? 'Tasas sincronizadas.') . "\n";
        })(),
        'backup:run' => (static function (): void {
            $bk = new Backup();
            $bk->setAlcance('completo');
            $bk->setIncluyeMedia(1);
            $bk->setOrigen('automatico');
            $bk->setNota('Respaldo programado del sistema');
            $res = $bk->Transaccion(['peticion' => 'crear']);
            echo ($res['mensaje'] ?? 'Respaldo generado.') . ' -> ' . ($res['data']['nombre_archivo'] ?? '') . "\n";
        })(),
        'backup:prune' => (static function (): void {
            $bk = new Backup();
            $res = $bk->Transaccion(['peticion' => 'limpiar_antiguos']);
            echo ($res['mensaje'] ?? 'Limpieza completada.') . "\n";
        })(),
        default => throw new InvalidArgumentException(
            "Comandos disponibles:\n"
            . "  php bin/siga migrate\n"
            . "  php bin/siga migrate:status\n"
            . "  php bin/siga make:migration <nombre_migracion>\n"
            . "  php bin/siga make:seeder <NombreSeeder>\n"
            . "  php bin/siga make:factory <NombreFactory>\n"
            . "  php bin/siga db:seed [--real|--test|--class=NombreSeeder]\n"
            . "  php bin/siga tasas:sync\n"
        ),
    };
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
