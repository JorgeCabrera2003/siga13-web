<?php

declare(strict_types=1);

/**
 * Configuración de enrutamiento dinámico del FrontController.
 * Por convención, ?page=MiModulo carga app/Controllers/MiModuloController.php.
 */
return [
    // Rutas accesibles sin sesión iniciada
    'public' => ['Login', 'Logout'],

    // Alias opcionales: 'NombreRuta' => 'ArchivoController.php'
    'aliases' => [],
];
