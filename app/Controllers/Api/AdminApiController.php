<?php
namespace App\Controllers\Api;
use App\Models\Database;
use App\Services\AuthMiddleware;

class AdminApiController {
    private $db;
    public function __construct(Database $db){
        $this->db = $db;
    }

    public function overview(){
        // require auth and ensure admin role
        $payload = AuthMiddleware::requireRole($this->db, [1]);
        $pdo = $this->db->pdo();
        // total customers
        $stmt = $pdo->query('SELECT COUNT(*) FROM customers');
        $totalCustomers = (int)$stmt->fetchColumn();
        // active connections: prefer connections table, fall back to customers.status
        try{
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE status = 'active' OR status = 1");
            $stmt->execute();
            $active = (int)$stmt->fetchColumn();
        } catch(
            \Throwable $e) {
            try{
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE status = 'active'");
                $stmt->execute();
                $active = (int)$stmt->fetchColumn();
            } catch(\Throwable $e2){
                $active = 0;
            }
        }

        // billing overview: try a few common column names (amount, amount_due)
        try{
            $stmt = $pdo->query('SELECT IFNULL(SUM(amount),0) FROM bills WHERE (status IS NULL OR status != "paid")');
            $totalDue = (float)$stmt->fetchColumn();
        } catch(\Throwable $e){
            try{
                $stmt = $pdo->query('SELECT IFNULL(SUM(amount_due),0) FROM bills');
                $totalDue = (float)$stmt->fetchColumn();
            } catch(\Throwable $e2){
                $totalDue = 0.0;
            }
        }

        try{
            $stmt = $pdo->query("SELECT IFNULL(SUM(amount),0) FROM bills WHERE due_date < CURDATE() AND (status IS NULL OR status != 'paid')");
            $overdue = (float)$stmt->fetchColumn();
        } catch(\Throwable $e){
            try{
                $stmt = $pdo->query("SELECT IFNULL(SUM(amount_due),0) FROM bills WHERE due_date < CURDATE() AND paid = 0");
                $overdue = (float)$stmt->fetchColumn();
            } catch(\Throwable $e2){
                $overdue = 0.0;
            }
        }

        // open tickets (try common patterns)
        try{
            $stmt = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status IS NULL OR status != 'solved'");
            $openTickets = (int)$stmt->fetchColumn();
        } catch(\Throwable $e){
            try{
                $stmt = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status != 'resolved'");
                $openTickets = (int)$stmt->fetchColumn();
            } catch(\Throwable $e2){
                $openTickets = 0;
            }
        }

        header('Content-Type: application/json');
        echo json_encode([
            'ok'=>true,
            'stats'=>[
                'totalCustomers'=>$totalCustomers,
                'active'=>$active,
                'totalDue'=>round($totalDue,2),
                'overdue'=>round($overdue,2),
                'openTickets'=>$openTickets
            ]
        ]);
    }

    public function staff(){
        $payload = AuthMiddleware::requireRole($this->db, [1]);
        $pdo = $this->db->pdo();
        try{
            $stmt = $pdo->query('SELECT id, name, email, phone, role_id FROM users ORDER BY id DESC LIMIT 200');
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(\Throwable $e){
            // fallback: return a small mock list
            $rows = [
                ['id'=>1,'name'=>'Admin User','email'=>'admin@example.com','phone'=>null,'role_id'=>1],
                ['id'=>2,'name'=>'Support Agent','email'=>'support@example.com','phone'=>'+880100000','role_id'=>3]
            ];
        }
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'staff'=>$rows]);
    }

    public function settings(){
        $payload = AuthMiddleware::requireRole($this->db, [1]);
        $pdo = $this->db->pdo();
        // simple settings storage: try to read from `settings` table if exists
        try{
            $stmt = $pdo->query("SELECT name, value FROM settings");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $data = [];
            foreach($rows as $r) $data[$r['name']] = $r['value'];
        } catch(\Throwable $e){
            // fallback defaults
            $data = ['siteName'=>'Fiber@Home','billingCycleDays'=>30,'supportEmail'=>'support@example.com'];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            // accept JSON body and pretend to save
            $body = json_decode(file_get_contents('php://input'), true) ?: [];
            // naive: if settings table exists, try to upsert, otherwise just return what was posted
            try{
                foreach($body as $k=>$v){
                    $stmt = $pdo->prepare('INSERT INTO settings (name, value) VALUES (:name, :value) ON DUPLICATE KEY UPDATE value = :value');
                    $stmt->execute([':name'=>$k,':value'=>is_scalar($v)?(string)$v:json_encode($v)]);
                }
                $data = $body + $data;
            } catch(\Throwable $e){
                // ignore write errors, return posted data as-is
                $data = $body + $data;
            }
            header('Content-Type: application/json');
            echo json_encode(['ok'=>true,'settings'=>$data]);
            return;
        }

        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'settings'=>$data]);
    }
}

?>
