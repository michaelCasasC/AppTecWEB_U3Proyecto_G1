<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Dish;
use App\Models\Restaurant;

class DishController
{
    public function index(int $restaurantId): void
    {
        $restaurant = Restaurant::findById($restaurantId);
        if (!$restaurant) {
            http_response_code(404);
            echo 'Restaurante no encontrado';
            return;
        }
        $dishes = Dish::allByRestaurant($restaurantId);
        $user = $_SESSION['user'] ?? null;
        $canEdit = $user && ($user['role'] ?? '') === 'restaurante' && (int) $restaurant['user_id'] === (int) $user['id'];

        view('dishes.index', [
            'restaurant' => $restaurant,
            'dishes' => $dishes,
            'user' => $user,
            'canEdit' => $canEdit,
        ]);
    }

    public function create(int $restaurantId): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $restaurant = Restaurant::findById($restaurantId);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        view('dishes.create', ['restaurant' => $restaurant, 'user' => $user]);
    }

    public function store(int $restaurantId): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $restaurant = Restaurant::findById($restaurantId);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $price = (float) ($_POST['price'] ?? 0);
        $image_url = trim((string) ($_POST['image_url'] ?? ''));

        if ($name === '' || $price <= 0) {
            $_SESSION['dish_error'] = 'Nombre y precio son obligatorios.';
            header('Location: /restaurants/' . $restaurantId . '/dishes/create');
            exit;
        }

        Dish::create([
            'restaurant_id' => $restaurantId,
            'name' => $name,
            'description' => $description ?: null,
            'price' => $price,
            'image_url' => $image_url ?: null,
        ]);

        header('Location: /restaurants/' . $restaurantId . '/dishes');
        exit;
    }

    public function edit(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $dish = Dish::findById($id);
        if (!$dish) {
            header('Location: /restaurants');
            exit;
        }
        $restaurant = Restaurant::findById((int) $dish['restaurant_id']);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        view('dishes.edit', ['dish' => $dish, 'restaurant' => $restaurant, 'user' => $user]);
    }

    public function update(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $dish = Dish::findById($id);
        if (!$dish) {
            header('Location: /restaurants');
            exit;
        }
        $restaurant = Restaurant::findById((int) $dish['restaurant_id']);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $price = (float) ($_POST['price'] ?? 0);
        $image_url = trim((string) ($_POST['image_url'] ?? ''));

        if ($name === '' || $price <= 0) {
            $_SESSION['dish_error'] = 'Nombre y precio son obligatorios.';
            header('Location: /dishes/edit/' . $id);
            exit;
        }

        Dish::update($id, [
            'name' => $name,
            'description' => $description ?: null,
            'price' => $price,
            'image_url' => $image_url ?: null,
        ]);

        header('Location: /restaurants/' . $dish['restaurant_id'] . '/dishes');
        exit;
    }

    public function delete(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $dish = Dish::findById($id);
        if (!$dish) {
            header('Location: /restaurants');
            exit;
        }
        $restaurant = Restaurant::findById((int) $dish['restaurant_id']);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        Dish::delete($id);
        header('Location: /restaurants/' . $dish['restaurant_id'] . '/dishes');
        exit;
    }
}
