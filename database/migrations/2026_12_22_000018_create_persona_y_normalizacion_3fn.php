<?php

declare(strict_types=1);

/**
 * Super-entidad `persona` + Normalización 1FN/2FN/3FN/BCNF sin redundancias ni ciclos:
 * - Crea `siga13_sistema.persona` (id_persona, cedula_rif, nombre_completo, telefono).
 * - Migra `trabajador` y `cliente` como subtipos 1:1 de `persona`, eliminando columnas duplicadas
 *   (cedula, nombre_completo, cedula_rif, nombre_razon_social, telefono_whatsapp, rol_oficial, especialidad_principal).
 * - Normaliza `puesto_taller` y `catalogo_servicio` hacia FK `id_especialidad` -> `especialidad_trabajador`.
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
                "SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t
                   AND CONSTRAINT_NAME = :fk AND CONSTRAINT_TYPE = 'FOREIGN KEY'"
            );
            $stmt->execute([':t' => $table, ':fk' => $fk]);
            return (int) $stmt->fetchColumn() > 0;
        };

        $hasIndex = static function (PDO $pdo, string $table, string $idx): bool {
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM information_schema.STATISTICS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND INDEX_NAME = :idx'
            );
            $stmt->execute([':t' => $table, ':idx' => $idx]);
            return (int) $stmt->fetchColumn() > 0;
        };

        // 1. Crear supertipo `persona`
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS persona (
                id_persona VARCHAR(35) NOT NULL PRIMARY KEY,
                cedula_rif VARCHAR(20) NOT NULL UNIQUE,
                nombre_completo VARCHAR(120) NOT NULL,
                telefono VARCHAR(25) NULL DEFAULT NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                eliminado_en DATETIME NULL DEFAULT NULL,
                eliminado_por VARCHAR(35) NULL DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 2. Migrar `trabajador` -> `persona`
        if (!$hasColumn($systemPdo, 'trabajador', 'id_persona')) {
            $systemPdo->exec('ALTER TABLE trabajador ADD COLUMN id_persona VARCHAR(35) NULL AFTER id_trabajador');
        }

        if ($hasColumn($systemPdo, 'trabajador', 'cedula') && $hasColumn($systemPdo, 'trabajador', 'nombre_completo')) {
            $trabs = $systemPdo->query('SELECT id_trabajador, cedula, nombre_completo, id_cargo, rol_oficial, eliminado_en, eliminado_por FROM trabajador')->fetchAll();
            $findPers = $systemPdo->prepare('SELECT id_persona FROM persona WHERE UPPER(cedula_rif) = UPPER(:ced) LIMIT 1');
            $insPers = $systemPdo->prepare(
                'INSERT INTO persona (id_persona, cedula_rif, nombre_completo, telefono)
                 VALUES (:id, :ced, :nom, NULL)'
            );
            $updTrabPers = $systemPdo->prepare('UPDATE trabajador SET id_persona = :p WHERE id_trabajador = :t');

            foreach ($trabs as $t) {
                $ced = strtoupper(trim((string) $t['cedula']));
                $nom = trim((string) $t['nombre_completo']);
                $findPers->execute([':ced' => $ced]);
                $idPers = $findPers->fetchColumn();
                if (!$idPers) {
                    $idPers = 'PERS-' . substr(strtoupper(md5($ced)), 0, 12);
                    $insPers->execute([':id' => $idPers, ':ced' => $ced, ':nom' => $nom]);
                }
                $updTrabPers->execute([':p' => (string) $idPers, ':t' => (string) $t['id_trabajador']]);
            }

            // Garantizar id_cargo poblado antes de hacer NOT NULL
            $defaultCargo = (string) ($systemPdo->query("SELECT id_cargo FROM cargo_trabajador WHERE nombre_cargo = 'Mecánico General' LIMIT 1")->fetchColumn()
                ?: $systemPdo->query('SELECT id_cargo FROM cargo_trabajador LIMIT 1')->fetchColumn());
            if ($defaultCargo !== '') {
                $stmtDef = $systemPdo->prepare('UPDATE trabajador SET id_cargo = :c WHERE id_cargo IS NULL OR id_cargo = \'\'');
                $stmtDef->execute([':c' => $defaultCargo]);
            }

            $systemPdo->exec('ALTER TABLE trabajador MODIFY COLUMN id_persona VARCHAR(35) NOT NULL');
            if ($hasFk($systemPdo, 'trabajador', 'fk_trabajador_cargo')) {
                $systemPdo->exec('ALTER TABLE trabajador DROP FOREIGN KEY fk_trabajador_cargo');
            }
            $systemPdo->exec('ALTER TABLE trabajador MODIFY COLUMN id_cargo VARCHAR(35) NOT NULL');
            $systemPdo->exec(
                'ALTER TABLE trabajador ADD CONSTRAINT fk_trabajador_cargo
                 FOREIGN KEY (id_cargo) REFERENCES cargo_trabajador(id_cargo)
                 ON DELETE RESTRICT ON UPDATE CASCADE'
            );

            if (!$hasIndex($systemPdo, 'trabajador', 'uq_trabajador_persona')) {
                $systemPdo->exec('ALTER TABLE trabajador ADD UNIQUE KEY uq_trabajador_persona (id_persona)');
            }
            if (!$hasFk($systemPdo, 'trabajador', 'fk_trabajador_persona')) {
                $systemPdo->exec(
                    'ALTER TABLE trabajador ADD CONSTRAINT fk_trabajador_persona
                     FOREIGN KEY (id_persona) REFERENCES persona(id_persona) ON UPDATE CASCADE'
                );
            }

            // Eliminar redundancias de trabajador (en 3FN: cédula/nombre viven en persona, cargo/especialidad en sus catálogos)
            foreach (['cedula', 'nombre_completo', 'rol_oficial', 'especialidad_principal'] as $colDrop) {
                if ($hasColumn($systemPdo, 'trabajador', $colDrop)) {
                    $systemPdo->exec("ALTER TABLE trabajador DROP COLUMN `{$colDrop}`");
                }
            }
        }

        // 3. Migrar `cliente` -> `persona`
        if (!$hasColumn($systemPdo, 'cliente', 'id_persona')) {
            $systemPdo->exec('ALTER TABLE cliente ADD COLUMN id_persona VARCHAR(35) NULL AFTER id_cliente');
        }

        if ($hasColumn($systemPdo, 'cliente', 'cedula_rif') && $hasColumn($systemPdo, 'cliente', 'nombre_razon_social')) {
            $colTel = $hasColumn($systemPdo, 'cliente', 'telefono_whatsapp') ? 'telefono_whatsapp' : 'NULL AS telefono_whatsapp';
            $clis = $systemPdo->query("SELECT id_cliente, cedula_rif, nombre_razon_social, {$colTel} FROM cliente")->fetchAll();
            $findPers = $systemPdo->prepare('SELECT id_persona, telefono FROM persona WHERE UPPER(cedula_rif) = UPPER(:ced) LIMIT 1');
            $insPers = $systemPdo->prepare(
                'INSERT INTO persona (id_persona, cedula_rif, nombre_completo, telefono)
                 VALUES (:id, :ced, :nom, :tel)'
            );
            $updPersTel = $systemPdo->prepare('UPDATE persona SET telefono = :tel WHERE id_persona = :id AND (telefono IS NULL OR telefono = \'\')');
            $updCliPers = $systemPdo->prepare('UPDATE cliente SET id_persona = :p WHERE id_cliente = :c');

            foreach ($clis as $c) {
                $ced = strtoupper(trim((string) $c['cedula_rif']));
                $nom = trim((string) $c['nombre_razon_social']);
                $tel = trim((string) ($c['telefono_whatsapp'] ?? ''));
                $telDb = ($tel !== '' && $tel !== '0412-0000000') ? $tel : null;

                $findPers->execute([':ced' => $ced]);
                $persRow = $findPers->fetch();
                if ($persRow) {
                    $idPers = (string) $persRow['id_persona'];
                    if ($telDb !== null && empty($persRow['telefono'])) {
                        $updPersTel->execute([':tel' => $telDb, ':id' => $idPers]);
                    }
                } else {
                    $idPers = 'PERS-' . substr(strtoupper(md5($ced)), 0, 12);
                    $insPers->execute([':id' => $idPers, ':ced' => $ced, ':nom' => $nom, ':tel' => $telDb]);
                }
                $updCliPers->execute([':p' => $idPers, ':c' => (string) $c['id_cliente']]);
            }

            $systemPdo->exec('ALTER TABLE cliente MODIFY COLUMN id_persona VARCHAR(35) NOT NULL');
            if (!$hasIndex($systemPdo, 'cliente', 'uq_cliente_persona')) {
                $systemPdo->exec('ALTER TABLE cliente ADD UNIQUE KEY uq_cliente_persona (id_persona)');
            }
            if (!$hasFk($systemPdo, 'cliente', 'fk_cliente_persona')) {
                $systemPdo->exec(
                    'ALTER TABLE cliente ADD CONSTRAINT fk_cliente_persona
                     FOREIGN KEY (id_persona) REFERENCES persona(id_persona) ON UPDATE CASCADE'
                );
            }

            foreach (['cedula_rif', 'nombre_razon_social', 'telefono_whatsapp'] as $colDrop) {
                if ($hasColumn($systemPdo, 'cliente', $colDrop)) {
                    $systemPdo->exec("ALTER TABLE cliente DROP COLUMN `{$colDrop}`");
                }
            }
        }

        // 4. Normalizar `puesto_taller` y `catalogo_servicio` hacia FK `id_especialidad`
        $mapaEspPorAlias = [
            'motor'             => 'Motor y Transmisión',
            'caja'              => 'Motor y Transmisión',
            'tren delantero'    => 'Frenos y Tren Delantero',
            'frenos'            => 'Frenos y Tren Delantero',
            'electricidad'      => 'Electricidad y Escaneo',
            'cambio de aceite'  => 'Lubricación y Desarmado',
            'mecánica general'  => 'Mecánica General',
            'mecanica general'  => 'Mecánica General',
        ];
        $resolverIdEspecialidad = static function (PDO $pdo, ?string $raw) use ($mapaEspPorAlias): ?string {
            $clean = trim((string) $raw);
            if ($clean === '' || mb_strtolower($clean) === 'espera' || mb_strtolower($clean) === 'general') {
                return null;
            }
            $lookup = $mapaEspPorAlias[mb_strtolower($clean)] ?? $clean;
            $st = $pdo->prepare('SELECT id_especialidad FROM especialidad_trabajador WHERE LOWER(nombre_especialidad) = LOWER(:nom) LIMIT 1');
            $st->execute([':nom' => $lookup]);
            $id = $st->fetchColumn();
            if ($id) {
                return (string) $id;
            }
            $newId = 'ESPE-' . substr(strtoupper(md5(mb_strtolower($lookup))), 0, 12);
            $pdo->prepare('INSERT IGNORE INTO especialidad_trabajador (id_especialidad, nombre_especialidad, estado) VALUES (:id, :nom, 1)')
                ->execute([':id' => $newId, ':nom' => $lookup]);
            return $newId;
        };

        if (!$hasColumn($systemPdo, 'puesto_taller', 'id_especialidad')) {
            $systemPdo->exec('ALTER TABLE puesto_taller ADD COLUMN id_especialidad VARCHAR(35) NULL AFTER zona');
        }
        if ($hasColumn($systemPdo, 'puesto_taller', 'especialidad_sugerida')) {
            $puestos = $systemPdo->query('SELECT id_puesto, especialidad_sugerida FROM puesto_taller')->fetchAll();
            $updP = $systemPdo->prepare('UPDATE puesto_taller SET id_especialidad = :esp WHERE id_puesto = :id');
            foreach ($puestos as $p) {
                $idEsp = $resolverIdEspecialidad($systemPdo, $p['especialidad_sugerida']);
                $updP->execute([':esp' => $idEsp, ':id' => (string) $p['id_puesto']]);
            }
            $systemPdo->exec('ALTER TABLE puesto_taller DROP COLUMN especialidad_sugerida');
        }
        if (!$hasFk($systemPdo, 'puesto_taller', 'fk_puesto_especialidad')) {
            $systemPdo->exec(
                'ALTER TABLE puesto_taller ADD CONSTRAINT fk_puesto_especialidad
                 FOREIGN KEY (id_especialidad) REFERENCES especialidad_trabajador(id_especialidad)
                 ON DELETE SET NULL ON UPDATE CASCADE'
            );
        }

        if (!$hasColumn($systemPdo, 'catalogo_servicio', 'id_especialidad')) {
            $systemPdo->exec('ALTER TABLE catalogo_servicio ADD COLUMN id_especialidad VARCHAR(35) NULL AFTER nombre_servicio');
        }
        if ($hasColumn($systemPdo, 'catalogo_servicio', 'especialidad_requerida')) {
            $servs = $systemPdo->query('SELECT id_servicio, especialidad_requerida FROM catalogo_servicio')->fetchAll();
            $updS = $systemPdo->prepare('UPDATE catalogo_servicio SET id_especialidad = :esp WHERE id_servicio = :id');
            foreach ($servs as $s) {
                $idEsp = $resolverIdEspecialidad($systemPdo, $s['especialidad_requerida']);
                $updS->execute([':esp' => $idEsp, ':id' => (string) $s['id_servicio']]);
            }
            $systemPdo->exec('ALTER TABLE catalogo_servicio DROP COLUMN especialidad_requerida');
        }
        if (!$hasFk($systemPdo, 'catalogo_servicio', 'fk_servicio_especialidad')) {
            $systemPdo->exec(
                'ALTER TABLE catalogo_servicio ADD CONSTRAINT fk_servicio_especialidad
                 FOREIGN KEY (id_especialidad) REFERENCES especialidad_trabajador(id_especialidad)
                 ON DELETE SET NULL ON UPDATE CASCADE'
            );
        }
    }
};
