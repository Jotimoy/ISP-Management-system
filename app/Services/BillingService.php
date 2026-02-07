<?php
namespace App\Services;

use App\Models\Database;

class BillingService {
    private $pdo;
    private $db;
    public function __construct(Database $db) { $this->db = $db; $this->pdo = $db->pdo(); }

    /**
     * Generate bills for a given month/year. If a bill already exists for customer+month+year, skip.
     * Returns number of bills created.
     */
    public function generateMonthlyBills(int $month, int $year): int {
        $count = 0;
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->query('SELECT c.id AS customer_id, c.package_id, p.price FROM customers c LEFT JOIN packages p ON c.package_id = p.id');
            $customers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $ins = $this->pdo->prepare('INSERT INTO bills (customer_id, month, year, amount, due_date, status, generated_at) VALUES (:cid,:month,:year,:amount,:due_date,:status,NOW())');
            foreach ($customers as $c) {
                if (empty($c['customer_id'])) continue;
                // skip if bill exists
                $q = $this->pdo->prepare('SELECT COUNT(*) FROM bills WHERE customer_id = :cid AND month = :month AND year = :year');
                $q->execute([':cid'=>$c['customer_id'], ':month'=>$month, ':year'=>$year]);
                if ($q->fetchColumn() > 0) continue;
                $amount = $c['price'] ?? 0.00;
                // due date: 10 days after month end
                $due_date = date('Y-m-d', strtotime("{$year}-{$month}-01 +1 month -1 day +10 days"));
                $ins->execute([':cid'=>$c['customer_id'], ':month'=>$month, ':year'=>$year, ':amount'=>$amount, ':due_date'=>$due_date, ':status'=>'unpaid']);
                $count++;
            }
            // audit: bills generated
            if ($count > 0) {
                try {
                    $audit = new \App\Services\AuditService($this->pdo);
                    $audit->log(null, 'bills.generated', ['month'=>$month,'year'=>$year,'count'=>$count]);
                } catch (\Throwable $e) { /* ignore */ }
            }
            $this->pdo->commit();
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        return $count;
    }
}
