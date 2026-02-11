<?php

declare(strict_types=1);

require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../helpers.php';

final class SeedController
{
    public static function run(): void
    {
        $pdo = Database::pdo();
        $count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count > 0) {
            echo 'Seed nije potreban. Kupci već postoje.';
            return;
        }
        $stmt = $pdo->prepare('INSERT INTO users (username, full_name, role, password_hash) VALUES (?,?,?,?)');
        $stmt->execute(['vlasnik', 'Vlasnik Sistema', 'owner', password_hash('owner123', PASSWORD_DEFAULT)]);
        $stmt->execute(['prodavac', 'Milan Prodavac', 'seller', password_hash('seller123', PASSWORD_DEFAULT)]);
        header('Location: ' . base_url('index.php?r=login'));
    }
} 