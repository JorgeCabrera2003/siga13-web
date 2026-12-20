# Reglas de Diseño, Espaciado y Tamaños — SIGA13

Estas reglas son obligatorias para todas las vistas y módulos de **SIGA13**, con el fin de evitar interfaces amontonadas, reducir la carga visual y garantizar comodidad de uso.

## 1. Escala de Espaciado (Base 8px)
Definida mediante variables CSS en `public/assets/css/siga13.css`:
- `--s13-space-xs` (`8px`): separación entre ícono y texto dentro de botones, badges y enlaces.
- `--s13-space-sm` (`12px`): separación entre etiqueta (`label`) y campo (`input`).
- `--s13-space-md` (`16px`): separación vertical estándar entre campos de formulario y padding de cabeceras.
- `--s13-space-lg` (`24px`): padding interno de tarjetas (`.card-body`), modales (`.modal-body`) y separación entre bloques.
- `--s13-space-xl` (`32px`): separación entre secciones principales y padding de contenedores.
- `--s13-space-2xl` (`44px`): aire amplio en paneles principales (como el Login).

## 2. Tamaños Mínimos de Controles
- **Campos y botones principales**: altura mínima `--s13-control-min-h` (`44px`) para clic/tacto cómodo.
- **Controles compactos** (`.btn-sm`, `.form-control-sm`, filtros en cabeceras): altura mínima `--s13-control-sm-h` (`36px`).
- **Celdas de tabla**: padding mínimo `0.85rem 1rem` para lectura clara sin apretar filas.

## 3. Regla Anti-Saturación Visual
- Mostrar **solo lo esencial** en la pantalla inicial; la ayuda extendida, detalles secundarios o formularios largos se muestran bajo demanda (modales, colapsables o pasos).
- Todo botón de acción debe combinar **ícono + verbo claro** (ej. `Entrar al Sistema`, `Agregar Nuevo Grupo`, `Guardar`).
- Usar bloques reutilizables vía `renderBlock()` (`resources/views/partials/`) para mantener consistencia visual en todo el sistema.
