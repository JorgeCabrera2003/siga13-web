# Base de Conocimiento Centralizada — Proyecto SIGA13 (Auto 2013 C.A.)

> **Propósito de este documento:** Fuente única de verdad (*Single Source of Truth*) diseñada para mantener sincronizados a **Google Antigravity IDE**, **Google Drive (`[PROYECTO 2027] - Auto 2013 C.A.`)** y el **Cuaderno de Gemini (`Proyecto 2027 - Auto 2013 C.A.`)**.  
> **Última actualización:** `2026-12-20`  
> **Fase actual:** `BD v2.1 CONGELADA (PK/FK VARCHAR(35) con nomenclatura IdHelper sin AUTO_INCREMENT · 9 + 41 tablas DAG) + DER v2.1 + DICCIONARIO DE DATOS` — Matriz de **`15` módulos transaccionales (`3 × 5` integrantes)**, almacenamiento Nextcloud `.webp` y trazabilidad `1 CUN → 1 Actividad UML 2.x B&N → 1 Plantilla IBM`.

---

## 1. Identidad del Proyecto Académico y Ecosistema Técnico

* **Nombre corto:** `SIGA13`.
* **Título académico:** *Sistema de Información Web para la Gestión de Taller Mecánico y Venta de Repuestos con Procesamiento de Lenguaje Natural (PLN) para la Comunidad "Auto 2013 C.A." en Barquisimeto, Estado Lara*.
* **Institución:** Universidad Politécnica Territorial del Estado Lara Andrés Eloy Blanco (**UPTAEB**) — PNFI (Proyecto Socio-Tecnológico 2027).
* **Equipo del proyecto (proyección `5` integrantes · `15` módulos transaccionales = `3` c/u):**
  * **TSU Jorge Cabrera** (`JorgeCabrera2003`, rama `jorge-dev`) — Líder Técnico / Scrum Master (`CUN-11` Liquidación/Cashea, `CUN-12` CxC BCV, `CUN-16` Gastos/Cierre/Nómina).
  * **Abraham Rodríguez** (`abraham-dev`) — (`CUN-05` Recepción/Orden, `CUN-06` Diagnóstico `$0/$30`, `CUN-08` Ejecución/Historial Clínico).
  * **Elioc** (`elioc-dev`) — (`CUN-07` Presupuestos Bimoneda, `CUN-03` Ventas Mostrador/Delivery, `CUN-04` Cambios/Devoluciones).
  * **Danielson Goyo** (`danielson-dev`) — (`CUN-09` Libreta Digital Almacén-Taller, `CUN-15` Compras/CxP `25d–5m`, `CUN-14` Kardex/Ajustes/Plan Mantenimiento IA).
  * **Integrante #5** (`[POR CONFIRMAR]`) — (`CUN-02/05` Control Visual de Galpón y Bahías `B-01..B-08`, `CUN-02` Agendamiento de Citas, `CUN-10` Aliados Externos + `CUN-13` Garantías).
* **Estándar metodológico UPTAEB / PNFI:** Documentación socio-tecnológica (Cuadro de Procesos de 8 columnas, CUN, Diagramas de Actividades, Plantillas IBM), arquitectura limpia MVC PHP 8.2+, microservicio FastAPI PLN y pruebas automatizadas PHPUnit diseñadas a la medida de **Auto 2013 C.A.** (`SIGA13`).
* **Repositorios privados en GitHub (`https://github.com/users/JorgeCabrera2003/projects/2`):**
  1. `siga13-web`: PHP 8.2+ OOP MVC, PDO, MySQL/MariaDB, HTML5/CSS3 BEM, JS ES6+, Dompdf, PHPUnit.
  2. `siga13-ia`: Python 3.11+, FastAPI, scikit-learn, PyMySQL/SQLAlchemy (consultas ejecutivas en lenguaje natural y reportes).
  3. `siga13-app`: React Native (Expo/CLI), TypeScript/JS, Hooks personalizados (Electiva III y operación móvil gerencial/en patio para Salman y María).

---

## 2. Perfil Consolidado y Verificado de Auto 2013 C.A.

### 2.1 Datos Legales, Historia y Contacto
* **Razón social y RIF:** Auto 2013 C.A. | RIF `J-40248906-4`.
* **Propietario / Gerente General:** **Salman Ghanem**.
* **Reseña histórica verificada (Google Form 14/12/2026):**
  * **2013:** Inicio operando solo con lubricantes y cambios de aceite.
  * **2016:** Sede previa en Carrera 35 con Av. Carabobo.
  * **Pandemia:** Cierre temporal.
  * **2022:** Reapertura en la Calle 29 entre Carreras 29 y 30.
  * **Diciembre de 2025:** Mudanza a la sede actual en Calle 40 entre Carreras 17 y 18 (frente a *Distribuidora Bara Licor*, Parroquia La Concepción, Barquisimeto) por mejor ubicación, ampliando el inventario multimarca e incorporando el taller mecánico.
* **Misión, Visión y Valores:** Redactados por escrito (pendiente envío textual por WhatsApp). Valores centrales resumidos: *honestidad, transparencia y compromiso con el cliente, ofreciendo repuestos originales y genéricos según la necesidad del vehículo*.
* **Horario y picos:** Lunes a sábado de `8:00 a. m.` a `5:00 p. m.` Días pico: **miércoles y jueves** (`8:00 a. m. – 11:00 a. m.`).
* **Contacto oficial confirmado:** Teléfono/WhatsApp `0414-5614508` | Correo oficial **`auto2013c@gmail.com`** | Instagram oficial **`@auto2013ca`** | Catálogo QR Treinta `https://catalogo.treinta.co/auto2013ca-79cf82`.
* **Branding:** Escudo azul marino (`#0D2B52`), azul rey (`#1B4FD8`), naranja (`#EA6B1F`), negro carbón (`#1A1A1A`), gris plata (`#E5E7EB`). Conservan solo JPG/capturas del logo (sin PNG sin fondo ni editable). María diseña los flyers actualmente; papelería física limitada a recibos simples y tarjetas QR.

### 2.2 Estructura de Personal y Especialidades (5 Trabajadores)
1. **Administración y Ventas (2):** **Salman Ghanem** (Propietario) y **María**.
   * *Compartido:* ventas en mostrador, cobros/caja, compras a proveedores, WhatsApp/IG, cargar Treinta y ajustes de inventario.
   * *Exclusivo de María:* llenar fichas físicas en carpeta, armar presupuestos, cobranza de reparaciones, revisar facturas de compra y cargar mercancía nueva, cierre diario en cuaderno + reporte semanal a Salman, diseño de flyers.
   * *Exclusivo de Salman:* recibir vehículos (titular; si no está, María + Jefe de mecánica), acordar mano de obra con Jefe de mecánica, prueba final y entrega de llaves, calcular y pagar semanalmente a los mecánicos.
   * *Comunicación mostrador ↔ galpón:* caminando directamente hasta allá.
2. **Área de Taller (3, rinden cuentas a Salman Ghanem):**
   * **Jefe de mecánica:** motor, caja, tren delantero, suspensión, frenos, **sistema eléctrico** *(exclusivo)*, **escaneo/diagnóstico** *(exclusivo)* y asignación de puestos/trabajos.
   * **Mecánico general:** motor, caja, tren delantero, suspensión y frenos.
   * **Ayudante:** **cambio de aceite/filtros** y **limpieza de inyectores**.
3. **Aliados externos (tercerización):** Rectificadora de motores/cámaras, alineación y balanceo, aire acondicionado, latonería y pintura, y grúa externa (gestionados directo por el cliente, sin recargo al contado o con recargo en cuentas a crédito).

### 2.3 Servicios, Repuestos, Clientes y Reglas Operativas
* **Servicios mecánicos:** cambio de aceite y filtros, motor, caja, tren delantero, suspensión, frenos, electricidad, limpieza de inyectores, mecánica general y escaneo/diagnóstico (**gratis solo si repara allí; `$30 USD` revisión completa + escaneo si no repara**).
* **Repuestos y demanda:** Multimarca; venden al público general en mostrador y para reparaciones del taller. **Exclusiones explícitas:** NO trabajan accesorios ni pintura, y NO atienden motos, motores diésel ni híbridos/eléctricos. Se venden **más repuestos en mostrador** que servicios; Top 5 repuestos: bombas de aceite, juegos de empaque, terminales, rótulas y sensores. Volumen: `1–10` ventas/día en mostrador y `1–10` carros/semana en taller.
* **Clientes y metas:** Clientes particulares (sin alianzas empresariales vigentes; meta a 1–2 años: consolidarse en Calle 40 y formalizar contratos corporativos con comercios, distribuidoras y flotas de reparto ofreciendo planes preventivos, tarifas por volumen, atención prioritaria y reportes por unidad).
* **Fichas y flujo tienda–taller:** Fichas físicas de cartulina/papel en archivador (quieren añadir cédula/RIF y teléfono/WhatsApp). Repuestos entregados al taller se anotan en una **libreta aparte** y se descuentan en Treinta únicamente al terminar y cobrar. Instalan repuestos traídos por el cliente al mismo precio y con garantía normal de mano de obra. Envían fotos/videos de piezas viejas y nuevas por WhatsApp.
* **Pagos, Deudas, Proveedores y Nómina:** Cotizan en divisa (`USD`); usan Marketplace (con descuento) para referencias rápidas. Aceptan 7 métodos incluyendo **Cashea** (en Cashea/pagos mixtos facturan todo como pagado en Treinta por limitación del app). Crédito/Deudas solo a clientes de confianza, anclado en `USD` y recalculado a tasa BCV del día de pago. Proveedores con crédito de `25 días` a `5 meses` y otros de contado; consumibles de taller se descuentan del inventario y se cobran al cliente. Cierre diario llevado por María en cuaderno + gastos en Treinta y cuaderno. Pago semanal del taller: **`50%` de mano de obra** para Jefe de mecánica y Mecánico general, y **sueldo fijo** para el Ayudante.

---

## 3. Infraestructura, Escala Likert y Prioridades para `SIGA13`

* **Sistema actual e infraestructura:** Plan de pago en **Treinta** (`1.653` SKUs, `$65.067,24 USD`), escáner automotriz propio, prensa hidráulica, polipasto/señorita, PC de escritorio en mostrador + impresora funcional (sin lector de barras), internet **Fibex Telecom** con **UPS**, CCTV y aire split. Desean acceso remoto por internet desde PC de mostrador y teléfonos de **Salman y María** (permisos RBAC **100% exclusivos para Salman y María**).
* **Resultados Escala Likert (`1–5`):**
  * **`5/5` Muy grave:** Demora armando presupuestos detallados (`USD`/mano de obra/tasa BCV) y verificación de precios BCV/existencia real en anaquel.
  * **`4/5` Frecuente:** Trabajo doble registrando pagos mixtos, cuotas **Cashea** o saldos en **Deudas**; falta de reportes claros de ganancia neta real.
  * **`3/5` A veces:** Piezas entregadas al taller olvidadas de descontar o cobrar a tiempo *(hallazgo de consistencia frente al "nunca" de la pregunta `6.3`)*.
  * **`1/5` No afecta:** Mezcla en Treinta, buscar fichas viejas, calcular comisiones manualmente.
* **Prioridades y reportes solicitados:** (1) Caja bimoneda, pagos mixtos, Cashea y cuentas por cobrar; (2) Presupuestos y notas de entrega para WhatsApp/imprimir; (3) Reportes PLN de ganancia neta por orden, cierre diario por método de pago, historial completo por placa y lista de pendientes/abonos.
* **Únicos 5 detalles menores para visita corta:** (1) Texto literal de Misión/Visión y foto de ficha/nota de entrega, (2) OS/RAM de la PC del mostrador e identificar dispositivo anexo al monitor, (3) Prueba de exportación Excel/CSV de `1.653` SKUs desde Treinta, (4) Top 5 servicios mecánicos, (5) Días referenciales de garantía por trabajo.

---

## 4. Modelado del Negocio (`v2.0` — A Medida de Auto 2013 C.A.)

1. **Instrumentos de recolección actualizados y llenos:**
   * `Primera solicitud de informacion - Auto 2013 C.A..docx` (`1ELhHd1Zvs-Gg8TaTcY6tBcx9wpHnON1u`).
   * `EVID_02_Instrumento_Recoleccion_Datos_LLENO_Auto2013_v2.1_2026-12-15.docx` (`13qd3ei1TwDSJVEE5MdPPHbZiWMlqraH6`).
   * Google Form (`https://forms.gle/rUDsSA5e2cLEB5FV7`) y Hoja de Respuestas (`https://docs.google.com/spreadsheets/d/18HYtcC6POuiiJjPlmNkDVW5rSSLNs53XHxq08HOy7kk/edit`).
2. **Catálogo de Actores y Trabajadores (`8` roles):**
   * *Actores Externos (`3`):* `Cliente`, `Proveedor de Repuestos`, `Aliado Externo` (Rectificadora, Alineación/Balanceo, A/C, Latonería/Pintura, Grúa).
   * *Trabajadores del Negocio (`5` — nomenclatura oficial en cuadros y diagramas):* `Gerente General`, `Encargado de Administración y Ventas`, `Jefe de Mecánica`, `Mecánico General`, `Ayudante de Mecánica`.
3. **Cuadro de Procesos `v2.0` (`CUN-01`–`CUN-17`, `5` Macro-Áreas, `8` columnas exactas formato oficial UPTAEB: `Proceso | Qué hace | Quién lo hace | Quién lo inicia / indica | Cómo lo hace | Por qué lo hace | Cuándo lo hace | Qué recursos utiliza`):**
   * *Área 1 (Comercial):* `CUN-01` Atender Consulta y Cotización Inicial, `CUN-02` Agendar y Gestionar Citas del Taller, `CUN-03` Vender Repuestos al Público (Mostrador y Delivery), `CUN-04` Gestionar Cambios y Devoluciones (`«extend»` `CUN-03`).
   * *Área 2 (Taller):* `CUN-05` Recepcionar Vehículo y Registrar Ficha, `CUN-06` Realizar Diagnóstico Técnico y Escaneo, `CUN-07` Elaborar, Comunicar y Aprobar Presupuesto, `CUN-08` Ejecutar Reparación y Control de Calidad, `CUN-09` Suministrar Repuestos y Consumibles Almacén → Taller (`«include»` `CUN-08`), `CUN-10` Coordinar Servicios con Aliados Externos (`«extend»` `CUN-08`).
   * *Área 3 (Entrega y Post-Venta):* `CUN-11` Liquidar Cuenta, Cobrar y Entregar Vehículo, `CUN-12` Gestionar Cuentas por Cobrar y Abonos (`«extend»` `CUN-11`), `CUN-13` Gestionar Garantías Post-Servicio.
   * *Área 4 (Inventario):* `CUN-14` Controlar Existencias y Ajustar Inventario, `CUN-15` Comprar, Recibir Mercancía y Gestionar Proveedores.
   * *Área 5 (Finanzas, Nómina y Marketing):* `CUN-16` Registrar Gastos, Cerrar Caja y Liquidar Nómina del Taller, `CUN-17` Gestionar Redes Sociales, Flyers y Catálogo Digital.
4. **Entregables Limpios en Google Drive (`1` solo `.png` editable por diagrama con copia `draw.io` incrustada; trazabilidad `1 CUN → 1 Actividad B&N → 1 Plantilla IBM`):**
   * **`02_MODELADO_DEL_NEGOCIO / 00_Roles_y_Plantillas_Drawio` (`1Khnu29wQ1u5B7qLHmgshEK_ePkog58l2`):**
     * `MNEG_00_Organigrama_y_Roles_Auto2013_v1.0_2026-12-15.png` (`1ewZInwlmj6GJ8vYEbvLxDINQ3dNNMzKM`)
     * `PLANTILLA_SIGA13_Modelado_Negocio_v1.0.png` (`1l7rIokNrxdf6p2U9AkM_cXWnMY5BE6hV`)
     * `PLANTILLA_01_CUN_SIGA13.png` (`1M41ERKBauPz9H7lyHFO99ssQsTNoFOoC`)
     * `PLANTILLA_02_Actividad_Negocio_SIGA13.png` *(versión B&N impresión — `1iEub7Qj1NrxikcYJtOBwpx3bIRaYmN_B`)*
     * `PLANTILLA_03_Organigrama_y_Roles_SIGA13.png` (`1y-jx8HNX_kSMuZ7nl5UfbaeExnXPJjYN`)
   * **`02_MODELADO_DEL_NEGOCIO / 01_Cuadro_de_Procesos` (`1DgggSdQlb3Vw8zoQIdi0o90lZ-rhf24G`):**
     * `MNEG_01_Cuadro_de_Procesos_Auto2013_v2.0_2026-12-15.docx` (`1_Myt5hjxvzw2pmX3EyJkHNrHturmIVPB`)
     * `02_CUADRO_DE_PROCESOS_ESTRUCTURA.md` (`1u0TeKzaUgoPQ5P2fcJU0zd_sRXOJbufk`)
   * **`02_MODELADO_DEL_NEGOCIO / 02_Casos_de_Uso_del_Negocio` (`1LZn1zlzHxpUp_t-I0rA5eFeSqsJznhAs`):**
     * `MNEG_02_CUN_Auto2013_v2.0_2026-12-15.png` (`1nuEnurkwAw6BGXlvuVDjIpCF8kU83ngI`)
   * **`02_MODELADO_DEL_NEGOCIO / 03_Diagramas_de_Actividades_Negocio` (`1War7N6Baz6conAy-tlXQSAAu-pBVuvYe` — 1 archivo `.png` editable UML 2.x por CUN):**
     * `MNEG_03_Actividad_CUN05_Recepcionar_Vehiculo_v2.0_2026-12-16.png` (`1IeF0LCIIZpN6qzd90wsdK70_HPoCygiL`)
     * `MNEG_03_Actividad_CUN06_Diagnosticar_Vehiculo_v2.0_2026-12-16.png` (`1I1aPK93_veRS9gM_8xEO-UwQMKCs3Jxz`)
     * `MNEG_03_Actividad_CUN07_Elaborar_Presupuesto_v2.0_2026-12-16.png` (`19a7Quzk_X3LYDi0_Vr2PDzLnIMMKcClF`)
     * `MNEG_03_Actividad_CUN08_Ejecutar_Reparacion_v2.0_2026-12-16.png` (`1L46jxRALEQ5FDrKnohlS1apAtI3uykqi`)
     * `MNEG_03_Actividad_CUN09_Suministrar_Repuestos_v2.0_2026-12-16.png` (`1o2zW28tSt5kfETyaI95rQuoIlfetZMRE`)
   * **`02_MODELADO_DEL_NEGOCIO / 04_Plantillas_IBM_Objetos_Negocio` (`1x6dUlwjSPjErzVn5_u7hayuNeO99xYLQ` — modelo único de referencia):**
      * `MNEG_04_Plantilla_IBM_CUN05_Recepcionar_Vehiculo_v2.0_2026-12-17.docx` (`1X6towPA6QINY2cf5Q7XQ_HfZbGR6nxiq`)
      * `MNEG_04_Plantilla_IBM_CUN06_Diagnosticar_Vehiculo_v2.0_2026-12-17.docx` (`19Ugb5wzz62lQm6flF5hutH9Jg4HCAqqp`)
      * `MNEG_04_Plantilla_IBM_CUN07_Elaborar_Presupuesto_v2.0_2026-12-17.docx` (`1G789DCMzFnp4gjcLXWpsgwazNbGn_K3w`)
      * `MNEG_04_Plantilla_IBM_CUN08_Ejecutar_Reparacion_v2.0_2026-12-17.docx` (`1G7OQ2PRMMImyqG29M1Wp05W3O_r0lE86`)
      * `MNEG_04_Plantilla_IBM_CUN09_Suministrar_Repuestos_v2.0_2026-12-17.docx` (`1VxTl4ke-lzv712w5pPQTHYN86jO57rfN`)
   * **`03_MODELADO_DEL_SISTEMA_Y_SRS / 04_Base_de_Datos_DER_y_Diccionario` (`1rhk7GHiSIzKCgR34wtlg3GjKImJDw8Q3`):**
     * `MER_01_Modelo_Conceptual_SIGA13_v2.0_2026-12-19.png` (`1cFM3gChWyjvr7e2Zi9QYckaqTbF2zgyB`)
     * `DER_01_BD_Seguridad_SIGA13_v2.1_2026-12-20.png` (`1c3CTQgXMslIoLCF8wbXpzwBz-dmLl9PL`)
     * `DER_02_BD_Sistema_Auto2013_v2.1_2026-12-20.png` (`18MVlXGPu6PvDkiQKW53mhbPC4qjhpl8A`)
     * `DB_01_Diccionario_de_Datos_SIGA13_v2.1_2026-12-20.docx` (`1H-o3N4GfjdQaD-Zi8s085Y8KgHClp6L8`)
   * *(Scripts SQL de análisis guardados únicamente en el repositorio local: `database/siga13_seguridad.sql` y `database/siga13_sistema.sql`.)*

---

## 5. Bibliografía Oficial Cargada en el Cuaderno de Gemini (`12` Libros Únicos)

Respaldados en `C:\Users\PC\Downloads\libros` y cargados en el Cuaderno de Gemini del proyecto para fundamentación académica y criterio de ingeniería:

1. **Metodología de la Investigación** — Roberto Hernández Sampieri *(levantamiento e instrumentos)*.
2. **Scrum: El arte de hacer el doble de trabajo en la mitad de tiempo** — Jeff Sutherland *(gestión ágil del equipo)*.
3. **Ingeniería del Software: Un enfoque práctico** — Roger S. Pressman *(SRS, requisitos y pruebas)*.
4. **UML y Patrones** — Craig Larman *(CUN, CUS, diagramas de actividades y diseño OOD)*.
5. **Clean Architecture** — Robert C. Martin *(arquitectura desacoplada por capas)*.
6. **Código Limpio** — Robert C. Martin *(estándares de código mantenible)*.
7. **Clean Architecture con React** *(separación UI / hooks / casos de uso en `siga13-app`)*.
8. **El Programador Pragmático** — Andrew Hunt & David Thomas *(buenas prácticas y automatización)*.
9. **Sumérgete en los patrones de diseño** — Alexander Shvets *(versión ES y EN)*.
10. **No me hagas pensar** — Steve Krug *(usabilidad y baja carga cognitiva; versión ES y EN)*.
11. **Hands-On Machine Learning with Scikit-Learn, Keras, and TensorFlow** — Aurélien Géron *(microservicio `siga13-ia`)*.
12. **Inteligencia Artificial: Un enfoque moderno** — Stuart J. Russell & Peter Norvig *(fundamentos PLN/IA)*.

---

## 6. Arquitectura Dual de Bases de Datos (Estándar UPTAEB)

Siguiendo la separación académica exigida por la UPTAEB, `SIGA13 v2.0` implementa **dos bases de datos desacopladas** en MariaDB 10.6+ (`InnoDB`, `utf8mb4_unicode_ci`, 3FN estricta en orden topológico DAG sin ciclos ni triángulos):

1. **`siga13_seguridad` (BD 1 — `9` Tablas):** `rol`, `modulo`, `imagen` (Nextcloud `.webp` + `hash_sha256`), `permiso`, `usuario`, `sesion`, `notificacion`, `recuperacion_clave`, `bitacora` (con `codigo_transaccion` lógico).
2. **`siga13_sistema` (BD 2 — `41` Tablas + `2` Vistas):** `secuencia_codigo`, catálogos (`tasa_bcv`, `metodo_pago` de 8 vías, `categoria_repuesto`, `puesto_taller` `B-01..ESP-02`, `catalogo_servicio`, `equipo_herramienta_taller`), `trabajador`, `cliente`, `vehiculo` (Gasolina + clínica), `imagen_vehiculo`, `cita_taller`, `plan_mantenimiento_vehiculo`, `orden_trabajo`, `ocupacion_puesto`, `presupuesto_orden` + `detalle_presupuesto`, `detalle_servicio_orden`, `libreta_repuesto_taller`, `evidencia_orden`, `orden_servicio_aliado`, `garantia_orden`, `repuesto` (`stock_disponible` virtual), `imagen_repuesto`, `movimiento_inventario` (Kardex), `ajuste_inventario`, `compra_proveedor` + `detalle_compra` + `pago_proveedor`, `venta_mostrador` + `detalle_venta` + `devolucion_venta`, `cuenta_por_cobrar_bcv` (`CHK` arco exclusivo), `pago_transaccion` (`CHK` arco exclusivo 3 vías), `operacion_cashea` + `cuota_cashea`, `gasto_operativo`, `cierre_caja_diario`, `liquidacion_nomina_taller`, más vistas `vw_historial_clinico_vehiculo` y `vw_mapa_galpon_activo`.

---

## 7. Reglas Permanentes de UX / UI y Fricción Cero (Sprint 1+)

* **HTML semántico y lenguaje natural para no técnicos:** todas las pantallas (`Login`, `Dashboard`, `Auxiliares` y futuros formularios) evitan jerga técnica (*ID, SKU, BD, migración, bitácora*) en la vista del usuario final y usan textos claros que cualquier trabajador del taller entienda sin capacitación previa.
* **Cero fricción y formularios por pasos:** procesos largos (recepción, presupuestos, liquidación) se dividen en asistentes paso a paso (*steppers*) con validación inmediata y valores por defecto inteligentes.
