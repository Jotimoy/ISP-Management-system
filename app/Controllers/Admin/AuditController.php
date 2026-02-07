<?php
namespace App\Controllers\Admin;

use App\Models\Database;

class AuditController {
    private $db;
    public function __construct(Database $db) { $this->db = $db; }

    public function index() {
        \App\Services\Auth::requirePermission($this->db, 'view_audit_logs');
        $pdo = $this->db->pdo();
        $q = $_GET['q'] ?? null;
        $action = $_GET['action'] ?? null;
        $user = $_GET['user'] ?? null;
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;

        $where = '1=1';
        $params = [];
        if ($q) { $where .= ' AND (meta LIKE :q OR action LIKE :q)'; $params[':q'] = '%'.$q.'%'; }
        if ($action) { $where .= ' AND action = :action'; $params[':action'] = $action; }
        if ($user) {
            // try match by email
            $stmtu = $pdo->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
            $stmtu->execute([':e'=>$user]);
            $uid = $stmtu->fetchColumn();
            if ($uid) { $where .= ' AND user_id = :uid'; $params[':uid'] = $uid; }
        }
        if ($from) { $where .= ' AND created_at >= :from'; $params[':from'] = $from . ' 00:00:00'; }
        if ($to) { $where .= ' AND created_at <= :to'; $params[':to'] = $to . ' 23:59:59'; }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 50; $offset = ($page-1)*$limit;

        $countSql = "SELECT COUNT(*) FROM audit_logs WHERE $where";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT * FROM audit_logs WHERE $where ORDER BY created_at DESC LIMIT $offset,$limit";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $logs = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        include __DIR__ . '/../../Views/admin/audit/index.php';
    }

    public function export() {
        \App\Services\Auth::requirePermission($this->db, 'view_audit_logs');
        $pdo = $this->db->pdo();
        $q = $_GET['q'] ?? null;
        $action = $_GET['action'] ?? null;
        $user = $_GET['user'] ?? null;
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;

        $where = '1=1'; $params = [];
        if ($q) { $where .= ' AND (meta LIKE :q OR action LIKE :q)'; $params[':q'] = '%'.$q.'%'; }
        if ($action) { $where .= ' AND action = :action'; $params[':action'] = $action; }
        if ($user) { $stmtu = $pdo->prepare('SELECT id FROM users WHERE email = :e LIMIT 1'); $stmtu->execute([':e'=>$user]); $uid = $stmtu->fetchColumn(); if ($uid) { $where .= ' AND user_id = :uid'; $params[':uid'] = $uid; } }
        if ($from) { $where .= ' AND created_at >= :from'; $params[':from'] = $from . ' 00:00:00'; }
        if ($to) { $where .= ' AND created_at <= :to'; $params[':to'] = $to . ' 23:59:59'; }

        $sql = "SELECT * FROM audit_logs WHERE $where ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="audit_logs_'.date('Ymd_His').'.csv"');
        $out = fopen('php://output','w');
        fputcsv($out, ['id','created_at','user_id','action','ip','meta']);
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            fputcsv($out, [$row['id'],$row['created_at'],$row['user_id'],$row['action'],$row['ip'],$row['meta']]);
        }
        fclose($out);
        exit;
    }
}
