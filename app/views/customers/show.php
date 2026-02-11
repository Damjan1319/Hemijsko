<h1><?= e($customer['first_name'] . ' ' . $customer['last_name']) ?></h1>
<p>JMBG: <strong><?= e($customer['jmbg']) ?></strong> | Telefon: <strong><?= e($customer['phone']) ?></strong></p>

<section class="card">
	<h3>Dodaj proizvode</h3>
	<form method="post" action="<?= e(base_url('index.php?r=sale_store_for_customer')) ?>" class="form-grid" id="add-products-form">
		<input type="hidden" name="customer_id" value="<?= (int)$customer['id'] ?>">
		<div id="product-rows">
			<div class="product-row">
				<label>Naziv
					<input type="text" name="product[]" required>
				</label>
				<label>Cena
					<input type="number" step="0.01" name="price[]" required>
				</label>
				<label>Broj rata
					<input type="number" min="1" name="num_installments[]" value="1" required>
				</label>
				<label>Početni datum
					<input type="date" name="start_date[]" value="<?= date('Y-m-d') ?>" required>
				</label>
			</div>
		</div>
		<div>
			<button type="button" class="btn" id="add-row-btn">+ Dodaj još proizvod</button>
			<button type="submit" class="btn" name="action" value="save">Sačuvaj</button>
			<button type="submit" class="btn primary" name="action" value="save_and_print">Sačuvaj i štampaj priznanicu</button>
		</div>
	</form>
</section>

<?php if (!empty($sales)): ?>
	<?php foreach ($sales as $s): ?>
		<section class="card">
			<?php
			$remainingCount = 0;
			$outstandingAmount = 0.0;
			foreach ($installmentsBySale[$s['id']] as $it) {
				if ($it['status'] !== 'paid') {
					$remainingCount++;
					$outstandingAmount += ((float)$it['amount'] - (float)$it['amount_paid']);
				}
			}
			?>
			<h3>
				Proizvod: <?= e($s['product_name']) ?>
				<?php if (!empty($s['receipt_number'])): ?>
					— Broj priznanice: <strong><?= e($s['receipt_number']) ?></strong>
					<a href="<?= e(base_url('index.php?r=issue_receipt&id=' . (int)$s['id'])) ?>" target="_blank" style="margin-left: 10px; font-size: 12px; color: #0066cc;">[Prikazi priznanicu]</a>
				<?php endif; ?>
				— Preostale rate: <span class="badge status-pending"><?= (int)$remainingCount ?></span>
				— Preostalo: <?= number_format((float)$outstandingAmount, 2, ',', '.') ?> RSD
				<?php if (!empty($s['is_paid']) && (int)$s['is_paid']): ?>
					— <span class="badge status-paid">PLAĆENO</span>
				<?php endif; ?>
			</h3>
			<?php if (empty($s['is_paid']) || !(int)$s['is_paid']): ?>
				<form method="post" action="<?= e(base_url('index.php?r=sale_mark_paid')) ?>" class="inline-form" style="margin-bottom: 1rem;">
					<input type="hidden" name="sale_id" value="<?= (int)$s['id'] ?>">
					<div class="btn-group">
						<button class="btn" name="action" value="record" title="Označi da je platio">Označi kao plaćeno</button>
						<button class="btn primary" name="action" value="record_and_print" title="Označi kao plaćeno i štampaj priznanicu">Označi kao plaćeno i štampaj</button>
					</div>
				</form>
			<?php endif; ?>
			<form method="post" action="<?= e(base_url('index.php?r=payment_store')) ?>" class="inline-form">
				<input type="hidden" name="sale_id" value="<?= (int)$s['id'] ?>">
				<label>Iznos uplate
					<input type="number" step="0.01" min="0.01" name="amount" required>
				</label>
				<div class="btn-group">
					<button class="btn" name="action" value="record" title="Samo evidentiraj uplatu">Evidentiraj</button>
					<button class="btn primary" name="action" value="record_and_print" title="Evidentiraj i otvori stranicu priznanice">Štampaj priznanicu</button>
				</div>
			</form>
			<table class="table small">
				<thead>
					<tr>
						<th>#</th>
						<th>Rok</th>
						<th>Iznos</th>
						<th>Uplaćeno</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($installmentsBySale[$s['id']] as $i): ?>
					<tr>
						<td><?= (int)$i['installment_no'] ?></td>
						<td><?= e($i['due_date']) ?></td>
						<td><?= number_format((float)$i['amount'], 2, ',', '.') ?></td>
						<td><?= number_format((float)$i['amount_paid'], 2, ',', '.') ?></td>
						<td><span class="badge status-<?= e($i['status']) ?>"><?= e($i['status']) ?></span></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</section>
	<?php endforeach; ?>
<?php else: ?>
	<p>Nema aktivnih zaduženja.</p>
<?php endif; ?>

<script>
(function(){
	var btn = document.getElementById('add-row-btn');
	if (!btn) return;
	btn.addEventListener('click', function(){
		var container = document.getElementById('product-rows');
		var tpl = document.createElement('div');
		tpl.className = 'product-row';
		tpl.innerHTML = '\n\t\t\t\t<label>Naziv\n\t\t\t\t\t<input type="text" name="product[]" required>\n\t\t\t\t</label>\n\t\t\t\t<label>Cena\n\t\t\t\t\t<input type="number" step="0.01" name="price[]" required>\n\t\t\t\t</label>\n\t\t\t\t<label>Broj rata\n\t\t\t\t\t<input type="number" min="1" name="num_installments[]" value="1" required>\n\t\t\t\t</label>\n\t\t\t\t<label>Početni datum\n\t\t\t\t\t<input type="date" name="start_date[]" value="<?= date('Y-m-d') ?>" required>\n\t\t\t\t</label>';
		container.appendChild(tpl);
	});
})();
</script> 