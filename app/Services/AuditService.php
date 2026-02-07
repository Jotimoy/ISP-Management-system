<?php
namespace App\Services;

class AuditService {
    private $pdo;
    // Accept either a Database instance or a PDO instance
    public function __construct($dbOrPdo) {
        if ($dbOrPdo instanceof \App\Models\Database) {
            $this->pdo = $dbOrPdo->pdo();
        } elseif ($dbOrPdo instanceof \PDO) {
            $this->pdo = $dbOrPdo;
        } else {
            throw new \InvalidArgumentException('AuditService requires Database or PDO');
        }
    }

    public function log($userId, $action, $meta = null) {
        $stmt = $this->pdo->prepare('INSERT INTO audit_logs (user_id, action, ip, meta, created_at) VALUES (:user_id, :action, :ip, :meta, NOW())');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        $stmt->execute([':user_id'=>$userId, ':action'=>$action, ':ip'=>$ip, ':meta'=>is_string($meta)?$meta:json_encode($meta)]);
    }
}
