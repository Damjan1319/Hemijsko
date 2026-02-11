<?php
require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/Database.php';

$pdo = Database::pdo();
$rows = $pdo->query('SELECT id, username, role, password_hash FROM users')->fetchAll(PDO::FETCH_ASSOC);
if (!$rows) {
	echo "No users found\n";
	exit(0);
}
foreach ($rows as $r) {
	$u = $r['username'];
	$expected = $u === 'vlasnik' ? 'owner123' : ($u === 'prodavac' ? 'seller123' : null);
	$ok = $expected ? (password_verify($expected, $r['password_hash']) ? 'OK' : 'FAIL') : 'N/A';
	echo $r['id'] . "\t" . $u . "\t" . $r['role'] . "\tverify:" . $ok . "\n";
} 