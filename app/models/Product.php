<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';

final class Product
{
    public static function create(string $name, float $price): int
    {
        $stmt = Database::pdo()->prepare('INSERT INTO products (name, price) VALUES (?, ?)');
        $stmt->execute([$name, $price]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function all(): array
    {
        $stmt = Database::pdo()->query('SELECT * FROM products ORDER BY id DESC LIMIT 100');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
} 