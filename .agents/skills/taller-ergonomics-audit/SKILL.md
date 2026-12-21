---
name: taller-ergonomics-audit
description: Audita vistas bajo condiciones reales de uso en taller mecánico: botones táctiles >= 48x48px, cero acciones dependientes de hover, alto contraste bajo luz intensa y prevención de errores.
---

# Taller Ergonomics Audit (Auto 2013 C.A.)

Usa esta skill para revisar cualquier pantalla antes de darla por terminada.

## Checklist de Ergonomía de Taller
1. **Objetivos táctiles (`>= 48×48px`):** En móvil/tablet (`375px` / `768px`) y vistas de piso de taller/POS, ningún botón o enlace principal puede ser menor a `48×48px`.
2. **Cero dependencia de `hover`:** Ninguna acción o información crítica puede ocultarse detrás de `:hover` o tooltips que requieran mouse.
3. **Contraste bajo luz fuerte:** Verificar contraste mínimo `4.5:1` (WCAG AA) en texto normal y apuntar a `7:1` (AAA) en placas, montos y botones críticos.
4. **Escaneo rápido y cero desplazamiento innecesario:** Acciones y datos principales visibles sin obligar a hacer scroll excesivo.
5. **Tolerancia a errores:** Confirmación clara antes de acciones destructivas (anular orden, eliminar) y mensajes claros si falla la red o falta un campo.
6. **Validación en 3 viewports:** Probar en `375px` (móvil), `768px` (tablet) y `1280px+` (escritorio).
