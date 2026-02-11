<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!function_exists('str_ends_with')) {
	function str_ends_with(string $haystack, string $needle): bool
	{
		if ($needle === '') { return true; }
		$needleLen = strlen($needle);
		if ($needleLen > strlen($haystack)) { return false; }
		return substr($haystack, -$needleLen) === $needle;
	}
}

function view(string $template, array $data = []): void
{
	extract($data, EXTR_SKIP);
	$templateFile = VIEW_PATH . '/' . ltrim($template, '/');
	if (!str_ends_with($templateFile, '.php')) {
		$templateFile .= '.php';
	}
	if (!file_exists($templateFile)) {
		http_response_code(500);
		echo 'Nedostaje view: ' . htmlspecialchars($template);
		return;
	}
	include VIEW_PATH . '/partials/header.php';
	include $templateFile;
	include VIEW_PATH . '/partials/footer.php';
}

function e(string $value): string
{
	return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset_url(string $path = ''): string
{
	$script = $_SERVER['SCRIPT_NAME'] ?? '';
	$needsPublicPrefix = (strpos($script, '/public/') === false);
	$prefix = $needsPublicPrefix ? 'public/' : '';
	return base_url($prefix . ltrim($path, '/'));
} 