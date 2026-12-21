# DESIGN.md — Contrato Vivo de UI/UX y Usabilidad | Auto 2013 C.A. (SIGA13)

## Paleta Oficial y Sistema 60/30/10
- **60% Fondo neutro limpio:** `#F3F6FA` (`--s13-surface`) / `#FFFFFF` en tarjetas.
- **30% Estructura y jerarquía:** `#0D2B52` (`--s13-navy`) y `#071933` (`--s13-navy-deep`).
- **10% Acento y acción principal:** `#1B4FD8` (`--s13-royal`) para acciones primarias y `#EA6B1F` (`--s13-orange`) para énfasis operativo del taller.
- **Semánticos:** Éxito `#15803D`, Alerta `#B45309`, Error `#B91C1C`, Técnico/Diagnóstico `#0369A1`.
- **Escala espacial (base 8px):** `8px / 12px / 16px / 24px / 32px / 44px`.

## 13 Reglas Obligatorias de UI/UX, Usabilidad y Arquitectura

1. **Ley Suprema ("No me hagas pensar" — Steve Krug):** Cada pantalla debe ser autoevidente para personal sin conocimientos informáticos. La claridad siempre vence a la consistencia rígida.
2. **Color 60/30/10 y Contraste de Taller:** Contraste mínimo WCAG AA (`4.5:1`) y objetivo AAA (`7:1`) en placas, montos y botones críticos bajo luz intensa.
3. **Cero Estética Genérica de IA y Función antes que Adorno:** Prohibido degradados morados/neón, sombras exageradas o animaciones distractoras. Un botón claro con texto explícito siempre vence a un icono ambiguo.
4. **Mobile-First Real y Ergonomía Táctil:** Probar en `375px`, `768px` y `1280px+`. Objetivos táctiles mínimos `48×48px` en vistas de taller/POS. Cero funciones ocultas detrás de `hover`.
5. **Jerarquía Visual para Escaneo Rápido:** Los usuarios escanean (leen 25% más lento en monitor). Dividir en zonas claras, alturas uniformes, datos críticos sin scroll innecesario y cero texto de relleno ("happy talk").
6. **Obviedad de lo Cliqueable e Iconografía con Texto:** Prohibido iconos solos en acciones importantes; usar siempre `[Icono reconocible + Verbo claro]`.
7. **Lenguaje 100% Humano y de Taller:** Voz activa. Prohibido filtrar IDs técnicos, errores SQL, inglés técnico, `"null"` o `"CRUD"`. Todo estado vacío ofrece acción directa y todo error explica qué pasó y cómo resolverlo.
8. **Navegación "Prueba del Maletero" y Cero Callejones sin Salida:** Menús consistentes sin depender del botón Atrás del navegador. Mostrar siempre título, menú activo/breadcrumbs, acceso al inicio y buscador visible.
9. **Tolerancia a Errores, Control y Deshacer:** Confirmación clara en acciones destructivas y recuperación/deshacer cuando aplique.
10. **Interfaces Segregadas por Rol (ISP) y Arquitectura Limpia:** Cada rol ve solo sus pantallas y acciones. Vistas desacopladas de la lógica de negocio.
11. **Accesibilidad Base Obligatoria:** Todo campo con `<label>` asociada, navegación completa por teclado con foco visible y enlace "Saltar al contenido principal".
12. **Localización Venezolana:** Hora `12h (a.m./p.m.)`, montos bimonetarios (`USD` + equivalente `VES` con tasa BCV visible y cifras alineadas), métodos de pago locales (Pago Móvil, Punto de Venta, Transferencia, Efectivo, Cashea/Crédito).
13. **Flujo Obligatorio por Vista:** Antes de codificar: definir rol, paleta/jerarquía/glosario y los 4 estados (`loading`, `empty`, `error`, `success`). Al terminar: auditar en `375px`, `768px`, `1280px` con Prueba del Maletero y cero jerga técnica.

## Diccionario Obligatorio de Lenguaje de Taller
- `"Submit" / "Enviar"` → **"Guardar orden" / "Registrar vehículo" / "Confirmar pago"**
- `"CRUD / Gestión de Entidades"` → **"Vehículos del taller" / "Fichas de clientes"**
- `"ID_Orden / PK / Registro #0045"` → **"Orden Nro. 0045"**
- `"Pending / In_Progress / Completed"` → **"En espera" / "En reparación" / "Listo para entregar"**
- `"Error 500 / Foreign key / Campo inválido"` → **"Falta asignar un mecánico para guardar esta orden. Elige uno de la lista e intenta de nuevo."**
- `"Soft Delete / Desactivar"` → **"Anular orden (queda guardada en el historial)"**
- `"0 rows / Sin registros"` → **"Todavía no hay vehículos registrados hoy. [+ Recibir vehículo]"**
- `"Autenticación fallida"` → **"El usuario o la clave no coinciden. Verifica mayúsculas e intenta de nuevo."**
- `"Filtrar por parámetro"` → **"Buscar por placa, cédula o nombre del cliente..."**
