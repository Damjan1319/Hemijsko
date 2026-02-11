<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Installment.php';

final class InstallmentController
{
	public static function pending(): void
	{
		Auth::requireLogin();
		$q = trim($_GET['q'] ?? '');
		$rows = Installment::debtors($q ?: null);
		view('installments/pending', ['rows' => $rows, 'q' => $q]);
	}
} 