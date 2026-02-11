<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/User.php';

final class AuthController
{
    public static function form(): void
    {
        if (Auth::check()) {
            header('Location: ' . base_url());
            return;
        }
        view('auth/login', ['title' => 'Prijava']);
    }

    public static function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!$username || !$password) {
            view('auth/login', ['error' => 'Unesite korisničko ime i lozinku.']);
            return;
        }
        if (!Auth::attempt($username, $password)) {
            view('auth/login', ['error' => 'Neispravni kredencijali.']);
            return;
        }
        header('Location: ' . base_url());
    }

    public static function logout(): void
    {
        Auth::logout();
        header('Location: ' . base_url('index.php?r=login'));
    }
} 