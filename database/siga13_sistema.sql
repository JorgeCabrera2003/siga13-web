-- ============================================================================
-- SIGA13 (Auto 2013 C.A.) - BD 2: OPERACIÓN TALLER, REPUESTOS Y FINANZAS (v2.0)
-- Motor: MariaDB 10.6+ | InnoDB | utf8mb4_unicode_ci | 3FN | Cero Ciclos | IDs con nomenclatura VARCHAR(35) | IDs con nomenclatura VARCHAR(35)
-- ============================================================================
CREATE DATABASE IF NOT EXISTS siga13_sistema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE siga13_sistema;

SET FOREIGN_KEY_CHECKS = 0 ;

DROP VIEW IF EXISTS vw_mapa_galpon_activo;

DROP VIEW IF EXISTS vw_historial_clinico_vehiculo;

DROP TABLE IF EXISTS cuota_cashea;

DROP TABLE IF EXISTS operacion_cashea;

DROP TABLE IF EXISTS pago_transaccion;

DROP TABLE IF EXISTS cuenta_por_cobrar_bcv;

DROP TABLE IF EXISTS devolucion_venta;

DROP TABLE IF EXISTS detalle_venta;

DROP TABLE IF EXISTS garantia_orden;

DROP TABLE IF EXISTS orden_servicio_aliado;

DROP TABLE IF EXISTS evidencia_orden;

DROP TABLE IF EXISTS libreta_repuesto_taller;

DROP TABLE IF EXISTS detalle_servicio_orden;

DROP TABLE IF EXISTS detalle_presupuesto;

DROP TABLE IF EXISTS presupuesto_orden;

DROP TABLE IF EXISTS ocupacion_puesto;

DROP TABLE IF EXISTS plan_mantenimiento_vehiculo;

DROP TABLE IF EXISTS movimiento_inventario;

DROP TABLE IF EXISTS ajuste_inventario;

DROP TABLE IF EXISTS pago_proveedor;

DROP TABLE IF EXISTS detalle_compra;

DROP TABLE IF EXISTS venta_mostrador;

DROP TABLE IF EXISTS orden_trabajo;

DROP TABLE IF EXISTS cita_taller;

DROP TABLE IF EXISTS imagen_repuesto;

DROP TABLE IF EXISTS imagen_vehiculo;

DROP TABLE IF EXISTS liquidacion_nomina_taller;

DROP TABLE IF EXISTS cierre_caja_diario;

DROP TABLE IF EXISTS gasto_operativo;

DROP TABLE IF EXISTS compra_proveedor;

DROP TABLE IF EXISTS repuesto;

DROP TABLE IF EXISTS vehiculo;

DROP TABLE IF EXISTS equipo_herramienta_taller;

DROP TABLE IF EXISTS catalogo_servicio;

DROP TABLE IF EXISTS puesto_taller;

DROP TABLE IF EXISTS proveedor;

DROP TABLE IF EXISTS aliado_externo;

DROP TABLE IF EXISTS trabajador;

DROP TABLE IF EXISTS cliente;

DROP TABLE IF EXISTS categoria_repuesto;

DROP TABLE IF EXISTS metodo_pago;

DROP TABLE IF EXISTS tasa_bcv;

DROP TABLE IF EXISTS secuencia_codigo;

SET FOREIGN_KEY_CHECKS = 1 ;

-- ============================================================================
-- NIVEL 0: CATÁLOGOS BASE Y CONTROL DE SECUENCIAS (Sin dependencias)

-- ============================================================================
CREATE TABLE secuencia_codigo ( prefijo_modulo VARCHAR ( 10 ) NOT NULL , fecha_dia DATE NOT NULL , ultimo_correlativo INT UNSIGNED NOT NULL DEFAULT 0 , PRIMARY KEY (prefijo_modulo, fecha_dia) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE tasa_bcv ( id_tasa VARCHAR(35) NOT NULL PRIMARY KEY, fecha_vigencia DATE NOT NULL UNIQUE , tasa_bs_por_usd DECIMAL ( 12 , 4 ) NOT NULL , fuente VARCHAR ( 80 ) NOT NULL DEFAULT 'BCV Oficial' , creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT chk_tasa_positiva CHECK (tasa_bs_por_usd > 0 ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE metodo_pago ( id_metodo_pago VARCHAR(35) NOT NULL PRIMARY KEY, nombre VARCHAR ( 60 ) NOT NULL UNIQUE , moneda_base ENUM( 'USD' , 'BS' ) NOT NULL , es_credito_cuotas TINYINT( 1 ) NOT NULL DEFAULT 0 , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE categoria_repuesto ( id_categoria VARCHAR(35) NOT NULL PRIMARY KEY, nombre_categoria VARCHAR ( 80 ) NOT NULL UNIQUE , tipo ENUM( 'repuesto' , 'consumible' ) NOT NULL DEFAULT 'repuesto' , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE cliente ( id_cliente VARCHAR(35) NOT NULL PRIMARY KEY, cedula_rif VARCHAR ( 20 ) NOT NULL UNIQUE , nombre_razon_social VARCHAR ( 140 ) NOT NULL , telefono_whatsapp VARCHAR ( 25 ) NOT NULL , correo VARCHAR ( 120 ) NULL , direccion VARCHAR ( 255 ) NULL , tipo ENUM( 'Particular' , 'Flota_Empresa' ) NOT NULL DEFAULT 'Particular' , es_confianza_credito TINYINT( 1 ) NOT NULL DEFAULT 0 , activo TINYINT( 1 ) NOT NULL DEFAULT 1 , creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE trabajador ( id_trabajador VARCHAR(35) NOT NULL PRIMARY KEY, id_usuario_ref VARCHAR(35) NULL UNIQUE COMMENT 'ID lógico de siga13_seguridad.usuario (sin FK cross-DB)' , cedula VARCHAR ( 20 ) NOT NULL UNIQUE , nombre_completo VARCHAR ( 120 ) NOT NULL , rol_oficial ENUM( 'Gerente General' , 'Encargado de Administración y Ventas' , 'Jefe de Mecánica' , 'Mecánico General' , 'Ayudante de Mecánica' ) NOT NULL , especialidad_principal VARCHAR ( 120 ) NULL , tipo_pago ENUM( 'porcentaje_mano_obra' , 'sueldo_fijo' , 'gerencia' ) NOT NULL , porcentaje_mano_obra DECIMAL ( 5 , 2 ) NOT NULL DEFAULT 0.00 , monto_fijo_semana_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE aliado_externo ( id_aliado VARCHAR(35) NOT NULL PRIMARY KEY, razon_social VARCHAR ( 140 ) NOT NULL , especialidad ENUM( 'Rectificadora' , 'Alineacion_Balanceo' , 'Aire_Acondicionado' , 'Latoneria_Pintura' , 'Grua' , 'Otro' ) NOT NULL , telefono VARCHAR ( 25 ) NULL , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE proveedor ( id_proveedor VARCHAR(35) NOT NULL PRIMARY KEY, rif VARCHAR ( 20 ) NOT NULL UNIQUE , nombre_distribuidora VARCHAR ( 140 ) NOT NULL , telefono VARCHAR ( 25 ) NULL , condicion_pago ENUM( 'contado' , 'credito' ) NOT NULL DEFAULT 'contado' , plazo_credito_dias SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'De 25 a 150 días (5 meses) cuando es crédito' , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE puesto_taller ( id_puesto VARCHAR(35) NOT NULL PRIMARY KEY, codigo_puesto VARCHAR ( 15 ) NOT NULL UNIQUE COMMENT 'B-01..B-08 o ESP-01..ESP-02' , nombre_puesto VARCHAR ( 60 ) NOT NULL , zona ENUM( 'Galpon' , 'Espera_Frente' ) NOT NULL DEFAULT 'Galpon' , especialidad_sugerida VARCHAR ( 80 ) NULL , estado ENUM( 'Disponible' , 'Ocupado' , 'Mantenimiento' ) NOT NULL DEFAULT 'Disponible' , pos_x SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Coordenada X para mapa visual' , pos_y SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Coordenada Y para mapa visual' , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE catalogo_servicio ( id_servicio VARCHAR(35) NOT NULL PRIMARY KEY, nombre_servicio VARCHAR ( 120 ) NOT NULL UNIQUE , especialidad_requerida ENUM( 'Mecanica_General' , 'Motor_Caja' , 'Tren_Suspension_Frenos' , 'Electricidad' , 'Escaneo_Diagnostico' , 'Lubricacion_Inyectores' ) NOT NULL , precio_mano_obra_ref_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , km_intervalo_sugerido INT UNSIGNED NULL COMMENT 'Ej: 5000 km para cambio de aceite' , meses_intervalo_sugerido TINYINT UNSIGNED NULL COMMENT 'Ej: 4 meses para cambio de aceite' , activo TINYINT( 1 ) NOT NULL DEFAULT 1 ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE equipo_herramienta_taller ( id_equipo VARCHAR(35) NOT NULL PRIMARY KEY, codigo_activo VARCHAR ( 30 ) NOT NULL UNIQUE , nombre VARCHAR ( 100 ) NOT NULL , marca_modelo VARCHAR ( 100 ) NULL , estado ENUM( 'Operativo' , 'Mantenimiento' , 'Danado' , 'Baja' ) NOT NULL DEFAULT 'Operativo' , observaciones VARCHAR ( 255 ) NULL ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================================================
-- NIVEL 1: ENTIDADES PRINCIPALES Y FINANZAS OPERATIVAS
-- ============================================================================
CREATE TABLE vehiculo ( id_vehiculo VARCHAR(35) NOT NULL PRIMARY KEY, id_cliente VARCHAR(35) NOT NULL , placa VARCHAR ( 15 ) NOT NULL UNIQUE , serial_carroceria_vin VARCHAR ( 30 ) NULL UNIQUE , serial_motor VARCHAR ( 30 ) NULL , marca VARCHAR ( 50 ) NOT NULL , modelo VARCHAR ( 60 ) NOT NULL , anio SMALLINT UNSIGNED NOT NULL , color VARCHAR ( 40 ) NOT NULL , tipo_vehiculo ENUM( 'Sedan' , 'Hatchback' , 'SUV' , 'Pickup' , 'Furgon_Liviano' ) NOT NULL DEFAULT 'Sedan' , tipo_combustible ENUM( 'Gasolina' ) NOT NULL DEFAULT 'Gasolina' COMMENT 'Auto 2013 excluye motos, diésel e híbridos/eléctricos' , tipo_transmision ENUM( 'Manual' , 'Automatica' ) NOT NULL DEFAULT 'Manual' , cilindraje VARCHAR ( 20 ) NULL , aceite_recomendado VARCHAR ( 60 ) NULL COMMENT 'Ej: 15W-40 Semi-Sintético' , kilometraje_actual INT UNSIGNED NOT NULL DEFAULT 0 , observaciones_medicas TEXT NULL COMMENT 'Antecedentes generales del vehículo' , creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_vehiculo_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE repuesto ( id_repuesto VARCHAR(35) NOT NULL PRIMARY KEY, id_categoria VARCHAR(35) NOT NULL , codigo_sku VARCHAR ( 30 ) NOT NULL UNIQUE COMMENT 'Ej: A-200000' , codigo_barras VARCHAR ( 60 ) NULL UNIQUE , ubicacion_anaquel VARCHAR ( 50 ) NULL , nombre VARCHAR ( 160 ) NOT NULL , marca_repuesto VARCHAR ( 60 ) NULL , calidad ENUM( 'Original' , 'OEM' , 'Generico' ) NOT NULL DEFAULT 'Generico' , costo_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , precio_venta_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , stock_fisico DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , stock_reservado_taller DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 COMMENT 'Piezas en libreta digital sin cobrar aún' , stock_disponible DECIMAL ( 10 , 2 ) GENERATED ALWAYS AS (stock_fisico - stock_reservado_taller) VIRTUAL, stock_minimo DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 5.00 , visible_catalogo_web TINYINT( 1 ) NOT NULL DEFAULT 1 , activo TINYINT( 1 ) NOT NULL DEFAULT 1 , CONSTRAINT fk_repuesto_categoria FOREIGN KEY (id_categoria) REFERENCES categoria_repuesto(id_categoria) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT chk_stock_no_negativo CHECK (stock_fisico >= 0 AND stock_reservado_taller >= 0 AND stock_fisico >= stock_reservado_taller) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE compra_proveedor ( id_compra VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_proveedor VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , numero_factura VARCHAR ( 60 ) NOT NULL , fecha_compra DATE NOT NULL , fecha_vencimiento DATE NULL , modalidad ENUM( 'contado' , 'credito' ) NOT NULL , total_usd DECIMAL ( 12 , 2 ) NOT NULL , saldo_pendiente_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , estado ENUM( 'Pagada' , 'Pendiente' , 'Parcial' , 'Anulada' ) NOT NULL DEFAULT 'Pendiente' , CONSTRAINT fk_compra_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedor(id_proveedor) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_compra_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE gasto_operativo ( id_gasto VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_metodo_pago VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , id_trabajador_registro VARCHAR(35) NOT NULL , fecha_gasto DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , categoria VARCHAR ( 80 ) NOT NULL , descripcion VARCHAR ( 255 ) NOT NULL , monto_usd DECIMAL ( 12 , 2 ) NOT NULL , monto_bs DECIMAL ( 14 , 2 ) NOT NULL , CONSTRAINT fk_gasto_metodo FOREIGN KEY (id_metodo_pago) REFERENCES metodo_pago(id_metodo_pago) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_gasto_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_gasto_trabajador FOREIGN KEY (id_trabajador_registro) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE cierre_caja_diario ( id_cierre VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_trabajador_cierre VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , fecha_cierre DATE NOT NULL UNIQUE , total_ingresos_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , total_ingresos_bs DECIMAL ( 14 , 2 ) NOT NULL DEFAULT 0.00 , total_cashea_pendiente_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , total_gastos_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , saldo_neto_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , observaciones TEXT NULL , creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_cierre_trabajador FOREIGN KEY (id_trabajador_cierre) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_cierre_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE liquidacion_nomina_taller ( id_liquidacion VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_trabajador VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , semana_inicio DATE NOT NULL , semana_fin DATE NOT NULL , mano_obra_generada_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , porcentaje_aplicado DECIMAL ( 5 , 2 ) NOT NULL DEFAULT 0.00 , sueldo_fijo_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , monto_pagado_usd DECIMAL ( 12 , 2 ) NOT NULL , estado ENUM( 'Pendiente' , 'Pagada' , 'Anulada' ) NOT NULL DEFAULT 'Pendiente' , fecha_pago DATETIME NULL , CONSTRAINT fk_nomina_trabajador FOREIGN KEY (id_trabajador) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_nomina_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================================================
-- NIVEL 2: GALERÍA NEXTCLOUD, CITAS, ÓRDENES, VENTAS, COMPRAS Y KARDEX
-- ============================================================================
CREATE TABLE imagen_vehiculo ( id_imagen_vehiculo VARCHAR(35) NOT NULL PRIMARY KEY, id_vehiculo VARCHAR(35) NOT NULL , proveedor_almacenamiento ENUM( 'nextcloud' , 'local' , 's3' ) NOT NULL DEFAULT 'nextcloud' , ruta_remota VARCHAR ( 255 ) NOT NULL , url_acceso VARCHAR ( 255 ) NULL , mime_type VARCHAR ( 50 ) NOT NULL DEFAULT 'image/webp' , peso_bytes INT UNSIGNED NOT NULL , hash_sha256 CHAR ( 64 ) NULL , es_principal TINYINT( 1 ) NOT NULL DEFAULT 0 , fecha_subida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_img_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE imagen_repuesto ( id_imagen_repuesto VARCHAR(35) NOT NULL PRIMARY KEY, id_repuesto VARCHAR(35) NOT NULL , proveedor_almacenamiento ENUM( 'nextcloud' , 'local' , 's3' ) NOT NULL DEFAULT 'nextcloud' , ruta_remota VARCHAR ( 255 ) NOT NULL , url_acceso VARCHAR ( 255 ) NULL , mime_type VARCHAR ( 50 ) NOT NULL DEFAULT 'image/webp' , peso_bytes INT UNSIGNED NOT NULL , hash_sha256 CHAR ( 64 ) NULL , es_principal TINYINT( 1 ) NOT NULL DEFAULT 0 , orden_visual TINYINT UNSIGNED NOT NULL DEFAULT 1 , fecha_subida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_img_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE CASCADE, INDEX idx_img_repuesto_orden (id_repuesto, es_principal DESC , orden_visual ASC ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Sin id_cliente para eliminar el triángulo redundante (cliente se obtiene por vehiculo)
CREATE TABLE cita_taller ( id_cita VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_vehiculo VARCHAR(35) NOT NULL , fecha_cita DATE NOT NULL , hora_cita TIME NOT NULL , motivo_consulta VARCHAR ( 255 ) NOT NULL , estado ENUM( 'Agendada' , 'Confirmada' , 'Atendida' , 'Cancelada' , 'No_Asistio' ) NOT NULL DEFAULT 'Agendada' , creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_cita_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE orden_trabajo ( id_orden VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_vehiculo VARCHAR(35) NOT NULL , id_trabajador_lider VARCHAR(35) NOT NULL , tipo_ingreso ENUM( 'Rodando' , 'Grua' ) NOT NULL DEFAULT 'Rodando' , kilometraje_ingreso INT UNSIGNED NOT NULL , fecha_ingreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , fecha_egreso DATETIME NULL , falla_reportada TEXT NOT NULL , diagnostico_tecnico TEXT NULL , requiere_escaner TINYINT( 1 ) NOT NULL DEFAULT 0 , repara_en_taller TINYINT( 1 ) NULL COMMENT '1=Gratis, 0=Cobra $30 USD' , tarifa_diagnostico_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , prueba_final_aprobada TINYINT( 1 ) NOT NULL DEFAULT 0 , estado ENUM( 'Recepcion' , 'Diagnostico' , 'Presupuestada' , 'En_Reparacion' , 'Prueba_Final' , 'Lista_Entrega' , 'Entregada' , 'Rechazada_Solo_Diagnostico' , 'Cancelada' ) NOT NULL DEFAULT 'Recepcion' , CONSTRAINT fk_orden_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_orden_trabajador FOREIGN KEY (id_trabajador_lider) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT, INDEX idx_orden_estado (estado, fecha_ingreso DESC ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Sin id_vehiculo para evitar triángulo redundante con cliente (las compras en mostrador son por cliente)
CREATE TABLE venta_mostrador ( id_venta VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_cliente VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , id_trabajador_vendedor VARCHAR(35) NOT NULL , fecha_venta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , canal ENUM( 'Mostrador' , 'Delivery' ) NOT NULL DEFAULT 'Mostrador' , total_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , estado ENUM( 'Pagada' , 'Credito_BCV' , 'Devuelta_Parcial' , 'Devuelta_Total' , 'Anulada' ) NOT NULL DEFAULT 'Pagada' , CONSTRAINT fk_venta_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_venta_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_venta_trabajador FOREIGN KEY (id_trabajador_vendedor) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalle_compra ( id_detalle_compra VARCHAR(35) NOT NULL PRIMARY KEY, id_compra VARCHAR(35) NOT NULL , id_repuesto VARCHAR(35) NOT NULL , cantidad DECIMAL ( 10 , 2 ) NOT NULL , costo_unitario_usd DECIMAL ( 10 , 2 ) NOT NULL , CONSTRAINT fk_detcompra_compra FOREIGN KEY (id_compra) REFERENCES compra_proveedor(id_compra) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_detcompra_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE pago_proveedor ( id_pago_proveedor VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_compra VARCHAR(35) NOT NULL , id_metodo_pago VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , monto_usd DECIMAL ( 12 , 2 ) NOT NULL , monto_bs DECIMAL ( 14 , 2 ) NOT NULL , referencia VARCHAR ( 80 ) NULL , fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_pagoprov_compra FOREIGN KEY (id_compra) REFERENCES compra_proveedor(id_compra) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pagoprov_metodo FOREIGN KEY (id_metodo_pago) REFERENCES metodo_pago(id_metodo_pago) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pagoprov_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE ajuste_inventario ( id_ajuste VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_repuesto VARCHAR(35) NOT NULL , id_trabajador VARCHAR(35) NOT NULL , tipo_ajuste ENUM( 'Merma' , 'Dano' , 'Vencimiento' , 'Conteo_Fisico' ) NOT NULL , cantidad_delta DECIMAL ( 10 , 2 ) NOT NULL COMMENT 'Positivo o negativo' , motivo VARCHAR ( 255 ) NOT NULL , fecha_ajuste DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_ajuste_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_ajuste_trabajador FOREIGN KEY (id_trabajador) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE movimiento_inventario ( id_movimiento VARCHAR(35) NOT NULL PRIMARY KEY, id_repuesto VARCHAR(35) NOT NULL , id_trabajador VARCHAR(35) NOT NULL , codigo_transaccion_origen VARCHAR ( 45 ) NOT NULL COMMENT 'Traza lógica (sin múltiples FKs para evitar telaraña)' , tipo_movimiento ENUM( 'Entrada_Compra' , 'Salida_Venta' , 'Reserva_Taller' , 'Salida_Taller' , 'Devolucion_Taller' , 'Devolucion_Cliente' , 'Ajuste' ) NOT NULL , stock_anterior DECIMAL ( 10 , 2 ) NOT NULL , cantidad_delta DECIMAL ( 10 , 2 ) NOT NULL , stock_resultante DECIMAL ( 10 , 2 ) NOT NULL , fecha_movimiento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_kardex_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_kardex_trabajador FOREIGN KEY (id_trabajador) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT, INDEX idx_kardex_repuesto_fecha (id_repuesto, fecha_movimiento DESC ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE plan_mantenimiento_vehiculo ( id_plan VARCHAR(35) NOT NULL PRIMARY KEY, id_vehiculo VARCHAR(35) NOT NULL , id_servicio VARCHAR(35) NOT NULL , km_ultimo_servicio INT UNSIGNED NOT NULL , fecha_ultimo_servicio DATE NOT NULL , km_proximo_servicio INT UNSIGNED NULL , fecha_proximo_servicio DATE NULL , estado_alerta ENUM( 'Vigente' , 'Proximo' , 'Vencido' , 'Notificado' ) NOT NULL DEFAULT 'Vigente' , UNIQUE KEY uk_plan_vehiculo_servicio (id_vehiculo, id_servicio), CONSTRAINT fk_plan_vehiculo FOREIGN KEY (id_vehiculo) REFERENCES vehiculo(id_vehiculo) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_plan_servicio FOREIGN KEY (id_servicio) REFERENCES catalogo_servicio(id_servicio) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================================================
-- NIVEL 3: DETALLES DE ÓRDENES (HISTORIAL CLÍNICO, BAHÍAS, LIBRETA) Y VENTAS
-- ============================================================================
CREATE TABLE ocupacion_puesto ( id_ocupacion VARCHAR(35) NOT NULL PRIMARY KEY, id_puesto VARCHAR(35) NOT NULL , id_orden VARCHAR(35) NOT NULL , fecha_hora_ingreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , fecha_hora_salida DATETIME NULL COMMENT 'NULL = vehículo actualmente ocupando la bahía' , CONSTRAINT fk_ocupacion_puesto FOREIGN KEY (id_puesto) REFERENCES puesto_taller(id_puesto) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_ocupacion_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE CASCADE, INDEX idx_ocupacion_activa (id_puesto, fecha_hora_salida) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE presupuesto_orden ( id_presupuesto VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_orden VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , es_falla_oculta TINYINT( 1 ) NOT NULL DEFAULT 0 , subtotal_repuestos_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , mano_obra_usd DECIMAL ( 12 , 2 ) NOT NULL DEFAULT 0.00 , aprobado_cliente ENUM( 'Pendiente' , 'Aprobado' , 'Rechazado' ) NOT NULL DEFAULT 'Pendiente' , cobro_avance_desarme_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , fecha_emision DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_presupuesto_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_presupuesto_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalle_presupuesto ( id_detalle_presupuesto VARCHAR(35) NOT NULL PRIMARY KEY, id_presupuesto VARCHAR(35) NOT NULL , id_repuesto VARCHAR(35) NOT NULL , cantidad DECIMAL ( 10 , 2 ) NOT NULL , precio_unitario_usd DECIMAL ( 10 , 2 ) NOT NULL , CONSTRAINT fk_detpres_presupuesto FOREIGN KEY (id_presupuesto) REFERENCES presupuesto_orden(id_presupuesto) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_detpres_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalle_servicio_orden ( id_detalle_servicio VARCHAR(35) NOT NULL PRIMARY KEY, id_orden VARCHAR(35) NOT NULL , id_servicio VARCHAR(35) NOT NULL , id_trabajador_ejecutor VARCHAR(35) NOT NULL , descripcion_trabajo VARCHAR ( 255 ) NOT NULL , origen_repuesto ENUM( 'Auto2013' , 'Traido_Cliente' , 'Sin_Repuesto' ) NOT NULL DEFAULT 'Auto2013' , calidad_repuesto ENUM( 'Original' , 'OEM' , 'Generico' , 'N/A' ) NOT NULL DEFAULT 'N/A' , mano_obra_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , completado TINYINT( 1 ) NOT NULL DEFAULT 0 , CONSTRAINT fk_detserv_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_detserv_servicio FOREIGN KEY (id_servicio) REFERENCES catalogo_servicio(id_servicio) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_detserv_trabajador FOREIGN KEY (id_trabajador_ejecutor) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE libreta_repuesto_taller ( id_movimiento_libreta VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_orden VARCHAR(35) NOT NULL , id_repuesto VARCHAR(35) NOT NULL , id_trabajador_retira VARCHAR(35) NOT NULL , cantidad DECIMAL ( 10 , 2 ) NOT NULL , precio_unitario_usd DECIMAL ( 10 , 2 ) NOT NULL , es_consumible TINYINT( 1 ) NOT NULL DEFAULT 0 , estado_traspaso ENUM( 'Reservado' , 'Descontado_Final' , 'Devuelto_Almacen' ) NOT NULL DEFAULT 'Reservado' , fecha_entrega DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_libreta_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_libreta_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_libreta_trabajador FOREIGN KEY (id_trabajador_retira) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE evidencia_orden ( id_evidencia VARCHAR(35) NOT NULL PRIMARY KEY, id_orden VARCHAR(35) NOT NULL , tipo ENUM( 'foto' , 'video' ) NOT NULL DEFAULT 'foto' , etapa ENUM( 'recepcion' , 'diagnostico' , 'pieza_vieja' , 'pieza_nueva' , 'entrega' ) NOT NULL , proveedor_almacenamiento ENUM( 'nextcloud' , 'local' , 's3' ) NOT NULL DEFAULT 'nextcloud' , ruta_remota VARCHAR ( 255 ) NOT NULL , url_acceso VARCHAR ( 255 ) NULL , mime_type VARCHAR ( 50 ) NOT NULL DEFAULT 'image/webp' , peso_bytes INT UNSIGNED NOT NULL , enviado_ws TINYINT( 1 ) NOT NULL DEFAULT 0 , fecha_subida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_evidencia_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE orden_servicio_aliado ( id_orden_aliado VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_orden VARCHAR(35) NOT NULL , id_aliado VARCHAR(35) NOT NULL , descripcion VARCHAR ( 255 ) NOT NULL , modalidad ENUM( 'cliente_directo' , 'taller_contado' , 'taller_credito_recargo' ) NOT NULL , costo_base_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , recargo_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_aliado_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_aliado_externo FOREIGN KEY (id_aliado) REFERENCES aliado_externo(id_aliado) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE garantia_orden ( id_garantia VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_orden VARCHAR(35) NOT NULL , id_trabajador_atiende VARCHAR(35) NOT NULL , fecha_reclamo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , diagnostico_reclamo TEXT NOT NULL , procede_garantia TINYINT( 1 ) NOT NULL DEFAULT 0 , estado ENUM( 'Abierta' , 'En_Revision' , 'Aprobada_Corregida' , 'Rechazada' ) NOT NULL DEFAULT 'Abierta' , CONSTRAINT fk_garantia_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_garantia_trabajador FOREIGN KEY (id_trabajador_atiende) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE detalle_venta ( id_detalle_venta VARCHAR(35) NOT NULL PRIMARY KEY, id_venta VARCHAR(35) NOT NULL , id_repuesto VARCHAR(35) NOT NULL , cantidad DECIMAL ( 10 , 2 ) NOT NULL , precio_unitario_usd DECIMAL ( 10 , 2 ) NOT NULL , CONSTRAINT fk_detventa_venta FOREIGN KEY (id_venta) REFERENCES venta_mostrador(id_venta) ON UPDATE CASCADE ON DELETE CASCADE, CONSTRAINT fk_detventa_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE devolucion_venta ( id_devolucion VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_venta VARCHAR(35) NOT NULL , id_repuesto VARCHAR(35) NOT NULL , id_trabajador VARCHAR(35) NOT NULL , tipo ENUM( 'Cambio' , 'Devolucion' ) NOT NULL , cantidad DECIMAL ( 10 , 2 ) NOT NULL , monto_reembolso_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , motivo VARCHAR ( 255 ) NOT NULL , fecha_devolucion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_dev_venta FOREIGN KEY (id_venta) REFERENCES venta_mostrador(id_venta) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_dev_repuesto FOREIGN KEY (id_repuesto) REFERENCES repuesto(id_repuesto) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_dev_trabajador FOREIGN KEY (id_trabajador) REFERENCES trabajador(id_trabajador) ON UPDATE CASCADE ON DELETE RESTRICT ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================================================
-- NIVEL 4: CUENTAS POR COBRAR BCV, PAGOS MIXTOS Y CONCILIACIÓN CASHEA
-- ============================================================================
-- Sin id_cliente para eliminar triángulo redundante (cliente viene de orden o venta)
CREATE TABLE cuenta_por_cobrar_bcv ( id_cuenta_cobrar VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_orden VARCHAR(35) NULL , id_venta VARCHAR(35) NULL , monto_original_usd DECIMAL ( 12 , 2 ) NOT NULL , saldo_pendiente_usd DECIMAL ( 12 , 2 ) NOT NULL , estado ENUM( 'Activa' , 'Pagada' , 'Anulada' ) NOT NULL DEFAULT 'Activa' , fecha_apertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_cxc_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_cxc_venta FOREIGN KEY (id_venta) REFERENCES venta_mostrador(id_venta) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT chk_cxc_arco_exclusivo CHECK ( (id_orden IS NOT NULL AND id_venta IS NULL ) OR (id_orden IS NULL AND id_venta IS NOT NULL ) ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Arco exclusivo: exactamente 1 origen por fila (orden, venta o abono a CxC)
CREATE TABLE pago_transaccion ( id_pago VARCHAR(35) NOT NULL PRIMARY KEY, codigo_transaccion VARCHAR ( 45 ) NOT NULL UNIQUE , id_metodo_pago VARCHAR(35) NOT NULL , id_tasa VARCHAR(35) NOT NULL , id_orden VARCHAR(35) NULL , id_venta VARCHAR(35) NULL , id_cuenta_cobrar VARCHAR(35) NULL , monto_usd DECIMAL ( 12 , 2 ) NOT NULL , monto_bs DECIMAL ( 14 , 2 ) NOT NULL , referencia VARCHAR ( 80 ) NULL , fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , CONSTRAINT fk_pago_metodo FOREIGN KEY (id_metodo_pago) REFERENCES metodo_pago(id_metodo_pago) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pago_tasa FOREIGN KEY (id_tasa) REFERENCES tasa_bcv(id_tasa) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pago_orden FOREIGN KEY (id_orden) REFERENCES orden_trabajo(id_orden) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pago_venta FOREIGN KEY (id_venta) REFERENCES venta_mostrador(id_venta) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT fk_pago_cxc FOREIGN KEY (id_cuenta_cobrar) REFERENCES cuenta_por_cobrar_bcv(id_cuenta_cobrar) ON UPDATE CASCADE ON DELETE RESTRICT, CONSTRAINT chk_pago_arco_exclusivo CHECK ( (id_orden IS NOT NULL ) + (id_venta IS NOT NULL ) + (id_cuenta_cobrar IS NOT NULL ) = 1 ), INDEX idx_pago_fecha (fecha_pago DESC ) ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE operacion_cashea ( id_operacion_cashea VARCHAR(35) NOT NULL PRIMARY KEY, id_pago VARCHAR(35) NOT NULL UNIQUE , codigo_orden_cashea VARCHAR ( 60 ) NOT NULL UNIQUE , monto_inicial_usd DECIMAL ( 12 , 2 ) NOT NULL , monto_financiado_usd DECIMAL ( 12 , 2 ) NOT NULL , cantidad_cuotas TINYINT UNSIGNED NOT NULL DEFAULT 3 , comision_cashea_usd DECIMAL ( 10 , 2 ) NOT NULL DEFAULT 0.00 , estado_conciliacion ENUM( 'Pendiente_Liquidacion' , 'Liquidado_Parcial' , 'Liquidado_Total' ) NOT NULL DEFAULT 'Pendiente_Liquidacion' , CONSTRAINT fk_cashea_pago FOREIGN KEY (id_pago) REFERENCES pago_transaccion(id_pago) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE cuota_cashea ( id_cuota_cashea VARCHAR(35) NOT NULL PRIMARY KEY, id_operacion_cashea VARCHAR(35) NOT NULL , numero_cuota TINYINT UNSIGNED NOT NULL , fecha_vencimiento DATE NOT NULL , monto_cuota_usd DECIMAL ( 10 , 2 ) NOT NULL , estado_abono_comercio ENUM( 'Pendiente' , 'Liquidado_Banco' ) NOT NULL DEFAULT 'Pendiente' , fecha_liquidacion_real DATE NULL , UNIQUE KEY uk_cashea_cuota (id_operacion_cashea, numero_cuota), CONSTRAINT fk_cuota_cashea FOREIGN KEY (id_operacion_cashea) REFERENCES operacion_cashea(id_operacion_cashea) ON UPDATE CASCADE ON DELETE CASCADE ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ============================================================================
-- VISTAS ANALÍTICAS (Listas para Frontend Web, App Móvil e IA FastAPI)

-- ============================================================================
CREATE VIEW vw_historial_clinico_vehiculo AS SELECT v.id_vehiculo, v.placa, CONCAT(v.marca, ' ' , v.modelo, ' (' , v.anio, ')' ) AS vehiculo, ( YEAR (CURDATE()) - v.anio) AS edad_anios, c.nombre_razon_social AS propietario, c.telefono_whatsapp, ot.codigo_transaccion AS codigo_orden, ot.fecha_ingreso, ot.kilometraje_ingreso, cs.nombre_servicio, dso.descripcion_trabajo, dso.origen_repuesto, dso.calidad_repuesto, dso.mano_obra_usd, t.nombre_completo AS tecnico_ejecutor FROM vehiculo v INNER JOIN cliente c ON c.id_cliente = v.id_cliente INNER JOIN orden_trabajo ot ON ot.id_vehiculo = v.id_vehiculo INNER JOIN detalle_servicio_orden dso ON dso.id_orden = ot.id_orden INNER JOIN catalogo_servicio cs ON cs.id_servicio = dso.id_servicio INNER JOIN trabajador t ON t.id_trabajador = dso.id_trabajador_ejecutor;

CREATE VIEW vw_mapa_galpon_activo AS SELECT p.id_puesto, p.codigo_puesto, p.nombre_puesto, p.zona, p.pos_x, p.pos_y, p.estado, ot.codigo_transaccion AS codigo_orden, v.placa, CONCAT(v.marca, ' ' , v.modelo, ' - ' , v.color) AS vehiculo, t.nombre_completo AS tecnico_lider, op.fecha_hora_ingreso FROM puesto_taller p LEFT JOIN ocupacion_puesto op ON op.id_puesto = p.id_puesto AND op.fecha_hora_salida IS NULL LEFT JOIN orden_trabajo ot ON ot.id_orden = op.id_orden LEFT JOIN vehiculo v ON v.id_vehiculo = ot.id_vehiculo LEFT JOIN trabajador t ON t.id_trabajador = ot.id_trabajador_lider;

-- ============================================================================
-- DATOS SEMILLA OPERATIVOS DE AUTO 2013 C.A.
-- ============================================================================
INSERT INTO metodo_pago (id_metodo_pago, nombre, moneda_base, es_credito_cuotas) VALUES ('MPAG-001',  'Efectivo USD' , 'USD' , 0 ), ('MPAG-002',  'Efectivo Bs' , 'BS' , 0 ), ('MPAG-003',  'Punto de Venta' , 'BS' , 0 ), ('MPAG-004',  'Transferencia Bancaria' , 'BS' , 0 ), ('MPAG-005',  'Pago Móvil' , 'BS' , 0 ), ('MPAG-006',  'Zelle' , 'USD' , 0 ), ('MPAG-007',  'Binance' , 'USD' , 0 ), ('MPAG-008',  'Cashea' , 'USD' , 1 );

INSERT INTO puesto_taller (id_puesto, codigo_puesto, nombre_puesto, zona, especialidad_sugerida, pos_x, pos_y) VALUES ('PUES-001',  'B-01' , 'Bahía 1 (Motor/Polipasto)' , 'Galpon' , 'Motor y Caja' , 1 , 1 ), ('PUES-002',  'B-02' , 'Bahía 2 (Motor/Prensa)' , 'Galpon' , 'Motor y Caja' , 2 , 1 ), ('PUES-003',  'B-03' , 'Bahía 3 (Tren/Frenos)' , 'Galpon' , 'Tren Delantero y Frenos' , 3 , 1 ), ('PUES-004',  'B-04' , 'Bahía 4 (Suspensión)' , 'Galpon' , 'Tren Delantero y Frenos' , 4 , 1 ), ('PUES-005',  'B-05' , 'Bahía 5 (Electricidad)' , 'Galpon' , 'Electricidad y Escaneo' , 1 , 2 ), ('PUES-006',  'B-06' , 'Bahía 6 (Servicio Rápido)' , 'Galpon' , 'Cambio de Aceite e Inyectores' , 2 , 2 ), ('PUES-007',  'B-07' , 'Bahía 7 (Multiuso)' , 'Galpon' , 'Mecánica General' , 3 , 2 ), ('PUES-008',  'B-08' , 'Bahía 8 (Multiuso)' , 'Galpon' , 'Mecánica General' , 4 , 2 ), ('PUES-009',  'ESP-01' , 'Espera Frente 1' , 'Espera_Frente' , 'Turno Inmediato' , 1 , 3 ), ('PUES-010',  'ESP-02' , 'Espera Frente 2' , 'Espera_Frente' , 'Turno Inmediato' , 2 , 3 );

INSERT INTO catalogo_servicio (id_servicio, nombre_servicio, especialidad_requerida, precio_mano_obra_ref_usd, km_intervalo_sugerido, meses_intervalo_sugerido) VALUES ('SERV-001',  'Cambio de aceite y filtros' , 'Lubricacion_Inyectores' , 15.00 , 5000 , 4 ), ('SERV-002',  'Limpieza de inyectores' , 'Lubricacion_Inyectores' , 25.00 , 20000 , 12 ), ('SERV-003',  'Escaneo y diagnóstico automotriz' , 'Escaneo_Diagnostico' , 30.00 , NULL , NULL ), ('SERV-004',  'Revisión y cambio de frenos' , 'Tren_Suspension_Frenos' , 35.00 , 25000 , 12 ), ('SERV-005',  'Reparación de tren delantero y suspensión' , 'Tren_Suspension_Frenos' , 60.00 , NULL , NULL ), ('SERV-006',  'Reparación de sistema eléctrico' , 'Electricidad' , 40.00 , NULL , NULL ), ('SERV-007',  'Reparación de motor' , 'Motor_Caja' , 180.00 , NULL , NULL ), ('SERV-008',  'Reparación de caja' , 'Motor_Caja' , 150.00 , NULL , NULL );"
