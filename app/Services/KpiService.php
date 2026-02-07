<?php
namespace App\Services;

use App\Models\Database;

class KpiService {
    private $pdo;
    public function __construct(Database $db) {
        $this->pdo = $db->pdo();
    }

    public function getTotalCustomers(): int {
        try { return (int) $this->pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn(); }
        catch (\Exception $e) { return 0; }
    }

    public function getActiveConnections(): int {
        try { return (int) $this->pdo->query("SELECT COUNT(*) FROM connections WHERE status='active'")->fetchColumn(); }
        catch (\Exception $e) { return 0; }
    }

    public function getPackageSales(): array {
        try {
            $stmt = $this->pdo->query('SELECT p.name, COUNT(*) AS sales FROM customers c JOIN packages p ON c.package_id = p.id GROUP BY p.id ORDER BY sales DESC');
            $labels = [];
            $data = [];
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $labels[] = $row['name'];
                $data[] = (int)$row['sales'];
            }
            return ['labels'=>$labels,'data'=>$data];
        } catch (\Exception $e) { return ['labels'=>[],'data'=>[]]; }
    }

    public function getPaidUnpaidCounts(): array {
        try {
            $paid = (int) $this->pdo->query("SELECT COUNT(*) FROM bills WHERE status='paid'")->fetchColumn();
            $unpaid = (int) $this->pdo->query("SELECT COUNT(*) FROM bills WHERE status!='paid'")->fetchColumn();
            return ['paid'=>$paid,'unpaid'=>$unpaid];
        } catch (\Exception $e) { return ['paid'=>0,'unpaid'=>0]; }
    }

    public function getMonthlyRevenue(int $months = 6): array {
        try {
            $stmt = $this->pdo->prepare('SELECT YEAR(paid_at) AS y, MONTH(paid_at) AS m, COALESCE(SUM(amount),0) AS total FROM payments WHERE paid_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH) GROUP BY y,m ORDER BY y,m');
            $stmt->execute([':months'=>$months]);
            $map = [];
            while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $label = $r['y'] . '-' . str_pad($r['m'],2,'0',STR_PAD_LEFT);
                $map[$label] = (float)$r['total'];
            }
            // build continuous labels for last $months months
            $labels = [];
            $data = [];
            for ($i = $months-1; $i >= 0; $i--) {
                $dt = new \DateTime("-{$i} months");
                $label = $dt->format('Y-m');
                $labels[] = $dt->format('M Y');
                $data[] = isset($map[$label]) ? $map[$label] : 0;
            }
            return ['labels'=>$labels,'data'=>$data];
        } catch (\Exception $e) { return ['labels'=>[],'data'=>[]]; }
    }
}
