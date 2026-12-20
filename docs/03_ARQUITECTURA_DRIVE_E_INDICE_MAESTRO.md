# Índice Maestro y Nomenclatura Oficial de Google Drive — SIGA13

> **Proyecto:** SIGA13 — *Sistema de Información Web para la Gestión de Taller Mecánico y Venta de Repuestos con PLN para la Comunidad "Auto 2013 C.A." en Barquisimeto, Estado Lara*  
> **Carpeta Raíz en Drive:** `[PROYECTO 2027] - Auto 2013 C.A.` (`1Lopb63A08sbuTje8Phzv-2NPQUcXzqtz`)  
> **Regla de Separación Drive vs GitHub:** En **GitHub** (`siga13-web`, `siga13-ia`, `siga13-app`) va únicamente **código fuente, configuración y guías técnicas en Markdown**. Todo el **material multimedia, diagramas Draw.io/UML, SRS, Modelado del Negocio, actas, entrevistas y entregas académicas** se organiza aquí en Google Drive.

---

## 1. Mapa Completo del Drive (`00_` a `08_`)

| Carpeta Principal | Propósito Exacto | Subcarpetas Oficiales |
| :--- | :--- | :--- |
| **`00_EQUIPO_GESTION_Y_GUIAS`** | Organización interna del equipo, aprendizaje de GitHub, contexto maestro y actas de reunión. | `01_Guias_GitHub_y_Onboarding`<br>`02_Contexto_y_Actas_Scrum`<br>`03_Borradores_de_Trabajo` |
| **`01_COMUNIDAD_LEVANTAMIENTO_Y_BRANDING`** | Todo lo recolectado directamente de Auto 2013 C.A. (fotos, videos, logos, uniformes, sistema actual Treinta). | `01_Fotos_Local_y_Taller` (`01_Fachada_y_Local`, `02_Inventario_y_Exhibicion`, `03_Taller_Trabajos_y_Vehiculos`)<br>`02_Videos_Local_y_Reels` (`01_Clips_Galpon_y_Procesos`, `02_Reels_Promocionales`)<br>`03_Branding_Logos_y_Uniformes`<br>`04_Sistema_Actual_Treinta_y_Analisis` |
| **`02_MODELADO_DEL_NEGOCIO`** | Cómo opera actualmente y operará el negocio (antes del software): procesos, CUN, actividades e IBM. | `01_Cuadro_de_Procesos`<br>`02_Casos_de_Uso_del_Negocio`<br>`03_Diagramas_de_Actividades_Negocio`<br>`04_Plantillas_IBM_Objetos_Negocio` |
| **`03_MODELADO_DEL_SISTEMA_Y_SRS`** | Ingeniería del software y arquitectura técnica del sistema SIGA13. | `01_SRS_Especificacion_Requisitos`<br>`02_Casos_de_Uso_del_Sistema`<br>`03_Diagramas_Clases_Secuencia_y_Componentes`<br>`04_Base_de_Datos_DER_y_Diccionario` |
| **`04_INFORME_ACADEMICO_Y_MANUALES`** | Redacción de capítulos UPTAEB y manuales de diseño, usuario, desarrollador e instalación. | `01_Manuales_Provisionales`<br>`02_Manuales_Definitivos_e_Instalacion`<br>`03_Capitulo_I_Diagnostico_y_Bases`<br>`04_Capitulo_II_Marco_Metodologico_y_Diseno`<br>`05_Capitulo_III_Ejecucion_y_Resultados`<br>`06_Informe_Completo_Final` |
| **`05_EVIDENCIAS_ENTREVISTAS_Y_PRUEBAS`** | Respaldo documental, audios, actas firmadas, pruebas de software y talleres de capacitación. | `01_Instrumentos_y_Entrevistas_Oficiales`<br>`02_Pruebas_Software_y_Aceptacion`<br>`03_Capacitacion_e_Implantacion` |
| **`06_MATERIAS_Y_EVALUACION_UPTAEB`** | Entregables separados exactamente según los baremos evaluativos del trayecto. | `01_Proyecto_SocioTecnologico_10pct`<br>`02_Ingenieria_del_Software_20pct`<br>`03_Tutor_Asesor_5pct`<br>`04_Electiva_III_App_Movil_5pct`<br>`05_Base_de_Datos_e_IO` |
| **`07_REVISION_DEL_TUTOR`** | Únicamente versiones consolidadas listas para recibir correcciones o comentarios del tutor. | Carpeta limpia por fecha/entrega (`YYYY-MM-DD_REV-XX_...`) |
| **`08_ENTREGAS_FINALES_SOLO_LECTURA`** | Versiones finales aprobadas en PDF para profesores y jurado (compartir siempre como *Lector*). | Carpeta limpia de entregas oficiales selladas |

---

## 2. Guía Rápida: "¿Dónde subo cada archivo?"

- **Subí fotos o videos nuevos del taller** → `01_COMUNIDAD_LEVANTAMIENTO_Y_BRANDING` (`01_Fotos...` o `02_Videos...`).
- **Grabé un audio de entrevista o llené el cuestionario abierto/cerrado** → `05_EVIDENCIAS_ENTREVISTAS_Y_PRUEBAS/01_Instrumentos_y_Entrevistas_Oficiales`.
- **Hice un diagrama Draw.io de procesos, actividades, CUN o plantilla IBM** → `02_MODELADO_DEL_NEGOCIO`.
- **Hice un diagrama UML del sistema (Clases, Secuencia, DER, Casos de Uso del Sistema o SRS)** → `03_MODELADO_DEL_SISTEMA_Y_SRS`.
- **Estoy redactando el Capítulo I, II o III, o actualizando manuales** → `04_INFORME_ACADEMICO_Y_MANUALES`.
- **Es un borrador sin terminar o una guía para mis compañeros** → `00_EQUIPO_GESTION_Y_GUIAS`.
- **Es la entrega de Ing. de Software (20%), Electiva III (5%), BD o IO** → `06_MATERIAS_Y_EVALUACION_UPTAEB`.
- **El tutor ya lo va a revisar** → copia PDF/Docx en `07_REVISION_DEL_TUTOR`.
- **Ya está aprobado para nota / jurado** → PDF final en `08_ENTREGAS_FINALES_SOLO_LECTURA`.

---

## 3. Nomenclatura Oficial de Archivos (Obligatoria)

Para que todo se ordene solo y nadie termine con archivos llamados `final_final2_este_si.docx`:

```text
[PREFIJO]_[NN]_[Tema_Sin_Tildes_Ni_Espacios]_v[X.Y]_[YYYY-MM-DD].[ext]
```

### Prefijos Oficiales por Carpeta

| Prefijo | Carpeta Destino | Ejemplo Correcto |
| :--- | :--- | :--- |
| `GES` / `ACT` | `00_EQUIPO_GESTION_Y_GUIAS` | `ACT_01_Reunion_Inicial_Equipo_2026-12-07.pdf` |
| `LEV` | `01_COMUNIDAD_LEVANTAMIENTO_Y_BRANDING` | `LEV_03_Logo_Vector_Auto2013_v1.0.png` |
| `MNEG` | `02_MODELADO_DEL_NEGOCIO` | `MNEG_02_CUN_Taller_Mecanico_v1.0_2026-12-12.drawio` |
| `MSIS` / `SRS` / `DER` | `03_MODELADO_DEL_SISTEMA_Y_SRS` | `DER_01_Modelo_BD_SIGA13_v1.0_2026-12-20.drawio` |
| `INF` / `MAN` | `04_INFORME_ACADEMICO_Y_MANUALES` | `INF_01_Capitulo_I_v0.2_2026-12-14.docx` |
| `EVID` / `PRU` / `CAP` | `05_EVIDENCIAS_ENTREVISTAS_Y_PRUEBAS` | `EVID_01_Entrevista_Oficial_01_2026-12-08.pdf` |
| `MAT` | `06_MATERIAS_Y_EVALUACION_UPTAEB` | `MAT_IS_01_Plan_Pruebas_v1.0_2027-01-15.pdf` |
| `REV` | `07_REVISION_DEL_TUTOR` | `REV_01_Capitulo_I_y_Negocio_2026-12-20.pdf` |
| `FINAL` | `08_ENTREGAS_FINALES_SOLO_LECTURA` | `FINAL_SIGA13_Informe_Proyecto_2027.pdf` |

### 4 Reglas de Oro de Nomenclatura
1. **Usa siempre guiones bajos (`_`)** en lugar de espacios y **evita tildes/ñ** en nombres de archivos técnicos (ej. `Diagnostico`, no `Diagnóstico`).
2. **Versionado claro:** `v0.1`, `v0.2` mientras es borrador; `v1.0` cuando está aprobado por el equipo/tutor.
3. **Fechas ISO al final o inicio:** `YYYY-MM-DD` (ej. `2026-12-08`).
4. **Diagramas siempre en pareja:** guarda el editable (`.drawio`) junto a su versión visual (`.png` o `.pdf`) con el **mismo nombre exacto**.
