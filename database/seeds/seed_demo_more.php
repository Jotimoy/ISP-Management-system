<?php
require __DIR__ . '/../../vendor/autoload.php';
$config = require __DIR__ . '/../../config/database.php';
use App\Models\Database;

// initialize DB
$db = Database::getInstance($config);
$pdo = $db->pdo();

try {
    $pdo->beginTransaction();
    // packages (schema: name, speed_mbps, price, billing_cycle)
    $packages = [
        ['name'=>'Basic 20Mbps','speed'=>20,'price'=>25.00,'cycle'=>'monthly'],
        ['name'=>'Pro 50Mbps','speed'=>50,'price'=>45.00,'cycle'=>'monthly'],
        ['name'=>'Ultra 100Mbps','speed'=>100,'price'=>75.00,'cycle'=>'monthly']
    ];
    $stmt = $pdo->prepare('INSERT INTO packages (name,speed_mbps,price,billing_cycle) VALUES (:n,:s,:p,:c)');
    foreach ($packages as $p) { $stmt->execute([':n'=>$p['name'],':s'=>$p['speed'],':p'=>$p['price'],':c'=>$p['cycle']]); }

    // customers
    $custStmt = $pdo->prepare('INSERT INTO customers (user_id,address) VALUES (:uid,:addr)');
    // create user accounts for demo customers (users schema has password_hash)
    $userStmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role_id,created_at) VALUES (:n,:e,:pw,:r,NOW())');
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $userStmt->execute([':n'=>'Alice Demo',':e'=>'alice@example.com',':pw'=>$hash,':r'=>2]); $aliceId = $pdo->lastInsertId();
    $custStmt->execute([':uid'=>$aliceId,':addr'=>'12 Demo St']); $aliceCustId = $pdo->lastInsertId();

    $userStmt->execute([':n'=>'Bob Demo',':e'=>'bob@example.com',':pw'=>$hash,':r'=>2]); $bobId = $pdo->lastInsertId();
    $custStmt->execute([':uid'=>$bobId,':addr'=>'34 Sample Ave']); $bobCustId = $pdo->lastInsertId();

    // bills for Alice and Bob (schema: customer_id, month, year, amount, due_date, status, generated_at)
    $billStmt = $pdo->prepare('INSERT INTO bills (customer_id,month,year,amount,due_date,status,generated_at) VALUES (:cid,:month,:year,:amt,:due,:st,:gen)');
    $now = date('Y-m-d H:i:s');
    $billStmt->execute([':cid'=>$aliceCustId,':month'=>1,':year'=>2026,':amt'=>25.00,':due'=>'2026-02-15',':st'=>'unpaid',':gen'=>$now]);
    $billStmt->execute([':cid'=>$bobCustId,':month'=>1,':year'=>2026,':amt'=>45.00,':due'=>'2026-02-15',':st'=>'paid',':gen'=>$now]);

    // payments (payments table: bill_id, method, amount, paid_at)
    $payStmt = $pdo->prepare('INSERT INTO payments (bill_id,method,amount,paid_at) VALUES (:bid,:m,:amt,:paid)');
    // assume second bill is id = lastInsertId of previous statement sequence; query last bill id for bob
    $lastBillStmt = $pdo->prepare('SELECT id FROM bills WHERE customer_id = :cid ORDER BY id DESC LIMIT 1');
    $lastBillStmt->execute([':cid'=>$bobCustId]);
    $bobBillId = $lastBillStmt->fetchColumn();
    $payStmt->execute([':bid'=>$bobBillId,':m'=>'card',':amt'=>45.00,':paid'=>$now]);

    // tickets
    $tstmt = $pdo->prepare('INSERT INTO tickets (customer_id,type,description,status,created_at) VALUES (:cid,:t,:d,:s,:c)');
    $tstmt->execute([':cid'=>$aliceCustId,':t'=>'issue',':d'=>'Experiencing intermittent slowness',':s'=>'open',':c'=>$now]);

    $pdo->commit();
    echo "Demo seed completed\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Seeder error: " . $e->getMessage() . "\n";
}
