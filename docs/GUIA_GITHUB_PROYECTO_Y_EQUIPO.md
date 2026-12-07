# Guía Completa para el Equipo: GitHub Projects, Issues, Etiquetas y Flujo de Ramas — SIGA13

> **Documento para compartir con:** Jorge Cabrera, Abraham y Elioc  
> **Tablero Maestro del Proyecto:** [SIGA13 - Auto 2013 C.A. (Proyecto 2027)](https://github.com/users/JorgeCabrera2003/projects/2)  
> **Repositorios vinculados:** `siga13-web` (PHP MVC), `siga13-ia` (FastAPI PLN), `siga13-app` (React Native)

---

## 1. ¿Cuál es la diferencia entre un Repositorio y un GitHub Project?

Muchas veces al trabajar en equipo solo usamos repositorios sueltos, pero cuando un proyecto tiene **3 partes conectadas** (Web + IA + App Móvil), manejar todo por separado se vuelve caótico.

| Concepto | ¿Qué es en palabras simples? | ¿Para qué sirve en SIGA13? |
| :--- | :--- | :--- |
| **Repositorio (`Repo`)** | Es la **carpeta con el código y documentos** de una sola aplicación. | Tenemos 3: `siga13-web` (Web + Docs), `siga13-ia` (Python IA) y `siga13-app` (App Móvil). |
| **Issue** | Es una **tarjeta de tarea o problema** dentro de un repositorio. | Sirve para pedir una función, reportar un fallo o registrar un entregable de clase sin que se pierda en WhatsApp. |
| **Pull Request (`PR`)** | Es la **solicitud formal para fusionar tus cambios** de tu rama a `dev` o `main`. | Permite que **Jorge revise el código antes de integrarlo**, comente mejoras y apruebe o rechace cambios. |
| **GitHub Project (`Tablero`)** | Es la **pizarra Kanban centralizada** que junta los Issues y PRs de los **3 repositorios** en un solo lugar visual. | Todo el equipo ve en columnas (`Todo` → `In Progress` → `Done`) qué hace Abraham, qué hace Elioc y qué aprueba Jorge, igual que Trello pero conectado directo al código. |

---

## 2. Sistema Oficial de Etiquetas (`Labels`)

Cada repositorio tiene el mismo catálogo de etiquetas para filtrar tareas en 1 segundo:

### A. Tipo de Tarea / Commit (Obligatoria al menos 1)
| Etiqueta | Color | Significado | Cuándo usarla |
| :--- | :--- | :--- | :--- |
| `feat` | Verde | **Nueva funcionalidad** | Construir un módulo, vista, endpoint o pantalla nueva. |
| `fix` | Rojo | **Corrección de error** | Algo falla, calcula mal la tasa BCV o da error en pantalla. |
| `docs` | Azul | **Documentación** | Entrevistas, Cuadro de Procesos, SRS, diagramas UML, manuales. |
| `style` | Celeste | **Diseño / Estilo** | Ajustar colores `#0D2B52`/`#EA6B1F`, CSS BEM, márgenes o textos UI. |
| `refactor` | Aguamarina | **Mejora interna** | Limpiar o reorganizar código sin cambiar lo que ve el usuario. |
| `chore` | Gris | **Mantenimiento / Config** | Ajustar `.gitignore`, ramas, dependencias o archivos de configuración. |
| `test` | Morado | **Pruebas (desde Fase 2)** | Casos de prueba PHPUnit, Codeception o scripts de validación. |

### B. Módulo Responsable, Fase y Estado
- **Módulos:** `modulo: taller`, `modulo: inventario`, `modulo: caja-bimoneda`, `modulo: ia-pln`, `modulo: app-movil`, `modulo: seguridad`
- **Fases UPTAEB:** `fase-1: levantamiento`, `fase-2: diseno-uml`, `fase-3: desarrollo`
- **Control:** `prioridad: alta`, `en-revision`, `por-confirmar`, `bloqueado`

---

## 3. Cómo Trabajar con Issues, Asignaciones y Responsables

En lugar de decir *"hay un error en el botón de caja"* solo por chat, créale un **Issue** en 30 segundos:

### ¿Cómo crear un Issue correctamente?
1. Entra al repositorio correspondiente (`siga13-web`, `siga13-ia` o `siga13-app`) → pestaña **Issues** → botón verde **New issue**.
2. Elige una de las 3 plantillas ya listas:
   - **✨ Nueva Funcionalidad / Tarea (`feat`)**
   - **🐛 Reporte de Error / Bug (`fix`)**
   - **📝 Documentación / Levantamiento (`docs`)**
3. En la barra derecha del Issue configura **4 cosas clave**:
   - **`Assignees` (Responsable):** asigna al integrante encargado de ese módulo (`Jorge`, `Abraham` o `Elioc`). *Regla de oro: un Issue sin responsable no tiene dueño.*
   - **`Labels` (Etiquetas):** agrega tipo + módulo + fase (ej. `fix` + `modulo: caja-bimoneda` + `prioridad: alta`).
   - **`Projects`:** selecciona **`SIGA13 - Auto 2013 C.A. (Proyecto 2027)`** para que aparezca automáticamente en la columna `Todo` del tablero maestro.
4. Cuando empieces a trabajar en ese Issue, muévelo en el tablero a **`In Progress`**.

---

## 4. Cómo Cerrar un Issue Automáticamente al Hacer Commit o PR

No tienes que cerrar Issues manualmente uno por uno si sigues este truco oficial de GitHub:

### Forma A: Desde un Commit
Incluye al final del mensaje del commit (o en su descripción) una palabra clave + `#numero`:
```bash
git commit -m "fix(caja): valida decimales en tasa BCV (Fixes #4)"
```

### Forma B: Desde el Pull Request (Más recomendada)
Al abrir tu **Pull Request** en GitHub hacia `dev`, verás en la plantilla el espacio:
```markdown
- Closes #4
```
*(Palabras válidas en GitHub: `Closes #N`, `Fixes #N`, `Resolves #N`).*

**¿Cuándo se cierra realmente el Issue?**
- Al subir a tu rama personal (`abraham-dev` o `elioc-dev`), el Issue **NO** se cierra todavía (para evitar falsos "terminados" antes de revisar).
- En cuanto **Jorge aprueba y hace Merge** del Pull Request hacia la rama por defecto (`dev`), GitHub **cierra automáticamente el Issue #4** y mueve la tarjeta del Project a **`Done`**.

---

## 5. Buenas Prácticas de Commits y Pull Requests Cómodos

### Mensajes de Commit que todo el equipo entiende
Evita commits genéricos como `"cambios"`, `"arreglado"`, `"final2"`. Usa siempre:
```text
tipo(modulo): qué lograste con el cambio
```
- ✅ Bien: `docs(entrevista): agrega preguntas cerradas sobre comisiones`
- ✅ Bien: `feat(inventario): agrega filtro de stock minimo Treinta`
- ✅ Bien: `fix(login): corrige redireccion al cerrar sesion`
- ❌ Evitar: `subiendo cosas`, `listo`, `error arreglado`

### Reglas del Flujo Diario de Ramas (`<miembro>-dev` → `dev` → `main`)

1. **Al sentarte a trabajar (antes de tocar nada):**
   ```bash
   git checkout abraham-dev     # o elioc-dev / jorge-dev
   git fetch origin
   git merge origin/dev         # Traes los cambios aprobados de tus compañeros
   ```
2. **Mientras trabajas:** haz commits cortos y ordenados **siempre dentro de tu propia rama**.
3. **Al terminar tu parte:**
   ```bash
   git push origin abraham-dev
   ```
4. **En GitHub:** clic en **"Compare & pull request"**. Como configuramos **`dev`** como rama por defecto, el PR ya apuntará a `dev` solo. Llena el checklist y pide revisión a `@JorgeCabrera2003`.
5. **Solo Jorge aprueba y fusiona:**
   - Revisa la pestaña **Files changed** del PR.
   - Si falta algo, comenta línea por línea (**Request changes**) y el compañero corrige en su misma rama sin reabrir otro PR.
   - Si todo está bien, **Approve** → **Merge pull request** hacia `dev`.
   - Cuando el módulo o entrega esté listo, Jorge abre PR de **`dev` → `main`** para sellar la versión estable.

---

## 6. Regla de Oro sobre Archivos Pesados y Privacidad

- **Fotos, videos y audios originales del taller:** se suben **exclusivamente a Google Drive** (ya están respaldados en `00_LEVANTAMIENTO_DATOS_Y_BRANDING`). Nunca los fuerces dentro de Git porque volverían lentos los repositorios.
- **Claves, `.env` y tokens:** nunca se suben al repositorio (usa siempre `.env.example` con valores ficticios).
- **Workflows y Pruebas (Fase 1 vs Fase 2):** en esta Fase 1 usamos validaciones ligeras (higiene, formato y flujo de ramas) sin exigir todavía suite de pruebas PHPUnit/Codeception; esas pruebas automatizadas entrarán en **Fase 2** cuando exista código base funcional.
