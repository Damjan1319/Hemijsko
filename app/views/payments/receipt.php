<?php
$total = (float)$payment['total_price'];
$pdo = Database::pdo();
$stmt = $pdo->prepare('SELECT COUNT(*) AS total_i, SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) AS paid_i, SUM(amount) AS sum_amount, SUM(amount_paid) AS sum_paid FROM installments WHERE sale_id = ?');
$stmt->execute([(int)$payment['sale_id']]);
$agg = $stmt->fetch();
$paidCount = (int)$agg['paid_i'];
$totalCount = (int)$agg['total_i'];
$sumPaid = (float)$agg['sum_paid'];
$remaining = max(0, $total - $sumPaid);
?>
<h1>Priznanica</h1>
<div class="card">
	<p><strong>Prodavac:</strong> <?= e($payment['seller_name']) ?></p>
	<p><strong>Kupac:</strong> <?= e($payment['first_name'] . ' ' . $payment['last_name']) ?></p>
	<p><strong>Proizvod:</strong> <?= e($payment['product_name']) ?></p>
	<p><strong>Ukupno za plaćanje:</strong> <?= number_format($total, 2, ',', '.') ?> RSD</p>
	<p><strong>Ova uplata:</strong> <?= number_format((float)$payment['amount'], 2, ',', '.') ?> RSD (<?= e($payment['paid_on']) ?>)</p>
	<p><strong>Izmirene rate:</strong> <?= $paidCount ?> / <?= $totalCount ?></p>
	<p><strong>Do sada uplaćeno:</strong> <?= number_format($sumPaid, 2, ',', '.') ?> RSD</p>
	<p><strong>Preostalo:</strong> <?= number_format($remaining, 2, ',', '.') ?> RSD</p>
</div>
<button class="btn" onclick="window.print()">Štampaj</button> 