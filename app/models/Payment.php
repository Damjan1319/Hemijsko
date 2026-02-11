<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';

final class Payment
{
    public static function create(int $saleId, int $userId, float $amount, ?string $paidOn = null): int
    {
        $stmt = Database::pdo()->prepare('INSERT INTO payments (sale_id, user_id, amount, paid_on) VALUES (?,?,?,?)');
        $stmt->execute([$saleId, $userId, $amount, $paidOn ?: date('Y-m-d')]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT p.*, s.customer_id, s.product_id, s.total_price, c.first_name, c.last_name, pr.name AS product_name, u.full_name AS seller_name FROM payments p JOIN sales s ON p.sale_id=s.id JOIN customers c ON s.customer_id=c.id JOIN products pr ON s.product_id=pr.id JOIN users u ON p.user_id=u.id WHERE p.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function statsByDay(?string $date = null): array
    {
        $pdo = Database::pdo();
        if ($date) {
            $stmt = $pdo->prepare('SELECT p.paid_on AS day, CONCAT(c.first_name, " ", c.last_name) AS payer, SUM(p.amount) AS total FROM payments p JOIN sales s ON p.sale_id = s.id JOIN customers c ON s.customer_id = c.id WHERE p.paid_on = ? GROUP BY p.paid_on, c.id ORDER BY c.last_name, c.first_name');
            $stmt->execute([$date]);
            return $stmt->fetchAll();
        }
        $stmt = $pdo->query('SELECT p.paid_on AS day, SUM(p.amount) AS total FROM payments p GROUP BY p.paid_on ORDER BY p.paid_on DESC LIMIT 30');
        return $stmt->fetchAll();
    }

    public static function statsByMonth(?int $year = null): array
    {
        $pdo = Database::pdo();
        if ($year) {
            $stmt = $pdo->prepare('SELECT CONCAT(YEAR(p.paid_on), "-", LPAD(MONTH(p.paid_on), 2, "0")) AS month, SUM(p.amount) AS total FROM payments p WHERE YEAR(p.paid_on) = ? GROUP BY YEAR(p.paid_on), MONTH(p.paid_on) ORDER BY YEAR(p.paid_on) DESC, MONTH(p.paid_on) DESC');
            $stmt->execute([$year]);
            return $stmt->fetchAll();
        }
        // last 12 months including current
        $stmt = $pdo->query('SELECT CONCAT(YEAR(p.paid_on), "-", LPAD(MONTH(p.paid_on), 2, "0")) AS month, SUM(p.amount) AS total FROM payments p GROUP BY YEAR(p.paid_on), MONTH(p.paid_on) ORDER BY YEAR(p.paid_on) DESC, MONTH(p.paid_on) DESC LIMIT 12');
        return $stmt->fetchAll();
    }
} 