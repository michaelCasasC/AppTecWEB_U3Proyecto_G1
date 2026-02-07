<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Restaurant;
use App\Models\User;

class RestaurantController
{
    public function index(): void
    {
        $restaurants = Restaurant::all();
        view('restaurants.index', [
            'restaurants' => $restaurants,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }

    public function show(int $id): void
    {
        $restaurant = Restaurant::findById($id);
        if (!$restaurant) {
            http_response_code(404);
            echo 'Restaurante no encontrado';
            return;
        }
        $dishes = \App\Models\Dish::allByRestaurant((int) $restaurant['id']);
        $tables = \App\Models\Table::allByRestaurant((int) $restaurant['id']);
        view('restaurants.show', [
            'restaurant' => $restaurant,
            'dishes' => $dishes,
            'tables' => $tables,
            'user' => $_SESSION['user'] ?? null,
        ]);
    }

    public function my(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || ($user['role'] ?? '') !== 'restaurante') {
            header('Location: /login');
            exit;
        }
        $restaurant = Restaurant::findByUserId((int) $user['id']);
        if (!$restaurant) {
            header('Location: /restaurants/create');
            exit;
        }
        header('Location: /restaurants/' . $restaurant['id']);
        exit;
    }

    public function create(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || ($user['role'] ?? '') !== 'restaurante') {
            header('Location: /login');
            exit;
        }
        if (Restaurant::findByUserId((int) $user['id'])) {
            header('Location: /restaurants/my');
            exit;
        }
        view('restaurants.create', ['user' => $user]);
    }

    public function store(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || ($user['role'] ?? '') !== 'restaurante') {
            header('Location: /login');
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $type = trim((string) ($_POST['type'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $hours = trim((string) ($_POST['hours'] ?? ''));
        $capacity = (int) ($_POST['capacity'] ?? 0);
        $image_url = trim((string) ($_POST['image_url'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($name === '' || $city === '' || $address === '' || $phone === '') {
            $_SESSION['restaurant_error'] = 'Nombre, ciudad, dirección y teléfono son obligatorios.';
            header('Location: /restaurants/create');
            exit;
        }

        try {
            $id = Restaurant::create([
                'user_id' => (int) $user['id'],
                'name' => $name,
                'type' => $type ?: null,
                'city' => $city,
                'address' => $address,
                'phone' => $phone,
                'email' => $email ?: null,
                'hours' => $hours ?: null,
                'capacity' => $capacity,
                'image_url' => $image_url ?: null,
                'description' => $description ?: null,
            ]);
        } catch (\Throwable $e) {
            $_SESSION['restaurant_error'] = 'Error al crear el restaurante.';
            header('Location: /restaurants/create');
            exit;
        }

        header('Location: /restaurants/' . $id);
        exit;
    }

    public function edit(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $restaurant = Restaurant::findById($id);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        view('restaurants.edit', ['restaurant' => $restaurant, 'user' => $user]);
    }

    public function update(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $restaurant = Restaurant::findById($id);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $type = trim((string) ($_POST['type'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $hours = trim((string) ($_POST['hours'] ?? ''));
        $capacity = (int) ($_POST['capacity'] ?? 0);
        $image_url = trim((string) ($_POST['image_url'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $status = in_array($_POST['status'] ?? '', ['Activo', 'Pendiente', 'Inactivo']) ? $_POST['status'] : 'Activo';

        if ($name === '' || $city === '' || $address === '' || $phone === '') {
            $_SESSION['restaurant_error'] = 'Nombre, ciudad, dirección y teléfono son obligatorios.';
            header('Location: /restaurants/edit/' . $id);
            exit;
        }

        Restaurant::update($id, [
            'name' => $name,
            'type' => $type ?: null,
            'city' => $city,
            'address' => $address,
            'phone' => $phone,
            'email' => $email ?: null,
            'hours' => $hours ?: null,
            'capacity' => $capacity,
            'image_url' => $image_url ?: null,
            'description' => $description ?: null,
            'status' => $status,
        ]);

        header('Location: /restaurants/' . $id);
        exit;
    }
}
