<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Soporte de borrado lógico en puesto_taller
        foreach ([
            'eliminado_en'  => 'ALTER TABLE puesto_taller ADD COLUMN eliminado_en DATETIME NULL DEFAULT NULL',
            'eliminado_por' => 'ALTER TABLE puesto_taller ADD COLUMN eliminado_por VARCHAR(35) NULL DEFAULT NULL',
        ] as $col => $sql) {
            if (!$systemPdo->query("SHOW COLUMNS FROM puesto_taller LIKE '{$col}'")->fetch()) {
                $systemPdo->exec($sql);
            }
        }
        if (!$systemPdo->query("SHOW INDEX FROM puesto_taller WHERE Key_name = 'idx_puesto_eliminado'")->fetch()) {
            $systemPdo->exec('ALTER TABLE puesto_taller ADD INDEX idx_puesto_eliminado (eliminado_en)');
        }

        // 2. Histórico transaccional de entradas, traslados y salidas de vehículos en bahías
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS movimiento_puesto (
                id_movimiento VARCHAR(35) NOT NULL PRIMARY KEY,
                id_orden VARCHAR(35) NULL,
                id_vehiculo VARCHAR(35) NOT NULL,
                id_puesto_origen VARCHAR(35) NULL,
                id_puesto_destino VARCHAR(35) NULL,
                tipo_movimiento ENUM('INGRESO','TRASLADO','SALIDA') NOT NULL,
                motivo VARCHAR(180) NULL,
                id_usuario_registro VARCHAR(35) NULL,
                fecha_movimiento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_mp_fecha (fecha_movimiento),
                INDEX idx_mp_orden (id_orden),
                CONSTRAINT fk_mp_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT fk_mp_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo) ON UPDATE CASCADE,
                CONSTRAINT fk_mp_origen FOREIGN KEY (id_puesto_origen) REFERENCES puesto_taller(id_puesto) ON DELETE SET NULL ON UPDATE CASCADE,
                CONSTRAINT fk_mp_destino FOREIGN KEY (id_puesto_destino) REFERENCES puesto_taller(id_puesto) ON DELETE SET NULL ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 3. Activar módulos PUES (Puestos del Galpón) y OCUP (Control de Bahías) y permisos
        $modulos = [
            ['id' => 'MOD-PUES-007', 'cod' => 'PUES', 'nom' => 'Puestos del Galpón', 'ruta' => 'PuestoTaller', 'ord' => 7],
            ['id' => 'MOD-OCUP-008', 'cod' => 'OCUP', 'nom' => 'Control de Bahías (Galpón)', 'ruta' => 'ControlBahias', 'ord' => 8],
        ];

        foreach ($modulos as $m) {
            $ex = $securityPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :c LIMIT 1');
            $ex->execute([':c' => $m['cod']]);
            $row = $ex->fetch();
            if ($row) {
                $idMod = (string) $row['id_modulo'];
                $securityPdo->prepare('UPDATE modulo SET ruta = :r, estado = 1 WHERE id_modulo = :id')
                    ->execute([':r' => $m['ruta'], ':id' => $idMod]);
            } else {
                $idMod = $m['id'];
                $securityPdo->prepare(
                    'INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                     VALUES (:id, :c, :n, :r, :o, 1)'
                )->execute([':id' => $idMod, ':c' => $m['cod'], ':n' => $m['nom'], ':r' => $m['ruta'], ':o' => $m['ord']]);
            }

            foreach (['ROL-GER-001', 'ROL-ADM-002', 'ROL-JEF-003'] as $rol) {
                $rolExiste = $securityPdo->prepare('SELECT 1 FROM rol WHERE id_rol = :r LIMIT 1');
                $rolExiste->execute([':r' => $rol]);
                if (!$rolExiste->fetch()) {
                    continue;
                }
                $idPerm = 'PER-' . substr($rol, 4, 3) . '-' . $m['cod'];
                $canDel = $rol === 'ROL-GER-001' ? 1 : 0;
                $securityPdo->prepare(
                    'INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
                     VALUES (:id, :rol, :mod, 1, 1, 1, :del)'
                )->execute([':id' => $idPerm, ':rol' => $rol, ':mod' => $idMod, ':del' => $canDel]);
            }
        }
    }
};
