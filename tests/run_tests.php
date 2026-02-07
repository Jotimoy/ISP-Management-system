<?php
require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/database.php';
use App\Models\Database;

// load TestSuite directly (no composer autoload for Tests namespace)
require_once __DIR__ . '/TestSuite.php';

try {
    $db = Database::getInstance($config);
    $suite = new \Tests\TestSuite($db);
    $suite->run();
    exit(0);
} catch (\Throwable $e) {
    echo "Test run failed: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(2);
}
