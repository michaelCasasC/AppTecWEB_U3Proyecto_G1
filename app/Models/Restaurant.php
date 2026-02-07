<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

class Restaurant
{
    public static function all(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('
            SELECT r.*, u.name as owner_name,
                   (SELECT COUNT(*) FROM `tables` t WHERE t.restaurant_id = r.id) as tables_count,
                   (SELECT COUNT(*) FROM orders o WHERE o.restaurant_id = r.id AND o.status != "cancelado") as orders_count
            FROM restaurants r
            LEFT JOIN users u ON r.user_id = u.id
            ORDER BY r.name
        ');
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT r.*, u.name as owner_name, u.email as owner_email FROM restaurants r LEFT JOIN users u ON r.user_id = u.id WHERE r.id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByUserId(int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM restaurants WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            INSERT INTO restaurants (user_id, name, type, city, address, phone, email, hours, capacity, image_url, description, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $data['user_id'],
            $data['name'],
            $data['type'] ?? null,
            $data['city'],
            $data['address'],
            $data['phone'],
            $data['email'] ?? null,
            $data['hours'] ?? null,
            (int) ($data['capacity'] ?? 0),
            $data['image_url'] ?? null,
            $data['description'] ?? null,
            $data['status'] ?? 'Activo',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            UPDATE restaurants SET name = ?, type = ?, city = ?, address = ?, phone = ?, email = ?, hours = ?, capacity = ?, image_url = ?, description = ?, status = ?
            WHERE id = ?
        ');
        return $stmt->execute([
            $data['name'],
            $data['type'] ?? null,
            $data['city'],
            $data['address'],
            $data['phone'],
            $data['email'] ?? null,
            $data['hours'] ?? null,
            (int) ($data['capacity'] ?? 0),
            $data['image_url'] ?? null,
            $data['description'] ?? null,
            $data['status'] ?? 'Activo',
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM restaurants WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        $pdo = Database::getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM restaurants')->fetchColumn();
    }
}
