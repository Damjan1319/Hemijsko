<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';

final class Sale
{
    public static function generateReceiptNumber(): string
    {
        $pdo = Database::pdo();
        $year = date('Y');
        $stmt = $pdo->prepare('SELECT receipt_number FROM sales WHERE receipt_number LIKE ? ORDER BY id DESC LIMIT 1');
        $stmt->execute([$year . '-%']);
        $last = $stmt->fetch();
        if ($last && preg_match('/^' . $year . '-(\d+)$/', $last['receipt_number'], $m)) {
            $next = (int)$m[1] + 1;
        } else {
            $next = 1;
        }
        return $year . '-' . str_pad((string)$next, 6, '0', STR_PAD_LEFT);
    }

    public static function create(array $data): int
    {
        $receiptNumber = $data['receipt_number'] ?? self::generateReceiptNumber();
        $stmt = Database::pdo()->prepare('INSERT INTO sales (receipt_number, customer_id, product_id, total_price, num_installments, start_date, status, seller_id) VALUES (?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $receiptNumber,
            $data['customer_id'],
            $data['product_id'],
            $data['total_price'],
            $data['num_installments'],
            $data['start_date'],
            'active',
            $data['seller_id'] ?? null,
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT s.*, c.first_name, c.last_name, c.phone, c.jmbg, p.name AS product_name FROM sales s JOIN customers c ON s.customer_id=c.id JOIN products p ON s.product_id=p.id WHERE s.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function markAsPaid(int $saleId): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('UPDATE sales SET is_paid = 1, paid_at = NOW() WHERE id = ?')->execute([$saleId]);
    }

    public static function markPaidIfComplete(int $saleId): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare('SELECT COUNT(*) AS remaining FROM installments WHERE sale_id = ? AND status <> "paid"');
        $stmt->execute([$saleId]);
        $remaining = (int)$stmt->fetch()['remaining'];
        if ($remaining === 0) {
            $pdo->prepare('UPDATE sales SET status = "paid" WHERE id = ?')->execute([$saleId]);
        }
    }

    public static function paidOff(): array
    {
        $stmt = Database::pdo()->query('SELECT s.*, c.first_name, c.last_name, p.name AS product_name FROM sales s JOIN customers c ON s.customer_id=c.id JOIN products p ON s.product_id=p.id WHERE s.status = "paid" ORDER BY s.id DESC LIMIT 100');
        return $stmt->fetchAll();
    }

    public static function activeByCustomer(int $customerId): array
    {
        $stmt = Database::pdo()->prepare('SELECT s.*, p.name AS product_name FROM sales s JOIN products p ON s.product_id=p.id WHERE s.customer_id = ? AND s.status = "active" ORDER BY s.id DESC');
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }
} 