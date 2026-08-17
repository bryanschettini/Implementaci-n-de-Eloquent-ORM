# La Buena Mesa – API RESTful de Gestión de Menú

API RESTful desarrollada con **Laravel 12** y **Eloquent ORM** para centralizar la gestión del menú del restaurante *"La Buena Mesa"*. Permite a distintos sistemas cliente (app de meseros, sistema de cocina, plataforma web) **consultar y actualizar** la información del menú de forma consistente y en tiempo real.

## 📚 Contexto del proyecto

El restaurante necesita digitalizar la gestión de su menú para:

1. Centralizar la información en un único sistema accesible.
2. Actualizar en tiempo real precios, disponibilidad y descripciones.
3. Categorizar adecuadamente los platillos.
4. Permitir integración futura con apps móviles y sistemas de punto de venta (POS).
5. Escalar hacia múltiples sucursales (el modelo ya incluye `branch_id`).

## 🏗️ Arquitectura y buenas prácticas aplicadas

| Capa | Responsabilidad | Archivo |
|---|---|---|
| **Rutas** | Definición de endpoints REST | `routes/api.php` |
| **Controlador** | Orquesta la petición/respuesta (delgado, sin lógica de validación) | `app/Http/Controllers/Api/MenuItemController.php` |
| **Form Requests** | Validación y autorización de entrada, desacoplada del controlador | `app/Http/Requests/StoreMenuItemRequest.php`, `UpdateMenuItemRequest.php` |
| **Modelo (Eloquent)** | Reglas del dominio, casts, scopes, mass assignment protegido | `app/Models/MenuItem.php` |
| **API Resource** | Transforma el modelo en la respuesta JSON pública, desacoplando la DB de la API | `app/Http/Resources/MenuItemResource.php` |
| **Migración** | Esquema versionado de la base de datos | `database/migrations/2025_01_01_000000_create_menu_items_table.php` |
| **Factory / Seeder** | Datos de prueba y datos iniciales realistas | `database/factories/MenuItemFactory.php`, `database/seeders/DatabaseSeeder.php` |
| **Tests** | Pruebas automatizadas del CRUD completo | `tests/Feature/MenuItemApiTest.php` |

Principios aplicados: **separación de responsabilidades (SRP)**, **Route Model Binding**, **soft deletes** (los platillos no se pierden al "eliminarlos"), **respuestas JSON consistentes** (`success`, `message`, `data`, `errors`), y **validación centralizada** reutilizable entre creación y actualización.

## 📁 Estructura del proyecto

```
la-buena-mesa-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/MenuItemController.php
│   │   ├── Requests/StoreMenuItemRequest.php
│   │   ├── Requests/UpdateMenuItemRequest.php
│   │   └── Resources/MenuItemResource.php
│   ├── Models/MenuItem.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/app.php          # Registro de rutas y middleware (Laravel 12)
├── database/
│   ├── factories/MenuItemFactory.php
│   ├── migrations/2025_01_01_000000_create_menu_items_table.php
│   └── seeders/DatabaseSeeder.php
├── routes/
│   ├── api.php                # Endpoints REST del menú
│   └── web.php
├── tests/Feature/MenuItemApiTest.php
├── .env.example
└── README.md
```

## ⚙️ Instalación

### Requisitos previos

- PHP >= 8.2
- Composer 2.x
- Extensión `pdo_sqlite` (o MySQL/PostgreSQL si prefieres otro motor)

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/<tu-usuario>/la-buena-mesa-api.git
cd la-buena-mesa-api

# 2. Instalar dependencias
composer install

# 3. Copiar el archivo de entorno y generar la clave de la aplicación
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos SQLite (opción por defecto)
touch database/database.sqlite

# 5. Ejecutar migraciones y poblar con datos de ejemplo
php artisan migrate --seed

# 6. Levantar el servidor de desarrollo
php artisan serve
```

La API quedará disponible en `http://localhost:8000/api/menu-items`.

> ¿Prefieres MySQL o PostgreSQL? Edita las variables `DB_*` en tu `.env` según las opciones comentadas en `.env.example`.

### Ejecutar pruebas

```bash
php artisan test
```

## 📡 Documentación de Endpoints

Base URL: `/api/menu-items`

| Método | Endpoint | Descripción |
|---|---|---|
| `GET` | `/api/menu-items` | Lista todos los elementos del menú (paginado, con filtros opcionales) |
| `GET` | `/api/menu-items/{id}` | Obtiene el detalle de un elemento específico |
| `POST` | `/api/menu-items` | Crea un nuevo elemento del menú |
| `PUT` | `/api/menu-items/{id}` | Actualiza (reemplazo completo) un elemento existente |
| `PATCH` | `/api/menu-items/{id}` | Actualiza (parcialmente) un elemento existente |
| `DELETE` | `/api/menu-items/{id}` | Elimina (soft delete) un elemento del menú |
| `GET` | `/api/menu-items/category/{category}` | Filtra los elementos por categoría |

### Filtros disponibles en `GET /api/menu-items`

Query params opcionales: `?category=postre`, `?available=1`, `?search=salmón`, `?per_page=10&page=2`.

### Categorías válidas

`entrada`, `plato_fuerte`, `postre`, `bebida`, `acompañamiento`

### Modelo de datos (`MenuItem`)

| Campo | Tipo | Descripción |
|---|---|---|
| `id` | integer | Identificador único |
| `name` | string | Nombre del platillo (requerido) |
| `description` | string\|null | Descripción del platillo |
| `price` | decimal | Precio (requerido, ≥ 0) |
| `category` | string | Una de las categorías válidas (requerido) |
| `is_available` | boolean | Disponibilidad actual (por defecto `true`) |
| `image_url` | string\|null | URL de la imagen del platillo |
| `branch_id` | integer\|null | Sucursal a la que pertenece (soporte multi-sucursal) |
| `created_at` / `updated_at` | datetime | Timestamps automáticos |

## 🧪 Ejemplos de uso de la API

### 1. Listar el menú

```bash
curl -X GET "http://localhost:8000/api/menu-items"
```

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Ceviche de Camarón",
      "description": "Camarón fresco marinado en cítricos con toque de chile serrano.",
      "price": 8.5,
      "category": "entrada",
      "is_available": true,
      "image_url": null,
      "branch_id": 1,
      "created_at": "2026-08-16T10:00:00+00:00",
      "updated_at": "2026-08-16T10:00:00+00:00"
    }
  ],
  "meta": { "current_page": 1, "last_page": 1, "per_page": 15, "total": 1 }
}
```

### 2. Obtener un elemento específico

```bash
curl -X GET "http://localhost:8000/api/menu-items/1"
```

### 3. Crear un nuevo elemento

```bash
curl -X POST "http://localhost:8000/api/menu-items" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Tacos de Camarón",
    "description": "Tacos con camarón empanizado y salsa chipotle.",
    "price": 7.99,
    "category": "entrada",
    "is_available": true
  }'
```

Respuesta `201 Created`:

```json
{
  "success": true,
  "message": "Elemento del menú creado correctamente.",
  "data": { "id": 12, "name": "Tacos de Camarón", "...": "..." }
}
```

### 4. Actualizar un elemento (parcial)

```bash
curl -X PATCH "http://localhost:8000/api/menu-items/12" \
  -H "Content-Type: application/json" \
  -d '{ "price": 8.50, "is_available": false }'
```

### 5. Eliminar un elemento

```bash
curl -X DELETE "http://localhost:8000/api/menu-items/12"
```

### 6. Filtrar por categoría

```bash
curl -X GET "http://localhost:8000/api/menu-items/category/postre"
```

### Errores de validación (`422 Unprocessable Entity`)

```json
{
  "success": false,
  "message": "Los datos proporcionados no son válidos.",
  "errors": {
    "name": ["El nombre del platillo es obligatorio."],
    "price": ["El precio no puede ser negativo."]
  }
}
```

## 🚀 Próximos pasos sugeridos (escalabilidad)

- Autenticación con **Laravel Sanctum** para proteger los endpoints de escritura.
- Endpoint de sucursales (`branches`) y relación `belongsTo` con `MenuItem`.
- Versionado de la API (`/api/v1/...`) antes de exponerla a apps móviles/POS.
- Cache de `GET /api/menu-items` con invalidación al escribir, para alto tráfico.

## 🛠️ Stack técnico

- **Laravel 12**
- **Eloquent ORM**
- **PHP 8.2+**
- **SQLite** (desarrollo) / MySQL / PostgreSQL (producción)
- **PHPUnit** para pruebas automatizadas

## 📄 Licencia

Proyecto desarrollado con fines académicos/demostrativos para el caso de estudio "La Buena Mesa".
