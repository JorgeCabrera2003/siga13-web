<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Columnas de eliminación lógica (Soft Delete) en catálogos y entidades principales
        $tablasSistema = [
            'categoria_repuesto',
            'catalogo_servicio',
            'trabajador',
            'cliente',
            'aliado_externo',
            'proveedor',
            'vehiculo',
            'repuesto',
        ];

        foreach ($tablasSistema as $tabla) {
            $hasCol = $systemPdo->query("SHOW COLUMNS FROM `{$tabla}` LIKE 'eliminado_en'")->fetch();
            if (!$hasCol) {
                $systemPdo->exec(
                    "ALTER TABLE `{$tabla}`
                     ADD COLUMN eliminado_en DATETIME NULL DEFAULT NULL,
                     ADD COLUMN eliminado_por VARCHAR(35) NULL DEFAULT NULL,
                     ADD INDEX `idx_{$tabla}_eliminado` (eliminado_en)"
                );
            }
        }

        // 2. Registrar módulo Papelera de Reciclaje y permisos en Seguridad
        $securityPdo->exec(
            "INSERT IGNORE INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
             VALUES ('MOD-PAP-004', 'PAPE', 'Papelera de Reciclaje', 'Papelera', 4, 1)"
        );

        $securityPdo->exec(
            "INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar) VALUES
             ('PERM-G-004', 'ROL-GER-001', 'MOD-PAP-004', 1, 1, 1, 1),
             ('PERM-A-003', 'ROL-ADM-002', 'MOD-PAP-004', 1, 0, 1, 0)"
        );
    }
};
