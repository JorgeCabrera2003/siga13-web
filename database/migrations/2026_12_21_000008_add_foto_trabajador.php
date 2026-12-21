<?php

declare(strict_types=1);

use App\Core\Database;

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        $secDb = Database::getSecurityDbName();

        $hasCol = $systemPdo->query("SHOW COLUMNS FROM trabajador LIKE 'id_imagen'")->fetch();
        if (!$hasCol) {
            $systemPdo->exec(
                "ALTER TABLE trabajador ADD COLUMN id_imagen VARCHAR(35) NULL AFTER id_usuario_ref"
            );
        }

        $hasFk = $systemPdo->query(
            "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'trabajador' AND CONSTRAINT_NAME = 'fk_trabajador_imagen'"
        )->fetch();
        if (!$hasFk) {
            $systemPdo->exec(
                "ALTER TABLE trabajador ADD CONSTRAINT fk_trabajador_imagen
                 FOREIGN KEY (id_imagen) REFERENCES `{$secDb}`.`imagen` (id_imagen)
                 ON DELETE SET NULL ON UPDATE CASCADE"
            );
        }
    }
};
