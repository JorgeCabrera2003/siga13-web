<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // 1. Catálogo normalizado de Marcas de Vehículos
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS marca_vehiculo (
                id_marca VARCHAR(35) NOT NULL PRIMARY KEY,
                nombre_marca VARCHAR(50) NOT NULL UNIQUE,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                eliminado_en DATETIME NULL DEFAULT NULL,
                eliminado_por VARCHAR(35) NULL DEFAULT NULL,
                INDEX idx_marca_eliminado (eliminado_en)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 2. Catálogo normalizado de Modelos por Marca
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS modelo_vehiculo (
                id_modelo VARCHAR(35) NOT NULL PRIMARY KEY,
                id_marca VARCHAR(35) NOT NULL,
                nombre_modelo VARCHAR(60) NOT NULL,
                estado TINYINT(1) NOT NULL DEFAULT 1,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                eliminado_en DATETIME NULL DEFAULT NULL,
                eliminado_por VARCHAR(35) NULL DEFAULT NULL,
                UNIQUE KEY uq_modelo_marca (id_marca, nombre_modelo),
                INDEX idx_modelo_eliminado (eliminado_en),
                CONSTRAINT fk_modelo_marca FOREIGN KEY (id_marca) REFERENCES marca_vehiculo (id_marca) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // 3. Vincular tabla vehiculo a las tablas catálogo sin romper compatibilidad con textos existentes
        if (!$systemPdo->query("SHOW COLUMNS FROM vehiculo LIKE 'id_marca'")->fetch()) {
            $systemPdo->exec("ALTER TABLE vehiculo ADD COLUMN id_marca VARCHAR(35) NULL DEFAULT NULL AFTER placa");
        }
        if (!$systemPdo->query("SHOW COLUMNS FROM vehiculo LIKE 'id_modelo'")->fetch()) {
            $systemPdo->exec("ALTER TABLE vehiculo ADD COLUMN id_modelo VARCHAR(35) NULL DEFAULT NULL AFTER marca");
        }
        if (!$systemPdo->query("SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'vehiculo' AND CONSTRAINT_NAME = 'fk_vehiculo_marca'")->fetch()) {
            $systemPdo->exec("ALTER TABLE vehiculo ADD CONSTRAINT fk_vehiculo_marca FOREIGN KEY (id_marca) REFERENCES marca_vehiculo (id_marca) ON DELETE SET NULL ON UPDATE CASCADE");
        }
        if (!$systemPdo->query("SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'vehiculo' AND CONSTRAINT_NAME = 'fk_vehiculo_modelo'")->fetch()) {
            $systemPdo->exec("ALTER TABLE vehiculo ADD CONSTRAINT fk_vehiculo_modelo FOREIGN KEY (id_modelo) REFERENCES modelo_vehiculo (id_modelo) ON DELETE SET NULL ON UPDATE CASCADE");
        }

        // 4. Catálogo inicial real de marcas y modelos frecuentes en Venezuela (idempotente)
        $catalogo = [
            'Toyota'     => ['Corolla', 'Hilux', 'Yaris', 'Fortuner', '4Runner', 'Land Cruiser'],
            'Chevrolet'  => ['Aveo', 'Optra', 'Spark', 'Cruze', 'Silverado', 'Luv D-Max'],
            'Ford'       => ['Fiesta', 'EcoSport', 'Explorer', 'F-150', 'Focus', 'Fusion'],
            'Hyundai'    => ['Accent', 'Elantra', 'Tucson', 'Santa Fe', 'Getz'],
            'Kia'        => ['Rio', 'Picanto', 'Sportage', 'Cerato'],
            'Nissan'     => ['Sentra', 'Frontier', 'Tiida', 'X-Trail'],
            'Mitsubishi' => ['Lancer', 'Montero', 'Signo', 'Touring'],
            'Chery'      => ['Orinoco', 'Arauca', 'Tiggo', 'X1'],
            'Honda'      => ['Civic', 'CR-V', 'Accord'],
            'Jeep'       => ['Cherokee', 'Grand Cherokee', 'Wrangler'],
            'Volkswagen' => ['Gol', 'Jetta', 'Fox'],
            'Renault'    => ['Logan', 'Symbol', 'Duster'],
        ];

        $findMarca = $systemPdo->prepare('SELECT id_marca FROM marca_vehiculo WHERE LOWER(nombre_marca) = LOWER(:n) LIMIT 1');
        $insMarca = $systemPdo->prepare('INSERT INTO marca_vehiculo (id_marca, nombre_marca, estado) VALUES (:id, :n, 1)');
        $findModelo = $systemPdo->prepare('SELECT id_modelo FROM modelo_vehiculo WHERE id_marca = :m AND LOWER(nombre_modelo) = LOWER(:n) LIMIT 1');
        $insModelo = $systemPdo->prepare('INSERT INTO modelo_vehiculo (id_modelo, id_marca, nombre_modelo, estado) VALUES (:id, :m, :n, 1)');

        $idxMarca = 1;
        $idxMod = 1;
        foreach ($catalogo as $marca => $modelos) {
            $findMarca->execute([':n' => $marca]);
            $idMarca = $findMarca->fetchColumn();
            if (!$idMarca) {
                $idMarca = 'MARV-SEED-' . str_pad((string) $idxMarca, 3, '0', STR_PAD_LEFT);
                $insMarca->execute([':id' => $idMarca, ':n' => $marca]);
            }
            $idxMarca++;

            foreach ($modelos as $modelo) {
                $findModelo->execute([':m' => $idMarca, ':n' => $modelo]);
                if (!$findModelo->fetchColumn()) {
                    $idModelo = 'MODV-SEED-' . str_pad((string) $idxMod, 3, '0', STR_PAD_LEFT);
                    $insModelo->execute([':id' => $idModelo, ':m' => $idMarca, ':n' => $modelo]);
                }
                $idxMod++;
            }
        }

        // 5. Enlazar vehículos ya existentes al catálogo recién creado
        $systemPdo->exec(
            "UPDATE vehiculo v
             INNER JOIN marca_vehiculo ma ON LOWER(ma.nombre_marca) = LOWER(v.marca)
             SET v.id_marca = ma.id_marca
             WHERE v.id_marca IS NULL"
        );
        $systemPdo->exec(
            "UPDATE vehiculo v
             INNER JOIN modelo_vehiculo mo ON mo.id_marca = v.id_marca AND LOWER(mo.nombre_modelo) = LOWER(v.modelo)
             SET v.id_modelo = mo.id_modelo
             WHERE v.id_modelo IS NULL"
        );

        // 6. Registrar módulo MarcaModelo (MVEH) y permisos en Seguridad
        $cod = 'MVEH';
        $exMod = $securityPdo->prepare('SELECT id_modulo FROM modulo WHERE codigo_modulo = :c LIMIT 1');
        $exMod->execute([':c' => $cod]);
        $idMod = $exMod->fetchColumn();
        if ($idMod) {
            $securityPdo->prepare('UPDATE modulo SET nombre_modulo = :n, ruta = :r, orden = :o, estado = 1 WHERE id_modulo = :id')
                ->execute([':n' => 'Marcas y Modelos', ':r' => 'MarcaModelo', ':o' => 13, ':id' => $idMod]);
        } else {
            $idMod = 'MOD-MVEH-013';
            $securityPdo->prepare(
                'INSERT INTO modulo (id_modulo, codigo_modulo, nombre_modulo, ruta, orden, estado)
                 VALUES (:id, :c, :n, :r, :o, 1)'
            )->execute([':id' => $idMod, ':c' => $cod, ':n' => 'Marcas y Modelos', ':r' => 'MarcaModelo', ':o' => 13]);
        }

        $permisos = [
            'ROL-GER-001' => [1, 1, 1, 1],
            'ROL-ADM-002' => [1, 1, 1, 0],
            'ROL-JEF-003' => [1, 1, 0, 0],
        ];
        foreach ($permisos as $rol => [$ver, $crear, $editar, $elim]) {
            $exRol = $securityPdo->prepare('SELECT 1 FROM rol WHERE id_rol = :r LIMIT 1');
            $exRol->execute([':r' => $rol]);
            if (!$exRol->fetch()) {
                continue;
            }
            $idPerm = 'PER-' . substr($rol, 4, 3) . '-' . $cod;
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
};
