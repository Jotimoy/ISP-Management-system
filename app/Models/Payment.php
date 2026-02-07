<?php
namespace App\Models;

class Payment {
    private $pdo;
    public function __construct(Database $db) { $this->pdo = $db->pdo(); }

    public function create(array $data) {
        $stmt = $this->pdo->prepare('INSERT INTO payments (bill_id, method, amount, paid_at) VALUES (:bill_id, :method, :amount, :paid_at)');
        $ok = $stmt->execute([
            ':bill_id' => $data['bill_id'],
            ':method' => $data['method'],
            ':amount' => $data['amount'],
            ':paid_at' => $data['paid_at']
        ]);
        if ($ok) {
            try {
                $audit = new \App\Services\AuditService($this->pdo);
                $audit->log(null, 'payment.created', ['bill_id'=>$data['bill_id'],'amount'=>$data['amount'],'method'=>$data['method']]);
            } catch (\Throwable $e) { /* ignore */ }
        }
        return $ok;
    }
}
