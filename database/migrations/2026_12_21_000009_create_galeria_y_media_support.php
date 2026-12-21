<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Ampliar siga13_seguridad.imagen para soporte completo de Galería y Papelera
        $cols = [
            'titulo'          => "ALTER TABLE imagen ADD COLUMN titulo VARCHAR(100) NULL AFTER id_imagen",
            'categoria_media' => "ALTER TABLE imagen ADD COLUMN categoria_media ENUM('perfil','empleado','vehiculo','repuesto','taller','otro') NOT NULL DEFAULT 'otro' AFTER titulo",
            'descripcion'     => "ALTER TABLE imagen ADD COLUMN descripcion VARCHAR(200) NULL AFTER categoria_media",
            'eliminado_en'    => "ALTER TABLE imagen ADD COLUMN eliminado_en DATETIME NULL DEFAULT NULL",
            'eliminado_por'   => "ALTER TABLE imagen ADD COLUMN eliminado_por VARCHAR(35) NULL DEFAULT NULL",
        ];

        foreach ($cols as $col => $sql) {
            $exists = $securityPdo->query("SHOW COLUMNS FROM imagen LIKE '{$col}'")->fetch();
            if (!$exists) {
                $securityPdo->exec($sql);
            }
        }

        $hasIdx = $securityPdo->query("SHOW INDEX FROM imagen WHERE Key_name = 'idx_imagen_eliminado'")->fetch();
        if (!$hasIdx) {
            $securityPdo->exec("ALTER TABLE imagen ADD INDEX idx_imagen_eliminado (eliminado_en)");
        }

        // 2. Registrar módulo Galería Multimedia (GALE) y permisos
        $securityPdo->exec(
            "INSERT IGNORE INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
             VALUES ('MOD-GAL-005', 'GALE', 'Galería Multimedia', 'Galeria', 5, 1)"
        );

        $securityPdo->exec(
            "INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar) VALUES
             ('PERM-G-005', 'ROL-GER-001', 'MOD-GAL-005', 1, 1, 1, 1),
             ('PERM-A-004', 'ROL-ADM-002', 'MOD-GAL-005', 1, 1, 1, 0)"
        );
    }
};
