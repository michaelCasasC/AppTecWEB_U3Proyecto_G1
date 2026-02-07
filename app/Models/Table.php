<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

class Table
{
    public static function allByRestaurant(int $restaurantId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM `tables` WHERE restaurant_id = ? ORDER BY number');
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM `tables` WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findFreeByRestaurantAndCapacity(int $restaurantId, int $capacity): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM `tables` WHERE restaurant_id = ? AND state = "Libre" AND capacity >= ? ORDER BY capacity ASC LIMIT 1');
        $stmt->execute([$restaurantId, $capacity]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO `tables` (restaurant_id, number, capacity, state) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $data['restaurant_id'],
            $data['number'],
            $data['capacity'] ?? 4,
            $data['state'] ?? 'Libre',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateState(int $id, string $state): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE `tables` SET state = ? WHERE id = ?');
        return $stmt->execute([$state, $id]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM `tables` WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
