<?php
require __DIR__ . '/../../vendor/autoload.php';
$config = require __DIR__ . '/../../config/database.php';
use App\Models\Database;

$db = Database::getInstance($config);
$pdo = $db->pdo();

try {
    $pdo->beginTransaction();

    // ensure roles exist
    $pdo->exec("INSERT IGNORE INTO roles (name) VALUES ('admin'),('manager'),('technician'),('customer')");

    // helper to create user if missing
    $createIfMissing = function($name, $email, $plainPwd, $roleName, $phone = null, $address = null) use ($pdo) {
        $s = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $s->execute([':email'=>$email]);
        if ($s->fetch()) { return null; }
        $roleId = $pdo->prepare('SELECT id FROM roles WHERE name = :n');
        $roleId->execute([':n'=>$roleName]);
        $rid = $roleId->fetchColumn();
        $hash = password_hash($plainPwd, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (name,email,password_hash,role_id,phone,address,created_at) VALUES (:name,:email,:pw,:role,:phone,:addr,NOW())');
        $ins->execute([':name'=>$name,':email'=>$email,':pw'=>$hash,':role'=>$rid,':phone'=>$phone,':addr'=>$address]);
        return $pdo->lastInsertId();
    };

    // admin (demo seed might have created admin already)
    $a = $createIfMissing('Admin User','admin@example.com','admin123','admin');
    if ($a) echo "Created admin: admin@example.com / admin123\n";

    // manager
    $m = $createIfMissing('Manager User','manager@example.com','manager123','manager','+10000000001','HQ Office');
    if ($m) echo "Created manager: manager@example.com / manager123\n";

    // technician
    $t = $createIfMissing('Tech User','tech@example.com','tech123','technician','+10000000002','Field Team');
    if ($t) echo "Created technician: tech@example.com / tech123\n";

    // customer
    $c = $createIfMissing('Customer User','customer@example.com','customer123','customer','+10000000003','Customer Address');
    if ($c) echo "Created customer: customer@example.com / customer123\n";

    $pdo->commit();
    echo "Sample users seeding complete\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Seeder error: " . $e->getMessage() . "\n";
    exit(1);
}
