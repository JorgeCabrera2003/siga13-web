<?php

declare(strict_types=1);

namespace App\Core;

use Dotenv\Dotenv;
use PDO;
use PDOException;

/**
 * Gestor de conexiones PDO dual (siga13_seguridad + siga13_sistema).
 * Compatible con CLI (Windows/Linux), Apache y Docker.
 */
final class Database
{
    /** @var array<string, PDO> */
    private static array $instances = [];
    private static bool $envLoaded = false;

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
        if (!$allowEmpty && $str === '') {
            return $default;
        }
        return $str;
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
            $dbName = ($type === 'security')
                ? self::getSecurityDbName()
                : self::getSystemDbName();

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

    public static function resetConnections(): void
    {
        self::$instances = [];
    }
}
