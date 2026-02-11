<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Sale.php';

final class ProductController
{
    public static function index(): void
    {
        Auth::requireLogin();
        $products = Product::all();
        view('products/index', ['products' => $products]);
    }

    public static function paidOff(): void
    {
        Auth::requireLogin();
        $rows = Sale::paidOff();
        view('products/paid_off', ['rows' => $rows]);
    }
} 