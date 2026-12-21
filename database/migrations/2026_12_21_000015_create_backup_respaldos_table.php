<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $securityPdo->exec(
            "CREATE TABLE IF NOT EXISTS respaldo (
                id_respaldo VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_archivo VARCHAR(120) NOT NULL UNIQUE,
                ruta_relativa VARCHAR(200) NOT NULL,
                alcance ENUM('completo','sistema','seguridad') NOT NULL DEFAULT 'completo',
                incluye_media TINYINT(1) NOT NULL DEFAULT 1,
                tamano_bytes BIGINT UNSIGNED NOT NULL DEFAULT 0,
                sha256 CHAR(64) NOT NULL,
                nota VARCHAR(180) NULL,
                origen ENUM('manual','automatico','pre_restauracion','subido') NOT NULL DEFAULT 'manual',
                id_usuario_registro VARCHAR(35) NULL,
                usuario_tag VARCHAR(50) NOT NULL DEFAULT 'sistema',
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_respaldo_creado (creado_en)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $cod = 'BACK';
        $ex = $securityPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :c LIMIT 1');
        $ex->execute([':c' => $cod]);
        $row = $ex->fetch();

        if ($row) {
            $idMod = (string) $row['id_modulo'];
            $securityPdo->prepare(
                "UPDATE modulo SET nombre_modulo = 'Respaldos del Sistema', ruta = 'Backup', orden = 13, estado = 1 WHERE id_modulo = :id"
            )->execute([':id' => $idMod]);
        } else {
            $idMod = 'MOD-BACK-013';
            $securityPdo->prepare(
                "INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                 VALUES (:id, 'BACK', 'Respaldos del Sistema', 'Backup', 13, 1)"
            )->execute([':id' => $idMod]);
        }

        // Solo Gerente General tiene acceso a copias de seguridad y restauración completa
        $securityPdo->prepare(
            "INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
             VALUES ('PER-GER-BACK', 'ROL-GER-001', :mod, 1, 1, 1, 1)"
        )->execute([':mod' => $idMod]);

        foreach (['ROL-ADM-002', 'ROL-JEF-003'] as $rol) {
            $chk = $securityPdo->prepare('SELECT 1 FROM rol WHERE id_rol = :r LIMIT 1');
            $chk->execute([':r' => $rol]);
            if (!$chk->fetch()) {
                continue;
            }
            $idPerm = 'PER-' . substr($rol, 4, 3) . '-BACK';
            $securityPdo->prepare(
                'INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                 VALUES (:id, :rol, :mod, 0, 0, 0, 0)'
            )->execute([':id' => $idPerm, ':rol' => $rol, ':mod' => $idMod]);
        }
    }
};
