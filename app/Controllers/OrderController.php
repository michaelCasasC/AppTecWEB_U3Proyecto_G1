<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Table;

class OrderController
{
    public function index(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $orders = Order::allByUser((int) $user['id']);
        view('orders.index', ['orders' => $orders, 'user' => $user]);
    }

    public function byRestaurant(int $restaurantId): void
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
        $orders = Order::allByRestaurant($restaurantId);
        view('orders.by-restaurant', [
            'restaurant' => $restaurant,
            'orders' => $orders,
            'user' => $user,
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
        if (!$restaurant) {
            header('Location: /restaurants');
            exit;
        }
        $dishes = Dish::allByRestaurant($restaurantId);
        view('orders.create', [
            'restaurant' => $restaurant,
            'dishes' => $dishes,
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
        if (!$restaurant) {
            header('Location: /restaurants');
            exit;
        }

        $items = [];
        $total = 0.0;
        $dishes = Dish::allByRestaurant($restaurantId);
        $dishMap = [];
        foreach ($dishes as $d) {
            $dishMap[(int) $d['id']] = $d;
        }

        foreach ($_POST['items'] ?? [] as $dishId => $qty) {
            $dishId = (int) $dishId;
            $qty = (int) $qty;
            if ($qty < 1 || !isset($dishMap[$dishId])) continue;
            $dish = $dishMap[$dishId];
            $price = (float) $dish['price'];
            $subtotal = $price * $qty;
            $total += $subtotal;
            $items[] = [
                'dish_id' => $dishId,
                'quantity' => $qty,
                'unit_price' => $price,
                'subtotal' => $subtotal,
            ];
        }

        $tableId = null;
        $reservationPeople = (int) ($_POST['reservation_people'] ?? 0);
        if ($reservationPeople > 0) {
            $freeTable = Table::findFreeByRestaurantAndCapacity($restaurantId, $reservationPeople);
            if ($freeTable) {
                $tableId = (int) $freeTable['id'];
                Table::updateState((int) $freeTable['id'], 'Reservada');
            }
        }

        if (empty($items) && $reservationPeople < 1) {
            $_SESSION['order_error'] = 'Añade al menos un plato o indica número de personas para reserva.';
            header('Location: /restaurants/' . $restaurantId . '/orders/create');
            exit;
        }

        $orderId = Order::create([
            'user_id' => (int) $user['id'],
            'restaurant_id' => $restaurantId,
            'table_id' => $tableId,
            'status' => 'pendiente',
            'total' => $total,
            'notes' => trim((string) ($_POST['notes'] ?? '')),
            'reservation_date' => !empty($_POST['reservation_date']) ? $_POST['reservation_date'] : null,
            'reservation_time' => !empty($_POST['reservation_time']) ? $_POST['reservation_time'] : null,
            'reservation_people' => $reservationPeople ?: null,
            'items' => $items,
        ]);

        header('Location: /orders');
        exit;
    }

    public function updateStatus(int $id): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            header('Location: /login');
            exit;
        }
        $order = Order::findById($id);
        if (!$order) {
            header('Location: /orders');
            exit;
        }
        $restaurant = Restaurant::findById((int) $order['restaurant_id']);
        if (!$restaurant || (int) $restaurant['user_id'] !== (int) $user['id']) {
            header('Location: /restaurants');
            exit;
        }
        $status = $_POST['status'] ?? '';
        $allowed = ['pendiente', 'confirmado', 'en_preparacion', 'entregado', 'cancelado'];
        if (in_array($status, $allowed, true)) {
            Order::updateStatus($id, $status);
        }
        header('Location: /restaurants/' . $order['restaurant_id'] . '/orders');
        exit;
    }
}
