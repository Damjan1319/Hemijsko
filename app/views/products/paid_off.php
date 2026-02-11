<h1>Isplaćene prodaje</h1>
<table class="table">
	<thead>
		<tr>
			<th>ID</th>
			<th>Korisnik</th>
			<th>Proizvod</th>
			<th>Ukupno</th>
		</tr>
	</thead>
	<tbody>
	<?php foreach ($rows as $r): ?>
		<tr>
			<td><?= (int)$r['id'] ?></td>
			<td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
			<td><?= e($r['product_name']) ?></td>
			<td><?= number_format((float)$r['total_price'], 2, ',', '.') ?></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table> 