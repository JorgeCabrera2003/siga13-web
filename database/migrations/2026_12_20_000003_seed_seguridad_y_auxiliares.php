<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // Roles oficiales
        $securityPdo->exec(
            "INSERT IGNORE INTO rol (id_rol, nombre_rol, descripcion, estado) VALUES
            ('ROL-GER-001', 'Gerente General', 'Acceso total Web y App Móvil', 1),
            ('ROL-ADM-002', 'Encargado de Administración y Ventas', 'Acceso operativo Web y App Móvil', 1),
            ('ROL-JEF-003', 'Jefe de Mecánica', 'Acceso técnico en galpón (RBAC futuro)', 1)"
        );

        // Módulos iniciales (Sprint 1)
        $securityPdo->exec(
            "INSERT IGNORE INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado) VALUES
            ('MOD-DAS-001', 'DASH', 'Dashboard Principal', 'Dashboard', 1, 1),
            ('MOD-CAT-002', 'CATR', 'Categorías de Repuestos', 'CategoriaRepuesto', 2, 1),
            ('MOD-SEG-003', 'SEGU', 'Seguridad y Bitácora', 'Seguridad', 3, 1)"
        );

        // Permisos completos para Gerente General y Encargado Admin. y Ventas
        $securityPdo->exec(
            "INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar) VALUES
            ('PERM-G-001', 'ROL-GER-001', 'MOD-DAS-001', 1, 1, 1, 1),
            ('PERM-G-002', 'ROL-GER-001', 'MOD-CAT-002', 1, 1, 1, 1),
            ('PERM-G-003', 'ROL-GER-001', 'MOD-SEG-003', 1, 1, 1, 1),
            ('PERM-A-001', 'ROL-ADM-002', 'MOD-DAS-001', 1, 1, 1, 1),
            ('PERM-A-002', 'ROL-ADM-002', 'MOD-CAT-002', 1, 1, 1, 1)"
        );

        // Usuario inicial de gerencia (clave: Siga13@2026)
        $hash = password_hash('Siga13@2026', PASSWORD_DEFAULT);
        $stmtUsu = $securityPdo->prepare(
            "INSERT IGNORE INTO usuario (id_usuario, id_rol, cedula, nombre_completo, username, correo, password_hash, estado)
             VALUES (:id, :rol, :cedula, :nombre, :username, :correo, :hash, 1)"
        );
        $stmtUsu->execute([
            ':id' => 'USUA-GER-001',
            ':rol' => 'ROL-GER-001',
            ':cedula' => 'V-20000001',
            ':nombre' => 'Gerente General Auto 2013',
            ':username' => 'gerente',
            ':correo' => 'auto2013c@gmail.com',
            ':hash' => $hash,
        ]);

        // Tasa BCV inicial
        $systemPdo->exec(
            "INSERT IGNORE INTO tasa_bcv (id_tasa, fecha_vigencia, tasa_bs_por_usd, fuente)
             VALUES ('BCV-2026-001', CURDATE(), 52.5000, 'BCV Referencial')"
        );

        // Métodos de pago (8 vías)
        $systemPdo->exec(
            "INSERT IGNORE INTO metodo_pago (id_metodo_pago, nombre, moneda_base, es_credito_cuotas) VALUES
            ('MPAG-001', 'Efectivo USD', 'USD', 0),
            ('MPAG-002', 'Efectivo Bs', 'BS', 0),
            ('MPAG-003', 'Punto de Venta', 'BS', 0),
            ('MPAG-004', 'Transferencia Bancaria', 'BS', 0),
            ('MPAG-005', 'Pago Móvil', 'BS', 0),
            ('MPAG-006', 'Zelle', 'USD', 0),
            ('MPAG-007', 'Binance', 'USD', 0),
            ('MPAG-008', 'Cashea', 'USD', 1)"
        );

        // Puestos del galpón (8 bahías + 2 espera frente)
        $systemPdo->exec(
            "INSERT IGNORE INTO puesto_taller (id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y) VALUES
            ('PUES-001', 'B-01', 'Bahía 1 (Motor/Polipasto)', 'Galpon', 'Motor', 1, 1),
            ('PUES-002', 'B-02', 'Bahía 2 (Caja/Transmisión)', 'Galpon', 'Caja', 2, 1),
            ('PUES-003', 'B-03', 'Bahía 3 (Tren/Suspensión)', 'Galpon', 'Tren delantero', 3, 1),
            ('PUES-004', 'B-04', 'Bahía 4 (Frenos)', 'Galpon', 'Frenos', 4, 1),
            ('PUES-005', 'B-05', 'Bahía 5 (Electricidad/Escaneo)', 'Galpon', 'Electricidad', 1, 2),
            ('PUES-006', 'B-06', 'Bahía 6 (Aceite/Inyectores)', 'Galpon', 'Cambio de aceite', 2, 2),
            ('PUES-007', 'B-07', 'Bahía 7 (Multiuso)', 'Galpon', 'Mecánica general', 3, 2),
            ('PUES-008', 'B-08', 'Bahía 8 (Multiuso)', 'Galpon', 'Mecánica general', 4, 2),
            ('PUES-009', 'ESP-01', 'Espera Frente 1', 'Espera_Frente', 'Espera', 1, 3),
            ('PUES-010', 'ESP-02', 'Espera Frente 2', 'Espera_Frente', 'Espera', 2, 3)"
        );

        // Categorías iniciales de repuestos y consumibles
        $systemPdo->exec(
            "INSERT IGNORE INTO categoria_repuesto (id_categoria, nombre_categoria, tipo, descripcion, estado) VALUES
            ('CATR-001', 'Lubricantes y Aceites', 'repuesto', 'Aceites de motor, transmisión y filtros de aceite', 1),
            ('CATR-002', 'Frenos y Pastillas', 'repuesto', 'Discos, pastillas, bandas, bombas y ligas de freno', 1),
            ('CATR-003', 'Tren Delantero y Suspensión', 'repuesto', 'Terminales, rótulas, bujes y amortiguadores', 1),
            ('CATR-004', 'Sensores y Electricidad', 'repuesto', 'Sensores CKP/CMP, alternadores, bujías y bobinas', 1),
            ('CATR-005', 'Consumibles de Taller', 'consumible', 'Silicón, grasa, teipe y solventes limpiadores', 1)"
        );
    }
};
