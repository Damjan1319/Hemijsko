<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';

final class Customer
{
    public static function findByJmbg(string $jmbg): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM customers WHERE jmbg = ? LIMIT 1');
        $stmt->execute([$jmbg]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare('INSERT INTO customers (first_name, last_name, phone, jmbg, created_by) VALUES (?,?,?,?,?)');
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['phone'],
            $data['jmbg'],
            $data['created_by'] ?? null,
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function search(?string $q): array
    {
        if (!$q) {
            $stmt = Database::pdo()->query('SELECT * FROM customers ORDER BY id DESC LIMIT 50');
            return $stmt->fetchAll();
        }
        $qLike = '%' . $q . '%';
        $stmt = Database::pdo()->prepare('SELECT * FROM customers WHERE jmbg LIKE ? OR first_name LIKE ? OR last_name LIKE ? ORDER BY id DESC LIMIT 50');
        $stmt->execute([$qLike, $qLike, $qLike]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM customers WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
} 