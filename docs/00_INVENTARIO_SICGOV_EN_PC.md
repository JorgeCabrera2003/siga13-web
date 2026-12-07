# Inventario de Referencias SICGOV en el Equipo Local

Este documento registra todos los recursos del proyecto anterior **SICGOV** (Trayecto III - Good Vibes Tapas & Bar) localizados en la PC para reutilizar su arquitectura técnica, estándares de calidad y estructura académica UPTAEB en **SIGA13 (Auto 2013 C.A.)**, evitando sus fallos y sin arrastrar datos del restaurante.

---

## 1. Repositorios de Código en WSL (Ubuntu)

| Componente | Ruta Local | Stack / Contenido Clave | Qué Reutilizar en SIGA13 | Qué Mejorar |
| :--- | :--- | :--- | :--- | :--- |
| **Sistema Web PHP** (`SICGOV`) | `\\wsl.localhost\Ubuntu\home\jacabreram\proyectos\Proyecto UPTAEB - trayecto 3\SICGOV` | PHP `^8.1` (`^8.2`), Composer (`dompdf/dompdf`, `phpmailer/phpmailer`, `vlucas/phpdotenv`, `php-units-of-measure`), MVC propio (`app/Controllers`, `app/Models/Security`, `app/Models/System`, `app/Core`, `app/Helpers`), `database/migrations`, `seeders`, `setup.php`, Docker, `DRIVE.md`, `README.md`, `docs/` (`STYLE_GUIDE.md`, `GUIA_ARQUITECTURA_JS.md`, `DOCUMENTACION_REPORTES.md`, `GUIA_CÓDIGOS_HTTP.md`, `GUIA_CRON_BACKUP.md`) | Patrón MVC limpio con FrontController, separación Seguridad vs Negocio, sistema de migraciones/seeders + `setup.php`, guías de estilo BEM y arquitectura JS, cron de respaldos, generación PDF con Dompdf. | Estandarizar PHP 8.2+ con tipado estricto, integrar PHPUnit desde el Sprint 1 con pipeline CI, separar claramente módulos de taller (órdenes de trabajo, historial por placa) vs venta de repuestos y pagos bimoneda mixtos. |
| **Microservicio IA** (`Mar-ia`) | `\\wsl.localhost\Ubuntu\home\jacabreram\proyectos\Proyecto UPTAEB - trayecto 3\Mar-ia` | Python + FastAPI `0.115.6`, Uvicorn, `scikit-learn 1.6.1`, `pymysql`, `numpy`, `joblib`, `pydantic`. Módulos: `main.py`, `ml_engine.py`, `param_extractor.py`, `report_builder.py`, `db_connector.py`, `data_cleaner.py`, `training_data.py`, `entrenamiento.py`, `Dockerfile` | Arquitectura desacoplada vía API REST FastAPI, extractor de parámetros PLN, constructor de reportes dinámicos y entrenamiento local reproducible con `scikit-learn`. | Reemplazar el corpus de restaurante por corpus automotriz/taller/repuestos (órdenes abiertas, rentabilidad por mecánico/servicio, repuestos con stock crítico, cuentas por cobrar y ventas bimoneda). |

---

## 2. Documentos Académicos y de Pruebas en `C:\Users\PC\Downloads\`

| Archivo | Propósito / Valor para SIGA13 | Observaciones de Mejora |
| :--- | :--- | :--- |
| `Baremos Proyecto Fase II.docx.pdf` | Define los criterios exactos de evaluación UPTAEB Trayecto III: **Tutor (5%)**, **Ing. Software (20%)**, **Docente de Proyecto (10%)**, **Electiva III (5% — App móvil React Native)** y **Comunidad (10%)**. | Incluye explícitamente la exigencia de **Electiva III**: app móvil funcional en React Native con arquitectura clara, componentización, hooks separando lógica de componentes y hoja de estilos. Esto justifica el 3er repositorio (`siga13-app`). |
| `SRS - GOOB VIBES.pdf` | Plantilla oficial de **Especificación de Requisitos (ISO/IEC/IEEE 29148 + RCI)** y fichas individuales de RF, RNF y RCI. | En SICGOV hubo errores de numeración/copiado-pegado en algunas fichas (ej. IDs repetidos como `RF-04` o referencias cruzadas a mesas en otros módulos). En SIGA13 se automatizará/validará la trazabilidad única de cada ID. |
| `Matriz_de_Trazabilidad_de_Pruebas_SICGOV.docx` | Estructura de trazabilidad Requisitos ↔ Casos de Uso ↔ Casos de Prueba. | Mantenerla sincronizada desde el inicio en Git/Drive. |
| `Manual Integral y Guía de Buenas Prácticas Pruebas Unitarias con PHPUnit en SICGOV.pdf` y `Manual Integral y Guía Maestra de Pruebas Unitarias 2.0 PHPUnit en SICGOV.pdf` | Estándar de pruebas unitarias PHPUnit y buenas prácticas de QA. | Cumplir desde el inicio con pruebas automatizadas, reportes de cobertura y pipelines (evaluados en el 20% de Ing. de Software). |
| `Pruebas de Software en Ingeniería de Software (SICGOV).pptx` | Material de exposición y criterios de pruebas. | Referencia para futuras defensas. |
| `Estadísticas del Sistema - SICGOV.pdf` | Métricas e indicadores del producto anterior. | Referencia de métricas y KPIs. |
| `Video de Implantacion y pruebas Good Vibes.docx` | Guion de evidencias de implantación y pruebas con la comunidad. | Útil para planificar evidencias desde las visitas tempranas. |

---

## 3. Documentos de Referencia en Google Drive (Solo Consulta Estructural)

* **`[SICGOV] - Sistema Good Vibes`** (`199Wnnlb06gHKIrtKyWGQQJJm6fbvgZO7`):
  * `05_REVISION_DEL_TUTOR/05.1_MODELO_DEL_NEGOCIO/CUADRO_DE_PROCESOS - SIGCOV` (formato de 9 columnas con `Sub-proceso`).
  * `05_REVISION_DEL_TUTOR/05.1_MODELO_DEL_NEGOCIO/05.1.2_PLANTILLAS_IBM/` (estructura de casos de uso de negocio con curso típico/atípico).
* **`SICGOV - Proyecto`** (`1M_zL_coUiXPRMP68iVaLa2llHrBwnthx`):
  * `INFORME DEL PROYECTO - SISTEMA GOOD VIBES.pdf` (índice completo de Capítulos I, II y III UPTAEB, formato de Cuadro de Procesos en Cap. I y Plantillas IBM en Cap. III).
