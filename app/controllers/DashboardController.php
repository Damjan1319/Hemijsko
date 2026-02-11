<?php

declare(strict_types=1);

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Installment.php';

final class DashboardController
{
	public static function index(): void
	{
		Auth::requireLogin();
		view('dashboard/index', ['title' => 'Kontrolna tabla']);
	}

	public static function stats(): void
	{
		Auth::requireRole('owner');
		$mode = $_GET['mode'] ?? 'daily';
		if ($mode === 'monthly') {
			$year = isset($_GET['year']) ? (int)$_GET['year'] : null;
			$rows = Payment::statsByMonth($year ?: null);
			$summary = Installment::summary();
			view('dashboard/stats', ['rows' => $rows, 'mode' => 'monthly', 'year' => $year, 'summary' => $summary]);
			return;
		}
		$date = $_GET['date'] ?? null;
		$rows = Payment::statsByDay($date ?: null);
		$summary = Installment::summary();
		view('dashboard/stats', ['rows' => $rows, 'date' => $date, 'mode' => 'daily', 'summary' => $summary]);
	}
} 