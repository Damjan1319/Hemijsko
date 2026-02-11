<h1>Dobrodošli</h1>
<p>Odaberite akciju iz menija iznad.</p>
<div class="quick-actions">
	<a class="btn" href="<?= e(base_url('index.php?r=sale_new')) ?>">Nova prodaja</a>
	<a class="btn" href="<?= e(base_url('index.php?r=customers')) ?>">Kupci</a>
	<a class="btn" href="<?= e(base_url('index.php?r=installments_pending')) ?>">Zaduženja</a>
	<?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'owner'): ?>
		<a class="btn primary" href="<?= e(base_url('index.php?r=stats')) ?>">Statistika</a>
	<?php endif; ?>
</div>
<?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'owner'): ?>
<?php
require_once __DIR__ . '/../../models/Installment.php';
require_once __DIR__ . '/../../models/Payment.php';
$summary = Installment::summary();
$rows = Payment::statsByMonth(null);
$map = [];
foreach ($rows as $r) { $map[$r['month']] = (float)($r['total'] ?? 0); }
$months = [];
$vals = [];
for ($i = 11; $i >= 0; $i--) {
	$m = date('Y-m', strtotime("-{$i} months"));
	$months[] = $m;
	$vals[] = $map[$m] ?? 0.0;
}
$maxV = max($vals ?: [1]);
$w = 600; $h = 120; $pad = 10; // logical viewBox units
$step = count($vals) > 1 ? ($w - 2*$pad) / (count($vals)-1) : 0;
$points = [];
for ($i=0; $i<count($vals); $i++) {
	$x = $pad + $i*$step;
	$y = $h - $pad - ($maxV>0 ? ($vals[$i]/$maxV)*($h-2*$pad) : 0);
	$points[] = [$x, $y];
}
// area path under the line
$area = '';
if (!empty($points)) {
	$area = 'M ' . $points[0][0] . ' ' . $points[0][1];
	for ($i=1; $i<count($points); $i++) { $area .= ' L ' . $points[$i][0] . ' ' . $points[$i][1]; }
	$area .= ' L ' . $points[count($points)-1][0] . ' ' . ($h - $pad);
	$area .= ' L ' . $points[0][0] . ' ' . ($h - $pad) . ' Z';
}
$currentMonthKey = date('Y-m');
$currentMonthTotal = $map[$currentMonthKey] ?? 0;
?>
<div class="card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
	<div><div style="color:#667085">Ukupan dug</div><div style="font-size:20px;font-weight:700;">
		<?= number_format((float)($summary['total_outstanding'] ?? 0), 2, ',', '.') ?> RSD
	</div></div>
	<div><div style="color:#667085">Broj dužnika</div><div style="font-size:20px;font-weight:700;">
		<?= (int)($summary['num_debtors'] ?? 0) ?>
	</div></div>
	<div><div style="color:#667085">Prihod ovog meseca</div><div style="font-size:20px;font-weight:700;">
		<?= number_format((float)$currentMonthTotal, 2, ',', '.') ?> RSD
	</div></div>
</div>
<div class="card">
	<div style="font-weight:600;color:#475569;margin-bottom:8px">Prihod (poslednjih 12 meseci)</div>
	<svg width="100%" height="140" viewBox="0 0 <?= $w ?> <?= $h ?>" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
		<rect x="0" y="0" width="<?= $w ?>" height="<?= $h ?>" fill="transparent"/>
		<?php if ($area): ?>
			<path d="<?= e($area) ?>" fill="rgba(11,94,215,0.10)" stroke="none" />
		<?php endif; ?>
		<?php if (!empty($points)): ?>
			<polyline points="<?= e(implode(' ', array_map(fn($p)=>$p[0].','.$p[1], $points))) ?>" fill="none" stroke="#0b5ed7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
			<?php foreach ($points as $p): ?>
				<circle cx="<?= $p[0] ?>" cy="<?= $p[1] ?>" r="2" fill="#0b5ed7" />
			<?php endforeach; ?>
		<?php endif; ?>
	</svg>
	<div style="display:grid;grid-template-columns:repeat(12,1fr);gap:4px;margin-top:6px;color:#64748b;font-size:12px">
		<?php foreach ($months as $i => $m): $lbl = date('M', strtotime($m)); ?>
			<div style="text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($lbl) ?></div>
		<?php endforeach; ?>
	</div>
</div>
<?php endif; ?> 