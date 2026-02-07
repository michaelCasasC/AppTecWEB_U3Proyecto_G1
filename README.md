# AnyPlace — Aplicación full-stack

Proyecto final: aplicación web de reservas y pedidos con **PHP**, **MySQL** y arquitectura clara. Compatible con **Laravel Herd**.

## Estructura del proyecto

```
/app
  /Controllers    → AuthController, RestaurantController, DishController, TableController, OrderController, AdminController
  /Models         → User, Restaurant, Dish, Table, Order
  Database.php     → Conexión PDO centralizada
  helpers.php     → redirect(), view(), e(), asset()

/routes
  web.php          → Definición de todas las rutas

/resources
  /views
    /auth          → login, register
    /restaurants   → index, show, create, edit
    /dishes        → index, create, edit
    /tables        → index
    /orders        → index, create, by-restaurant
    /admin         → index
    /home          → index, about
    /layout        → header, footer

/public
  index.php        → Front controller (entrada de la aplicación)
  .htaccess        → Reescritura de URLs
  /assets         → Imágenes y favicon (copiados desde src/assets)

/database
  anyplace.sql     → Script de creación de BD y tablas
```

## Requisitos

- PHP 8.0+
- MySQL 5.7+ o MariaDB
- Laravel Herd (recomendado) o Apache/Nginx con PHP

## Instalación

### 1. Base de datos

Crear la base de datos y cargar el script:

```bash
mysql -u root -p < database/anyplace.sql
```

O desde MySQL Workbench / phpMyAdmin: ejecutar el contenido de `database/anyplace.sql`.

### 2. Configuración

Copiar el archivo de entorno y ajustar credenciales si es necesario:

```bash
copy .env.example .env
```

Editar `.env` si tu MySQL usa otro usuario/contraseña o nombre de BD.

### 3. Laravel Herd

1. Abre Herd y añade el proyecto (o ya está en `Herd/P3ProyectoG1_AnyPlace`).
2. **Importante:** configura el **Document Root** del sitio para que apunte a la carpeta **`public`** del proyecto.
   - En Herd: clic derecho en el sitio → **Edit** → **Web Root** → seleccionar la carpeta `public` dentro del proyecto.
3. La URL del sitio será algo como `http://P3ProyectoG1_AnyPlace.test` (según el nombre de la carpeta).

### 4. Sin Herd (Apache)

Configura el **DocumentRoot** del virtual host apuntando a la carpeta **`public`** del proyecto. El `.htaccess` incluido reescribe todas las peticiones a `index.php`.

## Usuarios de prueba (tras ejecutar anyplace.sql)

| Email              | Contraseña | Rol         |
|--------------------|------------|-------------|
| admin@anyplace.com | password   | restaurante |
| juan@client.com    | password   | cliente     |
| maria@client.com   | password   | cliente     |

El usuario **restaurante** ya tiene un restaurante de ejemplo. Después de iniciar sesión como admin, puedes editar menú, mesas y ver pedidos.

## Rutas principales

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/` | Inicio |
| GET | `/about` | Nosotros |
| GET/POST | `/login` | Iniciar sesión |
| GET/POST | `/register` | Registro |
| GET | `/logout` | Cerrar sesión |
| GET | `/restaurants` | Listar restaurantes |
| GET | `/restaurants/{id}` | Ver restaurante y menú |
| GET | `/restaurants/create` | Formulario crear restaurante (rol restaurante) |
| POST | `/restaurants/store` | Guardar restaurante |
| GET | `/restaurants/edit/{id}` | Editar restaurante |
| POST | `/restaurants/update/{id}` | Actualizar restaurante |
| GET | `/restaurants/{id}/dishes` | Menú del restaurante |
| GET/POST | `/restaurants/{id}/dishes/create` y `.../store` | Añadir plato |
| GET/POST | `/dishes/edit/{id}` y `/dishes/update/{id}` | Editar plato |
| POST | `/dishes/delete/{id}` | Eliminar plato |
| GET | `/restaurants/{id}/tables` | Gestionar mesas |
| POST | `/restaurants/{id}/tables/store` | Añadir mesa |
| POST | `/tables/delete/{id}` | Eliminar mesa |
| GET | `/orders` | Mis pedidos (cliente) |
| GET | `/restaurants/{id}/orders/create` | Formulario nuevo pedido |
| POST | `/restaurants/{id}/orders/store` | Crear pedido |
| GET | `/restaurants/{id}/orders` | Pedidos del restaurante (dueño) |
| POST | `/orders/{id}/status` | Cambiar estado del pedido |
| GET | `/admin` | Panel (estadísticas y listado de restaurantes) |

## Funcionalidad

- **Clientes:** registrarse, ver restaurantes, ver platos, hacer pedidos.
- **Restaurantes:** registrarse como rol “restaurante”, crear y editar su restaurante, gestionar platos (menú) y mesas, ver y actualizar estado de pedidos.
- **Panel:** estadísticas globales y listado de restaurantes (accesible estando logueado).

## Notas técnicas

- Toda la lógica está en **controladores**; las vistas solo muestran datos.
- Acceso a BD centralizado en **`App\Database`** con **PDO** y **sentencias preparadas** en todas las consultas.
- Sesiones PHP para autenticación; contraseñas con **password_hash**.
- Rutas definidas en **`routes/web.php`**; front controller en **`public/index.php`**.
