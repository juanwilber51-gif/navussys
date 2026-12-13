# NAVUSSYS

Plataforma web desarrollada en **Laravel 12** (PHP 8.2+) en el marco del proyecto académico del **IESTP "Espinar"** para la oferta, consulta y gestión de sistemas informáticos[span_45](start_span)[span_45](end_span)[span_46](start_span)[span_46](end_span)[span_47](start_span)[span_47](end_span).

## ¿A qué se dedica el sistema?

NAVUSSYS centraliza la exhibición comercial de soluciones de software (como sistemas orientados a ventas, inventario, facturación, restaurantes, salud o gestión empresarial) y el registro de consultas y solicitudes de cotización[span_48](start_span)[span_48](end_span)[span_49](start_span)[span_49](end_span)[span_50](start_span)[span_50](end_span):

- **Portal público:** Catálogo de sistemas activos, búsqueda por texto, filtros por categoría y ordenamiento; fichas detalladas y simuladores de demostración; calculadora de presupuesto según licencia y opciones; formularios de pedido y contacto, y derivación a WhatsApp[span_51](start_span)[span_51](end_span)[span_52](start_span)[span_52](end_span)[span_53](start_span)[span_53](end_span)[span_54](start_span)[span_54](end_span).
- **Panel administrativo:** Inicio de sesión protegido (`/admin/login` o `/login` hacia el dashboard), consulta de indicadores, mantenimiento de sistemas (crear, editar y eliminar), actualización de estados de pedidos (`pendiente`, `en_proceso`, `completado`, `cancelado`) y revisión de mensajes[span_55](start_span)[span_55](end_span)[span_56](start_span)[span_56](end_span)[span_57](start_span)[span_57](end_span)[span_58](start_span)[span_58](end_span).
- **Alcance actual:** Gestiona la vitrina, cotización orientativa y registro de solicitudes; no incluye pasarela de pagos, validación bancaria ni entrega automática de licencias[span_59](start_span)[span_59](end_span)[span_60](start_span)[span_60](end_span)[span_61](start_span)[span_61](end_span).

## Estructura del proyecto (`navussys-main.zip`)

- **Controladores (`app/Http/Controllers/`):** `HomeController.php`, `AdminAuthController.php`, `AdminDashboardController.php` y `Controller.php`[span_62](start_span)[span_62](end_span).
- **Modelos (`app/Models/`):** `User.php`, `Categoria.php`, `Sistema.php`, `Pedido.php` y `MensajeContacto.php`[span_63](start_span)[span_63](end_span).
- **Vistas y recursos (`resources/views/` y `public/`):** Vistas públicas en `home/` y `layouts/`, panel en `admin/` (incluyendo `login.blade.php`, `dashboard.blade.php`, `comprobante.blade.php` y `partials/`), y estilos/scripts en `public/assets/`[span_64](start_span)[span_64](end_span).
- **Base de datos y pruebas (`database/` y `tests/`):** Migraciones (incluyendo `categorias`, `sistemas`, `pedidos`, `mensajes_contacto` y campos de comprobante en `pedidos`), `DatabaseSeeder.php`, `UserFactory.php` y pruebas en `tests/Feature/NavussysTest.php`[span_65](start_span)[span_65](end_span).
- **Documentación (`docs/` y raíz):** `docs/NAVUSSYS_Informe_Final_APA7.docx`, diagramas `DG-01` a `DG-10` (incluido `DG-07B`) en `docs/diagrams/`, y scripts `generate_diagrams.php`, `generate_documentation_docx.php` y `build_full_word_doc.php`[span_66](start_span)[span_66](end_span).

## Base de datos: por qué no hay `.sql` y cómo funciona

No se incluye un volcado `.sql` estático en la carpeta de base de datos porque Laravel construye las tablas mediante **migraciones** (`database/migrations/`) y carga datos iniciales o de prueba mediante **seeders** (`database/seeders/DatabaseSeeder.php`) y **factories**[span_67](start_span)[span_67](end_span)[span_68](start_span)[span_68](end_span)[span_69](start_span)[span_69](end_span)[span_70](start_span)[span_70](end_span). Asimismo, `.env` y las credenciales reales no deben subirse al repositorio[span_71](start_span)[span_71](end_span)[span_72](start_span)[span_72](end_span).

El proyecto admite SQLite (presente en la copia de referencia) u otro gestor relacional compatible configurado en `.env`[span_73](start_span)[span_73](end_span)[span_74](start_span)[span_74](end_span)[span_75](start_span)[span_75](end_span):

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
