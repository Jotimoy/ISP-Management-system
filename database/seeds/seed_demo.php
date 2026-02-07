<?php
$config = require __DIR__ . '/../../config/database.php';
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
$pdo = new PDO($dsn, $config['user'], $config['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Insert roles
$pdo->exec("INSERT IGNORE INTO roles (name) VALUES ('admin'),('manager'),('technician'),('customer')");

// Create demo admin user if not exists
$email = 'admin@example.com';
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute([':email'=>$email]);
if (!$stmt->fetch()) {
    $pwd = password_hash('admin123', PASSWORD_DEFAULT);
    $roleId = $pdo->query("SELECT id FROM roles WHERE name='admin'")->fetchColumn();
    $ins = $pdo->prepare('INSERT INTO users (name,email,password_hash,role_id,created_at) VALUES (:name,:email,:pwd,:role,NOW())');
    $ins->execute([':name'=>'Admin User',':email'=>$email,':pwd'=>$pwd,':role'=>$roleId]);
    echo "Created demo admin: admin@example.com / admin123\n";
} else {
    echo "Demo admin already exists\n";
}
