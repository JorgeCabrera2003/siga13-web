<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Columnas de eliminación lógica para Roles, Usuarios y Métodos de Pago
        $alterarSoftDelete = static function (PDO $pdo, string $tabla): void {
            if (!$pdo->query("SHOW COLUMNS FROM `{$tabla}` LIKE 'eliminado_en'")->fetch()) {
                $pdo->exec("ALTER TABLE `{$tabla}` ADD COLUMN eliminado_en DATETIME NULL DEFAULT NULL");
            }
            if (!$pdo->query("SHOW COLUMNS FROM `{$tabla}` LIKE 'eliminado_por'")->fetch()) {
                $pdo->exec("ALTER TABLE `{$tabla}` ADD COLUMN eliminado_por VARCHAR(35) NULL DEFAULT NULL");
            }
            if (!$pdo->query("SHOW INDEX FROM `{$tabla}` WHERE Key_name = 'idx_{$tabla}_eliminado'")->fetch()) {
                $pdo->exec("ALTER TABLE `{$tabla}` ADD INDEX `idx_{$tabla}_eliminado` (eliminado_en)");
            }
        };

        $alterarSoftDelete($securityPdo, 'rol');
        $alterarSoftDelete($securityPdo, 'usuario');
        $alterarSoftDelete($systemPdo, 'metodo_pago');

        // 2. Registrar módulos de Seguridad y Auxiliares pendientes
        $modulos = [
            ['id' => 'MOD-MPAG-009', 'cod' => 'MPAG', 'nom' => 'Métodos de Pago',      'ruta' => 'MetodoPago', 'ord' => 9],
            ['id' => 'MOD-BITA-010', 'cod' => 'BITA', 'nom' => 'Bitácora y Auditoría', 'ruta' => 'Bitacora',   'ord' => 10],
            ['id' => 'MOD-ROLE-011', 'cod' => 'ROLE', 'nom' => 'Roles y Permisos',     'ruta' => 'Rol',        'ord' => 11],
            ['id' => 'MOD-USUA-012', 'cod' => 'USUA', 'nom' => 'Usuarios del Sistema', 'ruta' => 'Usuario',    'ord' => 12],
        ];

        $permisosPorRol = [
            'ROL-GER-001' => [
                'MPAG' => [1, 1, 1, 1],
                'BITA' => [1, 0, 0, 0],
                'ROLE' => [1, 1, 1, 1],
                'USUA' => [1, 1, 1, 1],
            ],
            'ROL-ADM-002' => [
                'MPAG' => [1, 1, 1, 0],
                'BITA' => [1, 0, 0, 0],
                'ROLE' => [0, 0, 0, 0],
                'USUA' => [0, 0, 0, 0],
            ],
            'ROL-JEF-003' => [
                'MPAG' => [1, 0, 0, 0],
                'BITA' => [0, 0, 0, 0],
                'ROLE' => [0, 0, 0, 0],
                'USUA' => [0, 0, 0, 0],
            ],
        ];

        foreach ($modulos as $m) {
            $ex = $securityPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :c LIMIT 1');
            $ex->execute([':c' => $m['cod']]);
            $row = $ex->fetch();
            if ($row) {
                $idMod = (string) $row['id_modulo'];
                $securityPdo->prepare('UPDATE modulo SET nombre_modulo = :n, ruta = :r, orden = :o, estado = 1 WHERE id_modulo = :id')
                    ->execute([':n' => $m['nom'], ':r' => $m['ruta'], ':o' => $m['ord'], ':id' => $idMod]);
            } else {
                $idMod = $m['id'];
                $securityPdo->prepare(
                    'INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                     VALUES (:id, :c, :n, :r, :o, 1)'
                )->execute([':id' => $idMod, ':c' => $m['cod'], ':n' => $m['nom'], ':r' => $m['ruta'], ':o' => $m['ord']]);
            }

            foreach ($permisosPorRol as $rol => $mapaCod) {
                $rolExiste = $securityPdo->prepare('SELECT 1 FROM rol WHERE id_rol = :r LIMIT 1');
                $rolExiste->execute([':r' => $rol]);
                if (!$rolExiste->fetch()) {
                    continue;
                }
                [$ver, $crear, $editar, $elim] = $mapaCod[$m['cod']];
                $idPerm = 'PER-' . substr($rol, 4, 3) . '-' . $m['cod'];
                $securityPdo->prepare(
                    'INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                     VALUES (:id, :rol, :mod, :v, :c, :e, :d)'
                )->execute([
                    ':id'  => $idPerm,
                    ':rol' => $rol,
                    ':mod' => $idMod,
                    ':v'   => $ver,
                    ':c'   => $crear,
                    ':e'   => $editar,
                    ':d'   => $elim,
                ]);
            }
        }
    }
};
