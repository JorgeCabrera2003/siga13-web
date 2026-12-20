# Guía Maestra de GitHub, Projects, Issues y Etiquetas (Especial para Jorge)

> **Pensada paso a paso para ti:** Si siempre has trabajado con repositorios individuales en GitHub y es tu primera vez usando **GitHub Projects**, **Issues conectados**, **Etiquetas** y **ramas en equipo con aprobación**, esta guía te explica exactamente *qué es cada cosa*, *por qué conviene*, y *qué botones presionar en la pantalla de GitHub*.

---

## 1. El Mapa Completo: ¿Qué va en Drive y qué va en GitHub?

| Plataforma | Qué guardamos ahí | Cómo está organizada |
| :--- | :--- | :--- |
| **Google Drive** (`[PROYECTO 2027] - Auto 2013 C.A.`) | Fotos, videos, audios de entrevistas, diagramas `.drawio`, Modelado del Negocio, Modelado del Sistema (SRS/UML/DER), Capítulos I–III del informe y PDFs para el tutor. | Carpetas numeradas del **`00_` al `08_`** con índices y nomenclatura por fecha/versión. |
| **GitHub** (`3 Repositorios + Project #2`) | **Código fuente** y documentos técnicos en Markdown del sistema: Web PHP (`siga13-web`), IA FastAPI (`siga13-ia`) y App React Native (`siga13-app`). | Un **Tablero Kanban maestro (Project #2)** que une las tareas (Issues) de los 3 repositorios y un flujo controlado de ramas. |

---

## 2. ¿Cuál es el Propósito Real de un "GitHub Project"?

Cuando trabajas tú solo en 1 repositorio, la pestaña *Code* te basta.  
Pero en **SIGA13** tienes **3 repositorios distintos** y **3 personas (Jorge, Abraham y Elioc)**. Si solo usaran repositorios sueltos:
- Tendrías que entrar a 3 sitios distintos para saber qué falta en Web, IA y App Móvil.
- No sabrías quién está trabajando en qué tarea hoy ni qué módulo quedó bloqueado.

**Un GitHub Project (`Project #2: SIGA13 - Auto 2013 C.A.`) NO guarda código ni archivos:** es una **pizarra Kanban central** (parecida a Trello) conectada directamente a los 3 repositorios:
- Columnas por defecto: **`Todo`** (por hacer) → **`In Progress`** (en proceso) → **`Done`** (terminado).
- Cuando Abraham crea un Issue en `siga13-app`, o Elioc abre un PR en `siga13-web`, o tú cierras una tarea de `siga13-ia`, **la tarjeta aparece y se mueve sola en ese único tablero** en https://github.com/users/JorgeCabrera2003/projects/2.

### Cómo usar el Tablero Project #2 cómodamente cada día
1. Entra a tu perfil → pestaña **Projects** → **SIGA13 - Auto 2013 C.A. (Proyecto 2027)**.
2. Verás arriba dos pestañas clave:
   - **Table:** vista estilo hoja de cálculo (ideal para ver repositorio, estado, responsable y etiquetas juntos).
   - **Board:** vista estilo Trello por columnas (`Todo`, `In Progress`, `Done`).
3. **Filtros útiles arriba en la barra de búsqueda del Project:**
   - Ver solo tareas de Web: `repo:JorgeCabrera2003/siga13-web`
   - Ver solo lo asignado a ti: `assignee:JorgeCabrera2003`
   - Ver solo errores urgentes: `label:fix` o `label:"prioridad: alta"`

---

## 3. Trabajar con Issues y Asignaciones (`Assignees`)

Un **Issue** es una tarjeta de trabajo o reporte de falla dentro de un repositorio específico (`siga13-web`, `siga13-ia` o `siga13-app`).

### Paso a paso para crear un Issue bien estructurado
1. Entra al repositorio del problema o tarea (por ejemplo `siga13-web`) → pestaña **Issues** → **New issue**.
2. Selecciona una de las **3 plantillas** ya configuradas:
   - **✨ Nueva Funcionalidad / Tarea (`feat`)**
   - **🐛 Reporte de Error / Bug (`fix`)**
   - **📝 Documentación / Levantamiento (`docs`)**
3. En la barra derecha del formulario llena siempre estas 3 casillas:
   - **`Assignees` (Asignar responsable):** haz clic y elige a quién le toca resolver ese módulo (`JorgeCabrera2003`, Abraham o Elioc una vez acepten la invitación).
   - **`Labels` (Etiquetas):** marca 1 etiqueta de **tipo** + 1 de **módulo** + opcional **fase/prioridad**.
   - **`Projects`:** selecciona **`SIGA13 - Auto 2013 C.A. (Proyecto 2027)`** para que la tarjeta aparezca en el tablero maestro.

---

## 4. Diccionario Práctico de Etiquetas (`Labels`)

Los 3 repositorios tienen exactamente las mismas **20 etiquetas** para hablar el mismo idioma:

### A. ¿Qué tipo de trabajo es? *(Elige siempre 1)*
- `feat` → Algo nuevo que no existía (ej. módulo de recepción de vehículos, nueva gráfica de caja).
- `fix` → Algo que ya existía pero tiene un error/bug (ej. no suma bien el pago mixto en Bs/USD).
- `docs` → Entrevistas, manuales, guías, `README`, Cuadro de Procesos.
- `style` → Solo apariencia visual: colores `#0D2B52`/`#EA6B1F`, CSS BEM, espaciados, sin tocar lógica.
- `refactor` → Reordenar código interno para dejarlo más limpio sin cambiar lo que ve el usuario.
- `chore` → Tareas técnicas de orden: `.gitignore`, plantillas, dependencias, ramas.
- `test` → Pruebas automatizadas PHPUnit / Codeception (a partir de Fase 2).

### B. ¿De qué módulo o fase es?
- **Módulos:** `modulo: taller`, `modulo: inventario`, `modulo: caja-bimoneda`, `modulo: ia-pln`, `modulo: app-movil`, `modulo: seguridad`
- **Fases:** `fase-1: levantamiento`, `fase-2: diseno-uml`, `fase-3: desarrollo`
- **Estado / Prioridad:** `en-revision` *(el workflow la pone sola en los PR)*, `prioridad: alta`, `por-confirmar`, `bloqueado`

**Ejemplo real de combinación perfecta en un Issue:**  
`fix` + `modulo: caja-bimoneda` + `prioridad: alta` → En 1 segundo sabes que es un error grave en Caja Bimoneda.

---

## 5. Cómo Escribir Commits y Cerrar Issues Automáticamente

### Regla cómoda de Commits (`tipo(modulo): qué hace`)
No hace falta complicarse, solo empieza cada commit con la etiqueta de lo que hiciste:
```bash
git commit -m "feat(taller): agrega registro de vehiculos por placa"
git commit -m "fix(inventario): corrige alerta cuando stock minimo es cero"
git commit -m "docs(levantamiento): anade respuestas de visita al taller"
```

### El Truco de Oro: Cerrar un Issue Automáticamente desde un Commit o PR
Supón que en `siga13-web` existe el **Issue #5** (*"Error al calcular vuelto en Pago Móvil"*).

1. **En el commit o en el texto del Pull Request**, escribe una de estas palabras exactas:
   - `Closes #5`
   - `Fixes #5`
   - `Resolves #5`
   ```bash
   git commit -m "fix(caja): corrige calculo de vuelto BCV (Fixes #5)"
   ```
2. **¿Qué ocurre en GitHub?**
   - Mientras el cambio viva solo en la rama `abraham-dev`, el **Issue #5 sigue abierto** (no se cierra por error antes de que tú lo revises).
   - En el momento en que tú apruebas y presionas **Merge pull request** hacia `dev` (nuestra rama por defecto), **GitHub automáticamente:**
     1. Cierra el Issue #5.
     2. Deja enlazado el commit y el PR dentro del historial del Issue.
     3. Mueve la tarjeta del Issue #5 en el **Project #2** a **`Done`**.

*(Si un commit en `siga13-app` cierra un Issue que está en `siga13-web`, usa la ruta completa: `Closes JorgeCabrera2003/siga13-web#5`).*

---

## 6. Tus Botones como Líder: Cómo Revisar y Aprobar Pull Requests (`dev` y `main`)

Así funciona el flujo seguro que configuramos (`jorge-dev` / `abraham-dev` / `elioc-dev` → `dev` → `main`):

1. **Abraham o Elioc** trabajan en su rama (`abraham-dev` / `elioc-dev`), actualizan con `git merge origin/dev`, hacen `git push origin abraham-dev` y abren un **Pull Request (PR)**.
   - Como pusimos **`dev` como rama base por defecto**, el PR apunta automáticamente a `dev` (nunca directo a `main` por descuido).
   - Nuestro workflow `ci-fase1-higiene-y-flujo` verifica automáticamente que la rama y título vengan limpios y `pr-asistente-automatico` le pone las etiquetas `en-revision` + `feat`/`fix`/`docs`.
2. **Tú entras al PR en GitHub:**
   - Revisas la pestaña **`Files changed`** para ver en rojo lo borrado y en verde lo añadido.
   - Clic en **`Review changes`** (botón verde arriba a la derecha):
     - Si hay algo que corregir → escribe tu comentario y marca **`Request changes`** (el compañero corrige en su propia rama y vuelve a hacer push; el PR se actualiza solo).
     - Si todo está bien → marca **`Approve`** y luego pulsa **`Merge pull request`** → **`Confirm merge`**.
   - **Nunca presiones "Delete branch"** después del merge porque `abraham-dev`, `elioc-dev`, `jorge-dev` y `dev` son ramas permanentes de trabajo (ya configuramos el repo para que no las borre automáticamente).
3. **Pasar de `dev` a `main` (Entregas Estables):**
   - Cuando varios cambios probados en `dev` estén listos para una entrega o versión estable, abres un Pull Request con `base: main` ← `compare: dev`, lo revisas y haces Merge hacia `main`.

---

## 7. Checklist Rápido para Invitar a Abraham y Elioc

Cuando tengas los usuarios de GitHub de Abraham y Elioc:
1. En cada uno de los 3 repos (`siga13-web`, `siga13-ia`, `siga13-app`): **Settings** → **Collaborators** → **Add people** (rol *Write*).
2. En el **GitHub Project #2**: **Settings (⚙️ arriba derecha)** → **Manage access** → agregar a ambos con permiso *Write* para que puedan mover tarjetas en el tablero.
3. En sus PCs deben correr al clonar:
   ```bash
   git clone -b dev https://github.com/JorgeCabrera2003/siga13-web.git
   cd siga13-web
   git config core.hooksPath .githooks
   git checkout abraham-dev   # o elioc-dev
   ```
