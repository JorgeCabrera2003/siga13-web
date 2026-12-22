<?php

declare(strict_types=1);

/**
 * Normaliza los catálogos de Cargos y Especialidades de Trabajadores
 * (tablas `cargo_trabajador` y `especialidad_trabajador` en siga13_sistema),
 * agrega claves foráneas opcionales en `trabajador` y registra el módulo `CARG`.
 */
return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $hasColumn = static function (PDO $pdo, string $table, string $column): bool {
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c'
            );
            $stmt->execute([':t' => $table, ':c' => $column]);
            return (int) $stmt->fetchColumn() > 0;
        };

        $hasFk = static function (PDO $pdo, string $table, string $fk): bool {
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t
                   AND CONSTRAINT_NAME = :fk AND CONSTRAINT_TYPE = \'FOREIGN KEY\''
            );
            $stmt->execute([':t' => $table, ':fk' => $fk]);
            return (int) $stmt->fetchColumn() > 0;
        };

        // 1. Tablas de catálogo normalizadas
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS cargo_trabajador (
                id_cargo VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_cargo VARCHAR(80) NOT NULL UNIQUE,
                descripcion VARCHAR(180) NULL,
                es_operativo_taller TINYINT(1) NOT NULL DEFAULT 1,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                eliminado_en DATETIME NULL DEFAULT NULL,
                eliminado_por VARCHAR(35) NULL DEFAULT NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS especialidad_trabajador (
                id_especialidad VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_especialidad VARCHAR(80) NOT NULL UNIQUE,
                descripcion VARCHAR(180) NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                eliminado_en DATETIME NULL DEFAULT NULL,
                eliminado_por VARCHAR(35) NULL DEFAULT NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 2. Datos iniciales reales de Auto 2013 C.A.
        $cargosBase = [
            ['id' => 'CARG-SEED-001', 'nom' => 'Gerente General',                     'desc' => 'Dirección general del taller y supervisión operativa.',               'op' => 0],
            ['id' => 'CARG-SEED-002', 'nom' => 'Encargado de Administración y Ventas','desc' => 'Control de caja, facturación, clientes y repuestos.',                 'op' => 0],
            ['id' => 'CARG-SEED-003', 'nom' => 'Jefe de Mecánica',                    'desc' => 'Supervisión técnica de diagnóstico, bahías y calidad.',               'op' => 1],
            ['id' => 'CARG-SEED-004', 'nom' => 'Mecánico General',                    'desc' => 'Ejecución directa de diagnósticos y reparaciones en vehículo.',       'op' => 1],
            ['id' => 'CARG-SEED-005', 'nom' => 'Ayudante de Mecánica',                'desc' => 'Asistencia operativa en desarme, lubricación y mantenimiento.',        'op' => 1],
            ['id' => 'CARG-SEED-006', 'nom' => 'Recepcionista',                       'desc' => 'Recepción física del vehículo, inspección inicial y entrega.',       'op' => 0],
            ['id' => 'CARG-SEED-007', 'nom' => 'Almacenista',                         'desc' => 'Resguardo, entradas y salidas de repuestos e insumos del taller.',    'op' => 0],
        ];
        $stmtC = $systemPdo->prepare(
            'INSERT IGNORE INTO cargo_trabajador (id_cargo, nombre_cargo, descripcion, es_operativo_taller, estado)
             VALUES (:id, :nom, :desc, :op, 1)'
        );
        foreach ($cargosBase as $c) {
            $stmtC->execute([':id' => $c['id'], ':nom' => $c['nom'], ':desc' => $c['desc'], ':op' => $c['op']]);
        }

        $especialidadesBase = [
            ['id' => 'ESPE-SEED-001', 'nom' => 'Mecánica General',                'desc' => 'Diagnóstico y reparación integral de vehículos automotores.'],
            ['id' => 'ESPE-SEED-002', 'nom' => 'Motor y Transmisión',             'desc' => 'Ajuste de motor, cámara, sincronización, caja y embrague.'],
            ['id' => 'ESPE-SEED-003', 'nom' => 'Frenos y Tren Delantero',         'desc' => 'Pastillas, discos, bombas, amortiguadores, bujes y rotulas.'],
            ['id' => 'ESPE-SEED-004', 'nom' => 'Electricidad y Escaneo',          'desc' => 'Diagnóstico computarizado OBD-II, sensores, alternador y arranque.'],
            ['id' => 'ESPE-SEED-005', 'nom' => 'Lubricación y Desarmado',         'desc' => 'Cambio de aceite, filtros, fluidos y asistencia de montaje.'],
            ['id' => 'ESPE-SEED-006', 'nom' => 'Dirección y Diagnóstico',         'desc' => 'Evaluación técnica integral y coordinación de fallas complejas.'],
            ['id' => 'ESPE-SEED-007', 'nom' => 'Administración del Sistema',      'desc' => 'Soporte operativo, gestión administrativa y control de registros.'],
            ['id' => 'ESPE-SEED-008', 'nom' => 'Aire Acondicionado Automotriz',   'desc' => 'Carga de gas refrigerante, compresores, fugas y evaporadores.'],
        ];
        $stmtE = $systemPdo->prepare(
            'INSERT IGNORE INTO especialidad_trabajador (id_especialidad, nombre_especialidad, descripcion, estado)
             VALUES (:id, :nom, :desc, 1)'
        );
        foreach ($especialidadesBase as $e) {
            $stmtE->execute([':id' => $e['id'], ':nom' => $e['nom'], ':desc' => $e['desc']]);
        }

        // Asegurar especialidades ya escritas en trabajador que no estén en la lista base
        $extras = $systemPdo->query(
            "SELECT DISTINCT TRIM(especialidad_principal) AS esp
             FROM trabajador
             WHERE especialidad_principal IS NOT NULL AND TRIM(especialidad_principal) <> ''"
        )->fetchAll(PDO::FETCH_COLUMN);
        $iExtra = 1;
        foreach ($extras as $esp) {
            $chk = $systemPdo->prepare('SELECT id_especialidad FROM especialidad_trabajador WHERE nombre_especialidad = :nom LIMIT 1');
            $chk->execute([':nom' => $esp]);
            if (!$chk->fetchColumn()) {
                $stmtE->execute([
                    ':id'   => 'ESPE-AUTO-' . str_pad((string) $iExtra++, 3, '0', STR_PAD_LEFT),
                    ':nom'  => $esp,
                    ':desc' => 'Especialidad técnica heredada del registro de personal.',
                ]);
            }
        }

        // 3. Flexibilizar rol_oficial (ENUM -> VARCHAR) y añadir FKs normalizadas en trabajador
        $systemPdo->exec("ALTER TABLE trabajador MODIFY COLUMN rol_oficial VARCHAR(80) NOT NULL DEFAULT 'Mecánico General'");

        if (!$hasColumn($systemPdo, 'trabajador', 'id_cargo')) {
            $systemPdo->exec('ALTER TABLE trabajador ADD COLUMN id_cargo VARCHAR(35) NULL AFTER nombre_completo');
        }
        if (!$hasColumn($systemPdo, 'trabajador', 'id_especialidad')) {
            $systemPdo->exec('ALTER TABLE trabajador ADD COLUMN id_especialidad VARCHAR(35) NULL AFTER rol_oficial');
        }

        if (!$hasFk($systemPdo, 'trabajador', 'fk_trabajador_cargo')) {
            $systemPdo->exec(
                'ALTER TABLE trabajador ADD CONSTRAINT fk_trabajador_cargo
                 FOREIGN KEY (id_cargo) REFERENCES cargo_trabajador(id_cargo)
                 ON DELETE SET NULL ON UPDATE CASCADE'
            );
        }
        if (!$hasFk($systemPdo, 'trabajador', 'fk_trabajador_especialidad')) {
            $systemPdo->exec(
                'ALTER TABLE trabajador ADD CONSTRAINT fk_trabajador_especialidad
                 FOREIGN KEY (id_especialidad) REFERENCES especialidad_trabajador(id_especialidad)
                 ON DELETE SET NULL ON UPDATE CASCADE'
            );
        }

        // Backfill de FKs existentes
        $systemPdo->exec(
            'UPDATE trabajador t
             INNER JOIN cargo_trabajador c ON LOWER(TRIM(t.rol_oficial)) = LOWER(TRIM(c.nombre_cargo))
             SET t.id_cargo = c.id_cargo
             WHERE t.id_cargo IS NULL'
        );
        $systemPdo->exec(
            'UPDATE trabajador t
             INNER JOIN especialidad_trabajador e ON LOWER(TRIM(t.especialidad_principal)) = LOWER(TRIM(e.nombre_especialidad))
             SET t.id_especialidad = e.id_especialidad
             WHERE t.id_especialidad IS NULL'
        );

        // 4. Registrar módulo RBAC CARG
        $securityPdo->exec(
            "INSERT IGNORE INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
             VALUES ('MOD-CARG-019', 'CARG', 'Cargos y Especialidades', 'CargoEspecialidad', 19, 1)"
        );

        $permStmt = $securityPdo->prepare(
            'INSERT IGNORE INTO permiso (id_permiso, id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar)
             VALUES (:id, :rol, :mod, :ver, :cre, :edi, :eli)'
        );
        $roles = $securityPdo->query('SELECT id_rol FROM rol')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($roles as $idRol) {
            $idRolStr = (string) $idRol;
            $esGerencia = ($idRolStr === 'ROL-GER-001');
            $esAdm = ($idRolStr === 'ROL-ADM-002');
            $permId = 'PER-' . substr($idRolStr, 4, 3) . '-CARG';
            $permStmt->execute([
                ':id'  => $permId,
                ':rol' => $idRolStr,
                ':mod' => 'MOD-CARG-019',
                ':ver' => ($esGerencia || $esAdm) ? 1 : 0,
                ':cre' => $esGerencia ? 1 : 0,
                ':edi' => ($esGerencia || $esAdm) ? 1 : 0,
                ':eli' => $esGerencia ? 1 : 0,
            ]);
        }
    }
};
