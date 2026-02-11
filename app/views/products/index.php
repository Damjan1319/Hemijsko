<h1>Proizvodi</h1>
<table class="table">
	<thead>
		<tr>
			<th>ID</th>
			<th>Naziv</th>
			<th>Cena</th>
		</tr>
	</thead>
	<tbody>
	<?php foreach ($products as $p): ?>
		<tr>
			<td><?= (int)$p['id'] ?></td>
			<td><?= e($p['name']) ?></td>
			<td><?= number_format((float)$p['price'], 2, ',', '.') ?></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table> 