<h1>Zaduženja (korisnici sa dugom)</h1>
<form method="get" class="card form-grid">
	<input type="hidden" name="r" value="installments_pending">
	<label>Pretraga (ime, prezime ili JMBG)
		<input type="text" name="q" value="<?= e($q ?? '') ?>" placeholder="npr. Petar ili 123456...">
	</label>
	<button class="btn">Traži</button>
</form>
<table class="table">
	<thead>
		<tr>
			<th>Korisnik</th>
			<th>JMBG</th>
			<th>Telefon</th>
			<th>Aktivnih kupovina</th>
			<th>Nerazduženih rata</th>
			<th>Dospelo / Preostalo</th>
			<th></th>
		</tr>
	</thead>
	<tbody>
	<?php foreach ($rows as $r): ?>
		<tr>
			<td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
			<td><?= e($r['jmbg']) ?></td>
			<td><?= e($r['phone']) ?></td>
			<td><?= (int)$r['num_sales'] ?></td>
			<td><?= (int)$r['pending_installments'] ?></td>
			<td><?= number_format((float)$r['outstanding'], 2, ',', '.') ?> RSD</td>
			<td><a class="btn primary" href="<?= e(base_url('index.php?r=customer_show&id=' . (int)$r['id'])) ?>">Detalji</a></td>
		</tr>
	<?php endforeach; ?>
	</tbody>
</table> 