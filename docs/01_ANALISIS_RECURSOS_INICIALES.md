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
