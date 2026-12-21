# SIGA13 Web (`siga13-web`) — Auto 2013 C.A.

Sistema de Información Web para la gestión operativa del taller mecánico y tienda de repuestos **Auto 2013 C.A.** (Barquisimeto, Estado Lara).  
Construido con arquitectura **MVC en PHP 8.2+**, base de datos dual en **MariaDB 10.11** (`siga13_seguridad` + `siga13_sistema`), motor de migraciones inmutables y recursos frontend **100% locales (Offline-Ready)**.

---

## Arquitectura y Patrones del Repositorio

- **Enrutamiento dinámico:** `App\Controllers\FrontController` (única clase de controlador) resuelve módulos por convención (`?page=NombreModulo` → `app/Controllers/NombreModuloController.php`) con validación estricta de rutas y guardia de sesión configurable en `config/routes.php`.
- **Controladores estructurados:** PHP procedural limpio sin clases, delegando en `App\Core\http.php` (`renderView()`, `renderBlock()`, `ejecutarTransaccion()`, `registrarBitacora()`).
- **Modelos y Conexión Dual:** todos los modelos extienden de `abstract class Database`, mantienen sus métodos de negocio como `private` y exponen un único punto de entrada `public function Transaccion(array $peticion): array` con `match`.
- **Nomenclatura de IDs sin `AUTO_INCREMENT`:** formato trazable y anti-adivinanza `PREF-USR4-YYYYMMDDHHMMSS-MS4R4` (`VARCHAR(35)`) gestionado vía `App\Traits\IdGeneratorTrait` y `config/entities.php`.
- **Frontend Modular y Offline-Ready:** Bootstrap 5.3.3, jQuery 3.7.1, DataTables.net 2.1.8, SweetAlert2 11.14 y Driver.js 1.3 descargados localmente bajo `public/assets/vendor/`, con arquitectura JS separada en `Helpers/`, `Controllers/` y `Handlers/`.
- **Usabilidad y Accesibilidad:** modos **Claro / Oscuro / Automático**, eliminación lógica (*Soft Delete*) con módulo de **Papelera de Reciclaje**, ayuda contextual por módulo (`config/help.php`) con tutoriales interactivos y lenguaje claro de taller.

---

## Estructura del Proyecto

```text
siga13-web/
├── app/
│   ├── Controllers/        # FrontController (clase) + controladores procedurales
│   ├── Core/               # Database (abstracta), Migrator, helpers.php, http.php
│   ├── Models/             # Modelos privados con Transaccion() (Security/ y System/)
│   └── Traits/             # IdGeneratorTrait, ValidationTrait
├── bin/
│   ├── siga                # CLI de migraciones, generadores, factories y seeders
│   └── migrate.php         # Alias de compatibilidad CLI
├── config/                 # menu.php, routes.php, entities.php, help.php
├── database/
│   ├── migrations/         # Migraciones inmutables verificadas por SHA-256
│   ├── factories/          # Factories con FakerPHP (es_VE)
│   └── seeders/            # RealDataSeeder (empresa) y TestDataSeeder (pruebas)
├── docs/                   # Manuales, guías de diseño y documentación del proyecto
├── public/                 # index.php, favicon.ico y assets locales (css, js, img, vendor)
├── resources/views/        # Vistas HTML/PHP y bloques reutilizables en partials/
├── tests/                  # Pruebas unitarias PHPUnit
├── docker-compose.yml      # Servicios: db (MariaDB), web (PHP/Apache), phpmyadmin
└── Dockerfile
```

---

## Puesta en Marcha (Docker)

### 1. Requisitos previos
- Docker y Docker Compose (o PHP >= 8.2 + Composer + MariaDB 10.11 locales).

### 2. Configurar variables de entorno y levantar servicios
```bash
cp .env.example .env
docker compose up -d --build
```

Servicios disponibles por defecto:
- **Aplicación Web (SIGA13):** `http://localhost:8096`
- **phpMyAdmin:** `http://localhost:8081` (`root` / `root`)
- **MariaDB (`siga13-db`):** `127.0.0.1:3307` (`root` / `root`)

### 3. Instalar dependencias, migrar y poblar datos
```bash
docker exec siga13-web composer install
docker exec siga13-web php bin/siga migrate
docker exec siga13-web php bin/siga db:seed --real
```

> **Credenciales iniciales de desarrollo:** usuario `admin` / contraseña `admin` (vinculado al empleado `TRAB-ADM-001` en `siga13_sistema.trabajador`).

---

## Comandos CLI Disponibles

### Migraciones, Seeders y Generadores (`php bin/siga`)
Las migraciones ejecutadas quedan selladas con su checksum **SHA-256** en `siga13_seguridad.migraciones` y no deben editarse; cualquier cambio de esquema requiere una nueva migración.

| Comando | Descripción |
| :--- | :--- |
| `php bin/siga migrate` | Ejecuta las migraciones pendientes (verifica inmutabilidad de las previas). |
| `php bin/siga migrate:status` | Muestra el estado, lote y fecha de todas las migraciones. |
| `php bin/siga make:migration <nombre>` | Crea un archivo inmutable en `database/migrations/`. |
| `php bin/siga make:seeder <NombreSeeder>` | Crea una plantilla de seeder en `database/seeders/`. |
| `php bin/siga make:factory <NombreFactory>` | Crea una plantilla de factory con Faker en `database/factories/`. |
| `php bin/siga db:seed --real` | Carga catálogos y datos operativos reales de Auto 2013 C.A. |
| `php bin/siga db:seed --test` | Carga datos de prueba con Faker y Factories para desarrollo/QA. |
| `php bin/siga db:seed --class=<Nombre>` | Ejecuta un seeder específico. |

### Composer y Pruebas (`PHPUnit`)
```bash
composer dump-autoload              # Regenera el mapa de clases y helpers
composer test                       # Ejecuta la suite PHPUnit (--testdox)
composer migrate                    # Atajo para php bin/migrate.php migrate
composer migrate:status             # Atajo para php bin/migrate.php status
```

---

## Flujo de Trabajo Git del Equipo

1. **Ramas personales:** cada integrante desarrolla únicamente en su rama (`jorge-dev`, `abraham-dev`, `elioc-dev`) sincronizada desde `origin/dev`.
2. **Integración (`dev`):** al terminar una tarea o módulo, abrir un **Pull Request** desde `<tu-rama>-dev` hacia `dev` para revisión.
3. **Producción / Entregas (`main`):** solo recibe cambios aprobados mediante **Pull Request** de `dev` hacia `main`. Los pushes directos locales a `dev` y `main` están bloqueados por hook (`.githooks/pre-push`).
4. **Convención de commits y etiquetas:**
   - Commits semánticos: `feat(...)`, `fix(...)`, `refactor(...)`, `style(...)`, `docs(...)`, `chore(...)`.
   - Etiquetas anotadas para hitos: `git tag -a vX.Y.Z-descripcion -m "..."`.
