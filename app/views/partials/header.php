<?php
$user = $_SESSION['user'] ?? null;
?><!doctype html>
<html lang="sr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? APP_NAME) ?></title>
	<link rel="stylesheet" href="<?= e(asset_url('styles.css')) ?>">
</head>
<body>
	<header class="topbar">
		<div class="container">
			<div class="brand"><span class="logo">R</span><span>Ratarnik</span></div>
			<input type="checkbox" id="nav-toggle" class="nav-toggle">
			<label class="hamburger" for="nav-toggle" aria-label="Meni"></label>
			<nav class="nav">
				<a href="<?= e(base_url()) ?>">Početna</a>
				<?php if ($user): ?>
					<a href="<?= e(base_url('index.php?r=sale_new')) ?>">Nova prodaja</a>
					<a href="<?= e(base_url('index.php?r=customers')) ?>">Kupci</a>
					<a href="<?= e(base_url('index.php?r=products')) ?>">Proizvodi</a>
					<a href="<?= e(base_url('index.php?r=installments_pending')) ?>">Zaduženja</a>
					<a href="<?= e(base_url('index.php?r=paid_off')) ?>">Isplate</a>
					<?php if ($user['role'] === 'owner'): ?>
						<a href="<?= e(base_url('index.php?r=stats')) ?>">Statistika</a>
					<?php endif; ?>
					<a href="<?= e(base_url('index.php?r=logout')) ?>">Odjava (<?= e($user['full_name']) ?>)</a>
				<?php else: ?>
					<a href="<?= e(base_url('index.php?r=login')) ?>">Prijava</a>
				<?php endif; ?>
			</nav>
		</div>
	</header>
	<main class="container"> 