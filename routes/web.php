<?php

declare(strict_types=1);

/**
 * Rutas web - AnyPlace
 * Definición centralizada de rutas.
 */

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = $path ?? '/'; // definido en index.php

function require_auth(): array
{
    $user = auth_user();
    if (!$user) {
        redirect('/login');
    }
    return $user;
}

function require_restaurant(): array
{
    $user = require_auth();
    if (($user['role'] ?? '') !== 'restaurante') {
        redirect('/');
    }
    return $user;
}

// ---------------------------------------------
// Rutas públicas
// ---------------------------------------------

if ($path === '/' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/HomeController.php';
    (new App\Controllers\HomeController())->index();
    exit;
}

if ($path === '/about' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/HomeController.php';
    (new App\Controllers\HomeController())->about();
    exit;
}

// Auth
if ($path === '/login' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/AuthController.php';
    (new App\Controllers\AuthController())->showLogin();
    exit;
}
if ($path === '/login' && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/AuthController.php';
    (new App\Controllers\AuthController())->login();
    exit;
}
if ($path === '/register' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/AuthController.php';
    (new App\Controllers\AuthController())->showRegister();
    exit;
}
if ($path === '/register' && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/AuthController.php';
    (new App\Controllers\AuthController())->register();
    exit;
}
if ($path === '/logout' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/AuthController.php';
    (new App\Controllers\AuthController())->logout();
    exit;
}

// Restaurantes (público: listar y ver)
if ($path === '/restaurants' && $method === 'GET') {
    $user = auth_user();
    if ($user && ($user['role'] ?? '') === 'restaurante') {
        redirect('/admin');
    }
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->index();
    exit;
}
if (preg_match('#^/restaurants/(\d+)$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->show((int) $m[1]);
    exit;
}

// Rutas que requieren autenticación
if ($path === '/dashboard' && $method === 'GET') {
    $user = require_auth();
    if (($user['role'] ?? '') === 'restaurante') {
        redirect('/restaurants/my');
    }
    redirect('/restaurants');
    exit;
}

// Restaurante: mi restaurante (crear/editar) - solo rol restaurante
if ($path === '/restaurants/my' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->my();
    exit;
}
if ($path === '/restaurants/create' && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->create();
    exit;
}
if ($path === '/restaurants/store' && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->store();
    exit;
}
if (preg_match('#^/restaurants/edit/(\d+)$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->edit((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/update/(\d+)$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/RestaurantController.php';
    (new App\Controllers\RestaurantController())->update((int) $m[1]);
    exit;
}

// Platos (menú) - por restaurante
if (preg_match('#^/restaurants/(\d+)/dishes$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->index((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/(\d+)/dishes/create$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->create((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/(\d+)/dishes/store$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->store((int) $m[1]);
    exit;
}
if (preg_match('#^/dishes/edit/(\d+)$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->edit((int) $m[1]);
    exit;
}
if (preg_match('#^/dishes/update/(\d+)$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->update((int) $m[1]);
    exit;
}
if (preg_match('#^/dishes/delete/(\d+)$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/DishController.php';
    (new App\Controllers\DishController())->delete((int) $m[1]);
    exit;
}

// Mesas
if (preg_match('#^/restaurants/(\d+)/tables$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/TableController.php';
    (new App\Controllers\TableController())->index((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/(\d+)/tables/store$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/TableController.php';
    (new App\Controllers\TableController())->store((int) $m[1]);
    exit;
}
if (preg_match('#^/tables/delete/(\d+)$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/TableController.php';
    (new App\Controllers\TableController())->delete((int) $m[1]);
    exit;
}

// Pedidos
if ($path === '/orders' && $method === 'GET') {
    $user = require_auth();
    if (($user['role'] ?? '') === 'restaurante') {
        redirect('/admin');
    }
    require __DIR__ . '/../app/Controllers/OrderController.php';
    (new App\Controllers\OrderController())->index();
    exit;
}
if (preg_match('#^/restaurants/(\d+)/orders$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/OrderController.php';
    (new App\Controllers\OrderController())->byRestaurant((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/(\d+)/orders/create$#', $path, $m) && $method === 'GET') {
    require __DIR__ . '/../app/Controllers/OrderController.php';
    (new App\Controllers\OrderController())->create((int) $m[1]);
    exit;
}
if (preg_match('#^/restaurants/(\d+)/orders/store$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/OrderController.php';
    (new App\Controllers\OrderController())->store((int) $m[1]);
    exit;
}
if (preg_match('#^/orders/(\d+)/status$#', $path, $m) && $method === 'POST') {
    require __DIR__ . '/../app/Controllers/OrderController.php';
    (new App\Controllers\OrderController())->updateStatus((int) $m[1]);
    exit;
}

// Admin dashboard: solo rol restaurante, ve solo su propio negocio
if ($path === '/admin' && $method === 'GET') {
    require_restaurant();
    require __DIR__ . '/../app/Controllers/AdminController.php';
    (new App\Controllers\AdminController())->index();
    exit;
}

// 404
http_response_code(404);
echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>404</title></head><body><h1>Página no encontrada</h1><p><a href="/">Volver al inicio</a></p></body></html>';
