<?php

declare(strict_types=1);

return new class {
    public function up(PDO $securityPdo, PDO $systemPdo): void
    {
        // Ampliar temporalmente ENUM para migrar valores anteriores sin truncamiento
        $securityPdo->exec(
            "ALTER TABLE imagen MODIFY COLUMN categoria_media ENUM('perfil','empleado','vehiculo','repuesto','taller','otro','general','usuario','branding') NOT NULL DEFAULT 'general'"
        );

        $securityPdo->exec("UPDATE imagen SET categoria_media = 'usuario'  WHERE categoria_media = 'perfil'");
        $securityPdo->exec("UPDATE imagen SET categoria_media = 'branding' WHERE categoria_media = 'taller'");
        $securityPdo->exec("UPDATE imagen SET categoria_media = 'general'  WHERE categoria_media = 'otro'");

        $securityPdo->exec(
            "ALTER TABLE imagen MODIFY COLUMN categoria_media ENUM('general','empleado','usuario','vehiculo','repuesto','branding') NOT NULL DEFAULT 'general'"
        );

        // Completar metadatos base en registros previos sin título o descripción
        $securityPdo->exec(
            "UPDATE imagen
             SET titulo = CASE
                 WHEN categoria_media = 'usuario' THEN 'Foto de Perfil de Usuario'
                 WHEN categoria_media = 'empleado' THEN 'Foto de Ficha de Empleado'
                 ELSE 'Imagen Registrada'
             END
             WHERE titulo IS NULL OR TRIM(titulo) = ''"
        );

        $securityPdo->exec(
            "UPDATE imagen
             SET descripcion = CONCAT('Archivo optimizado (', COALESCE(mime_type, 'image/webp'), ', ', ROUND(COALESCE(peso_bytes, 0) / 1024, 1), ' KB).')
             WHERE descripcion IS NULL OR TRIM(descripcion) = ''"
        );
    }
};
