<?php

declare(strict_types=1);

namespace App\Models\Security;

use App\Core\Database;
use App\Traits\CrudEntityTrait;
use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Modelo dueño exclusivo de la tabla siga13_seguridad.usuario (SRP).
 */
final class Usuario extends Database
{
    use CrudEntityTrait;
    use IdGeneratorTrait;
    use ValidationTrait;

    private string $idUsuario = '';
    private string $idRol = '';
    private string $idTrabajador = '';
    private string $cedula = '';
    private string $username = '';
    private string $identificador = '';
    private string $nombreCompleto = '';
    private string $correo = '';
    private string $password = '';
    private string $passwordActual = '';
    private string $passwordNueva = '';
    private int $estado = 1;
    private ?string $idImagen = null;

    public function setIdUsuario(string $val): void { $this->idUsuario = $this->validarPatron($val, 'id', 'Usuario'); }
    public function setIdRol(string $val): void { $this->idRol = $this->validarPatron($val, 'id', 'Rol'); }
    public function setIdTrabajador(string $val): void { $this->idTrabajador = $this->validarPatron($val, 'id', 'Empleado'); }
    public function setCedula(string $val): void { $this->cedula = strtoupper($this->validarPatron($val, 'cedula_rif', 'Cédula')); }
    public function setUsername(string $val): void { $this->username = $this->validarPatron($val, 'usuario', 'Usuario para entrar'); }
    public function setIdentificador(string $val): void { $this->identificador = $this->validarPatron($val, 'usuario', 'Usuario o Correo'); }
    public function setNombreCompleto(string $val): void { $this->nombreCompleto = $this->validarPatron($val, 'nombre_objeto', 'Nombre completo'); }
    public function setCorreo(string $val): void { $this->correo = $this->validarPatron($val, 'correo', 'Correo electrónico'); }
    public function setPassword(string $val): void { $this->password = $this->validarPatron($val, 'password', 'Contraseña'); }
    public function setPasswordActual(string $val): void { $this->passwordActual = $this->validarPatron($val, 'password', 'Contraseña actual'); }
    public function setPasswordNueva(string $val): void { $this->passwordNueva = $this->validarPatron($val, 'password', 'Nueva contraseña'); }
    public function setEstado(int $val): void { $this->estado = $val === 1 ? 1 : 0; }
    public function setIdImagen(?string $val): void
    {
        $this->idImagen = ($val === null || trim($val) === '')
            ? null
            : $this->validarPatron($val, 'id', 'Imagen');
    }

    public function Transaccion(array $peticion): array
    {
        return match ($peticion['peticion'] ?? '') {
            'autenticar'             => $this->autenticar(),
            'obtener'                => $this->obtenerPorId(),
            'listar'                 => $this->listar(),
            'mapa_todos'             => $this->mapaTodos(),
            'trabajadores_vinculados'=> $this->idsTrabajadoresVinculados(),
            'contar_por_roles'       => $this->contarPorRoles(),
            'ids_imagenes_en_uso'    => $this->idsImagenesEnUso(),
            'actualizar_perfil'      => $this->actualizarPerfil(),
            'cambiar_password'       => $this->cambiarPassword(),
            'actualizar_foto'        => $this->actualizarFoto(),
            'registrar'              => $this->registrar(),
            'modificar_admin'        => $this->modificarAdmin(),
            'eliminar_admin'         => $this->eliminarAdmin(),
            default                  => ['ok' => false, 'resultado' => 400, 'mensaje' => 'Petición no válida.'],
        };
    }

    private function autenticar(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $stmt = $pdo->prepare(
                'SELECT id_usuario, id_rol, id_trabajador, id_imagen, cedula, nombre_completo, username, correo, password_hash, estado
                 FROM usuario
                 WHERE (username = :id1 OR correo = :id2) AND eliminado_en IS NULL LIMIT 1'
            );
            $stmt->execute([':id1' => $this->identificador, ':id2' => $this->identificador]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($this->password, (string) $user['password_hash'])) {
                throw new InvalidArgumentException('Credenciales incorrectas. Verifica tu usuario y contraseña.');
            }
            if ((int) $user['estado'] !== 1) {
                throw new InvalidArgumentException('Tu cuenta está inactiva. Contacta al Gerente General.');
            }

            $pdo->prepare('UPDATE usuario SET ultimo_acceso = NOW() WHERE id_usuario = :id')->execute([':id' => $user['id_usuario']]);
            unset($user['password_hash']);

            return ['ok' => true, 'resultado' => 200, 'data' => $user];
        });
    }

    private function obtenerPorId(): array
    {
        $pdo = $this->LlamarConexion('security');
        $row = $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
        unset($row['password_hash']);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $row];
    }

    private function listar(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_usuario, id_rol, id_trabajador, id_imagen, cedula, nombre_completo, username, correo, estado, ultimo_acceso, creado_en
             FROM usuario
             WHERE eliminado_en IS NULL
             ORDER BY estado DESC, nombre_completo ASC'
        )->fetchAll();
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $rows];
    }

    private function mapaTodos(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_usuario, id_rol, username, nombre_completo, correo, estado FROM usuario'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_usuario']] = $r;
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function idsTrabajadoresVinculados(): array
    {
        $pdo = $this->LlamarConexion('security');
        $ids = $pdo->query('SELECT DISTINCT id_trabajador FROM usuario WHERE id_trabajador IS NOT NULL')->fetchAll(\PDO::FETCH_COLUMN);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $ids ?: []];
    }

    private function contarPorRoles(): array
    {
        $pdo = $this->LlamarConexion('security');
        $rows = $pdo->query(
            'SELECT id_rol, COUNT(*) AS total FROM usuario WHERE eliminado_en IS NULL GROUP BY id_rol'
        )->fetchAll();
        $this->DestruirConexion();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['id_rol']] = (int) $r['total'];
        }
        return ['ok' => true, 'resultado' => 200, 'data' => $map];
    }

    private function idsImagenesEnUso(): array
    {
        $pdo = $this->LlamarConexion('security');
        $ids = $pdo->query('SELECT DISTINCT id_imagen FROM usuario WHERE id_imagen IS NOT NULL')->fetchAll(\PDO::FETCH_COLUMN);
        $this->DestruirConexion();
        return ['ok' => true, 'resultado' => 200, 'data' => $ids ?: []];
    }

    private function actualizarPerfil(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
            $this->asegurarValorUnicoTabla(
                $pdo, 'usuario', 'correo', $this->correo, 'id_usuario', $this->idUsuario,
                'Ya existe una cuenta registrada con ese correo electrónico.', null, false
            );

            $pdo->prepare('UPDATE usuario SET nombre_completo = :nom, correo = :cor WHERE id_usuario = :id')
                ->execute([':nom' => $this->nombreCompleto, ':cor' => $this->correo, ':id' => $this->idUsuario]);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => 'Tus datos de perfil se actualizaron correctamente.',
                'data'      => ['nombre_completo' => $this->nombreCompleto, 'correo' => $this->correo],
            ];
        });
    }

    private function cambiarPassword(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $row = $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');

            if (!password_verify($this->passwordActual, (string) $row['password_hash'])) {
                throw new InvalidArgumentException('La contraseña actual no coincide.');
            }

            $pdo->prepare('UPDATE usuario SET password_hash = :hash WHERE id_usuario = :id')
                ->execute([':hash' => password_hash($this->passwordNueva, PASSWORD_DEFAULT), ':id' => $this->idUsuario]);

            return ['ok' => true, 'resultado' => 200, 'mensaje' => 'Tu contraseña se cambió correctamente.'];
        });
    }

    private function actualizarFoto(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
            $pdo->prepare('UPDATE usuario SET id_imagen = :img WHERE id_usuario = :id')
                ->execute([':img' => $this->idImagen, ':id' => $this->idUsuario]);

            return [
                'ok'        => true,
                'resultado' => 200,
                'data'      => ['id_usuario' => $this->idUsuario, 'id_imagen' => $this->idImagen],
            ];
        });
    }

    private function registrar(): array
    {
        return $this->conTransaccion('security', function (PDO $pdo): array {
            $chkTrab = $pdo->prepare('SELECT id_usuario FROM usuario WHERE id_trabajador = :t LIMIT 1');
            $chkTrab->execute([':t' => $this->idTrabajador]);
            if ($chkTrab->fetch()) {
                throw new RuntimeException('Este empleado ya tiene una cuenta de acceso registrada.');
            }

            $this->verificarUnicidad($pdo, $this->username, $this->correo);

            $this->idUsuario = self::generarId('USUA');
            $pdo->prepare(
                'INSERT INTO usuario (id_usuario, id_rol, id_trabajador, cedula, nombre_completo, username, correo, password_hash, estado)
                 VALUES (:id, :rol, :trab, :ced, :nom, :usr, :cor, :hash, 1)'
            )->execute([
                ':id'   => $this->idUsuario,
                ':rol'  => $this->idRol,
                ':trab' => $this->idTrabajador,
                ':ced'  => $this->cedula,
                ':nom'  => $this->nombreCompleto,
                ':usr'  => $this->username,
                ':cor'  => $this->correo,
                ':hash' => password_hash($this->password, PASSWORD_DEFAULT),
            ]);

            return [
                'ok'        => true,
                'resultado' => 201,
                'mensaje'   => "Usuario @{$this->username} creado correctamente.",
                'data'      => ['id_usuario' => $this->idUsuario, 'username' => $this->username, 'id_rol' => $this->idRol],
            ];
        });
    }

    private function modificarAdmin(): array
    {
        $selfId = (string) ($_SESSION['user']['id_usuario'] ?? '');
        $protegido = $this->idUsuario === $selfId || in_array($this->idUsuario, ['USUA-ADM-001', 'USUA-GER-001'], true);
        if ($protegido && $this->estado === 0) {
            throw new RuntimeException('No puedes suspender tu propia cuenta ni el usuario principal de gerencia.');
        }

        return $this->conTransaccion('security', function (PDO $pdo): array {
            $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
            $this->verificarUnicidad($pdo, $this->username, $this->correo, $this->idUsuario);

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
            $pdo->prepare($sql . ' WHERE id_usuario = :id AND eliminado_en IS NULL')->execute($params);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Cuenta @{$this->username} actualizada correctamente.",
                'data'      => ['id_usuario' => $this->idUsuario, 'username' => $this->username],
            ];
        });
    }

    private function eliminarAdmin(): array
    {
        $selfId = (string) ($_SESSION['user']['id_usuario'] ?? '');
        if ($this->idUsuario === $selfId || in_array($this->idUsuario, ['USUA-ADM-001', 'USUA-GER-001'], true)) {
            throw new RuntimeException('No puedes enviar a la papelera tu propia cuenta ni los usuarios principales.');
        }

        return $this->conTransaccion('security', function (PDO $pdo): array {
            $row = $this->buscarRegistroTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, 'Usuario');
            $this->marcarEliminacionLogicaTabla($pdo, 'usuario', 'id_usuario', $this->idUsuario, true);

            return [
                'ok'        => true,
                'resultado' => 200,
                'mensaje'   => "Usuario @{$row['username']} enviado a la papelera.",
                'data'      => ['id_usuario' => $this->idUsuario, 'username' => $row['username']],
            ];
        });
    }

    private function verificarUnicidad(PDO $pdo, string $username, string $correo, string $excluirId = ''): void
    {
        $this->asegurarValorUnicoTabla(
            $pdo, 'usuario', 'username', $username, 'id_usuario', $excluirId,
            'Ya existe una cuenta registrada con ese nombre de usuario.', null, false
        );
        $this->asegurarValorUnicoTabla(
            $pdo, 'usuario', 'correo', $correo, 'id_usuario', $excluirId,
            'Ya existe una cuenta registrada con ese correo electrónico.', null, false
        );
    }
}
