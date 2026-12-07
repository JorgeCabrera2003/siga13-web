# Guía de Colaboración y Flujo Git — SIGA13

Este proyecto utiliza un flujo controlado en **3 niveles de ramas** en todos sus repositorios (`siga13-web`, `siga13-ia`, `siga13-app`) bajo revisión y aprobación de **Jorge Cabrera (`@JorgeCabrera2003`)**.

---

## 1. Estructura de Ramas

| Rama | Propósito | Quién edita directamente | Cómo recibe cambios |
| :--- | :--- | :--- | :--- |
| `main` | Versión estable y entregas aprobadas | **Nadie** (solo merges aprobados) | Pull Request `dev -> main` |
| `dev` | Rama de integración continua del equipo | **Nadie** (solo merges aprobados) | Pull Request `<miembro>-dev -> dev` |
| `jorge-dev` | Rama de trabajo de **Jorge** | Jorge | Commit directo + `git pull origin dev` |
| `abraham-dev` | Rama de trabajo de **Abraham** | Abraham | Commit directo + `git pull origin dev` |
| `elioc-dev` | Rama de trabajo de **Elioc** | Elioc | Commit directo + `git pull origin dev` |

---

## 2. Flujo Diario Paso a Paso (Para Cada Miembro)

### Paso 1: Posicionarse y actualizar desde `dev` antes de empezar

```bash
git checkout tu-rama-dev        # ej. abraham-dev, elioc-dev o jorge-dev
git fetch origin
git merge origin/dev            # Trae lo último aprobado en dev a tu rama
```

### Paso 2: Trabajar, guardar y subir a tu propia rama

```bash
git add .
git commit -m "docs: descripcion breve de tu cambio"
git push origin tu-rama-dev
```

### Paso 3: Solicitar aprobación mediante Pull Request (PR)

1. Abre GitHub y crea un **Pull Request** desde `tu-rama-dev` hacia **`dev`**.
2. Completa la plantilla del PR y vincula el Issue correspondiente (ej. `#2`).
3. Espera la **revisión y aprobación de `@JorgeCabrera2003`** antes de hacer merge a `dev`.
4. Una vez probado e integrado en `dev`, `@JorgeCabrera2003` abre y aprueba el **Pull Request de `dev` hacia `main`**.

---

### Paso 0 (Recomendado una sola vez al clonar): activar bloqueo local anti-errores

```bash
git config core.hooksPath .githooks
```

Esto impide localmente hacer `git push` directo por accidente hacia `main` o `dev`.

---

## 3. Reglas Importantes del Equipo

1. **Nunca hacer commits ni `git push` directos a `main` ni a `dev`.**
2. **Siempre actualizar tu rama desde `origin/dev`** antes de abrir un Pull Request para evitar conflictos.
3. **No subir archivos pesados multimedia o credenciales:** el directorio `resources/levantamiento_inicial/` está ignorado en `.gitignore` porque las fotos y videos originales viven respaldados en Google Drive.
