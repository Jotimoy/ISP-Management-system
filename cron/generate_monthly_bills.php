<?php
// Generate monthly bills (cron)
$config = require __DIR__ . '/../config/database.php';
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
$pdo = new PDO($dsn, $config['user'], $config['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
require_once __DIR__ . '/../vendor/autoload.php';
// Use our Database wrapper to pass into service
use App\Models\Database;
use App\Services\BillingService;

$db = Database::getInstance($config);
$billing = new BillingService($db);
$month = (int)date('n');
$year = (int)date('Y');
echo "Generating bills for {$month}/{$year}\n";
$created = $billing->generateMonthlyBills($month, $year);
echo "Created {$created} bills\n";

