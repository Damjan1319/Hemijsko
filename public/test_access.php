<?php
echo "<h1>Test pristupa aplikaciji</h1>";
echo "<p>✓ PHP radi</p>";
echo "<p>✓ Fajl se učitava</p>";

echo "<h2>Test ruta:</h2>";
echo "<ul>";
echo "<li><a href='index.php?r=dashboard'>Dashboard</a></li>";
echo "<li><a href='index.php?r=login'>Login</a></li>";
echo "<li><a href='index.php?r=customers'>Kupci</a></li>";
echo "</ul>";

echo "<h2>Informacije:</h2>";
echo "<pre>";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'N/A') . "\n";
echo "</pre>";

echo "<h2>Pokušaj pristupa:</h2>";
echo "<p>1. <a href='index.php?r=dashboard'>http://localhost/ratarnik/public/index.php?r=dashboard</a></p>";
echo "<p>2. <a href='../index.php?r=dashboard'>http://localhost/ratarnik/index.php?r=dashboard</a></p>";
