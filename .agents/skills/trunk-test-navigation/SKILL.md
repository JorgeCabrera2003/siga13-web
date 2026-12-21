---
name: trunk-test-navigation
description: Aplica la "Prueba del Maletero" (Trunk Test) de Steve Krug a cualquier vista para garantizar orientación inmediata en menos de 3 segundos sin depender del navegador.
---

# Trunk Test Navigation (Steve Krug)

Aplica esta auditoría a toda vista interna o pública de **SIGA13**.

## Los 6 Puntos de la Prueba del Maletero (< 3 segundos)
Al abrir cualquier pantalla al azar, el usuario debe identificar al instante:
1. **¿En qué sistema estoy?** (Identidad `SIGA13 / Auto 2013 C.A.` visible arriba a la izquierda).
2. **¿En qué pantalla estoy?** (Título claro de la vista actual).
3. **¿Cuáles son las secciones principales?** (Menú lateral o barra superior consistente).
4. **¿Qué opciones tengo aquí?** (Acciones primarias obvias y cliqueables).
5. **¿Dónde estoy ubicado?** (Elemento activo resaltado en el menú + indicador/breadcrumb).
6. **¿Cómo busco algo o vuelvo al inicio?** (Buscador visible y acceso directo a `Dashboard` sin depender del botón Atrás del navegador).

## Regla de Oro
- Cero enlaces muertos o pantallas `"En construcción"` habilitadas en navegación principal.
- Si una pantalla requiere instrucciones largas para orientarse, simplifica la pantalla en lugar de agregar más texto.
