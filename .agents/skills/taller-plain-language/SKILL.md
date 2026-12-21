---
name: taller-plain-language
description: Traduce etiquetas, botones, errores, alertas y estados vacíos al lenguaje real de un taller automotriz venezolano (Auto 2013 C.A.), prohibiendo jerga informática.
---

# Taller Plain Language (Auto 2013 C.A.)

Aplica esta skill cada vez que redactes o revises vistas HTML/PHP, mensajes JS o textos de ayuda en **SIGA13**.

## Reglas Estrictas
1. **Cero jerga técnica:** Prohibido mostrar al usuario palabras como `ID`, `PK`, `FK`, `CRUD`, `Submit`, `null`, `SQL`, `Error 500`, `backend`, `payload`, `Pending`, `In_Progress`, `0 rows`.
2. **Verbos activos y concretos en botones:** Siempre `[Icono + Verbo + Objeto]`, por ejemplo: `"Guardar orden"`, `"Registrar vehículo"`, `"Confirmar pago"`, `"Imprimir recibo de entrega"`.
3. **Estados vacíos accionables:** Nunca mostrar solo `"Sin registros"`. Usar mensajes útiles con acción directa: `"Todavía no hay vehículos registrados hoy."` + botón `"+ Recibir vehículo"`.
4. **Errores humanos y resolutivos:** Explicar qué faltó o qué pasó y cómo corregirlo (ej. `"El usuario o la clave no coinciden. Verifica mayúsculas e intenta de nuevo."`).
5. **Localización venezolana:** Hora en formato `12h (a.m./p.m.)`, precios en `USD` y `Bs` con tasa BCV visible y métodos de pago locales (`Pago Móvil`, `Punto de Venta`, `Transferencia`, `Efectivo`, `Cashea`).
