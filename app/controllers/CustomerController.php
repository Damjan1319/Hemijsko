<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Installment.php';

final class CustomerController
{
    public static function index(): void
    {
        Auth::requireLogin();
        $q = trim($_GET['q'] ?? '');
        $customers = Customer::search($q ?: null);
        view('customers/index', ['customers' => $customers, 'q' => $q]);
    }

    public static function show(): void
    {
        Auth::requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $customer = Customer::find($id);
        if (!$customer) { http_response_code(404); echo 'Korisnik nije pronađen'; return; }
        $sales = Sale::activeByCustomer($id);
        $installmentsBySale = [];
        foreach ($sales as $sale) {
            $installmentsBySale[$sale['id']] = Installment::forSale((int)$sale['id']);
        }
        view('customers/show', [
            'customer' => $customer,
            'sales' => $sales,
            'installmentsBySale' => $installmentsBySale,
        ]);
    }
} 