# Análisis de Recursos Iniciales — Auto 2013 C.A. (`SIGA13`)

**Origen:** `C:\Users\PC\Downloads\Imagenes proyecto` (43 fotografías/capturas + 19 videos).  
**Ubicación organizada en el proyecto:** `resources/levantamiento_inicial/`

---

## 1. Organización de Carpetas Creada

| Carpeta Local | Cantidad | Contenido |
| :--- | :---: | :--- |
| `resources/levantamiento_inicial/01_fachada_y_local/` | 3 | Fachada externa, interior del galpón y vista hacia Calle 40. |
| `resources/levantamiento_inicial/02_branding_logos_y_uniformes/` | 8 | Escudo oficial, banner, tarjeta con QR, 3 modelos de uniformes y flyers de Instagram. |
| `resources/levantamiento_inicial/03_inventario_y_exhibicion/` | 12 | Mostrador, PC, vitrinas, anaqueles etiquetados y exhibición de repuestos. |
| `resources/levantamiento_inicial/04_taller_trabajos_y_vehiculos/` | 12 | Reparaciones reales en el galpón, tipos de vehículos y herramientas usadas. |
| `resources/levantamiento_inicial/05_sistema_actual_treinta_y_pagos/` | 8 | Capturas de la app **Treinta** (inventario, costos, tasa BCV, balance y métodos de pago). |
| `resources/levantamiento_inicial/06_videos_promocionales_y_taller/` | 19 | Videos de ruta de acceso, promos de servicios/repuestos y clips operativos del taller. |

---

## 2. Hallazgos Clave Extraídos con Precisión

### A. Identidad, Ubicación y Branding
* **Razón social y RIF:** **Auto 2013 C.A.** (`J-40248906-4`, visible también al cierre del video promocional `12.23.19 PM.mp4`).
* **Referencia física exacta:** Calle 40 entre Carreras 17 y 18, justo **al frente de `DISTRIBUIDORA BARA LICOR`** (`12.22.29 PM.jpeg`).
* **Acceso vehicular (dato de ruta `11.49.52 AM.mp4`):** Desde Mercado Bella Vista subiendo por Carrera 18 hasta Calle 40 (acceso peatonal/mostrador), o dando la vuelta por Calle 41 para entrar en vehículo por Calle 40 hacia el portón del galpón.
* **Infraestructura física separada en 2 frentes:**
  1. **Izquierda:** Tienda de repuestos y mostrador de atención/caja (con vidrieras, aceites y tablero de correas al frente).
  2. **Derecha:** Portón metálico alto con cerco eléctrico hacia el galpón techado de mecánica.
* **Inconsistencias menores a confirmar en visita:**
  * En tarjeta (`11.54.12 AM.jpeg`) y uniformes aparece `@auto2013c.a` y `auto2013c.a@gmail.com`.
  * En captura real de Instagram (`12.09.13 PM.jpeg`) el usuario es **`auto2013ca`**, y en el documento inicial se reportó `auto2013c@gmail.com`.
* **Paleta de colores oficial (extraída del escudo, banners y flyers):**
  * Azul marino oscuro (`#0D2B52`), Azul rey (`#1B4FD8`), Naranja corporativo (`#EA6B1F`), Negro carbón (`#1A1A1A`), Gris plata/blanco (`#E5E7EB`).
* **Uniformes observados:** Braga/conjunto azul rey, polo negro y camisa combinada negro/azul/blanco con el escudo en el pecho y datos en la espalda (más camisa beige en área eléctrica).

### B. Sistema Actual (**Treinta**) y Brechas Críticas Detectadas
Las 8 capturas de `05_sistema_actual_treinta_y_pagos/` y el QR decodificado de `11.54.12 AM.jpeg` revelan cómo operan hoy:
* **App actual:** **Treinta** (versión móvil Android, cuenta `AUTO2013 C.A` — rol `Propietario`).
* **Catálogo virtual activo:** `https://catalogo.treinta.co/auto2013ca-79cf82` (decodificado del QR oficial).
* **Volumen actual real de inventario:** **`1.653` referencias (SKUs)** con un **costo total registrado de `$65.067,24` USD**.
* **Control bimoneda:** Tasa BCV configurada (en la captura: `1 USD = 936,35 Bs`); cada producto muestra precio de venta y costo en USD y Bs.
* **Campos que ya gestionan en Treinta:** Foto(s), Nombre, Código interno (`A-200000`), Código de barras, Categoría (ej. `Abrazaderas`), Stock disponible, Alerta de unidades mínimas (ej. `5`), Costo unitario/total y visibilidad en catálogo virtual.
* **Hardware visible en mostrador (`11.47.30 AM.jpeg`, `12.23.06 PM.mp4`):**
  * **Computadora de escritorio** (torre, monitor Samsung, teclado) ya instalada en el mostrador.
  * Dispositivo adicional junto al monitor (impresora térmica/de tickets o punto/escáner — validar modelo exacto en visita).
  * Cámaras de seguridad CCTV y aire acondicionado split.
* **Limitaciones graves del flujo actual (justificación directa para SIGA13):**
  1. En `Ingresos` (`12.32.24 PM.jpeg`), mezclan ventas sueltas de repuestos (`1 Carbonera de alternador... $3`) con **abonos de vehículos en taller** escritos a mano en el nombre del ítem: `(50%) Pago parcial (1 Ford fie...) $37.5` o `(80%) Pago parcial (1 REPUE...) $84.8`.
  2. **No existe trazabilidad por vehículo/placa**, ni órdenes de trabajo, ni historial de fallas/kilometraje, ni asignación o cálculo de comisiones de mecánicos.
  3. **Pagos mixtos y deudas:** Un mismo cobro se divide en múltiples transacciones manuales (ej. 50% Transferencia + 50% Pago Móvil) y llevan un módulo de `Deudas` genérico.

### C. Métodos de Pago Confirmados
1. Efectivo (USD / Bs)
2. Tarjeta (Punto de venta)
3. Transferencia bancaria
4. Pago Móvil (QR impreso en pared de entrada)
5. Zelle
6. Binance (QR impreso en pared de entrada)
7. **Cashea** (promocionado en flyers de Instagram, videos y habladores en vitrina)

### D. Servicios, Repuestos y Flota Atendida
* **Servicios confirmados (flyers, letrero exterior y videos):**
  * Mecánica general, reparación de motor (culata, tiempo, pistones, bruñido de cilindros), reparación de caja, tren delantero y suspensión, frenos en general, sistema eléctrico automotriz, limpieza de inyectores, cambio de aceite y filtros, escaneo automotriz (**diagnóstico gratuito** según reel `12.11.00 PM.mp4`).
* **Marcas y tipos de vehículos observados:**
  * Particulares (sedanes, hatchbacks, SUV, 4x4, pickups): Chevrolet (Aveo, Optra, Spark, TrailBlazer `BCC 91E`, Silverado), Ford (EcoSport, Explorer, Fiesta), Toyota (4Runner Limited, Hilux, Land Cruiser), Kia (Rio Stylus), Chery, Jeep (Grand Cherokee), Honda (Civic), Mercedes-Benz (W210), Tata (Indica ingresado en grúa), además de emblemas Chrysler, Fiat, Hyundai, Volkswagen y Peugeot en el aviso lateral.
  * **Clientes comerciales / flotas:** Camión tipo furgón **`Transporte de Desechos Médicos` / `TODO CASO`** dentro del galpón (`12.22.36 PM.jpeg`, `12.22.40 PM.jpeg`).
* **Familias principales de repuestos observadas:**
  * Lubricantes y fluidos (Valvoline, Hybrid, Amuay, Bandol), filtros, correas (Mitsuba, Continental), bombas de aceite y bombas de agua (Hybrid), empacaduras (Victor Reinz), anillos y partes de motor (Mahle, Sealed Power), tren delantero y suspensión (amortiguadores Hybrid/Guttmann, mesetas AutoMax, terminales, muñones, bujes, rolineras SKF, puntas de tripoide), frenos (discos Master King, pastillas Zoto), electricidad (bendix ZEN, bobinas, bujías, bombas de gasolina), mangueras/abrazaderas.
* **Capacidad y equipamiento del taller:**
  * Galpón amplio con **6 a 8 puestos simultáneos de trabajo**, polipasto/señorita de cadena en viga superior, prensa hidráulica, torres/burros TOTAL, gatos hidráulicos, pistola de impacto, esmeril, bruñidor, probador de corriente. No se observan elevadores de dos postes.

---

## 3. Puntos Refinados para Confirmar en la Próxima Visita

Con esta base visual ya resuelta, la entrevista en el sitio puede ir directo al grano sin perder tiempo en preguntas obvias:
1. **Historia y organización:** Confirmar si operan desde 2013 y si estuvieron antes en Carrera 35 con Av. Carabobo (2016); definir organigrama, número exacto de mecánicos por especialidad (motor/caja, tren delantero, electricidad), vendedores de mostrador y administración.
2. **Proceso real Taller ↔ Mostrador:** Cuando entra un carro, ¿quién crea la orden? ¿Cómo piden los repuestos del mostrador al taller (los descuentan en Treinta al momento o al cobrar)? ¿Qué pasa si el cliente trae sus propios repuestos?
3. **Presupuestos, Diagnóstico Gratis y Garantías:** ¿En qué casos el diagnóstico es gratis y cuándo se cobra? ¿Cómo envían presupuestos por WhatsApp (`"envíanos el modelo de tu vehículo"`) y cuánto tiempo tiene validez? ¿Qué garantía dan por mano de obra vs repuestos?
4. **Pagos mixtos, Cashea y Mecánicos:** ¿Cómo registran exactamente un pago con Cashea o en cuotas/abonos (`Deudas`)? ¿Cómo calculan el pago o comisión de cada mecánico (porcentaje por mano de obra, sueldo fijo o mixto) y cada cuánto se liquida?
5. **Migración de Treinta:** Confirmar si desean exportar/migrar sus **1.653 SKUs** actuales desde Treinta hacia **SIGA13** (Excel/CSV) y qué características tiene la PC del mostrador + impresora + internet.

---

## 4. Actualización de Levantamiento — Video WhatsApp (13/12/2026)

**Fuente:** `Screen Recording 2026-12-13 214618.mp4` (conversación de WhatsApp con **María**, acompañada de **Salman**).

* **Estructura de Personal Confirmada (5 trabajadores):**
  * **Taller (3):** 1 Jefe de mecánica, 1 Mecánico general y 1 Ayudante.
  * **Administración y Ventas (2):** Salman y María.
* **Servicios y Alcance de Repuestos:**
  * Flyers oficiales compartidos en el chat confirman los servicios: cambio de aceite, reparación de motores, suspensión, mecánica general, tren delantero, reparación de caja, frenos en general, sistema eléctrico, limpieza de inyectores y escaneo, junto a venta de repuestos y pago con **Cashea**.
  * Son **multimarcas** y venden repuestos **tanto al público general como para las reparaciones de vehículos en el taller** (partes de tren delantero, suspensión, sensores, partes de motor, lubricantes, filtros de aceite/gasolina, módulos, entre otros).
  * **Exclusión explícita:** No trabajan con **accesorios** ni con **pintura**.
* **Base de Clientes y Fichas de Vehículos:**
  * Atienden **clientes particulares**; aún no poseen alianzas o contratos con empresas (aunque expresaron interés en crear alianzas futuras).
  * Llevan **fichas** por cliente/vehículo donde registran: nombre y apellido del cliente, marca, placa, color y kilometraje del vehículo, además de las **fechas, repuestos cambiados y correcciones de fallas**.
* **Continuidad:** Las preguntas del Bloque 6 (*Operación y Flujo de Trabajo*) quedaron pendientes al finalizar el video, por lo que se consolidó todo en el **Instrumento N.º 2** (`EVID_02_Instrumento_Recoleccion_Procesos_Auto2013_v1.0_2026-12-13.docx`) para cerrar el **Cuadro de Procesos** y las **Plantillas IBM**.

---

## 5. Consolidación de Entrevista Digital — Google Form (14/12/2026)

**Fuente:** `Respuestas — Levantamiento Operativo Auto 2013 C.A. (SIGA13)` (respondido por **María**, `112` de `115` campos completados).

* **Identidad, Historia y Mando:** Propietario/Gerente General **Salman Ghanem**. Fundado en **2013** (lubricantes y cambio de aceite), sede en **2016** (Carrera 35/Av. Carabobo), cierre temporal en pandemia, reapertura en **2022** (Calle 29 entre Carreras 29 y 30) y mudanza en **diciembre de 2025** a Calle 40 entre Carreras 17 y 18. Correo oficial: `auto2013c@gmail.com`; Instagram oficial: `@auto2013ca`. Cuentan con Misión, Visión y Valores redactados (pendiente envío textual por WhatsApp); valores centrales: honestidad, transparencia y compromiso con repuestos originales y genéricos.
* **Reparto de Roles y Especialidades:** Salman y María comparten mostrador, caja, compras, redes y Treinta; María lleva fichas, presupuestos, cobranza de reparaciones, facturas de compra, cierre diario en cuaderno y flyers; Salman recibe vehículos, acuerda mano de obra, realiza prueba final, entrega llaves y paga semanalmente al taller. En taller: Jefe de mecánica y Mecánico general atienden motor, caja, tren delantero, suspensión y frenos; Jefe de mecánica realiza exclusivamente electricidad, escaneo y asignación de puestos; Ayudante realiza cambio de aceite/filtros y limpieza de inyectores.
* **Reglas Operativas Clave Confirmadas:** Diagnóstico gratuito solo si repara (`$30 USD` revisión completa y escaneo si no repara); cotizaciones en USD usando precios con descuento de Marketplace; exclusión de motos, motores diésel e híbridos/eléctricos; repuestos entregados al taller anotados en libreta aparte y descontados en Treinta solo al terminar/cobrar; Cashea y pagos mixtos facturados como pagados en Treinta; deudas ancladas en divisa recalculadas a tasa BCV del día; proveedores con crédito de `25` días a `5` meses; pago semanal de taller al `50%` de mano de obra para los dos mecánicos y sueldo fijo para el ayudante; Treinta bajo plan de pago; internet **Fibex Telecom** con **UPS**; permisos en `SIGA13` exclusivos para Salman y María (`Web` + móviles + acceso remoto por internet).
* **Prioridades y Escala Likert (`1–5`):** Gravedad `5/5` en demora de presupuestos detallados BCV y verificación de precios BCV/stock real; `4/5` en trabajo doble de pagos mixtos/Cashea/Deudas y falta de reportes de ganancia neta real; `3/5` en piezas pasadas al taller olvidadas de descontar/cobrar (contradicción útil frente al `"Nunca"` de la pregunta cerrada `6.3`).
