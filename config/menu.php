<?php

declare(strict_types=1);

/**
 * Menú lateral estructurado por categorías operativas y orden alfabético interno.
 * Facilita el crecimiento modular (15 módulos transaccionales + auxiliares + seguridad).
 */
return [
    [
        'id' => 'grp_general',
        'titulo' => 'General',
        'icono' => 'bi-house-door',
        'items' => [
            ['nombre' => 'Dashboard Principal', 'ruta' => 'Dashboard', 'icono' => 'bi-speedometer2', 'permiso' => 'DASH', 'activo' => true],
        ],
    ],
    [
        'id' => 'grp_atencion',
        'titulo' => 'Atención y Ventas',
        'icono' => 'bi-shop',
        'items' => [
            ['nombre' => 'Agendar Citas (CUN-02)', 'ruta' => '#', 'icono' => 'bi-calendar-check', 'permiso' => 'CITA', 'activo' => false],
            ['nombre' => 'Cambios y Devoluciones (CUN-04)', 'ruta' => '#', 'icono' => 'bi-arrow-repeat', 'permiso' => 'DEVO', 'activo' => false],
            ['nombre' => 'Clientes', 'ruta' => 'Cliente', 'icono' => 'bi-person-vcard', 'permiso' => 'CLIE', 'activo' => true],
            ['nombre' => 'Consultas y Cotizaciones (CUN-01)', 'ruta' => '#', 'icono' => 'bi-chat-dots', 'permiso' => 'COTI', 'activo' => false],
            ['nombre' => 'Vehículos', 'ruta' => 'Vehiculo', 'icono' => 'bi-car-front-fill', 'permiso' => 'VEHI', 'activo' => true],
            ['nombre' => 'Ventas al Público (CUN-03)', 'ruta' => '#', 'icono' => 'bi-bag-check', 'permiso' => 'VENT', 'activo' => false],
        ],
    ],
    [
        'id' => 'grp_taller',
        'titulo' => 'Operaciones de Taller',
        'icono' => 'bi-wrench-adjustable',
        'items' => [
            ['nombre' => 'Aliados Externos (CUN-10)', 'ruta' => '#', 'icono' => 'bi-truck', 'permiso' => 'OALI', 'activo' => false],
            ['nombre' => 'Control de Bahías (Galpón)', 'ruta' => 'ControlBahias', 'icono' => 'bi-grid-3x3-gap', 'permiso' => 'OCUP', 'activo' => true],
            ['nombre' => 'Diagnóstico Técnico (CUN-06)', 'ruta' => '#', 'icono' => 'bi-cpu', 'permiso' => 'DIAG', 'activo' => false],
            ['nombre' => 'Ejecutar Reparación (CUN-08)', 'ruta' => '#', 'icono' => 'bi-tools', 'permiso' => 'ORDE', 'activo' => false],
            ['nombre' => 'Garantías Post-Servicio (CUN-13)', 'ruta' => '#', 'icono' => 'bi-shield-check', 'permiso' => 'GARA', 'activo' => false],
            ['nombre' => 'Presupuestos Bimoneda (CUN-07)', 'ruta' => '#', 'icono' => 'bi-file-earmark-text', 'permiso' => 'PRES', 'activo' => false],
            ['nombre' => 'Recepción de Vehículos (CUN-05)', 'ruta' => 'Recepcion', 'icono' => 'bi-car-front', 'permiso' => 'RECE', 'activo' => true],
        ],
    ],
    [
        'id' => 'grp_inventario',
        'titulo' => 'Inventario y Proveedores',
        'icono' => 'bi-boxes',
        'items' => [
            ['nombre' => 'Ajustes y Kardex (CUN-14)', 'ruta' => '#', 'icono' => 'bi-clipboard-data', 'permiso' => 'MOVI', 'activo' => false],
            ['nombre' => 'Compras y Proveedores (CUN-15)', 'ruta' => '#', 'icono' => 'bi-box-seam', 'permiso' => 'COMP', 'activo' => false],
            ['nombre' => 'Libreta Digital Taller (CUN-09)', 'ruta' => '#', 'icono' => 'bi-journal-text', 'permiso' => 'LIBR', 'activo' => false],
            ['nombre' => 'Repuestos y Catálogo', 'ruta' => '#', 'icono' => 'bi-gear-wide-connected', 'permiso' => 'REPU', 'activo' => false],
        ],
    ],
    [
        'id' => 'grp_finanzas',
        'titulo' => 'Finanzas y Caja',
        'icono' => 'bi-cash-coin',
        'items' => [
            ['nombre' => 'Cierre Diario de Caja (CUN-16)', 'ruta' => '#', 'icono' => 'bi-safe2', 'permiso' => 'CIER', 'activo' => false],
            ['nombre' => 'Cuentas por Cobrar BCV (CUN-12)', 'ruta' => '#', 'icono' => 'bi-receipt', 'permiso' => 'CXCB', 'activo' => false],
            ['nombre' => 'Gastos Operativos', 'ruta' => '#', 'icono' => 'bi-wallet2', 'permiso' => 'GAST', 'activo' => false],
            ['nombre' => 'Liquidación y Cashea (CUN-11)', 'ruta' => '#', 'icono' => 'bi-credit-card', 'permiso' => 'PAGO', 'activo' => false],
            ['nombre' => 'Nómina Semanal Taller', 'ruta' => '#', 'icono' => 'bi-people', 'permiso' => 'NOMI', 'activo' => false],
        ],
    ],
    [
        'id' => 'grp_auxiliares',
        'titulo' => 'Auxiliares y Catálogos',
        'icono' => 'bi-sliders',
        'items' => [
            ['nombre' => 'Cargos y Especialidades', 'ruta' => 'CargoEspecialidad', 'icono' => 'bi-diagram-3', 'permiso' => 'CARG', 'activo' => true],
            ['nombre' => 'Categorías de Repuestos', 'ruta' => 'CategoriaRepuesto', 'icono' => 'bi-tags', 'permiso' => 'CATR', 'activo' => true],
            ['nombre' => 'Galería Multimedia', 'ruta' => 'Galeria', 'icono' => 'bi-images', 'permiso' => 'GALE', 'activo' => true],
            ['nombre' => 'Marcas y Modelos', 'ruta' => 'MarcaModelo', 'icono' => 'bi-car-front', 'permiso' => 'MVEH', 'activo' => true],
            ['nombre' => 'Métodos de Pago', 'ruta' => 'MetodoPago', 'icono' => 'bi-currency-exchange', 'permiso' => 'MPAG', 'activo' => true],
            ['nombre' => 'Puestos del Galpón', 'ruta' => 'PuestoTaller', 'icono' => 'bi-geo-alt', 'permiso' => 'PUES', 'activo' => true],
            ['nombre' => 'Tasa BCV', 'ruta' => 'TasaBcv', 'icono' => 'bi-graph-up-arrow', 'permiso' => 'BCV', 'activo' => true],
        ],
    ],
    [
        'id' => 'grp_seguridad',
        'titulo' => 'Seguridad y Sistema',
        'icono' => 'bi-shield-lock',
        'items' => [
            ['nombre' => 'Bitácora y Auditoría', 'ruta' => 'Bitacora', 'icono' => 'bi-journal-check', 'permiso' => 'BITA', 'activo' => true],
            ['nombre' => 'Papelera de Reciclaje', 'ruta' => 'Papelera', 'icono' => 'bi-trash3', 'permiso' => 'PAPE', 'activo' => true],
            ['nombre' => 'Respaldos del Sistema', 'ruta' => 'Backup', 'icono' => 'bi-cloud-arrow-down', 'permiso' => 'BACK', 'activo' => true],
            ['nombre' => 'Roles y Permisos', 'ruta' => 'Rol', 'icono' => 'bi-person-lock', 'permiso' => 'ROLE', 'activo' => true],
            ['nombre' => 'Trabajadores', 'ruta' => 'Trabajador', 'icono' => 'bi-person-badge', 'permiso' => 'TRAB', 'activo' => true],
            ['nombre' => 'Usuarios del Sistema', 'ruta' => 'Usuario', 'icono' => 'bi-person-gear', 'permiso' => 'USUA', 'activo' => true],
        ],
    ],
];
