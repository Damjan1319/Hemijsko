<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';

final class Installment
{
	public static function createSchedule(int $saleId, string $startDate, int $num, float $total): void
	{
		$pdo = Database::pdo();
		$base = floor(($total / $num) * 100) / 100; // two decimals
		$amounts = array_fill(0, $num, $base);
		$sum = array_sum($amounts);
		$amounts[$num - 1] += round($total - $sum, 2); // fix rounding on last

		$start = new DateTimeImmutable($startDate);
		$day = (int)$start->format('d');
		for ($i = 0; $i < $num; $i++) {
			$due = $start->modify("+{$i} month");
			$desiredDay = $day;
			$lastDay = (int)$due->format('t');
			if ($desiredDay > $lastDay) {
				$desiredDay = $lastDay;
			}
			$due = $due->setDate((int)$due->format('Y'), (int)$due->format('m'), $desiredDay);
			$stmt = $pdo->prepare('INSERT INTO installments (sale_id, installment_no, due_date, amount, amount_paid, status) VALUES (?,?,?,?,?,?)');
			$stmt->execute([$saleId, $i + 1, $due->format('Y-m-d'), $amounts[$i], 0, 'pending']);
		}
	}

	public static function forSale(int $saleId): array
	{
		$stmt = Database::pdo()->prepare('SELECT * FROM installments WHERE sale_id = ? ORDER BY installment_no ASC');
		$stmt->execute([$saleId]);
		return $stmt->fetchAll();
	}

	public static function pendingAll(): array
	{
		$stmt = Database::pdo()->query('SELECT i.*, c.first_name, c.last_name, p.name AS product_name FROM installments i JOIN sales s ON i.sale_id=s.id JOIN customers c ON s.customer_id=c.id JOIN products p ON s.product_id=p.id WHERE i.status <> "paid" ORDER BY i.due_date ASC LIMIT 200');
		return $stmt->fetchAll();
	}

	public static function debtors(?string $q = null): array
	{
		$base = 'SELECT c.id, c.first_name, c.last_name, c.jmbg, c.phone,
				COUNT(DISTINCT s.id) AS num_sales,
				SUM(CASE WHEN i.status <> "paid" THEN 1 ELSE 0 END) AS pending_installments,
				COALESCE(SUM(i.amount - i.amount_paid), 0) AS outstanding
			FROM customers c
			JOIN sales s ON s.customer_id = c.id AND s.status = "active"
			JOIN installments i ON i.sale_id = s.id';
		$params = [];
		if ($q !== null && $q !== '') {
			$base .= ' WHERE (c.jmbg LIKE ? OR c.first_name LIKE ? OR c.last_name LIKE ?)';
			$like = '%' . $q . '%';
			$params = [$like, $like, $like];
		}
		$base .= ' GROUP BY c.id, c.first_name, c.last_name, c.jmbg, c.phone
			HAVING outstanding > 0
			ORDER BY outstanding DESC, c.last_name ASC, c.first_name ASC
			LIMIT 200';
		if ($params) {
			$stmt = Database::pdo()->prepare($base);
			$stmt->execute($params);
			return $stmt->fetchAll();
		}
		$stmt = Database::pdo()->query($base);
		return $stmt->fetchAll();
	}

	public static function summary(): array
	{
		$pdo = Database::pdo();
		// total outstanding across all active sales
		$total = (float)$pdo->query('SELECT COALESCE(SUM(i.amount - i.amount_paid),0) AS total_outstanding FROM installments i JOIN sales s ON i.sale_id = s.id WHERE s.status = "active"')->fetchColumn();
		// number of unique debtors
		$count = (int)$pdo->query('SELECT COUNT(DISTINCT s.customer_id) FROM installments i JOIN sales s ON i.sale_id = s.id WHERE s.status = "active" AND (i.amount - i.amount_paid) > 0')->fetchColumn();
		return ['total_outstanding' => $total, 'num_debtors' => $count];
	}

	public static function overdueDebtors(): array
	{
		$sql = 'SELECT c.id, c.first_name, c.last_name,
				COUNT(*) AS overdue_count,
				COALESCE(SUM(i.amount - i.amount_paid), 0) AS overdue_amount,
				MAX(i.due_date) AS last_due
			FROM installments i
			JOIN sales s ON i.sale_id = s.id
			JOIN customers c ON s.customer_id = c.id
			WHERE s.status = "active" AND i.status <> "paid" AND i.due_date < CURDATE()
			GROUP BY c.id, c.first_name, c.last_name
			HAVING overdue_amount > 0
			ORDER BY overdue_amount DESC, overdue_count DESC
			LIMIT 100';
		return Database::pdo()->query($sql)->fetchAll();
	}

	public static function allocatePayment(int $saleId, float $amount): array
	{
		$pdo = Database::pdo();
		$pdo->beginTransaction();
		try {
			$stmt = $pdo->prepare('SELECT * FROM installments WHERE sale_id = ? AND status <> "paid" ORDER BY installment_no ASC FOR UPDATE');
			$stmt->execute([$saleId]);
			$rows = $stmt->fetchAll();
			$remaining = $amount;
			$paidCount = 0;
			foreach ($rows as $row) {
				if ($remaining <= 0) { break; }
				$due = (float)$row['amount'];
				$paid = (float)$row['amount_paid'];
				$left = $due - $paid;
				if ($left <= 0) { continue; }
				$toPay = min($left, $remaining);
				$newPaid = round($paid + $toPay, 2);
				$status = ($newPaid >= $due - 0.001) ? 'paid' : 'partial';
				if ($status === 'paid') { $paidCount++; }
				$pdo->prepare('UPDATE installments SET amount_paid = ?, status = ?, paid_at = CASE WHEN ? >= amount THEN NOW() ELSE paid_at END WHERE id = ?')
					->execute([$newPaid, $status, $newPaid, $row['id']]);
				$remaining = round($remaining - $toPay, 2);
			}
			$pdo->commit();
			return ['paid_count' => $paidCount, 'leftover' => $remaining];
		} catch (Throwable $e) {
			$pdo->rollBack();
			throw $e;
		}
	}
} 