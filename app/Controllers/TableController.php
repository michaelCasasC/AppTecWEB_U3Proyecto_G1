<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Restaurant;
use App\Models\Table;

class TableController
{
    public function index(int $restaurantId): void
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
        $tables = Table::allByRestaurant($restaurantId);
        view('tables.index', [
            'restaurant' => $restaurant,
            'tables' => $tables,
            'user' => $user,
        ]);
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

        $number = (int) ($_POST['number'] ?? 0);
        $capacity = (int) ($_POST['capacity'] ?? 4);

        if ($number < 1) {
            $_SESSION['table_error'] = 'Número de mesa inválido.';
            header('Location: /restaurants/' . $restaurantId . '/tables');
            exit;
        }

        try {
            Table::create([
                'restaurant_id' => $restaurantId,
                'number' => $number,
                'capacity' => $capacity > 0 ? $capacity : 4,
            ]);
        } catch (\Throwable $e) {
            $_SESSION['table_error'] = 'Error al crear la mesa (¿número duplicado?).';
        }

        header('Location: /restaurants/' . $restaurantId . '/tables');
        exit;
    }

    public function delete(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $table = Table::findById($id);
        if (!$table) {
            header('Location: /restaurants');
            exit;
        }
        $restaurant = Restaurant::findById((int) $table['restaurant_id']);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        Table::delete($id);
        header('Location: /restaurants/' . $table['restaurant_id'] . '/tables');
        exit;
    }
}
