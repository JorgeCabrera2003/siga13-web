<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $systemPdo->exec(
            "CREATE TABLE IF NOT EXISTS tasa_cambio_historico (
                id_historico VARCHAR(35) NOT NULL PRIMARY KEY,
                id_tasa VARCHAR(35) NOT NULL,
                fecha_vigencia DATE NOT NULL,
                hora_registro DATETIME NOT NULL,
                tasa_bcv DECIMAL(12,4) NOT NULL,
                tasa_usdt DECIMAL(12,4) NULL DEFAULT NULL,
                tasa_paralelo DECIMAL(12,4) NULL DEFAULT NULL,
                brecha_pct DECIMAL(6,2) NULL DEFAULT NULL,
                ventana_actualizacion ENUM('MANANA','TARDE','MANUAL') NOT NULL DEFAULT 'MANUAL',
                fuente VARCHAR(80) NOT NULL,
                creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_tch_fecha_hora (fecha_vigencia, hora_registro),
                CONSTRAINT fk_tch_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa)
                    ON UPDATE CASCADE ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );

        // Respaldar tasas existentes en el histórico si aún no tienen snapshot
        $existentes = $systemPdo->query('SELECT * FROM tasa_bcv')->fetchAll();
        $stmtCheck = $systemPdo->prepare('SELECT COUNT(*) FROM tasa_cambio_historico WHERE id_tasa = :id');
        $stmtIns = $systemPdo->prepare(
            'INSERT INTO tasa_cambio_historico (id_historico, id_tasa, fecha_vigencia, hora_registro, tasa_bcv, tasa_usdt, tasa_paralelo, brecha_pct, ventana_actualizacion, fuente)
             VALUES (:idh, :idt, :fecha, :hora, :bcv, :usdt, :par, :brecha, :ventana, :fuente)'
        );

        foreach ($existentes as $idx => $row) {
            $stmtCheck->execute([':id' => $row['id_tasa']]);
            if ((int) $stmtCheck->fetchColumn() > 0) {
                continue;
            }
            $bcv = (float) $row['tasa_bs_por_usd'];
            $usdt = $row['tasa_usdt'] !== null ? (float) $row['tasa_usdt'] : null;
            $brecha = ($bcv > 0 && $usdt !== null && $usdt > 0)
                ? round((($usdt - $bcv) / $bcv) * 100, 2)
                : null;
            $hora = $row['actualizado_en'] ?? $row['creado_en'] ?? ($row['fecha_vigencia'] . ' 09:05:00');
            $idHist = 'TCH-SYST-' . date('YmdHis') . '-' . strtoupper(substr(md5((string) $row['id_tasa'] . $idx), 0, 8));

            $stmtIns->execute([
                ':idh'     => $idHist,
                ':idt'     => $row['id_tasa'],
                ':fecha'   => $row['fecha_vigencia'],
                ':hora'    => $hora,
                ':bcv'     => $bcv,
                ':usdt'    => $usdt,
                ':par'     => $row['tasa_paralelo'] ?? null,
                ':brecha'  => $brecha,
                ':ventana' => $row['ventana_actualizacion'] ?? 'MANUAL',
                ':fuente'  => $row['fuente'] ?? 'BCV Oficial',
            ]);
        }
    }
};
