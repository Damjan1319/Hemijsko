<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Installment.php';

final class SaleController
{
	public static function form(): void
	{
		Auth::requireLogin();
		view('sales/new', []);
	}

	public static function store(): void
	{
		Auth::requireLogin();
		$firstName = trim($_POST['first_name'] ?? '');
		$lastName = trim($_POST['last_name'] ?? '');
		$phone = trim($_POST['phone'] ?? '');
		$jmbg = trim($_POST['jmbg'] ?? '');
		$productName = trim($_POST['product'] ?? '');
		$price = (float)($_POST['price'] ?? 0);
		$numInstallments = (int)($_POST['num_installments'] ?? 1);
		$startDate = trim($_POST['start_date'] ?? date('Y-m-d'));

		if (!$firstName || !$lastName || !$jmbg || !$productName || $price <= 0 || $numInstallments <= 0) {
			view('sales/new', ['error' => 'Popunite sva obavezna polja.']);
			return;
		}

		$pdo = Database::pdo();
		$pdo->beginTransaction();
		try {
			$customer = Customer::findByJmbg($jmbg);
			if (!$customer) {
				$customerId = Customer::create([
					'first_name' => $firstName,
					'last_name' => $lastName,
					'phone' => $phone,
					'jmbg' => $jmbg,
					'created_by' => Auth::user()['id'],
				]);
			} else {
				$customerId = (int)$customer['id'];
			}

			$productId = Product::create($productName, $price);

			$saleId = Sale::create([
				'customer_id' => $customerId,
				'product_id' => $productId,
				'total_price' => $price,
				'num_installments' => $numInstallments,
				'start_date' => $startDate,
				'seller_id' => Auth::user()['id'],
			]);

			Installment::createSchedule($saleId, $startDate, $numInstallments, $price);

			$pdo->commit();
		} catch (Throwable $e) {
			$pdo->rollBack();
			throw $e;
		}

		$action = $_POST['action'] ?? 'save';
		if ($action === 'save_and_print') {
			header('Location: ' . base_url('index.php?r=issue_receipt&id=' . $saleId));
		} else {
			header('Location: ' . base_url('index.php?r=customer_show&id=' . $customerId));
		}
	}

	public static function storeForCustomer(): void
	{
		Auth::requireLogin();
		$customerId = (int)($_POST['customer_id'] ?? 0);
		if ($customerId <= 0 || !Customer::find($customerId)) {
			http_response_code(422);
			echo 'Nepostojeći korisnik.';
			return;
		}
		$names = $_POST['product'] ?? [];
		$prices = $_POST['price'] ?? [];
		$nums = $_POST['num_installments'] ?? [];
		$dates = $_POST['start_date'] ?? [];
		if (!is_array($names)) { $names = [$names]; }
		if (!is_array($prices)) { $prices = [$prices]; }
		if (!is_array($nums)) { $nums = [$nums]; }
		if (!is_array($dates)) { $dates = [$dates]; }

		$pdo = Database::pdo();
		$pdo->beginTransaction();
		try {
			$created = 0;
			for ($i = 0; $i < count($names); $i++) {
				$name = trim($names[$i] ?? '');
				$price = (float)($prices[$i] ?? 0);
				$numInstallments = (int)($nums[$i] ?? 1);
				$startDate = trim($dates[$i] ?? date('Y-m-d'));
				if (!$name || $price <= 0 || $numInstallments <= 0) { continue; }
				$productId = Product::create($name, $price);
				$saleId = Sale::create([
					'customer_id' => $customerId,
					'product_id' => $productId,
					'total_price' => $price,
					'num_installments' => $numInstallments,
					'start_date' => $startDate,
					'seller_id' => Auth::user()['id'],
				]);
				Installment::createSchedule($saleId, $startDate, $numInstallments, $price);
				$created++;
			}
			$pdo->commit();
		} catch (Throwable $e) {
			$pdo->rollBack();
			throw $e;
		}

		if ($created === 0) {
			$sales = Sale::activeByCustomer($customerId);
			$installmentsBySale = [];
			foreach ($sales as $sale) {
				$installmentsBySale[$sale['id']] = Installment::forSale((int)$sale['id']);
			}
			view('customers/show', [
				'customer' => Customer::find($customerId),
				'sales' => $sales,
				'installmentsBySale' => $installmentsBySale,
			]);
			return;
		}
		
		$action = $_POST['action'] ?? 'save';
		if ($action === 'save_and_print') {
			// Redirect to first sale receipt if multiple created
			$sales = Sale::activeByCustomer($customerId);
			if (!empty($sales)) {
				header('Location: ' . base_url('index.php?r=issue_receipt&id=' . (int)$sales[0]['id']));
				return;
			}
		}
		header('Location: ' . base_url('index.php?r=customer_show&id=' . $customerId));
	}

	public static function issueReceipt(): void
	{
		Auth::requireLogin();
		$id = (int)($_GET['id'] ?? 0);
		$sale = Sale::find($id);
		if (!$sale) { http_response_code(404); echo 'Prodaja nije pronađena'; return; }
		$sale = $sale; // Make available to view
		include VIEW_PATH . '/sales/issue_receipt.php';
	}

	public static function markPaid(): void
	{
		Auth::requireLogin();
		$saleId = (int)($_POST['sale_id'] ?? 0);
		if ($saleId <= 0) {
			http_response_code(422);
			echo 'Neispravan unos';
			return;
		}
		$sale = Sale::find($saleId);
		if (!$sale) {
			http_response_code(404);
			echo 'Prodaja nije pronađena';
			return;
		}
		Sale::markAsPaid($saleId);
		$action = $_POST['action'] ?? 'record';
		if ($action === 'record_and_print') {
			header('Location: ' . base_url('index.php?r=payment_receipt&sale_id=' . $saleId));
		} else {
			header('Location: ' . base_url('index.php?r=customer_show&id=' . (int)$sale['customer_id']));
		}
	}
} 