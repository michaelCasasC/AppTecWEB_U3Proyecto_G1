<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

class Dish
{
    public static function allByRestaurant(int $restaurantId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM dishes WHERE restaurant_id = ? ORDER BY name');
        $stmt->execute([$restaurantId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM dishes WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO dishes (restaurant_id, name, description, price, image_url) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['restaurant_id'],
            $data['name'],
            $data['description'] ?? null,
            $data['price'],
            $data['image_url'] ?? null,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE dishes SET name = ?, description = ?, price = ?, image_url = ? WHERE id = ?');
        return $stmt->execute([
            $data['name'],
            $data['description'] ?? null,
            $data['price'],
            $data['image_url'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM dishes WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
