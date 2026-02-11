<h1>Kupci</h1>
<form method="get" class="card form-grid">
	<input type="hidden" name="r" value="customers">
	<label>Pretraga (ime, prezime ili JMBG)
		<input type="text" name="q" value="<?= e($q ?? '') ?>" placeholder="npr. Petar ili 123456...">
	</label>
	<button class="btn">Traži</button>
</form>
<?php if (!empty($customers)): ?>
	<table class="table">
		<thead>
			<tr>
				<th>ID</th>
				<th>Ime</th>
				<th>Prezime</th>
				<th>JMBG</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($customers as $c): ?>
			<tr>
				<td><?= (int)$c['id'] ?></td>
				<td><?= e($c['first_name']) ?></td>
				<td><?= e($c['last_name']) ?></td>
				<td><?= e($c['jmbg']) ?></td>
				<td><a class="btn" href="<?= e(base_url('index.php?r=customer_show&id=' . (int)$c['id'])) ?>">Detalji</a></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
<?php else: ?>
	<p>Nema rezultata.</p>
<?php endif; ?> 