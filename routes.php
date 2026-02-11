<?php

declare(strict_types=1);

require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/DashboardController.php';
require_once __DIR__ . '/app/controllers/SaleController.php';
require_once __DIR__ . '/app/controllers/CustomerController.php';
require_once __DIR__ . '/app/controllers/ProductController.php';
require_once __DIR__ . '/app/controllers/PaymentController.php';
require_once __DIR__ . '/app/controllers/InstallmentController.php';
require_once __DIR__ . '/app/controllers/SeedController.php';
 
 function dispatch(string $route, string $method): void
 {
    switch ($route) {
        case 'login':
            if ($method === 'POST') { AuthController::login(); return; }
            AuthController::form(); return;
        case 'logout':
            AuthController::logout(); return;
        case 'dashboard':
            DashboardController::index(); return;
        case 'sale_new':
            SaleController::form(); return;
        case 'sale_store':
            if ($method === 'POST') { SaleController::store(); return; }
            http_response_code(405); echo 'Method Not Allowed'; return;
        case 'sale_store_for_customer':
            if ($method === 'POST') { SaleController::storeForCustomer(); return; }
            http_response_code(405); echo 'Method Not Allowed'; return;
        case 'customers':
            CustomerController::index(); return;
        case 'customer_show':
            CustomerController::show(); return;
        case 'products':
            ProductController::index(); return;
        case 'paid_off':
            ProductController::paidOff(); return;
        case 'installments_pending':
            InstallmentController::pending(); return;
        case 'payment_store':
            if ($method === 'POST') { PaymentController::store(); return; }
            http_response_code(405); echo 'Method Not Allowed'; return;
        case 'receipt':
            PaymentController::receipt(); return;
        case 'issue_receipt':
            SaleController::issueReceipt(); return;
        case 'payment_receipt':
            PaymentController::paymentReceipt(); return;
        case 'sale_mark_paid':
            if ($method === 'POST') { SaleController::markPaid(); return; }
            http_response_code(405); echo 'Method Not Allowed'; return;
        case 'stats':
            DashboardController::stats(); return;
        case 'seed':
            SeedController::run(); return;
        default:
            http_response_code(404);
            echo 'Stranica nije pronađena';
            return;
    }
 } 