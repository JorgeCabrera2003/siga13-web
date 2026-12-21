---
name: clean-ui-architecture
description: Verifica que las vistas HTML/PHP/JS respeten separación de presentación y lógica de negocio, Responsabilidad Unica (SRP), Segregación por Rol (ISP) y bloques reutilizables DRY.
---

# Clean UI Architecture (SIGA13)

Usa esta skill al diseñar, refactorizar o revisar vistas y componentes frontend.

## Principios Obligatorios
1. **Separación UI vs Negocio:** Las vistas (`resources/views/`) solo renderizan datos preparados; nunca ejecutan SQL ni reglas de negocio complejas.
2. **Responsabilidad Única y Bloques Reutilizables (`renderBlock`):** Extraer cabeceras, modales, tarjetas KPI y formularios repetidos a `resources/views/partials/`.
3. **Segregación de Interfaces por Rol (ISP):** No mostrar menús ni botones administrativos a roles operativos que no los necesitan (ej. mecánico en galpón ve solo sus órdenes asignadas).
4. **4 Estados Obligatorios en Vistas Dinámicas:** Toda vista o tabla asíncrona debe contemplar `loading` (cargando), `empty` (vacío accionable), `error` (explicativo) y `success` (confirmación clara).
5. **Accesibilidad Semántica:** Uso estricto de `<header>`, `<nav>`, `<main>`, `<section>`, `<label for="...">`, foco visible y enlace para saltar al contenido principal.
