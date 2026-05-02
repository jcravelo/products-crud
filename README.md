# Mini Inventory

Sistema web para la gestión de un almacén de productos con tres categorías: **Televisores**, **Laptops** y **Zapatos**. Permite registrar productos con sus atributos específicos por categoría y calcular automáticamente el precio de venta según un margen de utilidad definido en el código fuente.

---

## Objetivo

Proveer una interfaz sencilla para dar de alta productos y consultarlos con todos sus atributos, aplicando buenas prácticas de **Programación Orientada a Objetos** tanto en el backend como en el frontend.

---

## Funcionalidades

- Registrar productos con atributos comunes (nombre, SKU, marca, costo) y atributos específicos por categoría
- Calcular y mostrar el **precio de venta** automáticamente según el margen de utilidad por tipo:
  - Televisor → 35%
  - Laptop → 40%
  - Zapato → 30%
- Listar todos los productos almacenados con sus atributos completos

---

## Atributos por categoría

| Categoría | Atributos específicos |
|---|---|
| **Televisor** | Tipo de pantalla (`LED` / `LCD` / `OLED`), Tamaño de pantalla |
| **Laptop** | Procesador (`Intel` / `AMD`), Memoria RAM |
| **Zapato** | Material (`Piel` / `Plástico`), Número / Talla |

---

## Stack tecnológico

| Capa | Tecnología | Versión |
|---|---|---|
| Contenedor | Docker · `nicecollab/php8.2-apache` | 25.0.2 |
| Backend | PHP | 8.2.21 |
| Framework backend | Laravel | 12.58.0 |
| Servidor web | Apache | 2.4.61 |
| Base de datos | MariaDB | 10.1.38 |
| Runtime frontend | Node.js | 24.11.1 |
| Framework frontend | Vue | 3.5.32 |
| Build tool | Vite | 8.0.10 |
| HTTP client | Axios | 1.15.2 |

---

## Estructura del proyecto

```
products-crud/
├── backend/          # API REST en Laravel
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   │   ├── ProductController.php
│   │   │   └── ProductTypeController.php
│   │   └── Models/
│   │       ├── Product.php
│   │       ├── ProductType.php
│   │       ├── ProductTelevision.php
│   │       ├── ProductLaptop.php
│   │       └── ProductShoe.php
│   ├── database/migrations/
│   └── routes/api.php
├── frontend/         # SPA en Vue 3 + Vite
│   └── src/
│       ├── models/   # Clases JS: Product, Television, Laptop, Shoe, ProductFactory
│       ├── services/ # ProductService, api.js (Axios)
│       └── components/
│           ├── ProductForm.vue
│           └── ProductList.vue
└── docs/
    └── especificaciones.html
```

---

## API Endpoints

| Método | Endpoint | Descripción |
|---|---|---|
| `GET` | `/api/product-types` | Lista los tipos de producto |
| `GET` | `/api/products` | Lista todos los productos con atributos |
| `POST` | `/api/products` | Registra un nuevo producto |

---

## Instalación y uso

### Requisitos

- Docker
- Node.js 18+

### Backend

```bash
# El contenedor Docker debe estar corriendo
# Apache sirve desde: /var/www/html/products-crud/backend/public
# API disponible en: http://localhost:8000/api
```

Configurar `.env` en `backend/`:

```env
DB_CONNECTION=mysql
DB_HOST=mysqlqm
DB_PORT=3306
DB_DATABASE=mini_inventory
DB_USERNAME=root
DB_PASSWORD=root
```

Ejecutar migraciones y seeders:

```bash
php artisan migrate
php artisan db:seed
```

### Frontend

```bash
cd frontend
npm install
npm run dev
# Disponible en http://localhost:5173
```

---

## OOP aplicado

### Backend (PHP)
- `Product` define `const MARGINS` y el método `calculateSalePrice()` con polimorfismo vía `match`
- `ProductTelevision`, `ProductLaptop` y `ProductShoe` encapsulan los atributos específicos con relación `hasOne` / `belongsTo`
- `ProductController` usa transacciones DB para garantizar la consistencia entre `products` y la tabla de atributos

### Frontend (JavaScript)
- `Product` es la clase base con getters `formattedCost` y `formattedSalePrice`
- `Television`, `Laptop` y `Shoe` extienden `Product` con constantes de opciones (`SCREEN_TYPES`, `PROCESSORS`, `MATERIALS`) y el método `specificFields`
- `ProductFactory` instancia la subclase correcta según el tipo devuelto por la API
