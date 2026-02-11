<h1>Nova prodaja</h1>
<?php if (!empty($error)): ?>
	<div class="alert error"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('index.php?r=sale_store')) ?>" class="card form-grid">
	<fieldset>
		<legend>Korisnik</legend>
		<label>Ime
			<input type="text" name="first_name" required>
		</label>
		<label>Prezime
			<input type="text" name="last_name" required>
		</label>
		<label>Telefon
			<input type="text" name="phone">
		</label>
		<label>JMBG
			<input type="text" name="jmbg" required>
		</label>
	</fieldset>
	<fieldset>
		<legend>Proizvod</legend>
		<label>Naziv
			<input type="text" name="product" required>
		</label>
		<label>Cena
			<input type="number" step="0.01" name="price" required>
		</label>
		<label>Broj rata
			<input type="number" min="1" name="num_installments" value="1" required>
		</label>
		<label>Početni datum
			<input type="date" name="start_date" value="<?= date('Y-m-d') ?>" required>
		</label>
	</fieldset>
	<div class="btn-group">
		<button type="submit" class="btn" name="action" value="save">Sačuvaj</button>
		<button type="submit" class="btn primary" name="action" value="save_and_print">Sačuvaj i štampaj priznanicu</button>
	</div>
</form> 