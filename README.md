# SIGA13 — Sistema de Información para la Gestión de Auto 2013 C.A.

> **Título Formal UPTAEB (PNFI - Trayecto III / Proyecto 2027):**  
> *Sistema de Información Web para la Gestión de Taller Mecánico y Venta de Repuestos con Procesamiento de Lenguaje Natural (PLN) para la Comunidad "Auto 2013 C.A." en Barquisimeto, Estado Lara.*

---

## Estado Actual del Proyecto

- **Fase:** **Fase 1 — Levantamiento de Datos, Análisis de Recursos y Estructura del Cuadro de Procesos**
- **Restricción activa:** No se inicia codificación PHP, microservicio IA, app móvil ni diagramas UML definitivos hasta completar la entrevista presencial y validar el Cuadro de Procesos.

---

## Estructura del Workspace Local

- `contexto-proyecto.json` — Contexto maestro del proyecto (respaldado también en Google Drive `01_INTERNO_EQUIPO`).
- `docs/00_INVENTARIO_SICGOV_EN_PC.md` — Auditoría de los repositorios y documentos de referencia de **SICGOV** y **Mar-ia** encontrados en el equipo.
- `docs/01_ANALISIS_RECURSOS_INICIALES.md` — Análisis detallado de las 43 imágenes y 19 videos iniciales de Auto 2013 C.A.
- `docs/02_CUADRO_DE_PROCESOS_ESTRUCTURA.md` — Estructura base del Cuadro de Procesos (9 columnas UPTAEB) con datos confirmados y marcadores `[POR CONFIRMAR]`.
- `resources/levantamiento_inicial/` — Recursos multimedia clasificados en 6 subcarpetas (`01_fachada_y_local` hasta `06_videos_promocionales_y_taller`).
- `diagrams/`, `src/`, `ai-service/`, `tests/`, `management/` — Reservados para las fases siguientes.

---

## Arquitectura Multi-Repositorio en GitHub

Para alinear el desarrollo con la exigencia académica (Web PHP MVC + Microservicio IA/PLN + App Móvil React Native de Electiva III), el proyecto cuenta con **3 repositorios privados** coordinados bajo el **GitHub Project #2**:

- **Tablero Principal:** [SIGA13 - Auto 2013 C.A. (Proyecto 2027)](https://github.com/users/JorgeCabrera2003/projects/2)

| Repositorio | Stack Planificado | Propósito | URL |
| :--- | :--- | :--- | :--- |
| **`siga13-web`** | PHP 8.2+ (MVC), PDO, MySQL/MariaDB, HTML5/CSS3 BEM, JS ES6+, Dompdf, PHPUnit | Núcleo web administrativo: recepción, órdenes de trabajo, inventario, caja bimoneda/mixta, RBAC y bitácora. | `https://github.com/JorgeCabrera2003/siga13-web` |
| **`siga13-ia`** | Python 3.11+, FastAPI, scikit-learn, PyMySQL, Pydantic | Microservicio desacoplado de PLN para consultas ejecutivas y generación automatizada de reportes. | `https://github.com/JorgeCabrera2003/siga13-ia` |
| **`siga13-app`** | React Native, Hooks personalizados, StyleSheet modular | Aplicación móvil (Electiva III) para gestión ágil en patio, recepción de vehículos y consulta de estado. | `https://github.com/JorgeCabrera2003/siga13-app` |

### Flujo de Ramas y Colaboración (3 Niveles)

Todo el equipo trabaja en todos los repositorios (`siga13-web`, `siga13-ia`, `siga13-app`) siguiendo las reglas detalladas en [CONTRIBUTING.md](CONTRIBUTING.md):

1. **Ramas personales de trabajo:** `jorge-dev` (Jorge), `abraham-dev` (Abraham) y `elioc-dev` (Elioc). Cada integrante edita únicamente en su rama y la mantiene actualizada con `origin/dev`.
2. **Integración (`dev`):** los cambios de cada miembro ingresan mediante **Pull Request hacia `dev`** con revisión de `@JorgeCabrera2003`.
3. **Producción / Entregas (`main`):** solo recibe cambios mediante **Pull Request aprobado de `dev` hacia `main`**.
- **Respaldo multimedia:** Las 43 fotografías y 19 videos originales están respaldados en Google Drive (`resources/levantamiento_inicial/` está excluido en `.gitignore` para mantener el repositorio ligero).
