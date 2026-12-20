<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;

final class Usuario extends Database
{
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $identificador = '';
    private string $password = '';
    private string $tokenHash = '';

    public function setIdentificador(string $val): void { $this->identificador = $this->validarPatron($val, 'usuario', 'Usuario o Correo'); }
    public function setPassword(string $val): void { $this->password = $this->validarPatron($val, 'password', 'Contraseña'); }
    public function setTokenHash(string $val): void { $this->tokenHash = trim($val); }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'autenticar'    => $this->autenticar(),
            'cerrar_sesion' => $this->cerrarSesion(),
            default         => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function autenticar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $stmt = $pdo->prepare(
            'SELECT u.id_usuario, u.id_rol, u.cedula, u.nombre_completo, u.username, u.correo, u.password_hash, u.estado, r.nombre_rol
             FROM usuario u INNER JOIN rol r ON r.id_rol = u.id_rol
             WHERE (u.username = :id1 OR u.correo = :id2) LIMIT 1'
        );
        $stmt->execute([':id1' => $this->identificador, ':id2' => $this->identificador]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($this->password, $user['password_hash'])) {
            throw new InvalidArgumentException('Credenciales incorrectas. Verifica tu usuario y contraseña.');
        }
        if ((int) $user['estado'] !== 1) {
            throw new InvalidArgumentException('Tu cuenta está inactiva. Contacta al Gerente General.');
        }

        $pStmt = $pdo->prepare(
            'SELECT m.codigo_modulo, m.nombre_modulo, m.ruta, p.puede_ver, p.puede_crear, p.puede_editar, p.puede_eliminar
             FROM permiso p INNER JOIN modulo m ON m.id_modulo = p.id_modulo
             WHERE p.id_rol = :rol AND m.estado = 1 ORDER BY m.orden ASC'
        );
        $pStmt->execute([':rol' => $user['id_rol']]);
        $permisos = [];
        foreach ($pStmt->fetchAll() as $p) {
            $permisos[$p['codigo_modulo']] = [
                'nombre'         => $p['nombre_modulo'],
                'ruta'           => $p['ruta'],
                'puede_ver'      => (int) $p['puede_ver'],
                'puede_crear'    => (int) $p['puede_crear'],
                'puede_editar'   => (int) $p['puede_editar'],
                'puede_eliminar' => (int) $p['puede_eliminar'],
            ];
        }

        $tokenHash = hash('sha256', bin2hex(random_bytes(32)));
        $pdo->prepare(
            'INSERT INTO sesion (id_sesion, id_usuario, token_hash, ip_origen, user_agent, fecha_inicio, expira_en, activa)
             VALUES (:id, :usu, :tok, :ip, :ua, NOW(), DATE_ADD(NOW(), INTERVAL 8 HOUR), 1)'
        )->execute([
            ':id'  => self::generarId('SESI'),
            ':usu' => $user['id_usuario'],
            ':tok' => $tokenHash,
            ':ip'  => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ':ua'  => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'CLI'), 0, 250),
        ]);

        $pdo->prepare('UPDATE usuario SET ultimo_acceso = NOW() WHERE id_usuario = :id')->execute([':id' => $user['id_usuario']]);
        unset($user['password_hash']);
        $user['token_hash'] = $tokenHash;
        $user['permisos'] = $permisos;
        $this->DestruirConexion();

        return ['ok' => true, 'resultado' => 200, 'datos' => $user];
    }

    private function cerrarSesion(): array
    {
        if ($this->tokenHash !== '') {
            $pdo = $this->LlamarConexion('security');
            $pdo->prepare('UPDATE sesion SET activa = 0 WHERE token_hash = :tok')->execute([':tok' => $this->tokenHash]);
            $this->DestruirConexion();
        }
        return ['ok' => true, 'resultado' => 200];
    }
}
