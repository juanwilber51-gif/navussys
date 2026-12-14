# NAVUSSYS

**Plataforma Web para la Oferta, Consulta y Gestión de Sistemas Informáticos**

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![SQLite / MySQL](https://img.shields.io/badge/Database-SQLite%20%2F%20MySQL-003B57?style=flat-square&logo=sqlite&logoColor=white)](https://www.sqlite.org/)
[![PHPUnit](https://img.shields.io/badge/Tests-PHPUnit%2011-3C9CD7?style=flat-square)](https://phpunit.de/)

---

## Información Académica e Institucional

| Campo | Detalle |
| :--- | :--- |
| **Institución** | Instituto de Educación Superior Tecnológico Público **"Espinar"** (IESTP "Espinar") |
| **Programa de Estudios** | Arquitectura de Plataformas y Servicios de Tecnologías de Información |
| **Título del Proyecto** | *Desarrollo de NAVUSSYS: plataforma web para la oferta y gestión de sistemas informáticos en Espinar – Cusco* |
| **Presentado por** | **Ariana Cielo Cotohuanca Soto** y **Juan Wilber Supa Ttito** |
| **Docente Asesor** | Ing. Juan Carlos Quirita Llasa |
| **Ubicación y Año** | Espinar – Cusco – Perú · 2026 |

---

## ¿A qué se dedica el sistema?

**NAVUSSYS** es una aplicación web desarrollada bajo el patrón **Modelo–Vista–Controlador (MVC)** con **Laravel 12** cuyo propósito es centralizar la exhibición comercial de soluciones informáticas y agilizar la recepción, cotización y seguimiento de solicitudes de potenciales clientes.

Cuando la oferta de software se realiza mediante mensajes aislados o listas informales, resulta complejo comparar características, modalidades de licencia y costos, así como conservar un historial ordenado de interesados. NAVUSSYS resuelve esta necesidad mediante dos entornos integrados:

1. **Portal Público (Vitrina Comercial y Cotizador):**
   Permite a cualquier visitante explorar el catálogo de sistemas disponibles para distintos rubros empresariales (Punto de Venta POS, Control de Inventario/Kardex, Facturación Electrónica, Restaurantes, Clínicas/Citas Médicas y ERP Pyme), buscar y filtrar por categoría, revisar fichas detalladas, interactuar con simuladores de demostración, estimar presupuestos según el tipo de licencia y enviar solicitudes de cotización o mensajes de contacto con derivación automática hacia **WhatsApp**.

2. **Panel Administrativo Privado (Gestión y Seguimiento):**
   Proporciona un entorno autenticado donde el administrador consulta indicadores operativos, realiza el mantenimiento completo del catálogo de software (crear, editar y eliminar sistemas), revisa mensajes de contacto, actualiza el estado de las solicitudes de los clientes y genera la vista de comprobante electrónico (Boleta de Venta o Factura) asociada a cada pedido.

> **Nota sobre el alcance actual:** NAVUSSYS administra la exhibición comercial, la cotización referencial y el registro/seguimiento de pedidos y mensajes. Las funcionalidades descritas en las fichas comerciales de los sistemas en venta (POS, Kardex, Facturación SUNAT, etc.) corresponden a los productos ofrecidos en el catálogo y no constituyen módulos nativos integrados en este portal. Asimismo, no incorpora una pasarela de pagos en línea ni validación bancaria automática.

---

## Acceso al Panel Administrativo

El sistema cuenta con una ruta privada de acceso administrativo (accesible también mediante el atajo de teclado `Ctrl + Shift + A` desde la portada pública):

- **URL de Acceso:** `/admin/login` (alias `/login`)
- **Panel de Control:** `/admin/dashboard`

| Parámetro | Valor configurado por defecto (`DatabaseSeeder`) |
| :--- | :--- |
| **Administrador** | Juan Wilber Supa Ttito |
| **Usuario / Correo electrónico** | `juanwilber51@gmail.com` |
| **Contraseña** | `AdminNavus2026*` |

> **Recomendación de seguridad:** Estas credenciales pertenecen al entorno de demostración y pruebas definido en `database/seeders/DatabaseSeeder.php`. Antes de publicar la plataforma en producción, se recomienda modificar la contraseña, proteger el archivo `.env` y aplicar políticas de control de acceso.

---

## Módulos y Funcionalidades Implementadas

### 1. Portal Público (`HomeController`)
- **Catálogo Interactivo (`GET /`):** Muestra únicamente sistemas con estado activo (`estado = true`) junto a su categoría, stack tecnológico, calificación, número de implementaciones y precios comparativos (*Licencia Comercial* vs. *Código Fuente Completo*).
- **Búsqueda, Filtros y Ordenamiento:** Filtrado por `slug` de categoría, búsqueda por texto en nombre, descripción corta y tecnologías, y ordenamiento por destacados, menor precio, mayor precio o popularidad (`ventas_count`).
- **Ficha Detallada vía AJAX (`GET /sistema/json`):** Devuelve en JSON la descripción extendida, características principales y arquitectura tecnológica de cada sistema para mostrarlos en ventana modal.
- **Simulador de Demostración y Calculadora de Presupuesto:** Vista interactiva en portada para estimar costos según modalidad de licencia y servicios adicionales seleccionados.
- **Registro de Cotizaciones y Pedidos (`POST /order/submit`):** Valida los datos del cliente, modalidad, tipo de comprobante (`boleta`, `factura` o `cotizacion`), documento (`DNI/RUC`), razón social y dirección fiscal; registra el pedido en estado `pendiente` con serie correlativa (`B001-XXXXXX` o `F001-XXXXXX`) y genera un enlace de **WhatsApp** (`+51 935114974`) con el resumen precargado.
- **Formulario de Contacto (`POST /contact/submit`):** Almacena consultas generales en la tabla `mensajes_contacto` y responde con confirmación JSON.
- **Descarga de Documentación (`GET /docs/download`):** Permite descargar el informe académico del proyecto en formato Word (`NAVUSSYS_Informe_Final_APA7.docx`).

### 2. Autenticación y Panel Administrativo (`AdminAuthController` y `AdminDashboardController`)
- **Inicio y Cierre de Sesión Seguro:** Validación mediante `Auth::attempt`, regeneración de identificador de sesión tras autenticarse, e invalidación de sesión + regeneración de token CSRF al cerrar sesión. Protección de rutas privadas mediante middleware `auth`.
- **Dashboard con Indicadores:** Conteo de sistemas activos, total de pedidos registrados, acumulado de montos de pedidos no cancelados y total de mensajes recibidos.
- **Gestión CRUD de Sistemas Web:** Alta (`POST /admin/sistema/store`), actualización (`POST /admin/sistema/update`) y eliminación (`DELETE /admin/sistema/delete/{id}`) de productos del catálogo.
- **Seguimiento de Pedidos:** Cambio de estado controlado entre `pendiente`, `en_proceso`, `completado` y `cancelado` (`POST /admin/pedido/status`).
- **Emisión Visual de Comprobantes (`GET /admin/pedido/{id}/comprobante`):** Vista imprimible en formato Boleta de Venta o Factura Electrónica con cálculo de base imponible e IGV (18 %), alternancia de tipo de comprobante y botón de envío por WhatsApp al cliente.

---

## Arquitectura y Stack Tecnológico

La aplicación sigue el patrón arquitectónico **Cliente–Servidor / MVC** de Laravel 12:

| Tecnología / Componente | Versión / Uso en el Proyecto |
| :--- | :--- |
| **PHP** | `^8.3` (compatible con PHP 8.2+; requiere extensiones `gd`, `zip`, `xml`, `mbstring`) |
| **Laravel Framework** | `^12.0` (Enrutamiento, Controladores, Validación, Autenticación, Sesiones) |
| **Eloquent ORM** | Mapeo objeto-relacional (`User`, `Categoria`, `Sistema`, `Pedido`, `MensajeContacto`) |
| **Blade Templates** | Motor de plantillas modularizado en vistas principales y parciales (`partials/`) |
| **Frontend UI** | Bootstrap 5.3.3, Bootstrap Icons, SweetAlert2, Google Fonts, CSS personalizado (`public/assets/css/style.css`) y JavaScript (`public/assets/js/main.js`) |
| **Build Assets** | Vite `^6.0`, Tailwind CSS `^4.0`, Laravel Vite Plugin, Axios |
| **Base de Datos** | SQLite incluido por defecto (`database/database.sqlite`) o MySQL configurable en `.env`; respaldo SQL disponible en `database/backup/navussys.sql` |
| **Documentación Word** | `phpoffice/phpword` `^1.4` para generación del informe APA 7.ª edición |
| **Pruebas Automatizadas** | `phpunit/phpunit` `^11.5.3` |

---

## Estructura del Proyecto

```text
navussys/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminAuthController.php        # Login, validación de credenciales y logout
│   │   ├── AdminDashboardController.php   # KPIs, CRUD sistemas, estados, comprobante y DOCX
│   │   ├── Controller.php                 # Controlador base abstracto
│   │   └── HomeController.php             # Catálogo público, AJAX JSON, pedidos y contacto
│   └── Models/
│       ├── Categoria.php                  # Rubros del catálogo de software
│       ├── MensajeContacto.php            # Consultas enviadas desde el formulario web
│       ├── Pedido.php                     # Solicitudes, cálculo de subtotal/IGV y serie
│       ├── Sistema.php                    # Sistemas web ofrecidos en la plataforma
│       └── User.php                       # Usuarios administradores autenticables
├── bootstrap/
│   └── app.php                            # Configuración de rutas, middleware y excepciones CSRF
├── database/
│   ├── backup/navussys.sql                # Copia de seguridad SQL en UTF-8
│   ├── migrations/                        # Migraciones (users, categorias, sistemas, pedidos, mensajes_contacto)
│   ├── seeders/DatabaseSeeder.php         # Admin inicial, 6 categorías y 6 sistemas demo
│   └── database.sqlite                    # Base de datos SQLite local de referencia
├── docs/
│   ├── NAVUSSYS_Informe_Final_APA7.docx   # Informe del proyecto bajo normas APA 7
│   └── diagrams/                          # Diagramas UML y BPMN (DG-01 a DG-10 y DG-07B)
├── public/
│   └── assets/                            # Hojas de estilo (style.css) y lógica JS (main.js)
├── resources/
│   └── views/
│       ├── admin/                         # login, dashboard, comprobante y partials del panel
│       ├── home/partials/                 # hero, stats, catalogo, demo, calculator, contact, modales
│       ├── layouts/                       # app.blade.php y partials (navbar, footer, scripts, whatsapp)
│       └── home.blade.php                 # Plantilla principal pública
├── routes/
│   └── web.php                            # Definición de rutas públicas, login y panel protegido
├── tests/
│   └── Feature/NavussysTest.php           # Pruebas funcionales de portada, auth, dashboard, contacto y comprobante
├── build_full_word_doc.php                # Script auxiliar para documentación Word completa
├── generate_diagrams.php                  # Script auxiliar de generación de diagramas
└── generate_documentation_docx.php        # Generador del archivo DOCX descargable
```

---

## Modelo de Datos

Las tablas definidas en `database/migrations/` son:

1. **`users`**: Cuentas de acceso administrativo (`id`, `name`, `email`, `password`).
2. **`categorias`**: Categorías del catálogo (`id`, `nombre`, `slug`, `icono`, `descripcion`, `estado`). Relación `1:N` con `sistemas`.
3. **`sistemas`**: Soluciones ofrecidas (`id`, `categoria_id`, `nombre`, `slug`, `descripcion_corta`, `descripcion_larga`, `precio_base`, `precio_codigo_fuente`, `tecnologias`, `caracteristicas`, `demo_url`, `imagen`, `destacado`, `ventas_count`, `calificacion`, `estado`).
4. **`pedidos`**: Solicitudes de cotización y comprobantes (`id`, `sistema_id`, `cliente_nombre`, `cliente_email`, `cliente_telefono`, `tipo_licencia`, `tipo_comprobante`, `documento_numero`, `razon_social`, `direccion_fiscal`, `serie_correlativo`, `servicios_adicionales`, `precio_total`, `estado`, `observaciones`).
5. **`mensajes_contacto`**: Consultas de visitantes (`id`, `nombre`, `email`, `telefono`, `asunto`, `mensaje`, `leido`).

> **Nota sobre la base de datos:** Laravel construye y mantiene el esquema mediante **migraciones** (`php artisan migrate`) y datos iniciales mediante **seeders** (`php artisan db:seed`). Adicionalmente, se incluye una copia de respaldo en `database/backup/navussys.sql` y la base `database/database.sqlite`.

---

## Mapa de Rutas Principales (`routes/web.php`)

| Método | Ruta | Controlador / Acción | Acceso |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController@index` | Público |
| `GET` | `/sistema/json` | `HomeController@getSistemaJson` | Público |
| `POST` | `/order/submit` | `HomeController@submitOrder` | Público |
| `POST` | `/contact/submit` | `HomeController@submitContact` | Público |
| `GET` | `/docs/download` | `AdminDashboardController@downloadDoc` | Público |
| `GET` | `/admin/login` (`/login`) | `AdminAuthController@showLogin` | Público |
| `POST` | `/admin/authenticate` | `AdminAuthController@login` | Público |
| `GET` | `/admin/logout` | `AdminAuthController@logout` | Público / Sesión |
| `GET` | `/admin/dashboard` | `AdminDashboardController@index` | Protegido (`auth`) |
| `POST` | `/admin/sistema/store` | `AdminDashboardController@storeSistema` | Protegido (`auth`) |
| `POST` | `/admin/sistema/update` | `AdminDashboardController@updateSistema` | Protegido (`auth`) |
| `DELETE` | `/admin/sistema/delete/{id}` | `AdminDashboardController@deleteSistema` | Protegido (`auth`) |
| `POST` | `/admin/pedido/status` | `AdminDashboardController@updatePedidoEstado` | Protegido (`auth`) |
| `GET` | `/admin/pedido/{id}/comprobante` | `AdminDashboardController@verComprobante` | Protegido (`auth`) |

---

## Instalación y Puesta en Marcha Local

### Requisitos Previos
- PHP `>= 8.3` con extensiones `pdo_sqlite` / `pdo_mysql`, `gd`, `zip`, `xml`, `mbstring` y `openssl`.
- [Composer](https://getcomposer.org/).
- Node.js y npm (solo si deseas recompilar los assets con Vite).
- Servidor local (Apache / WAMP / Laragon o servidor integrado `php artisan serve`).

### Pasos de Instalación

```bash
# 1. Clonar o ubicar el proyecto y entrar al directorio
cd navussys

# 2. Instalar dependencias PHP de Laravel y PHPWord
composer install

# 3. Crear el archivo de entorno a partir de la plantilla
cp .env.example .env

# 4. Generar la clave de cifrado de la aplicación
php artisan key:generate

# 5. Ejecutar migraciones para crear la estructura de tablas
php artisan migrate

# 6. (Opcional / Entorno de pruebas) Sembrar administrador, categorías y sistemas demo
php artisan db:seed

# 7. Compilar estilos/scripts (opcional si no usas solo assets en public/assets)
npm install
npm run build

# 8. Iniciar el servidor de desarrollo local
php artisan serve
```

Luego abre en tu navegador:
- **Tienda pública:** `http://127.0.0.1:8000`
- **Panel administrativo:** `http://127.0.0.1:8000/admin/login`

---

## Pruebas Automatizadas

El proyecto incluye pruebas de características en `tests/Feature/NavussysTest.php` que verifican carga de portada, disponibilidad del login, autenticación administrativa, protección del dashboard, descarga del informe Word, registro de contacto y visualización de comprobante.

Para ejecutar toda la suite de pruebas:

```bash
php artisan test
```

---

## Contacto del Responsable

- **Desarrollador Responsable:** Ing. Juan Wilber Supa Ttito
- **WhatsApp Comercial:** `+51 935114974`
- **Correo Electrónico:** `juanwilber51@gmail.com`
- **Dirección Referencial:** Avenida Grau con Calle 2 de Mayo, Espinar – Cusco – Perú
