<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../Database.php';
require_once __DIR__ . '/../../helpers.php';
$sale = $sale ?? [];
$pdo = Database::pdo();
$stmt = $pdo->prepare('SELECT SUM(amount_paid) AS total_paid FROM installments WHERE sale_id = ?');
$stmt->execute([(int)$sale['id']]);
$totalPaid = (float)($stmt->fetch()['total_paid'] ?? 0);
?>
<!DOCTYPE html>
<html lang="sr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Priznanica za plaćanje - <?= e($sale['receipt_number'] ?? 'N/A') ?></title>
	<style>
		@media print {
			body { margin: 0; padding: 10px; }
			.no-print { display: none; }
			@page { size: 80mm auto; margin: 0; }
		}
		body {
			font-family: 'Courier New', monospace;
			max-width: 80mm;
			margin: 20px auto;
			padding: 10px;
			font-size: 12px;
			line-height: 1.4;
		}
		.header {
			text-align: center;
			border-bottom: 2px dashed #000;
			padding-bottom: 10px;
			margin-bottom: 10px;
		}
		.header h1 {
			margin: 0;
			font-size: 16px;
			font-weight: bold;
		}
		.info {
			margin: 8px 0;
		}
		.info strong {
			display: inline-block;
			min-width: 120px;
		}
		.divider {
			border-top: 1px dashed #000;
			margin: 10px 0;
		}
		.footer {
			text-align: center;
			border-top: 2px dashed #000;
			padding-top: 10px;
			margin-top: 10px;
			font-size: 10px;
		}
		.items {
			margin: 10px 0;
		}
		.item {
			margin: 5px 0;
			padding: 5px 0;
			border-bottom: 1px dotted #ccc;
		}
		.paid-badge {
			background: #000;
			color: #fff;
			padding: 3px 8px;
			font-weight: bold;
			display: inline-block;
			margin-left: 10px;
		}
	</style>
</head>
<body>
	<div class="header">
		<h1>HEMIJSKO ČIŠĆENJE</h1>
		<p style="margin: 5px 0;">PRIZNANICA ZA PLAĆANJE</p>
	</div>

	<div class="info">
		<strong>Broj priznanice:</strong> <?= e($sale['receipt_number'] ?? 'N/A') ?>
	</div>
	<div class="info">
		<strong>Datum plaćanja:</strong> <?= e($sale['paid_at'] ? date('d.m.Y', strtotime($sale['paid_at'])) : date('d.m.Y')) ?>
	</div>
	<div class="info">
		<strong>Vreme:</strong> <?= e($sale['paid_at'] ? date('H:i', strtotime($sale['paid_at'])) : date('H:i')) ?>
	</div>

	<div class="divider"></div>

	<div class="info">
		<strong>Kupac:</strong> <?= e(($sale['first_name'] ?? '') . ' ' . ($sale['last_name'] ?? '')) ?>
	</div>
	<?php if (!empty($sale['phone'])): ?>
		<div class="info">
			<strong>Telefon:</strong> <?= e($sale['phone']) ?>
		</div>
	<?php endif; ?>
	<?php if (!empty($sale['jmbg'])): ?>
		<div class="info">
			<strong>JMBG:</strong> <?= e($sale['jmbg']) ?>
		</div>
	<?php endif; ?>

	<div class="divider"></div>

	<div class="items">
		<div class="item">
			<div><strong>Stvar:</strong> <?= e($sale['product_name'] ?? 'N/A') ?></div>
			<div style="text-align: right;"><strong>Cena:</strong> <?= number_format((float)($sale['total_price'] ?? 0), 2, ',', '.') ?> RSD</div>
		</div>
	</div>

	<div class="divider"></div>

	<div class="info">
		<strong>Ukupno za plaćanje:</strong> <?= number_format((float)($sale['total_price'] ?? 0), 2, ',', '.') ?> RSD
	</div>
	<div class="info">
		<strong>Uplaćeno:</strong> <?= number_format($totalPaid, 2, ',', '.') ?> RSD
	</div>
	<div class="info" style="text-align: right; font-size: 14px; font-weight: bold;">
		<span class="paid-badge">PLAĆENO</span>
	</div>

	<div class="divider"></div>

	<div class="footer">
		<p>Hvala na poverenju!</p>
		<p>Dođite ponovo!</p>
		<p style="margin-top: 10px;"><?= e(date('d.m.Y H:i')) ?></p>
	</div>

	<div class="no-print" style="margin-top: 20px; text-align: center;">
		<button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; cursor: pointer;">Štampaj</button>
		<a href="<?= e(base_url('index.php?r=customer_show&id=' . (int)($sale['customer_id'] ?? 0))) ?>" style="display: inline-block; margin-left: 10px; padding: 10px 20px; background: #ccc; color: #000; text-decoration: none;">Nazad</a>
	</div>
</body>
</html>
