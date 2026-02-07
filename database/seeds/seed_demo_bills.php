<?php
$config = require __DIR__ . '/../../config/database.php';
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
$pdo = new PDO($dsn, $config['user'], $config['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Create sample package if none
$pdo->exec("INSERT IGNORE INTO packages (id,name,speed_mbps,price,billing_cycle) VALUES (1,'Basic',10,19.99,'monthly'),(2,'Standard',50,39.99,'monthly')");

// Link a demo customer to demo admin user if none exists
$userId = $pdo->query("SELECT id FROM users WHERE email='admin@example.com' LIMIT 1")->fetchColumn();
if ($userId) {
    // create a customer row for admin (for demo) if not exists
    $stmt = $pdo->prepare('SELECT id FROM customers WHERE user_id = :uid LIMIT 1');
    $stmt->execute([':uid'=>$userId]);
    $custId = $stmt->fetchColumn();
    if (!$custId) {
        $ins = $pdo->prepare('INSERT INTO customers (user_id,connection_id,package_id,area_id,address,created_at) VALUES (:uid,:conn,:pkg,NULL,:addr,NOW())');
        $ins->execute([':uid'=>$userId, ':conn'=>'CONN-ADMIN-1', ':pkg'=>1, ':addr'=>'Demo Address']);
        $custId = $pdo->lastInsertId();
        echo "Created demo customer for admin (customer_id={$custId})\n";
    }
    // create a sample bill for last month
    $month = (int)date('n') - 1; $year = (int)date('Y');
    if ($month <= 0) { $month = 12; $year -= 1; }
    $exists = $pdo->prepare('SELECT COUNT(*) FROM bills WHERE customer_id=:cid AND month=:m AND year=:y');
    $exists->execute([':cid'=>$custId, ':m'=>$month, ':y'=>$year]);
    if ($exists->fetchColumn() == 0) {
        $price = $pdo->query('SELECT price FROM packages WHERE id = 1')->fetchColumn() ?: 0.0;
        $due_date = date('Y-m-d', strtotime("{$year}-{$month}-01 +1 month -1 day +10 days"));
        $pdo->prepare('INSERT INTO bills (customer_id,month,year,amount,due_date,status,generated_at) VALUES (:cid,:m,:y,:amt,:due,:status,NOW())')
            ->execute([':cid'=>$custId, ':m'=>$month, ':y'=>$year, ':amt'=>$price, ':due'=>$due_date, ':status'=>'unpaid']);
        echo "Inserted sample bill for customer {$custId} for {$month}/{$year}\n";
    } else {
        echo "Sample bill already exists\n";
    }
}
