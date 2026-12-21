<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $cols = [
            'tasa_usdt'              => 'ALTER TABLE tasa_bcv ADD COLUMN tasa_usdt DECIMAL(12,4) NULL DEFAULT NULL AFTER tasa_bs_por_usd',
            'tasa_paralelo'          => 'ALTER TABLE tasa_bcv ADD COLUMN tasa_paralelo DECIMAL(12,4) NULL DEFAULT NULL AFTER tasa_usdt',
            'ventana_actualizacion'  => "ALTER TABLE tasa_bcv ADD COLUMN ventana_actualizacion ENUM('MANANA','TARDE','MANUAL') NOT NULL DEFAULT 'MANUAL' AFTER fuente",
            'actualizado_en'         => 'ALTER TABLE tasa_bcv ADD COLUMN actualizado_en DATETIME NULL DEFAULT NULL AFTER creado_en',
        ];

        foreach ($cols as $col => $sql) {
            $exists = $systemPdo->query("SHOW COLUMNS FROM tasa_bcv LIKE '{$col}'")->fetch();
            if (!$exists) {
                $systemPdo->exec($sql);
            }
        }

        // Activar módulo Tasa BCV en seguridad y asignar permisos
        $existeMod = $securityPdo->query("SELECT id_modulo FROM modulo WHERE codigo_modulo = 'BCV' LIMIT 1")->fetch();
        if ($existeMod) {
            $securityPdo->prepare("UPDATE modulo SET ruta = 'TasaBcv', estado = 1 WHERE codigo_modulo = 'BCV'")->execute();
            $idMod = (string) $existeMod['id_modulo'];
        } else {
            $idMod = 'MOD-BCV-006';
            $securityPdo->prepare(
                "INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                 VALUES ('MOD-BCV-006', 'BCV', 'Tasa BCV', 'TasaBcv', 6, 1)"
            )->execute();
        }

        foreach (['ROL-GER-001', 'ROL-ADM-002'] as $rol) {
            $idPerm = 'PER-' . substr($rol, 4, 3) . '-BCV';
            $securityPdo->prepare(
                'INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                 VALUES (:id, :rol, :mod, 1, 1, 1, 0)'
            )->execute([
                ':id'  => $idPerm,
                ':rol' => $rol,
                ':mod' => $idMod,
            ]);
        }
    }
};
