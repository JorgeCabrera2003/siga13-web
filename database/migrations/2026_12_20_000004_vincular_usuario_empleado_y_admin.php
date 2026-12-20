<?php

declare(strict_types=1);

use App\Core\Database;

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $systemDb = Database::getSystemDbName();

        // 1. Asegurar empleados base en siga13_sistema.trabajador
        $systemPdo->exec(
            "INSERT IGNORE INTO trabajador (id_trabajador, id_usuario_ref, cedula, nombre_completo, rol_oficial, especialidad_principal, tipo_pago, monto_fijo_semanal_usd, estado) VALUES
            ('TRAB-GER-001', 'USUA-GER-001', 'V-20000001', 'Gerente General Auto 2013', 'Gerente General', 'Dirección y Diagnóstico', 'gerencia', 0.00, 1),
            ('TRAB-ADM-001', 'USUA-ADM-001', 'V-20000002', 'Administrador SIGA13', 'Gerente General', 'Administración del Sistema', 'gerencia', 0.00, 1)"
        );

        // 2. Vincular usuario -> trabajador (regla: todo usuario debe ser un empleado)
        $hasCol = $securityPdo->query("SHOW COLUMNS FROM usuario LIKE 'id_trabajador'")->fetch();
        if (!$hasCol) {
            $securityPdo->exec("ALTER TABLE usuario ADD COLUMN id_trabajador VARCHAR(35) NULL AFTER id_rol");
        }

        // Asignar empleado al usuario gerente existente
        $securityPdo->exec(
            "UPDATE usuario SET id_trabajador = 'TRAB-GER-001' WHERE id_usuario = 'USUA-GER-001' AND (id_trabajador IS NULL OR id_trabajador = '')"
        );

        // Insertar usuario admin / admin vinculado al empleado TRAB-ADM-001
        $adminHash = password_hash('admin', PASSWORD_DEFAULT);
        $stmtAdm = $securityPdo->prepare(
            "INSERT IGNORE INTO usuario (id_usuario, id_rol, id_trabajador, cedula, nombre_completo, username, correo, password_hash, estado)
             VALUES (:id, :rol, :trab, :cedula, :nombre, :username, :correo, :hash, 1)"
        );
        $stmtAdm->execute([
            ':id'       => 'USUA-ADM-001',
            ':rol'      => 'ROL-GER-001',
            ':trab'     => 'TRAB-ADM-001',
            ':cedula'   => 'V-20000002',
            ':nombre'   => 'Administrador SIGA13',
            ':username' => 'admin',
            ':correo'   => 'admin@auto2013.local',
            ':hash'     => $adminHash,
        ]);

        // Hacer NOT NULL + UNIQUE + FOREIGN KEY hacia siga13_sistema.trabajador
        $securityPdo->exec("ALTER TABLE usuario MODIFY COLUMN id_trabajador VARCHAR(35) NOT NULL");

        $hasUnique = $securityPdo->query("SHOW INDEX FROM usuario WHERE Key_name = 'uq_usuario_trabajador'")->fetch();
        if (!$hasUnique) {
            $securityPdo->exec("ALTER TABLE usuario ADD UNIQUE KEY uq_usuario_trabajador (id_trabajador)");
        }

        $hasFk = $securityPdo->query(
            "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuario' AND CONSTRAINT_NAME = 'fk_usuario_trabajador'"
        )->fetch();
        if (!$hasFk) {
            $securityPdo->exec(
                "ALTER TABLE usuario ADD CONSTRAINT fk_usuario_trabajador
                 FOREIGN KEY (id_trabajador) REFERENCES `{$systemDb}`.`trabajador` (id_trabajador)
                 ON UPDATE CASCADE ON DELETE RESTRICT"
            );
        }
    }
};
