<?php

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

use App\Core\Migrator;

$command = $argv[1] ?? 'migrate';
$migrator = new Migrator();

try {
    if ($command === 'status') {
        $rows = $migrator->status();
        if (empty($rows)) {
            echo "No hay migraciones en database/migrations/.\n";
            exit(0);
        }
        foreach ($rows as $r) {
            $lote = $r['lote'] !== null ? "Lote {$r['lote']}" : '-';
            $fecha = $r['ejecutada_en'] ?? '-';
            echo sprintf("[%-20s] %-55s (%s | %s)\n", $r['estado'], $r['migracion'], $lote, $fecha);
        }
        exit(0);
    }

    if ($command === 'migrate') {
        $ran = $migrator->migrate();
        if (empty($ran)) {
            echo "Nada por migrar. Todas las migraciones están al día.\n";
        } else {
            foreach ($ran as $name) {
                echo "Migrada: {$name}\n";
            }
        }
        exit(0);
    }

    fwrite(STDERR, "Uso: php bin/migrate.php [migrate|status]\n");
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR, "Error en migración: " . $e->getMessage() . "\n");
    exit(1);
}
