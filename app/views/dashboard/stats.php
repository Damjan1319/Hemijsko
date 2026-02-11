<h1>Statistika</h1>
<form method="get" class="card form-grid">
	<input type="hidden" name="r" value="stats">
	<div class="segmented">
		<a class="seg <?= (!isset($mode) || $mode!=='monthly') ? 'active' : '' ?>" href="<?= e(base_url('index.php?r=stats&mode=daily' . (!empty($date)?'&date=' . urlencode($date):''))) ?>">Dnevno</a>
		<a class="seg <?= (isset($mode) && $mode==='monthly') ? 'active' : '' ?>" href="<?= e(base_url('index.php?r=stats&mode=monthly' . (isset($year)?'&year=' . (int)$year:''))) ?>">Mesečno</a>
	</div>
	<?php if (!isset($mode) || $mode !== 'monthly'): ?>
	<label>Dan
		<input type="date" name="date" value="<?= e($date ?? '') ?>">
	</label>
	<?php else: ?>
	<label>Godina
		<input type="number" name="year" min="2000" max="2100" value="<?= e($year ?? date('Y')) ?>">
	</label>
	<?php endif; ?>
	<button class="btn">Prikaži</button>
</form>
<?php if (!empty($summary)): ?>
<div class="card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
	<div><div style="color:#667085">Ukupan dug</div><div style="font-size:20px;font-weight:700;">
		<?= number_format((float)($summary['total_outstanding'] ?? 0), 2, ',', '.') ?> RSD
	</div></div>
	<div><div style="color:#667085">Broj dužnika</div><div style="font-size:20px;font-weight:700;">
		<?= (int)($summary['num_debtors'] ?? 0) ?>
	</div></div>
</div>
<?php endif; ?>
<?php if (!empty($rows)): ?>
	<table class="table">
		<thead>
			<tr>
				<?php if (!isset($mode) || $mode !== 'monthly'): ?>
				<th>Dan</th>
				<?php if (!empty($date)): ?><th>Uplatio</th><?php endif; ?>
				<?php else: ?>
				<th>Mesec</th>
				<?php endif; ?>
				<th>Ukupno</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($rows as $r): ?>
			<tr>
				<?php if (!isset($mode) || $mode !== 'monthly'): ?>
				<td><?= e($r['day']) ?></td>
				<?php if (!empty($date)): ?><td><?= e(($r['payer'] ?? '-') ?: '-') ?></td><?php endif; ?>
				<?php else: ?>
				<td><?= e($r['month']) ?></td>
				<?php endif; ?>
				<td><?= number_format((float)$r['total'], 2, ',', '.') ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
<?php else: ?>
	<p>Nema podataka.</p>
<?php endif; ?>
<?php
require_once __DIR__ . '/../../models/Installment.php';
$overdue = Installment::overdueDebtors();
?>
<h2>Kašnjenja</h2>
<?php if (!empty($overdue)): ?>
	<table class="table">
		<thead><tr><th>Korisnik</th><th>Kasni rata</th><th>Kasni iznos</th><th>Poslednji rok</th></tr></thead>
		<tbody>
		<?php foreach ($overdue as $o): ?>
			<tr>
				<td><?= e($o['first_name'] . ' ' . $o['last_name']) ?></td>
				<td><?= (int)$o['overdue_count'] ?></td>
				<td><?= number_format((float)$o['overdue_amount'], 2, ',', '.') ?> RSD</td>
				<td><?= e($o['last_due']) ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
<?php else: ?>
	<div class="card">Nema korisnika sa kašnjenjem trenutno.</div>
<?php endif; ?> 