<h1>Prijava</h1>
<?php if (!empty($error)): ?>
	<div class="alert error"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('index.php?r=login')) ?>" class="card form-grid">
	<label>Korisničko ime
		<input type="text" name="username" required>
	</label>
	<label>Lozinka
		<input type="password" name="password" required>
	</label>
	<button type="submit" class="btn primary">Prijavi se</button>
</form> 