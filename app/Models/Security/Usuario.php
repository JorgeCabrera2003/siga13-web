<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;

final class Usuario
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection('security');
    }

    public function autenticar(string $identificador, string $password): array
    {
        $identificador = $this->validarPatron($identificador, 'usuario', 'Usuario o Correo');
        $password = $this->validarPatron($password, 'password', 'Contraseña');

        $stmt = $this->pdo->prepare(
            'SELECT u.id_usuario, u.id_rol, u.cedula, u.nombre_completo, u.username, u.correo, u.password_hash, u.estado, r.nombre_rol
             FROM usuario u
             INNER JOIN rol r ON r.id_rol = u.id_rol
             WHERE (u.username = :id1 OR u.correo = :id2)
             LIMIT 1'
        );
        $stmt->execute([':id1' => $identificador, ':id2' => $identificador]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            throw new InvalidArgumentException('Credenciales incorrectas. Verifica tu usuario y contraseña.');
        }

        if ((int) $user['estado'] !== 1) {
            throw new InvalidArgumentException('Tu cuenta está inactiva. Contacta al Gerente General.');
        }

        $permisosStmt = $this->pdo->prepare(
            'SELECT m.codigo_modulo, m.nombre_modulo, m.ruta, p.puede_ver, p.puede_crear, p.puede_editar, p.puede_eliminar
             FROM permiso p
             INNER JOIN modulo m ON m.id_modulo = p.id_modulo
             WHERE p.id_rol = :rol AND m.estado = 1
             ORDER BY m.orden ASC'
        );
        $permisosStmt->execute([':rol' => $user['id_rol']]);
        $permisos = [];
        foreach ($permisosStmt->fetchAll() as $p) {
            $permisos[$p['codigo_modulo']] = [
                'nombre' => $p['nombre_modulo'],
                'ruta' => $p['ruta'],
                'puede_ver' => (int) $p['puede_ver'],
                'puede_crear' => (int) $p['puede_crear'],
                'puede_editar' => (int) $p['puede_editar'],
                'puede_eliminar' => (int) $p['puede_eliminar'],
            ];
        }

        // Registrar sesión activa en BD
        $tokenPlano = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $tokenPlano);
        $idSesion = self::generarId('SESI');

        $sesStmt = $this->pdo->prepare(
            'INSERT INTO sesion (id_sesion, id_usuario, token_hash, ip_origen, user_agent, fecha_inicio, expira_en, activa)
             VALUES (:id, :usu, :tok, :ip, :ua, NOW(), DATE_ADD(NOW(), INTERVAL 8 HOUR), 1)'
        );
        $sesStmt->execute([
            ':id' => $idSesion,
            ':usu' => $user['id_usuario'],
            ':tok' => $tokenHash,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ':ua' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'CLI'), 0, 250),
        ]);

        $upd = $this->pdo->prepare('UPDATE usuario SET ultimo_acceso = NOW() WHERE id_usuario = :id');
        $upd->execute([':id' => $user['id_usuario']]);

        unset($user['password_hash']);
        $user['token_hash'] = $tokenHash;
        $user['permisos'] = $permisos;
        return $user;
    }

    public function cerrarSesion(string $tokenHash): void
    {
        if ($tokenHash === '') {
            return;
        }
        $stmt = $this->pdo->prepare('UPDATE sesion SET activa = 0 WHERE token_hash = :tok');
        $stmt->execute([':tok' => $tokenHash]);
    }
}
