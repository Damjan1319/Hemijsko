<?php
require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/Database.php';

$pdo = Database::pdo();

$updates = [
	['username' => 'vlasnik', 'password' => 'owner123'],
	['username' => 'prodavac', 'password' => 'seller123'],
];

foreach ($updates as $u) {
	$hash = password_hash($u['password'], PASSWORD_DEFAULT);
	$stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE username = ?');
	$stmt->execute([$hash, $u['username']]);
	echo "Updated {$u['username']}\n";
}

echo "Done.\n"; 