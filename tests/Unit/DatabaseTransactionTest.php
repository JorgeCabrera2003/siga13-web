<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Database;
use PDO;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use RuntimeException;

final class DatabaseTransactionTest extends TestCase
{
    private PDO $sqlite;

    protected function setUp(): void
    {
        $this->sqlite = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $this->sqlite->exec('CREATE TABLE items (id TEXT PRIMARY KEY, nombre TEXT NOT NULL)');

        $prop = new ReflectionProperty(Database::class, 'instances');
        $prop->setValue(null, ['system' => $this->sqlite]);
    }

    protected function tearDown(): void
    {
        Database::resetConnections();
    }

    public function testTransaccionConfirmaEscrituraAlFinalizarSinErrores(): void
    {
        $res = Database::ejecutarEnTransaccion('system', function (PDO $pdo): string {
            $pdo->prepare('INSERT INTO items (id, nombre) VALUES (:id, :nom)')
                ->execute([':id' => 'IT-001', ':nom' => 'Filtro de Aceite']);
            return 'OK';
        });

        $this->assertSame('OK', $res);
        $this->assertFalse($this->sqlite->inTransaction());
        $total = (int) $this->sqlite->query('SELECT COUNT(*) FROM items')->fetchColumn();
        $this->assertSame(1, $total);
    }

    public function testTransaccionRevierteCambiosAnteExcepcion(): void
    {
        try {
            Database::ejecutarEnTransaccion('system', function (PDO $pdo): void {
                $pdo->prepare('INSERT INTO items (id, nombre) VALUES (:id, :nom)')
                    ->execute([':id' => 'IT-002', ':nom' => 'Bujía']);
                throw new RuntimeException('Fallo simulado');
            });
            $this->fail('Debió propagar la excepción tras revertir.');
        } catch (RuntimeException $e) {
            $this->assertSame('Fallo simulado', $e->getMessage());
        }

        $this->assertFalse($this->sqlite->inTransaction());
        $total = (int) $this->sqlite->query('SELECT COUNT(*) FROM items')->fetchColumn();
        $this->assertSame(0, $total);
    }

    public function testTransaccionAnidadaParticipaEnLaMismaTransaccionRaiz(): void
    {
        Database::ejecutarEnTransaccion('system', function (PDO $outer): void {
            $outer->prepare('INSERT INTO items (id, nombre) VALUES (:id, :nom)')
                ->execute([':id' => 'IT-003', ':nom' => 'Correa']);

            Database::ejecutarEnTransaccion('system', function (PDO $inner): void {
                $this->assertTrue($inner->inTransaction());
                $inner->prepare('INSERT INTO items (id, nombre) VALUES (:id, :nom)')
                    ->execute([':id' => 'IT-004', ':nom' => 'Tensor']);
            });

            $this->assertTrue($outer->inTransaction());
        });

        $this->assertFalse($this->sqlite->inTransaction());
        $total = (int) $this->sqlite->query('SELECT COUNT(*) FROM items')->fetchColumn();
        $this->assertSame(2, $total);
    }

    public function testTodosLosModelosCarganSinColisionDeFirmas(): void
    {
        foreach (glob(__DIR__ . '/../../app/Models/*/*.php') ?: [] as $modelFile) {
            $grupo = basename(dirname($modelFile));
            $clase = basename($modelFile, '.php');
            $fqcn = "App\\Models\\{$grupo}\\{$clase}";
            $this->assertTrue(class_exists($fqcn), "El modelo {$fqcn} debe cargar sin errores de herencia.");
        }
    }
}
