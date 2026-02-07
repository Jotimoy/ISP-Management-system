<?php
namespace App\Controllers\Api;
use App\Models\Database;
use App\Services\AuthMiddleware;

class ManagerApiController {
    private $db;
    public function __construct(Database $db){
        $this->db = $db;
    }

    public function overview(){
        $payload = AuthMiddleware::requireRole($this->db, [1,2]);
        $pdo = $this->db->pdo();
        // KPIs
        $totalCustomers = (int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
        // active/suspended computed from connections table
        $active = (int)$pdo->query("SELECT COUNT(*) FROM connections WHERE status='active'")->fetchColumn();
        $suspended = (int)$pdo->query("SELECT COUNT(*) FROM connections WHERE status!='active'")->fetchColumn();
        $newThisPeriod =  (int)$pdo->query("SELECT COUNT(*) FROM customers WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
        $churn = 0;

        // Revenue
        $collected = (float)$pdo->query("SELECT IFNULL(SUM(amount),0) FROM payments")->fetchColumn();
        $totalDue = (float)$pdo->query("SELECT IFNULL(SUM(amount),0) FROM bills")->fetchColumn();
        $overdue = (float)$pdo->query("SELECT IFNULL(SUM(amount),0) FROM bills WHERE due_date < CURDATE() AND status != 'paid'")->fetchColumn();
        $efficiency = $totalDue ? round(($collected/$totalDue)*100,1) : 0;
        $trend = [42000,43000,44000,45000,46000,47000,48000];

        // Complaints
        $open = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status != 'solved'")->fetchColumn();
        $slaBreaches = 0;
        $avgResolutionMins = 0;

        // Team & pending approvals — return simple arrays from DB or mock
        $team = [];
        try {
            $stmt = $pdo->query("SELECT name, closed_count, aht FROM team_performance LIMIT 10");
            if ($stmt) { $team = $stmt->fetchAll(\PDO::FETCH_ASSOC); }
        } catch(\Throwable $e) {
            $team = [];
        }
        $pending = [];
        try {
            $stmt2 = $pdo->query("SELECT id,type,requester,amount,reason,date FROM approvals ORDER BY date DESC LIMIT 10");
            if ($stmt2) { $pending = $stmt2->fetchAll(\PDO::FETCH_ASSOC); }
        } catch(\Throwable $e) {
            $pending = [];
        }

        header('Content-Type: application/json');
        echo json_encode([
            'ok'=>true,
            'kpis'=>[ 'totalCustomers'=>$totalCustomers,'active'=>$active,'suspended'=>$suspended,'newThisPeriod'=>$newThisPeriod,'churn'=>$churn ],
            'revenue'=>[ 'collected'=>round($collected,2),'totalDue'=>round($totalDue,2),'overdue'=>round($overdue,2),'efficiency'=>$efficiency,'trend'=>$trend ],
            'complaints'=>[ 'open'=>$open,'slaBreaches'=>$slaBreaches,'avgResolutionMins'=>$avgResolutionMins,'escalated'=>0 ],
            'teamPerformance'=>$team,
            'pendingApprovals'=>$pending
        ]);
    }
}

?>
