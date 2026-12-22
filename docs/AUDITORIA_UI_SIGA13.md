# AUDITORÍA UI/UX DEL SISTEMA SIGA13 (Auto 2013 C.A.)

**Fecha de diagnóstico:** 2026-12-21  
**Alcance inspeccionado:** `resources/views/` (**61** archivos PHP), `public/assets/css/siga13.css` (**1.767** líneas), `public/assets/js/` (**38** archivos JS), `config/menu.php` y `config/help.php`.  
**Estado:** Diagnóstico estático base previo a la definición de `DESIGN.md` y refactorización por fases. **Sin modificaciones de código fuente.**

---

## 1. Inventario Completo de Vistas, Layouts, Partials y Modales

El sistema cuenta con **61 archivos de vista** organizados en 8 grupos funcionales sobre Bootstrap 5 local, DataTables.net v2, SweetAlert2, Driver.js, GSAP y Bootstrap Icons:

### 1.1. Layout Shell y Bloques Globales (`layouts/` y `partials/`)

| Archivo | Propósito / Estructura | Acciones Principales y Secundarias | Clases `.s13-*` vs Bootstrap |
| :--- | :--- | :--- | :--- |
| [head.php](file:///c:/proyectos/siga13/resources/views/partials/head.php) | `<head>` global, carga local de CSS, script anti-FOUC de tema (`light`/`dark`/`auto`) y estado del sidebar | N/A (inicialización) | `data-bs-theme`, `s13-sidebar-collapsed` |
| [app_top.php](file:///c:/proyectos/siga13/resources/views/layouts/app_top.php) | Skip-link, sidebar colapsable con buscador de módulos y acordeones, topbar con título `<h1>`, botón Ayuda, dropdown Notificaciones y dropdown Usuario + selector de tema | Colapsar/desplegar sidebar, filtrar módulos, plegar grupos, abrir Ayuda, marcar avisos, cambiar tema, Perfil, Cerrar Sesión | `.s13-sidebar`, `.s13-topbar-btn`, `.s13-theme-switch`, `.s13-avatar-badge` vs `btn-outline-light`, `text-primary`, `text-bg-danger`, `btn-link` |
| [app_bottom.php](file:///c:/proyectos/siga13/resources/views/layouts/app_bottom.php) | Cierre de `<main>`, inclusión del drawer de ayuda, toast container y scripts locales | N/A | `.toast-container` + `style="z-index: 1080;"` |
| [crud_card_header.php](file:///c:/proyectos/siga13/resources/views/partials/crud_card_header.php) | Cabecera estándar de módulos CRUD | Botón secundario opcional (`.s13-btn-secondary`) y primario crear (`.s13-btn-primary`) | `.s13-panel-head`, `.s13-muted`, `.s13-btn-compact` |
| [kpi_mini.php](file:///c:/proyectos/siga13/resources/views/partials/kpi_mini.php) | Tarjeta KPI compacta con borde izquierdo de color | Informativa (con `title` tooltip opcional) | `.s13-kpi-mini`, `.s13-kpi-icon`, `.s13-tabular` |
| [help_drawer.php](file:///c:/proyectos/siga13/resources/views/partials/help_drawer.php) y [help_card.php](file:///c:/proyectos/siga13/resources/views/partials/help_card.php) | Offcanvas lateral (`width: min(50vw, 540px)`) con hero de contexto, tarjetas de guía por módulo y acordeón de navegación | Botón `.s13-help-action-btn` para lanzar tours de Driver.js | `.s13-help-drawer`, `.s13-help-hero`, `.s13-help-card`, `.s13-soft-pill` vs `text-primary`, `text-muted` |
| [modal_header.php](file:///c:/proyectos/siga13/resources/views/partials/modal_header.php) y [modal_footer.php](file:///c:/proyectos/siga13/resources/views/partials/modal_footer.php) | Cabecera y pie estándar de modales Bootstrap | Cancelar/Cerrar (`.s13-btn-secondary`) y Guardar (`.s13-btn-primary` con spinner `.s13-btn-spinner`) | `.modal-header`, `.modal-footer`, `.s13-btn-label` |

### 1.2. Autenticación, Perfil y Error

| Vista / Partial | Estructura Principal | Acciones | Clases `.s13-*` vs Bootstrap |
| :--- | :--- | :--- | :--- |
| [login.php](file:///c:/proyectos/siga13/resources/views/auth/login.php) + [login_showcase.php](file:///c:/proyectos/siga13/resources/views/auth/partials/login_showcase.php) | Split 39%/61% (`0.78fr 1.22fr`) con panel de identidad azul oscuro a la izquierda y tarjeta de acceso a la derecha | `Entrar al Sistema` (`.s13-btn-primary w-100`), toggle ver clave, `¿Necesitas ayuda?` (`btn-link` → modal) | `.s13-login-shell`, `.s13-login-box`, `.s13-feature-item`, `.s13-muted` (rota), `text-success` |
| [perfil.php](file:///c:/proyectos/siga13/resources/views/auth/perfil.php) + `perfil_portada.php` + 5 tabs (`resumen`, `datos`, `rol`, `seguridad`, `apariencia`) | Portada social con avatar + cámara flotante y navegación por 5 pestañas (`Resumen`, `Editar Datos`, `Rol y Permisos`, `Seguridad`, `Apariencia`) | Cambiar fotos (usuario/empleado), guardar nombre/correo (`.s13-btn-primary`), actualizar clave (`.s13-btn-accent`), elegir tema (`.s13-theme-card`) | `.s13-profile-cover`, `.s13-profile-avatar`, `.s13-locked-field`, `.s13-theme-card` vs `card border-0 shadow-sm`, `text-primary`, `text-warning`, `text-danger` |
| [404.php](file:///c:/proyectos/siga13/resources/views/errors/404.php) | Mensaje centrado con acceso de retorno al inicio | Botón `Volver al Dashboard` | `.s13-btn-primary`, `.s13-fade-in`, `text-muted` |

### 1.3. Dashboard y Control Operativo de Taller

| Vista / Partial | Estructura Principal | Acciones | Clases `.s13-*` vs Bootstrap |
| :--- | :--- | :--- | :--- |
| [dashboard/index.php](file:///c:/proyectos/siga13/resources/views/dashboard/index.php) + [resumen_kpis.php](file:///c:/proyectos/siga13/resources/views/dashboard/partials/resumen_kpis.php) + [puestos_grid.php](file:///c:/proyectos/siga13/resources/views/dashboard/partials/puestos_grid.php) | 4 tarjetas KPI con bordes superiores multicolor + grid de tarjetas resumen de bahías del Galpón y Frente | Enlaces inline en KPIs (`s13-inline-link`), botón `Ir a Control de Bahías` (`.s13-btn-primary btn-sm`) | `.s13-kpi-card` (`royal`, `accent`, `success`), `.s13-bay-tile`, `.s13-inline-link` (rota), `.s13-muted` (rota), `bg-primary-subtle`, `bg-secondary-subtle`, `text-success` |
| [control_bahias.php](file:///c:/proyectos/siga13/resources/views/taller/control_bahias.php) + `bahias_kpis.php`, `bahias_plano.php`, `bahias_movimientos.php`, `bahias_offcanvas.php` | 4 KPIs compactos + banner de modo traslado + Plano interactivo (8 bahías Galpón + carril portón + 2 puestos Frente) con drag & drop, SVG top-down de vehículos, badges de días + feed de últimos movimientos + offcanvas lateral de edición/retiro | Filtrar por texto (`#filtroBahias`), segmentado (`Todos`/`Libres`/`Ocupados`), configurar puestos, ingresar vehículo (modal con tabs + atajos marca/modelo), trasladar, guardar avance, retirar vehículo | `.s13-workshop-floor`, `.s13-parking-grid`, `.s13-parking-stall`, `.s13-days-pill`, `.s13-plate-tag`, `.s13-bahia-drawer`, `.s13-segmented`, `.s13-btn-danger-soft` vs `text-primary`, `bg-primary-subtle`, `btn-danger` (en JS/drawer) |

### 1.4. Módulos Auxiliares y Finanzas (`auxiliares/`)

| Vista / Partial | Estructura Principal | Acciones | Clases `.s13-*` vs Bootstrap |
| :--- | :--- | :--- | :--- |
| [categorias.php](file:///c:/proyectos/siga13/resources/views/auxiliares/categorias.php) | Panel CRUD estándar + DataTable `#tablaCategorias` (5 cols) | `+ Nuevo Grupo`, Editar/Borrar por fila vía JS | `.s13-panel`, `.s13-fade-in`, `.s13-btn-secondary btn-sm`, `.s13-btn-danger-soft` |
| [marcas_modelos.php](file:///c:/proyectos/siga13/resources/views/auxiliares/marcas_modelos.php) | Panel único con 2 pestañas tipo estudio (`Modelos por Marca`, `Marcas`) y 2 DataTables | `+ Nueva Marca` (secundario), `+ Nuevo Modelo` (primario), Editar/Borrar por fila | `.s13-panel`, `.s13-gallery-toolbar`, `.s13-gal-tab`, `.s13-tab-count` |
| [metodos_pago.php](file:///c:/proyectos/siga13/resources/views/auxiliares/metodos_pago.php) | Panel CRUD estándar + DataTable `#tablaMetodos` (5 cols) | `+ Nuevo Método`, Editar/Borrar por fila | `.s13-panel`, `.s13-btn-secondary btn-sm`, `bg-success/warning` en JS |
| [puestos_taller.php](file:///c:/proyectos/siga13/resources/views/auxiliares/puestos_taller.php) | Panel CRUD estándar + DataTable `#tablaPuestos` con enlace de retorno a `ControlBahias` | `Ver Mapa Visual`, `+ Nuevo Puesto`, Editar/Borrar por fila | `.s13-panel`, `crud_card_header` |
| [tasas_bcv.php](file:///c:/proyectos/siga13/resources/views/auxiliares/tasas_bcv.php) + `tasas_kpis.php`, `tasas_calculadora.php`, `tasas_historico.php` | 4 KPIs compactos + Calculadora bidireccional (`$ USD`/`Bs` + chips rápidos + 2 tarjetas de resultado BCV/USDT) + DataTable de Histórico Inmutable | `Actualizar Ahora` (`.s13-btn-primary`), `Registro Manual` (`.s13-btn-secondary`), copiar montos, chips `$10..$100` | `.s13-calc-result` (`.primary`, `.usdt`), `.s13-quick-chip`, `.s13-tabular` vs `text-primary`, `bg-primary-subtle`, `bg-warning-subtle`, `text-warning-emphasis` |

### 1.5. Módulos de Seguridad, Auditoría y Multimedia (`seguridad/`)

| Vista / Partial | Estructura Principal | Acciones | Clases `.s13-*` vs Bootstrap |
| :--- | :--- | :--- | :--- |
| [usuarios.php](file:///c:/proyectos/siga13/resources/views/seguridad/usuarios.php) | Panel CRUD estándar + DataTable `#tablaUsuarios` con avatar o fallback | `+ Nuevo Usuario`, Editar/Enviar a papelera | `.s13-panel`, `.s13-avatar-fallback` (sin CSS) |
| [roles.php](file:///c:/proyectos/siga13/resources/views/seguridad/roles.php) | Panel CRUD estándar + DataTable `#tablaRoles` + modal con matriz de permisos | `+ Nuevo Rol`, Editar/Borrar | `.s13-panel` |
| [galeria.php](file:///c:/proyectos/siga13/resources/views/seguridad/galeria.php) + [galeria_filtros.php](file:///c:/proyectos/siga13/resources/views/seguridad/partials/galeria_filtros.php) | Cabecera con buscador + CTA `Subir Foto` + barra de pestañas por categoría + segmentado `Activas`/`Papelera` + grid de tarjetas 3:2 con overlay badge + skeleton/empty state | Buscar, filtrar categoría, cambiar Activas/Papelera, Subir/Ver/Editar/Rotar/Optimizar/Papelera | `.s13-gallery-head`, `.s13-gal-tab`, `.s13-segmented`, `.s13-gallery-card`, `.s13-gallery-thumb`, `.s13-gallery-badge` (usa `--s13-ink`, `--s13-radius`, `--s13-shadow` rotos) |
| [bitacora.php](file:///c:/proyectos/siga13/resources/views/seguridad/bitacora.php) | 3 KPIs compactos + barra de 4 filtros (`Módulo`, `Acción`, `Desde`, `Hasta`, `Limpiar Filtros`) + DataTable | Filtrar auditoría, abrir modal detalle | `.s13-panel`, `.s13-kpi-mini`, `.s13-btn-secondary` |
| [backup.php](file:///c:/proyectos/siga13/resources/views/seguridad/backup.php) | 3 KPIs compactos + cinta de limpieza opcional (`> 5 copias`) + DataTable `#tablaBackups` | `Subir Copia`, `Crear Respaldo`, Descargar/Restaurar/Borrar | `.s13-panel`, `.s13-kpi-mini` |
| [papelera.php](file:///c:/proyectos/siga13/resources/views/seguridad/papelera.php) | Panel único + DataTable `#tablaPapelera` | `Restaurar`, `Eliminar definitivo` | `.s13-panel` |
| [notificaciones.php](file:///c:/proyectos/siga13/resources/views/seguridad/notificaciones.php) | Lista vertical (`list-group-flush`) de avisos leídos y no leídos | `Marcar todas como leídas`, `Marcar leída` | `.s13-notif-item.unread` vs `bg-primary text-white`, `bg-secondary-subtle` |

### 1.6. Inventario de Modales (`resources/views/modals/` — **16** archivos)

| Grupo | Archivo | Elementos principales |
| :--- | :--- | :--- |
| **Auth** | `ayuda_acceso.php`, `foto_perfil.php` | Instrucciones de recuperación; preview cuadrado `.s13-photo-preview` + selector de archivo y alcance |
| **Auxiliares** | `categoria.php`, `marca_vehiculo.php`, `modelo_vehiculo.php`, `metodo_pago.php`, `puesto_taller.php`, `tasa_manual.php` | Formularios con `.input-group` + `.input-group-text` + `.s13-req`, selects de estado y `modal_footer` |
| **Seguridad** | `usuario.php`, `rol.php`, `bitacora_detalle.php`, `backup_crear.php`, `backup_subir.php`, `galeria_editar.php`, `galeria_ver.php` | Formulario largo de usuario (con toggle password), matriz de checkboxes Ver/Crear/Editar/Eliminar en `rol.php`, tabla JSON en bitácora, preview/edición multimedia |
| **Taller** | `bahia_estacionar.php`, `bahia_atajo_marca.php`, `bahia_atajo_modelo.php` | Modal `modal-lg` con pills (`Vehículo Registrado` vs `Cliente y Vehículo Nuevo`), select compuesto `V-/E-/J-/G-/P-` + input, atajos inline `+` con modal anidado |

---

## 2. Auditoría de Color y Temas (Claro / Oscuro)

### 2.1. Variables CSS Declaradas en `siga13.css` (**33 tokens**)

| Categoría | Variables en `:root` | Sobrescrituras en `[data-bs-theme="dark"]` |
| :--- | :--- | :--- |
| **Marca y acentos** | `--s13-navy` (`#0F294A`), `--s13-navy-deep` (`#091B34`), `--s13-royal` (`#2563EB`), `--s13-orange` (`#EA580C`) | `--s13-navy: #1E293B` (**tinte azulado inconsistente**), `--s13-navy-deep: #14161B`, `--s13-royal: #3B82F6`, `--s13-orange: #F97316` |
| **Superficies y texto** | `--s13-surface` (`#F6F8FB`), `--s13-card` (`#FFFFFF`), `--s13-subtle` (`#F1F5F9`), `--s13-border` (`#E2E8F0`), `--s13-charcoal` (`#0F172A`), `--s13-muted` (`#64748B`) | `--s13-surface: #121316`, `--s13-card: #191B20`, `--s13-subtle: #22252C`, `--s13-border: #2C303A`, `--s13-charcoal: #F1F3F5`, `--s13-muted: #9CA3AF` + mapeo `--bs-*` |
| **Semánticos** | `--s13-success` (`#15803D`), `--s13-warning` (`#B45309`), `--s13-danger` (`#DC2626`), `--s13-info` (`#0369A1`) | **NO se ajustan en oscuro** (conservan luminancia pensada para fondo blanco; solo `.s13-badge-success/warning` y `.s13-days-pill` hacen parches aislados) |
| **Derivados** | `--s13-royal-hover`, `--s13-orange-hover`, `--s13-royal-soft`, `--s13-orange-soft`, `--s13-success-soft`, `--s13-warning-soft`, `--s13-danger-soft` | Se calculan en `:root` con `color-mix` usando los valores de `:root` (**problema en CSS:** al cambiar `--s13-royal` o `--s13-card` dentro de `[data-bs-theme="dark"]`, las variables `--s13-*-soft` y `*-hover` declaradas solo en `:root` NO se recalculan dinámicamente salvo que se redeclaren en `[data-bs-theme="dark"]`) |
| **Escalas** | `--s13-space-xs/sm/md/lg/xl/2xl`, `--s13-control-min-h` (`44px`), `--s13-touch-min-h` (`48px`), `--s13-control-sm-h` (`36px`), `--s13-radius-md` (`12px`), `--s13-radius-lg` (`18px`), `--s13-ease` | Breakpoint `< 992px` o `(pointer: coarse)` cambia `--s13-control-min-h` a `48px` |

> [!WARNING]
> **Bug silencioso de Custom Properties en Modo Oscuro:** En `siga13.css` líneas 28–34, `--s13-royal-soft`, `--s13-orange-soft`, `--s13-success-soft`, `--s13-warning-soft`, `--s13-danger-soft` y `*-hover` están evaluados sobre `:root`. En CSS, la evaluación de `color-mix()` dentro de un custom property ocurre donde la propiedad es declarada (`:root`), por lo que en `[data-bs-theme="dark"]` esos `-soft` siguen mezclando sobre `#FFFFFF` (`--s13-card` de `:root`) generando fondos pastel claros en tarjetas oscuras.

### 2.2. Variables CSS Rotas y Clases HTML Inexistentes

| Tipo | Nombre | Conteo real | Ubicaciones clave y efecto real |
| :--- | :--- | :---: | :--- |
| **Variable no definida** | `--s13-ink` | **6** en CSS + **3** inline | `siga13.css` L1271, L1315, L1319, L1367, L1469, L1658 (`.s13-gal-tab:hover`, `.s13-seg-btn.active`, `.s13-quick-chip`, `.s13-parking-stall`, `.s13-bahia-drawer`) + inline styles. Al no existir, el texto hereda sin color garantizado. |
| **Variable no definida** | `--s13-radius` | **2** en CSS | `siga13.css` L1337 (`.s13-panel`) y L1733 (`.s13-gallery-card`). Todos los paneles principales y tarjetas de galería tienen **esquinas cuadradas (`0px`)** en lugar de `12px`. |
| **Variable no definida** | `--s13-shadow` | **3** en CSS | `siga13.css` L1338 (`.s13-panel`), L1492 (`.s13-parking-stall:hover`) y L1740 (`.s13-gallery-card:hover`). Las sombras definidas quedan anuladas. |
| **Clase CSS inexistente** | `.s13-muted` | **70** en vistas | `login.php`, `resumen_kpis.php`, `puestos_grid.php`, `crud_card_header.php`, `galeria.php`, `bitacora.php`, `backup.php`, `help_drawer.php`, etc. Renderiza texto al 100% de opacidad sin atenuación secundaria. |
| **Clase CSS inexistente** | `.s13-inline-link` | **3** en Dashboard | `resumen_kpis.php` L12, L25, L38. |
| **Clase CSS inexistente** | `.s13-avatar-fallback` | **1** en JS | `UsuarioHandler.js:80` (avatar sin foto en tabla de Usuarios). |

### 2.3. Colores Hardcodeados en HTML/PHP/JS (Ruptura de Coherencia)

| Patrón / Utilidad | Ocurrencias | Dónde aparecen principalmente | Impacto Claro / Oscuro |
| :--- | :---: | :--- | :--- |
| `text-muted` | **51** | Mezclado al azar con `.s13-muted` en KPIs, Perfil, Notificaciones y Ayuda | Disonancia visual: la mitad de subtítulos son gris Bootstrap y la otra mitad negro/blanco plano |
| `text-primary`, `bg-primary`, `bg-primary-subtle` | **68** | `app_top.php` (L122, L136, L186), `puestos_grid.php`, `tasas_calculadora.php`, `notificaciones.php`, `bahias_offcanvas.php`, `GaleriaHandler.js` | Usa el azul `#0D6EFD` estándar de Bootstrap en lugar del azul cobalto de marca `--s13-royal` (`#2563EB`) |
| `btn-primary`, `btn-secondary`, `btn-danger`, `btn-outline-light` | **91** | Presentes junto a `.s13-btn-*`, y `btn-danger` / `btn-outline-light` puros en `app_top.php` y `bahias_offcanvas.php` | Inyecta estilos y focos nativos de Bootstrap |
| `text-warning`, `bg-warning`, `text-success`, `bg-info`, `text-bg-danger` | **77** | Badges de estados en JS handlers (`RolHandler.js`, `BackupHandler.js`, `BitacoraHandler.js`, `MetodoPagoHandler.js`) y `app_top.php` L132 | En modo oscuro muchos badges no alcanzan contraste WCAG AA o usan tonos Bootstrap desalineados |
| Hexadecimales en JS (`ControlBahiasHandler.js`) | **29** | SVGs de vehículos, matrículas (`#EAB308`, `#FEF08A`, `#0F172A`), colores de pintura y estados (`#2563EB`, `#16A34A`, `#EA580C`, `#DC2626`) | Aceptables en carrocería SVG de autos, pero los colores de UI/estado deben leer CSS tokens |
| Hexadecimales en JS (`MensajeriaHelper.js`) | **9** | `getSwalColors()` L8–11 y L56 (`#191B20`, `#FFFFFF`, `#0F294A`, `#2563EB`, `#DC2626`) | Duplica la paleta de CSS en JS; si cambia `siga13.css`, SweetAlert2 queda desincronizado |

### 2.4. Competencia Cromática y Saturación Detectada
1. **Dashboard (`resumen_kpis.php` + `puestos_grid.php`):** Conviven 4 bordes superiores KPI gruesos (`border-top: 3px`) de distintos colores (azul rey, naranja, azul marino, verde) + 4 cajas de icono coloreadas + texto `text-success` + sidebar con naranja activo + botón marino + badges `bg-primary-subtle`/`s13-badge-success`/`s13-badge-warning`. Más de 5 acentos compiten arriba del pliegue.
2. **Salto de matiz en `.s13-btn-primary`:** En modo claro reposa en azul marino oscuro (`--s13-navy: #0F294A`) y al pasar el cursor (`:hover`) salta bruscamente a azul cobalto brillante (`--s13-royal-hover: #1F55C9`). En oscuro reposa en `#3B82F6` y al pasar el cursor baja a `#1F55C9` derivado del azul claro.
3. **Topbar y Dropdowns (`app_top.php`):** Los iconos del menú de usuario y ayuda combinan `text-primary` (azul Bootstrap), rojo (`text-bg-danger` + `danger`) y avatar en `--s13-navy`.
4. **Calculadora Tasa BCV (`tasas_calculadora.php`):** Mezcla icono `text-primary`, tarjeta `.primary` (`border-left: 4px solid --s13-royal`), tarjeta `.usdt` (`border-left: 4px solid --s13-orange`) y badge `bg-warning-subtle` amarillo simultáneamente.

---

## 3. Auditoría de Botones e Iconografía

### 3.1. Inventario de Variantes, Alturas y Estados (**118** elementos interactivos)

| Clase / Variante | Usos | Altura / Min-Height | Border-Radius | Comportamiento Hover / Active | Problema detectado |
| :--- | :---: | :--- | :--- | :--- | :--- |
| `.s13-btn-primary` | 11 | `44px` (`48px` móvil) | `10px` | Salto de `--s13-navy` → `--s13-royal-hover`, `scale(0.98)` | Falta `:focus-visible` custom; salto de matiz en `:hover` |
| `.s13-btn-accent` | 1 | `44px` (`48px` móvil) | `10px` | `--s13-orange` → `--s13-orange-hover`, `scale(0.98)` | Usado solo en `perfil_tab_seguridad.php`; compite si coexiste |
| `.s13-btn-secondary` | 59 | `44px` (`48px` móvil) | `10px` | `--s13-subtle` → `--s13-border` | Mezclado con `btn-secondary` Bootstrap en los mismos botones (`class="btn s13-btn-secondary"`) |
| `.s13-btn-compact` | 8 | `height: 44px` | Hereda `10px` | Sin `:hover` propio | Redundante frente a una escala clara `sm`/`md`/`lg` |
| `.btn-sm` en tablas/cards | 60 | `height: 36px` fijo (`!important`/regla específica) | `8px` | Depende de variante | **En `< 768px` o `(pointer: coarse)` sigue midiéndose en `36px`**, violando el umbral táctil de `44px–48px` |
| `.s13-btn-danger-soft` | 13 | Hereda `.btn-sm` (`36px`) | `8px` | Fondo `--s13-danger-soft` + texto `--s13-danger` | Sin equivalente `.s13-btn-ghost` neutro para botones repetidos de tabla (`Editar`, `Detalle`) |
| `.s13-topbar-btn` | 5 | `min-height: 38px` | `10px` | Fondo `--s13-royal-soft` + borde royal | Altura `38px` aislada (no coincide con `36px` ni `44px`) |
| `.s13-sidebar-head-btn` / `#btnPlegarMenu` | 2 | `36px × 36px` (inline style) | Heredado Bootstrap `btn-sm` | Usa `btn-outline-light` | `#btnPlegarMenu` excluido explícitamente en CSS (`:not(#btnPlegarMenu)`) con estilo inline |
| `.btn-link` / `btn-danger` | 2+ | Variable | Variable | Bootstrap puro | `btn-danger` en `bahias_offcanvas.php`; `btn-link` sin relleno táctil en `login.php` y `app_top.php` |

### 3.2. Icono + Palabra, Alineación y Librería
- **Librería única:** `Bootstrap Icons` 100% local (`vendor/bootstrap-icons/bootstrap-icons.css`).
- **Distribución de iconos:**
  - **88 botones/enlaces** usan icono a la izquierda (`leading`), **0** usan icono `<i>` a la derecha (`trailing`: las flechas de `Ver tasas →` en Dashboard usan texto literal `→` en lugar de `<i class="bi bi-arrow-right">`).
  - **Espaciado inconsistente:** Mientras `.s13-btn-primary/secondary` definen `gap: var(--s13-space-xs)` (`0.5rem`), todavía existen **11 lugares** usando `me-1` / `me-2` manual dentro de botones/enlaces (`login.php`, `app_top.php`, `help_drawer.php`, `bahias_kpis.php`, `ayuda_acceso.php`, `perfil_tab_apariencia.php`).
  - **Iconos sin texto (solo icono):** **12 botones reales** carecen de texto visible:
    - Toggles de sidebar/plegado (`btnColapsarSidebar`, `btnPlegarMenu`, `btnToggleSidebar`) — todos con `aria-label` y `title`.
    - Toggles de visibilidad de contraseña (`btnTogglePass`, `.s13-toggle-pass` ×3, `.js-toggle-pass` ×2) — con `aria-label`.
    - Botones atajo `+` (`btnAtajoNuevaMarca`, `btnAtajoNuevoModelo` en `bahia_estacionar.php`) — icono `bi-plus-lg` solo con `title` y `aria-label`; en pantalla táctil de taller un `+` tan estrecho (`px-2`) puede pasar desapercibido junto al select.
    - Botón cámara en avatar (`s13-avatar-cam-btn`, `30×30px` en `perfil_portada.php`) — **por debajo de `44×44px`**.

---

## 4. Auditoría de Inputs, Selects y Formularios

Inventario total: **72 `<input>`**, **29 `<select>`**, **4 `<textarea>`**. Existen **dos lenguajes visuales incompatibles**:

### 4.1. Patrón A: Buscador del Sidebar (Unificado moderno)
Sin caja gris divisoria interna; el icono comparte fondo y borde con el campo (`s13-sidebar-search-group`):

```html
<!-- resources/views/layouts/app_top.php (L39-43) -->
<div class="input-group input-group-sm s13-sidebar-search-group">
    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
    <input type="search" id="s13MenuFilter" class="form-control s13-sidebar-search"
           placeholder="Filtrar módulos..." aria-label="Filtrar módulos del menú" autocomplete="off">
</div>
```

### 4.2. Patrón B: Buscadores y Formularios Generales (Caja gris `.input-group-text` separada)
Tanto en DataTables (`DataTableHelper.js`), como en modales (`categoria.php`, `bahia_estacionar.php`, `bitacora.php`), se renderiza una caja gris dividida a la izquierda que agrega doble borde vertical en cada fila:

```html
<!-- public/assets/js/Helpers/DataTableHelper.js (L49-59) -->
<div class="input-group s13-search-group s13-dt-search-group">
    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
    <input type="search" id="tablaCategoriasFiltro" class="form-control"
           placeholder="Buscar en la tabla..." aria-label="Buscar en la tabla...">
</div>
```

```html
<!-- resources/views/modals/auxiliares/categoria.php (L12-20 y L45-53) -->
<div class="mb-3">
    <label for="nombre_categoria" class="form-label fw-semibold small">
        Nombre del grupo <span class="s13-req">*</span>
    </label>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
        <input type="text" class="form-control" id="nombre_categoria" name="nombre_categoria"
               placeholder="Ej. Frenos, Aceites, Sensores" maxlength="80" required>
        <div class="invalid-feedback">Escribe un nombre claro de entre 3 y 80 letras o números.</div>
    </div>
</div>
```

### 4.3. Patrón C: Controles Compuestos y Solo Lectura
- **Select + Input + Botón en un mismo `input-group` (`bahia_estacionar.php` L56–67, L114–124):** Combina `span.input-group-text` + `select.s13-doc-type-select` (`width: 68px`) + `input.form-control`, o `select` + `button.s13-btn-secondary`. En `375px` de ancho, la unión de 3–4 piezas comprimidas reduce demasiado el ancho útil del input/select.
- **Campos de solo lectura:** Se resuelven de **dos formas distintas**:
  - `perfil_tab_datos.php` (L12–23): usa `<input class="form-control" disabled readonly>` dentro de un `.input-group` normal, además con `<label>` **sin atributo `for` ni `id`** (fallo de accesibilidad).
  - `perfil_tab_resumen.php`: usa bloques `.s13-locked-field` (`background: var(--s13-subtle); border: 1px solid var(--s13-border); border-radius: 10px`).
- **Obligatoriedad:** Todas las etiquetas usan correctamente `<span class="s13-req">*</span>` arriba del campo, excepto cuando un campo es `disabled readonly`, donde no siempre queda claro visualmente si está deshabilitado temporalmente o es dato fijo. Además `.s13-req` usa hex fijo `#EF4444` en lugar de `var(--s13-danger)`.

---

## 5. Auditoría de Bordes, Radios, Espaciado, Adaptabilidad y Accesibilidad

### 5.1. Anarquía de `border-radius`, Alturas y Sombras en `siga13.css`

| Propiedad CSS | Valores distintos encontrados | Diagnóstico |
| :--- | :--- | :--- |
| **`border-radius`** (**19** expresiones) | `4px`, `5px`, `6px`, `7px`, `8px`, `9px`, `10px`, `12px` (`--s13-radius-md`), `14px`, `16px`, `18px` (`--s13-radius-lg`), `20px`, `50%`, `999px`, `var(--s13-radius)` **(rota)** | No respeta concentricidad ($R_{ext} = R_{int} + p$). Un mismo formulario mezcla inputs Bootstrap (`6px`), botones (`10px`), tarjetas (`12px` o `0px` por `--s13-radius` rota) y modales (`12px`). |
| **`height` / `min-height`** | `30px` (cámara avatar), `34px` (`kpi-mini-icon`), `36px` (`--s13-control-sm-h`), `38px` (`topbar-btn`, `group-btn`, `nav-link`), `40px` (`kpi-icon`), `44px` (`--s13-control-min-h`), `46px` (`gal-tab`), `48px` (`--s13-touch-min-h`), `60px`, `68px`, `82px`, `88px`, `120px`, `220px`, `100vh` (×3) | Demasiadas alturas intermedias (`36`, `38`, `44`, `46`, `48`) desalinean controles contiguos en toolbars y cabeceras. Uso de `100vh` en lugar de `100dvh` en login/sidebar móvil. |
| **`box-shadow`** (**13** usos) | 10 sombras `rgba(...)` inline ad-hoc distintas + `var(--s13-shadow)` ×3 **(rota)** | Sin escala unificada `sm`/`md`/`lg` adaptada a claro/oscuro. |

### 5.2. Comportamiento Responsive (`375px`, `768px`, `1280px+`)
1. **`1280px+` (Escritorio):** Al colapsar el sidebar (`margin-left: -280px`), `#mainContent` mantiene el ancho del grid basado solo en `@media` del viewport (`col-xl-3`, `s13-parking-grid` 4 columnas) sin `@container`, desperdiciando oportunidad de adaptación fluida según el contenedor real.
2. **`768px` (Tablet):** El sidebar pasa a drawer fijo (`max-width: 84vw`). Los filtros horizontales de [bitacora.php](file:///c:/proyectos/siga13/resources/views/seguridad/bitacora.php) (`.d-flex.flex-wrap` con `min-width: 165px–190px`) y `.s13-bahias-controls` se envuelven aceptablemente, pero `<main id="mainContent" class="p-4">` conserva `1.5rem` fijo, restando espacio útil en tablets/móviles.
3. **`375px` (Móvil):**
   - **Objetivo táctil roto en tablas:** `.table .btn-sm` fuerza `height: 36px` incluso bajo `(pointer: coarse)` porque tiene su propio selector después de `:root`.
   - **`p-4` rígido:** Modales, `.card-body` (`padding: 1.5rem`), `tasas_calculadora.php` (`p-4`) y `galeria.php` (`p-4`) consumen `48px` horizontales solo en márgenes internos a `375px`.
   - **Tablas anchas:** Aunque DataTables tiene `.table-responsive` y `responsive: true`, las columnas de acciones con 2–3 botones `.btn-sm` con texto se envuelven o requieren scroll horizontal constante.

### 5.3. Checklist de Accesibilidad Básica
- **Foco por teclado (`:focus-visible`):** **Ausente por completo** en `siga13.css` (`0` ocurrencias). Botones personalizados como `.s13-gal-tab`, `.s13-seg-btn`, `.s13-quick-chip`, `.s13-parking-stall` y `.s13-group-btn` dependen del estilo por defecto del navegador o pierden visibilidad clara en modo oscuro.
- **`@media (prefers-reduced-motion: reduce)`:** **Ausente** en `siga13.css` (`0` ocurrencias). Las animaciones `s13FadeUp`, `s13Shimmer` y `s13RowFlash` se ejecutan siempre.
- **Skip-link y landmarks semánticos:** Implementados correctamente en `app_top.php` (`.s13-skip-link`, `<aside>`, `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`).
- **Etiquetas `<label>` y `aria-label`:** Correctas en la mayoría de formularios; fallo localizado en `perfil_tab_datos.php` (inputs readonly sin `for`/`id`), `bahia_estacionar.php` (`#estBadgePuesto` / `#filtroBahias` sin `<label>` visual ni `aria-label` en `#filtroBahias`) y `modal_footer.php` vs textos técnicos (`aria-label` correcto en botones icono-only existentes).

---

## 6. Lista Priorizada de Inconsistencias Detectadas

| Prioridad | Categoría | Hallazgo concreto | Impacto |
| :---: | :--- | :--- | :--- |
| **P0** | CSS / Roto | Declarar/reemplazar `--s13-ink` (6+3), `--s13-radius` (2), `--s13-shadow` (3), `.s13-muted` (70), `.s13-inline-link` (3) y `.s13-avatar-fallback` (1) | Corrige bordes cuadrados en paneles/galería, sombras perdidas y textos sin color secundario |
| **P0** | Temas | Corregir `color-mix()` de `--s13-*-soft` y `*-hover` en `[data-bs-theme="dark"]` y ajustar tokens semánticos oscuros | Elimina fondos pastel claros y halos en modo oscuro |
| **P0** | Accesibilidad | Agregar `:focus-visible`, `@media (prefers-reduced-motion: reduce)` y ampliar `.table .btn-sm` + `.s13-avatar-cam-btn` a `>= 44px` en táctil | Cumplimiento WCAG 2.2 AA y ergonomía real de taller |
| **P1** | Color / Jerarquía | Eliminar bordes `border-top: 3px` multicolor en Dashboard KPIs, unificar salto de matiz en `.s13-btn-primary`, y reemplazar clases Bootstrap `text-primary` / `bg-primary-subtle` / `text-bg-danger` | Resuelve la regla 60/30/10 y coherencia visual entre vistas |
| **P1** | Inputs / Forms | Unificar `.s13-field` sin caja gris partida (`.input-group-text`), alinear alturas (`44px`/`36px`), corregir `for`/`id` faltantes y usar `--s13-danger` en `.s13-req` | Elimina ruido visual y unifica buscadores con formularios |
| **P1** | Botones | Definir 5 variantes (`.s13-btn-primary/accent/secondary/ghost/danger`), eliminar 11 `me-1`/`me-2` manuales usando `gap`, y agregar iconos `trailing` reales | Consistencia total en icono + palabra y menor peso en tablas |
| **P2** | Geometría / Layout | Consolidar 19 `border-radius` en 5 tokens concéntricos, 3 sombras, agregar `@container`, `clamp()` en `<main>` y `100dvh` | Interfaz adaptable moderna desde `375px` hasta `1280px+` |
