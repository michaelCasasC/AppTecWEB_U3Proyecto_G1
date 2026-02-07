<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

class Order
{
    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('
                INSERT INTO orders (user_id, restaurant_id, table_id, status, total, notes, reservation_date, reservation_time, reservation_people)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $data['user_id'],
                $data['restaurant_id'],
                $data['table_id'] ?? null,
                $data['status'] ?? 'pendiente',
                $data['total'] ?? 0,
                $data['notes'] ?? null,
                $data['reservation_date'] ?? null,
                $data['reservation_time'] ?? null,
                $data['reservation_people'] ?? null,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            if (!empty($data['items'])) {
                $detailStmt = $pdo->prepare('INSERT INTO order_details (order_id, dish_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)');
                foreach ($data['items'] as $item) {
                    $subtotal = (float) $item['unit_price'] * (int) $item['quantity'];
                    $detailStmt->execute([
                        $orderId,
                        $item['dish_id'],
                        $item['quantity'],
                        $item['unit_price'],
                        $subtotal,
                    ]);
                }
            }

            $pdo->commit();
            return $orderId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT o.*, r.name as restaurant_name, u.name as user_name
            FROM orders o
            LEFT JOIN restaurants r ON o.restaurant_id = r.id
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function allByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT o.*, r.name as restaurant_name
            FROM orders o
            LEFT JOIN restaurants r ON o.restaurant_id = r.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC
        ');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function allByRestaurant(int $restaurantId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT o.*, u.name as user_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.restaurant_id = ?
            ORDER BY o.created_at DESC
        ');
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    public static function getDetails(int $orderId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT od.*, d.name as dish_name
            FROM order_details od
            LEFT JOIN dishes d ON od.dish_id = d.id
            WHERE od.order_id = ?
        ');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public static function countTodayByRestaurant(int $restaurantId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE restaurant_id = ? AND DATE(created_at) = CURDATE() AND status != "cancelado"');
        $stmt->execute([$restaurantId]);
        return (int) $stmt->fetchColumn();
    }

    /** Clientes únicos que han hecho al menos un pedido en este restaurante */
    public static function countUniqueClientsByRestaurant(int $restaurantId): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT COUNT(DISTINCT user_id) FROM orders WHERE restaurant_id = ? AND status != "cancelado"');
        $stmt->execute([$restaurantId]);
        return (int) $stmt->fetchColumn();
    }

    /** Ingresos del mes actual del restaurante (pedidos no cancelados) */
    public static function getMonthlyIncomeByRestaurant(int $restaurantId): float
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT COALESCE(SUM(total), 0) FROM orders
            WHERE restaurant_id = ? AND status != "cancelado"
            AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())
        ');
        $stmt->execute([$restaurantId]);
        return (float) $stmt->fetchColumn();
    }
}
