# Guía Rápida de Colaboración Git y GitHub — SIGA13

Todo el ecosistema **SIGA13** (`siga13-web`, `siga13-ia`, `siga13-app`) usa una arquitectura de **3 niveles de ramas** coordinada desde el **[Tablero GitHub Project #2](https://github.com/users/JorgeCabrera2003/projects/2)** bajo revisión de **Jorge Cabrera (`@JorgeCabrera2003`)**.

> 📘 **¿Primera vez usando GitHub Projects, Issues o Etiquetas?**  
> Lee la guía completa para el equipo en [`docs/GUIA_GITHUB_PROYECTO_Y_EQUIPO.md`](docs/GUIA_GITHUB_PROYECTO_Y_EQUIPO.md).

---

## 1. Ramas del Proyecto

| Rama | Rol | ¿Se puede hacer `push` directo? | Cómo avanza |
| :--- | :--- | :--- | :--- |
| `main` | Versión estable y entregas finales | ❌ No | Solo por PR aprobado: `dev -> main` |
| `dev` | Rama de integración (Base por defecto en PR) | ❌ No | Solo por PR aprobado: `<miembro>-dev -> dev` |
| `jorge-dev` | Rama personal de **Jorge** | ✅ Sí | Commits propios + `git pull origin dev` |
| `abraham-dev` | Rama personal de **Abraham** | ✅ Sí | Commits propios + `git pull origin dev` |
| `elioc-dev` | Rama personal de **Elioc** | ✅ Sí | Commits propios + `git pull origin dev` |

---

## 2. Cómo Escribir Buenos Commits (Estilo Cómodo Conventional Commits)

Usa siempre un prefijo claro en minúscula (o mayúscula tipo `FEAT:` si prefieres):

```text
<tipo>(<módulo opcional>): <descripción breve en presente>
```

| Prefijo | Cuándo usarlo | Ejemplo real en SIGA13 |
| :--- | :--- | :--- |
| `feat` | Nueva pantalla, módulo o función | `feat(taller): registra orden de trabajo por placa` |
| `fix` | Corregir un bug o cálculo errado | `fix(caja): corrige redondeo en pago mixto Pago Móvil` |
| `docs` | Entrevistas, Cuadro de Procesos, manuales, README | `docs(levantamiento): confirma estructura de comisiones` |
| `style` | Colores, CSS BEM, orden visual sin lógica | `style(ui): aplica azul #0D2B52 en barra lateral` |
| `refactor` | Reordenar código limpio sin cambiar salida | `refactor(inventario): separa consulta SQL de repuestos` |
| `chore` | Configuración, ramas, dependencias, `.gitignore` | `chore(git): actualiza plantilla de pull request` |
| `test` | Pruebas PHPUnit / Codeception (desde Fase 2) | `test(ordenes): agrega prueba unitaria de cierre` |

---

## 3. Cómo Cerrar un Issue Automáticamente desde un Commit o PR

Si estás resolviendo el **Issue #12**, escribe cualquiera de estas palabras mágicas en el mensaje del commit o en el cuerpo del Pull Request:

- `Closes #12`
- `Fixes #12`
- `Resolves #12`

Ejemplo en commit:
```bash
git commit -m "feat(clientes): valida formato de placa venezolana (Closes #12)"
```

*(Si cierras un Issue que vive en otro repo, escribe la ruta completa: `Closes JorgeCabrera2003/siga13-web#2`)*.

> **Importante:** GitHub cierra automáticamente el Issue únicamente cuando el cambio entra a la **rama por defecto (`dev`)** o cuando apruebas el merge del PR en `dev`. Mientras esté en tu rama personal (`abraham-dev`), el Issue sigue abierto en `In Progress` para que el equipo vea que sigues trabajando en él.

---

## 4. Flujo Diario Paso a Paso

### Paso 0 (una sola vez al clonar): activar bloqueo local anti-errores
```bash
git config core.hooksPath .githooks
```

### Paso 1: antes de empezar a trabajar cada día
```bash
git checkout tu-rama-dev        # jorge-dev, abraham-dev o elioc-dev
git fetch origin
git merge origin/dev            # Actualiza tu rama con lo aprobado en dev
```

### Paso 2: subir tu avance a tu rama personal
```bash
git add .
git commit -m "feat(modulo): tu cambio claro"
git push origin tu-rama-dev
```

### Paso 3: pedir revisión (Pull Request)
1. En GitHub, abre un **Pull Request** desde `tu-rama-dev` hacia **`dev`** (ya viene seleccionada por defecto).
2. Coloca etiquetas (`feat`, `fix`, `docs`, etc.) y `Closes #N` si aplica.
3. Jorge revisa en GitHub (**Files changed** → **Approve** → **Merge pull request**).
4. Cuando `dev` acumule avances estables y probados, Jorge abre y aprueba el Pull Request **`dev` → `main`**.
