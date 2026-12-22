<?php

declare(strict_types=1);

/**
 * Mapa configurable de prefijos por entidad/tabla (sin AUTO_INCREMENT).
 * Cualquier entidad nueva no listada aquí genera automáticamente un prefijo
 * de 4 caracteres en mayúsculas mediante resolverPrefijoEntidad().
 */
return [
    'migraciones'                => 'MIGR',
    'rol'                        => 'ROL',
    'modulo'                     => 'MOD',
    'imagen'                     => 'IMG',
    'permiso'                    => 'PERM',
    'usuario'                    => 'USUA',
    'sesion'                     => 'SESI',
    'notificacion'               => 'NOTI',
    'recuperacion_clave'         => 'RECU',
    'respaldo'                   => 'RESP',
    'bitacora'                   => 'BITA',
    'tasa_bcv'                   => 'BCV',
    'metodo_pago'                => 'MPAG',
    'categoria_repuesto'         => 'CATR',
    'puesto_taller'              => 'PUES',
    'movimiento_puesto'          => 'MOVP',
    'catalogo_servicio'          => 'SERV',
    'persona'                    => 'PERS',
    'cliente'                    => 'CLIE',
    'trabajador'                 => 'TRAB',
    'cargo_trabajador'           => 'CARG',
    'especialidad_trabajador'    => 'ESPE',
    'aliado_externo'             => 'ALIE',
    'proveedor'                  => 'PROV',
    'equipo_herramienta_taller'  => 'EQUI',
    'vehiculo'                   => 'VEHI',
    'marca_vehiculo'             => 'MARV',
    'modelo_vehiculo'            => 'MODV',
    'repuesto'                   => 'REPU',
    'orden_trabajo'              => 'ORDE',
    'recepcion_vehiculo'         => 'RECV',
    'recepcion_evidencia'        => 'REVE',
    'orden_detalle_servicio'     => 'ODET',
    'orden_detalle_repuesto'     => 'OREP',
    'venta_mostrador'            => 'VENT',
    'venta_detalle'              => 'VDET',
    'compra_repuesto'            => 'COMP',
    'compra_detalle'             => 'CDET',
    'pago_transaccion'           => 'PAGO',
    'cambio_aceite_recordatorio' => 'ACEI',
];
