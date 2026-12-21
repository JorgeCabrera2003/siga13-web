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
    private string $idRol = '';
    private string $idTrabajador = '';
    private string $username = '';
    private string $identificador = '';
    private string $nombreCompleto = '';
    private string $correo = '';
    private string $password = '';
    private string $passwordActual = '';
    private string $passwordNueva = '';
    private int $estado = 1;
    private string $idImagen = '';
    private string $objetivoFoto = 'ambos';
    private string $tokenHash = '';

    public function setIdUsuario(string $val): void { $this->idUsuario = $this->validarPatron($val, 'id', 'Usuario'); }
    public function setIdRol(string $val): void { $this->idRol = $this->validarPatron($val, 'id', 'Rol'); }
    public function setIdTrabajador(string $val): void { $this->idTrabajador = $this->validarPatron($val, 'id', 'Empleado'); }
    public function setUsername(string $val): void { $this->username = $this->validarPatron($val, 'usuario', 'Usuario para entrar'); }
    public function setIdentificador(string $val): void { $this->identificador = $this->validarPatron($val, 'usuario', 'Usuario o Correo'); }
    public function setNombreCompleto(string $val): void { $this->nombreCompleto = $this->validarPatron($val, 'nombre_objeto', 'Nombre completo'); }
    public function setCorreo(string $val): void { $this->correo = $this->validarPatron($val, 'correo', 'Correo electrónico'); }
    public function setPassword(string $val): void { $this->password = $this->validarPatron($val, 'password', 'Contraseña'); }
    public function setPasswordActual(string $val): void { $this->passwordActual = $this->validarPatron($val, 'password', 'Contraseña actual'); }
    public function setPasswordNueva(string $val): void { $this->passwordNueva = $this->validarPatron($val, 'password', 'Nueva contraseña'); }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }
    public function setIdImagen(string $val): void { $this->idImagen = $this->validarPatron($val, 'id', 'Imagen'); }
    public function setObjetivoFoto(string $val): void
    {
        $this->objetivoFoto = in_array($val, ['ambos', 'usuario', 'empleado'], true) ? $val : 'ambos';
    }
    public function setTokenHash(string $val): void { $this->tokenHash = trim($val); }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'autenticar'            => $this->autenticar(),
            'cerrar_sesion'         => $this->cerrarSesion(),
            'obtener_perfil'        => $this->obtenerPerfil(),
            'actualizar_perfil'     => $this->actualizarPerfil(),
            'cambiar_password'      => $this->cambiarPassword(),
            'actualizar_foto'       => $this->actualizarFoto(),
            'quitar_foto'           => $this->quitarFoto(),
            'listar_admin'          => $this->listarAdmin(),
            'empleados_disponibles' => $this->listarEmpleadosDisponibles(),
            'obtener_admin'         => $this->obtenerAdmin(),
            'registrar_admin'       => $this->registrarAdmin(),
            'modificar_admin'       => $this->modificarAdmin(),
            'eliminar_admin'        => $this->eliminarAdmin(),
            default                 => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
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
             WHERE (u.username = :id1 OR u.correo = :id2) AND u.eliminado_en IS NULL LIMIT 1'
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

    private function listarAdmin(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $sysDb = self::getSystemDbName();

        $usuarios = $secPdo->query(
            "SELECT u.id_usuario, u.id_rol, u.id_trabajador, u.cedula, u.nombre_completo, u.username, u.correo,
                    u.estado, u.ultimo_acceso, u.creado_en,
                    r.nombre_rol,
                    t.rol_oficial, t.especialidad_principal,
                    i.url_acceso AS foto_url
             FROM usuario u
             INNER JOIN rol r ON r.id_rol = u.id_rol
             LEFT JOIN `{$sysDb}`.`trabajador` t ON t.id_trabajador = u.id_trabajador
             LEFT JOIN imagen i ON i.id_imagen = u.id_imagen
             WHERE u.eliminado_en IS NULL
             ORDER BY u.estado DESC, u.nombre_completo ASC"
        )->fetchAll();

        $roles = $secPdo->query(
            'SELECT id_rol, nombre_rol FROM rol WHERE eliminado_en IS NULL AND estado = 1 ORDER BY nombre_rol ASC'
        )->fetchAll();

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => ['usuarios' => $usuarios, 'roles' => $roles]];
    }

    private function listarEmpleadosDisponibles(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $sysDb = self::getSystemDbName();

        $rows = $secPdo->query(
            "SELECT t.id_trabajador, t.cedula, t.nombre_completo, t.rol_oficial, t.especialidad_principal
             FROM `{$sysDb}`.`trabajador` t
             LEFT JOIN usuario u ON u.id_trabajador = t.id_trabajador
             WHERE t.estado = 1 AND u.id_usuario IS NULL
             ORDER BY t.nombre_completo ASC"
        )->fetchAll();

        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function obtenerAdmin(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $sysDb = self::getSystemDbName();
        $stmt = $secPdo->prepare(
            "SELECT u.id_usuario, u.id_rol, u.id_trabajador, u.cedula, u.nombre_completo, u.username, u.correo,
                    u.estado, u.ultimo_acceso, r.nombre_rol,
                    t.rol_oficial, t.especialidad_principal
             FROM usuario u
             INNER JOIN rol r ON r.id_rol = u.id_rol
             LEFT JOIN `{$sysDb}`.`trabajador` t ON t.id_trabajador = u.id_trabajador
             WHERE u.id_usuario = :id AND u.eliminado_en IS NULL LIMIT 1"
        );
        $stmt->execute([':id' => $this->idUsuario]);
        $row = $stmt->fetch();
        $this->DestruirConexion();
        if (!$row) {
            throw new \RuntimeException('Usuario no encontrado.');
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function registrarAdmin(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $sysPdo = $this->LlamarConexion('system');

        $tStmt = $sysPdo->prepare('SELECT id_trabajador, cedula, nombre_completo, rol_oficial, estado FROM trabajador WHERE id_trabajador = :t LIMIT 1');
        $tStmt->execute([':t' => $this->idTrabajador]);
        $trab = $tStmt->fetch();
        if (!$trab || (int) $trab['estado'] !== 1) {
            $this->DestruirConexion();
            throw new \RuntimeException('El empleado seleccionado no existe o está inactivo.');
        }

        $chkTrab = $secPdo->prepare('SELECT id_usuario FROM usuario WHERE id_trabajador = :t LIMIT 1');
        $chkTrab->execute([':t' => $this->idTrabajador]);
        if ($chkTrab->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('Este empleado ya tiene una cuenta de acceso registrada.');
        }

        $rStmt = $secPdo->prepare('SELECT id_rol FROM rol WHERE id_rol = :r AND eliminado_en IS NULL AND estado = 1 LIMIT 1');
        $rStmt->execute([':r' => $this->idRol]);
        if (!$rStmt->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('El rol seleccionado no existe o está suspendido.');
        }

        $this->verificarUnicidadUsuario($secPdo, $this->username, $this->correo);

        $this->idUsuario = self::generarId('USUA');
        $hash = password_hash($this->password, PASSWORD_DEFAULT);

        $secPdo->prepare(
            'INSERT INTO usuario (id_usuario, id_rol, id_trabajador, cedula, nombre_completo, username, correo, password_hash, estado)
             VALUES (:id, :rol, :trab, :ced, :nom, :usr, :cor, :hash, 1)'
        )->execute([
            ':id'   => $this->idUsuario,
            ':rol'  => $this->idRol,
            ':trab' => $this->idTrabajador,
            ':ced'  => $trab['cedula'],
            ':nom'  => $this->nombreCompleto !== '' ? $this->nombreCompleto : $trab['nombre_completo'],
            ':usr'  => $this->username,
            ':cor'  => $this->correo,
            ':hash' => $hash,
        ]);

        $sysPdo->prepare('UPDATE trabajador SET id_usuario_ref = :u WHERE id_trabajador = :t')
            ->execute([':u' => $this->idUsuario, ':t' => $this->idTrabajador]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 201,
            'mensaje'   => "Usuario @{$this->username} creado correctamente.",
            'data'      => ['id_usuario' => $this->idUsuario, 'username' => $this->username, 'id_rol' => $this->idRol],
        ];
    }

    private function modificarAdmin(): array
    {
        $secPdo = $this->LlamarConexion('security');
        $actual = $secPdo->prepare('SELECT id_usuario, id_rol FROM usuario WHERE id_usuario = :id AND eliminado_en IS NULL LIMIT 1');
        $actual->execute([':id' => $this->idUsuario]);
        if (!$actual->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('Usuario no encontrado.');
        }

        $selfId = (string) ($_SESSION['user']['id_usuario'] ?? '');
        $protegido = $this->idUsuario === $selfId || in_array($this->idUsuario, ['USUA-ADM-001', 'USUA-GER-001'], true);
        if ($protegido && $this->estado === 0) {
            $this->DestruirConexion();
            throw new \RuntimeException('No puedes suspender tu propia cuenta ni el usuario principal de gerencia.');
        }

        $rStmt = $secPdo->prepare('SELECT id_rol FROM rol WHERE id_rol = :r AND eliminado_en IS NULL AND estado = 1 LIMIT 1');
        $rStmt->execute([':r' => $this->idRol]);
        if (!$rStmt->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('El rol seleccionado no existe o está suspendido.');
        }

        $this->verificarUnicidadUsuario($secPdo, $this->username, $this->correo, $this->idUsuario);

        $sql = 'UPDATE usuario SET id_rol = :rol, nombre_completo = :nom, username = :usr, correo = :cor, estado = :est';
        $params = [
            ':rol' => $this->idRol,
            ':nom' => $this->nombreCompleto,
            ':usr' => $this->username,
            ':cor' => $this->correo,
            ':est' => $this->estado,
            ':id'  => $this->idUsuario,
        ];
        if ($this->passwordNueva !== '') {
            $sql .= ', password_hash = :hash';
            $params[':hash'] = password_hash($this->passwordNueva, PASSWORD_DEFAULT);
        }
        $secPdo->prepare($sql . ' WHERE id_usuario = :id AND eliminado_en IS NULL')->execute($params);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Cuenta @{$this->username} actualizada correctamente.",
            'data'      => ['id_usuario' => $this->idUsuario, 'username' => $this->username],
        ];
    }

    private function eliminarAdmin(): array
    {
        $selfId = (string) ($_SESSION['user']['id_usuario'] ?? '');
        if ($this->idUsuario === $selfId || in_array($this->idUsuario, ['USUA-ADM-001', 'USUA-GER-001'], true)) {
            throw new \RuntimeException('No puedes enviar a la papelera tu propia cuenta ni los usuarios principales.');
        }

        $secPdo = $this->LlamarConexion('security');
        $stmt = $secPdo->prepare('SELECT id_usuario, username, nombre_completo FROM usuario WHERE id_usuario = :id AND eliminado_en IS NULL LIMIT 1');
        $stmt->execute([':id' => $this->idUsuario]);
        $row = $stmt->fetch();
        if (!$row) {
            $this->DestruirConexion();
            throw new \RuntimeException('Usuario no encontrado.');
        }

        $usuarioElimina = $_SESSION['user']['username'] ?? 'sistema';
        $secPdo->prepare(
            'UPDATE usuario SET eliminado_en = NOW(), eliminado_por = :usu, estado = 0 WHERE id_usuario = :id AND eliminado_en IS NULL'
        )->execute([
            ':id'  => $this->idUsuario,
            ':usu' => substr((string) $usuarioElimina, 0, 35),
        ]);

        $this->DestruirConexion();
        return [
            'ok'        => true,
            'resultado' => 200,
            'mensaje'   => "Usuario @{$row['username']} enviado a la papelera.",
            'data'      => ['id_usuario' => $this->idUsuario, 'username' => $row['username']],
        ];
    }

    private function verificarUnicidadUsuario(\PDO $secPdo, string $username, string $correo, string $excluirId = ''): void
    {
        $condEx = $excluirId !== '' ? ' AND id_usuario <> :id' : '';
        $baseParams = $excluirId !== '' ? [':id' => $excluirId] : [];

        $uStmt = $secPdo->prepare("SELECT id_usuario FROM usuario WHERE LOWER(username) = LOWER(:v){$condEx} LIMIT 1");
        $uStmt->execute(array_merge([':v' => $username], $baseParams));
        if ($uStmt->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('Ya existe una cuenta registrada con ese nombre de usuario.');
        }

        $cStmt = $secPdo->prepare("SELECT id_usuario FROM usuario WHERE LOWER(correo) = LOWER(:v){$condEx} LIMIT 1");
        $cStmt->execute(array_merge([':v' => $correo], $baseParams));
        if ($cStmt->fetch()) {
            $this->DestruirConexion();
            throw new \RuntimeException('Ya existe una cuenta registrada con ese correo electrónico.');
        }
    }
}
