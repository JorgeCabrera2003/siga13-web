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

    private string $idUsuario = '';
    private string $identificador = '';
    private string $nombreCompleto = '';
    private string $correo = '';
    private string $password = '';
    private string $passwordActual = '';
    private string $passwordNueva = '';
    private string $idImagen = '';
    private string $objetivoFoto = 'ambos';
    private string $tokenHash = '';

    public function setIdUsuario(string $val): void { $this->idUsuario = $this->validarPatron($val, 'id', 'Usuario'); }
    public function setIdentificador(string $val): void { $this->identificador = $this->validarPatron($val, 'usuario', 'Usuario o Correo'); }
    public function setNombreCompleto(string $val): void { $this->nombreCompleto = $this->validarPatron($val, 'nombre_objeto', 'Nombre completo'); }
    public function setCorreo(string $val): void { $this->correo = $this->validarPatron($val, 'correo', 'Correo electrónico'); }
    public function setPassword(string $val): void { $this->password = $this->validarPatron($val, 'password', 'Contraseña'); }
    public function setPasswordActual(string $val): void { $this->passwordActual = $this->validarPatron($val, 'password', 'Contraseña actual'); }
    public function setPasswordNueva(string $val): void { $this->passwordNueva = $this->validarPatron($val, 'password', 'Nueva contraseña'); }
    public function setIdImagen(string $val): void { $this->idImagen = $this->validarPatron($val, 'id', 'Imagen'); }
    public function setObjetivoFoto(string $val): void
    {
        $this->objetivoFoto = in_array($val, ['ambos', 'usuario', 'empleado'], true) ? $val : 'ambos';
    }
    public function setTokenHash(string $val): void { $this->tokenHash = trim($val); }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'autenticar'       => $this->autenticar(),
            'cerrar_sesion'    => $this->cerrarSesion(),
            'obtener_perfil'   => $this->obtenerPerfil(),
            'actualizar_perfil'=> $this->actualizarPerfil(),
            'cambiar_password' => $this->cambiarPassword(),
            'actualizar_foto'  => $this->actualizarFoto(),
            'quitar_foto'      => $this->quitarFoto(),
            default            => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function autenticar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $stmt = $pdo->prepare(
            'SELECT u.id_usuario, u.id_rol, u.id_trabajador, u.id_imagen, u.cedula, u.nombre_completo, u.username, u.correo, u.password_hash, u.estado,
                    r.nombre_rol, i.url_acceso AS foto_url
             FROM usuario u
             INNER JOIN rol r ON r.id_rol = u.id_rol
             LEFT JOIN imagen i ON i.id_imagen = u.id_imagen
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

    private function obtenerPerfil(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $stmt = $secPdo->prepare(
            'SELECT u.id_usuario, u.id_trabajador, u.id_imagen, u.cedula, u.nombre_completo, u.username, u.correo, u.estado, u.ultimo_acceso, u.creado_en,
                    r.nombre_rol, r.descripcion AS rol_descripcion, i.url_acceso AS foto_url
             FROM usuario u
             INNER JOIN rol r ON r.id_rol = u.id_rol
             LEFT JOIN imagen i ON i.id_imagen = u.id_imagen
             WHERE u.id_usuario = :id LIMIT 1'
        );
        $stmt->execute([':id' => $this->idUsuario]);
        $perfil = $stmt->fetch();
        if (!$perfil) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('No se encontró la información de tu usuario.');
        }

        $empleado = null;
        if (!empty($perfil['id_trabajador'])) {
            $secDb = self::getSecurityDbName();
            $sysPdo = $this->LlamarConexion('system');
            $tStmt = $sysPdo->prepare(
                "SELECT t.id_trabajador, t.id_imagen, t.cedula, t.nombre_completo, t.rol_oficial, t.especialidad_principal, t.tipo_pago,
                        ti.url_acceso AS foto_url
                 FROM trabajador t
                 LEFT JOIN `{$secDb}`.`imagen` ti ON ti.id_imagen = t.id_imagen
                 WHERE t.id_trabajador = :id LIMIT 1"
            );
            $tStmt->execute([':id' => $perfil['id_trabajador']]);
            $empleado = $tStmt->fetch() ?: null;
        }

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => ['usuario' => $perfil, 'empleado' => $empleado]];
    }

    private function actualizarPerfil(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $this->assertRecordExists($secPdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
        $this->assertUnique($secPdo, 'usuario', 'correo', $this->correo, 'id_usuario', $this->idUsuario, 'usuario');

        $secPdo->prepare('UPDATE usuario SET nombre_completo = :nom, correo = :cor WHERE id_usuario = :id')
            ->execute([
                ':nom' => $this->nombreCompleto,
                ':cor' => $this->correo,
                ':id'  => $this->idUsuario,
            ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Tus datos de perfil se actualizaron correctamente.',
            'data'      => ['nombre_completo' => $this->nombreCompleto, 'correo' => $this->correo],
        ];
    }

    private function cambiarPassword(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $row = $this->assertRecordExists($secPdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');

        if (!password_verify($this->passwordActual, (string) $row['password_hash'])) {
            $this->DestruirConexion();
            throw new InvalidArgumentException('La contraseña actual no coincide.');
        }

        $nuevoHash = password_hash($this->passwordNueva, PASSWORD_DEFAULT);
        $secPdo->prepare('UPDATE usuario SET password_hash = :hash WHERE id_usuario = :id')
            ->execute([':hash' => $nuevoHash, ':id' => $this->idUsuario]);

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Tu contraseña se cambió correctamente.'];
    }

    private function actualizarFoto(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $userRow = $this->assertRecordExists($secPdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
        $imgRow = $this->assertRecordExists($secPdo, 'imagen', 'id_imagen', $this->idImagen, 'Imagen');

        if (in_array($this->objetivoFoto, ['usuario', 'ambos'], true)) {
            $secPdo->prepare('UPDATE usuario SET id_imagen = :img WHERE id_usuario = :id')
                ->execute([':img' => $this->idImagen, ':id' => $this->idUsuario]);
        }

        if (in_array($this->objetivoFoto, ['empleado', 'ambos'], true) && !empty($userRow['id_trabajador'])) {
            $sysPdo = $this->LlamarConexion('system');
            $sysPdo->prepare('UPDATE trabajador SET id_imagen = :img WHERE id_trabajador = :trab')
                ->execute([':img' => $this->idImagen, ':trab' => $userRow['id_trabajador']]);
        }

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => match ($this->objetivoFoto) {
                'usuario'  => 'Foto de perfil de usuario actualizada.',
                'empleado' => 'Foto de la ficha de empleado actualizada.',
                default    => 'Foto de usuario y ficha de empleado actualizada.',
            },
            'data' => [
                'id_imagen' => $this->idImagen,
                'foto_url'  => $imgRow['url_acceso'],
                'objetivo'  => $this->objetivoFoto,
            ],
        ];
    }

    private function quitarFoto(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $userRow = $this->assertRecordExists($secPdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');

        if (in_array($this->objetivoFoto, ['usuario', 'ambos'], true)) {
            $secPdo->prepare('UPDATE usuario SET id_imagen = NULL WHERE id_usuario = :id')
                ->execute([':id' => $this->idUsuario]);
        }

        if (in_array($this->objetivoFoto, ['empleado', 'ambos'], true) && !empty($userRow['id_trabajador'])) {
            $sysPdo = $this->LlamarConexion('system');
            $sysPdo->prepare('UPDATE trabajador SET id_imagen = NULL WHERE id_trabajador = :trab')
                ->execute([':trab' => $userRow['id_trabajador']]);
        }

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => 'Foto eliminada del perfil.',
            'data'      => ['objetivo' => $this->objetivoFoto],
        ];
    }
}
