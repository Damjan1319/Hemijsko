<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Installment.php';
require_once __DIR__ . '/../models/Sale.php';

final class PaymentController
{
	public static function store(): void
	{
		Auth::requireLogin();
		$saleId = (int)($_POST['sale_id'] ?? 0);
		$amount = (float)($_POST['amount'] ?? 0);
		if ($saleId <= 0 || $amount <= 0) {
			http_response_code(422);
			echo 'Neispravan unos';
			return;
		}
		$alloc = Installment::allocatePayment($saleId, $amount);
		$paymentId = Payment::create($saleId, Auth::user()['id'], $amount);
		Sale::markPaidIfComplete($saleId);

		$action = $_POST['action'] ?? 'record_and_print';
		if ($action === 'record') {
			$sale = Sale::find($saleId);
			header('Location: ' . base_url('index.php?r=customer_show&id=' . (int)$sale['customer_id']));
			return;
		}
		header('Location: ' . base_url('index.php?r=receipt&id=' . $paymentId));
	}

	public static function receipt(): void
	{
		Auth::requireLogin();
		$id = (int)($_GET['id'] ?? 0);
		$payment = Payment::find($id);
		if (!$payment) { http_response_code(404); echo 'Priznanica nije pronađena'; return; }
		view('payments/receipt', ['payment' => $payment]);
	}

	public static function paymentReceipt(): void
	{
		Auth::requireLogin();
		$saleId = (int)($_GET['sale_id'] ?? 0);
		$sale = Sale::find($saleId);
		if (!$sale) { http_response_code(404); echo 'Prodaja nije pronađena'; return; }
		$sale = $sale; // Make available to view
		include VIEW_PATH . '/payments/payment_receipt.php';
	}
} 