<?php

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;
use PDO;
use PDOException;
use Throwable;

/**
 * Clase abstracta de conexión PDO dual (siga13_seguridad + siga13_sistema).
 * Heredada por todos los Modelos (extends Database).
 */
abstract class Database
{
    /** @var array<string, PDO> */
    private static array $instances = [];
    private static bool $envLoaded = false;
    protected ?PDO $pdo = null;
    private ?string $currentDbType = null;

    public static function loadEnv(): void
    {
        if (self::$envLoaded) {
            return;
        }
        $root = dirname(__DIR__, 2);
        if (class_exists(Dotenv::class) && file_exists($root . DIRECTORY_SEPARATOR . '.env')) {
            Dotenv::createImmutable($root)->safeLoad();
        }
        self::$envLoaded = true;
    }

    public static function env(string $key, string $default = '', bool $allowEmpty = false): string
    {
        self::loadEnv();
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === null) {
            return $default;
        }
        $str = (string) $val;
        return (!$allowEmpty && $str === '') ? $default : $str;
    }

    public static function getSecurityDbName(): string
    {
        return self::env('DB_NAME_SECURITY', 'siga13_seguridad');
    }

    public static function getSystemDbName(): string
    {
        return self::env('DB_NAME_SYSTEM', 'siga13_sistema');
    }

    public static function getRawConnection(): PDO
    {
        $host = self::env('DB_HOST', '127.0.0.1');
        $port = self::env('DB_PORT', '3306');
        $user = self::env('DB_USER', 'root');
        $pass = self::env('DB_PASS', 'root', true);

        return new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function getConnection(string $type = 'system'): PDO
    {
        if (!isset(self::$instances[$type])) {
            $dbName = ($type === 'security') ? self::getSecurityDbName() : self::getSystemDbName();
            $host = self::env('DB_HOST', '127.0.0.1');
            $port = self::env('DB_PORT', '3306');
            $user = self::env('DB_USER', 'root');
            $pass = self::env('DB_PASS', 'root', true);

            try {
                self::$instances[$type] = new PDO(
                    "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                throw new PDOException("Error de conexión ({$type}): " . $e->getMessage(), (int) $e->getCode(), $e);
            }
        }
        return self::$instances[$type];
    }

    /**
     * Ejecuta una operación dentro de una transacción PDO atómica (beginTransaction / commit / rollBack).
     * Si ya existe una transacción abierta en la conexión, participa en ella sin abrir otra.
     *
     * @template T
     * @param callable(PDO): T $operacion
     * @return T
     */
    public static function ejecutarEnTransaccion(string $type, callable $operacion): mixed
    {
        $pdo = self::getConnection($type);
        $esRaiz = !$pdo->inTransaction();

        if ($esRaiz) {
            $pdo->beginTransaction();
        }

        try {
            $resultado = $operacion($pdo);
            if ($esRaiz && $pdo->inTransaction()) {
                $pdo->commit();
            }
            return $resultado;
        } catch (Throwable $e) {
            if ($esRaiz && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Atajo protegido para que los modelos ejecuten sus escrituras con commit/rollBack automático.
     *
     * @template T
     * @param callable(PDO): T $operacion
     * @return T
     */
    protected function conTransaccion(string $nombreBD, callable $operacion): mixed
    {
        return self::ejecutarEnTransaccion($nombreBD, function (PDO $pdo) use ($nombreBD, $operacion): mixed {
            $this->pdo = $pdo;
            $this->currentDbType = $nombreBD;
            try {
                return $operacion($pdo);
            } finally {
                $this->DestruirConexion();
            }
        });
    }

    protected function LlamarConexion(string $nombreBD = 'system', ?PDO &$pdo = null): PDO
    {
        if ($pdo !== null) {
            $this->pdo = $pdo;
            $this->currentDbType = $nombreBD;
        }
        if ($this->pdo === null || $this->currentDbType !== $nombreBD) {
            $this->pdo = self::getConnection($nombreBD);
            $this->currentDbType = $nombreBD;
        }
        return $this->pdo;
    }

    protected function DestruirConexion(bool $cerrar = true): void
    {
        if ($cerrar) {
            $this->pdo = null;
            $this->currentDbType = null;
        }
    }

    public static function resetConnections(): void
    {
        self::$instances = [];
    }
}
