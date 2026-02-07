<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Order;
use App\Models\Restaurant;

class AdminController
{
    public function index(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || ($user['role'] ?? '') !== 'restaurante') {
            header('Location: /');
            exit;
        }

        $restaurant = Restaurant::findByUserId((int) $user['id']);
        if (!$restaurant) {
            header('Location: /restaurants/create');
            exit;
        }

        $restaurantId = (int) $restaurant['id'];

        $stats = [
            'clients' => Order::countUniqueClientsByRestaurant($restaurantId),
            'todayOrders' => Order::countTodayByRestaurant($restaurantId),
            'monthlyIncome' => Order::getMonthlyIncomeByRestaurant($restaurantId),
        ];

        $recentOrders = Order::allByRestaurant($restaurantId);
        $recentOrders = array_slice($recentOrders, 0, 10);

        view('admin.index', [
            'user' => $user,
            'restaurant' => $restaurant,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }
}
