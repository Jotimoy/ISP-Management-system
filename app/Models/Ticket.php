<?php
namespace App\Models;

class Ticket {
    private $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }

    public function findAssignedTo($technicianId) {
        $stmt = $this->db->prepare('SELECT t.*, u.name as customer_name FROM tickets t JOIN customers c ON t.customer_id = c.id LEFT JOIN users u ON c.user_id = u.id WHERE t.technician_id = :tech ORDER BY t.created_at DESC');
        $stmt->execute([':tech'=>$technicianId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByIdAndTech($id, $techId) {
        $stmt = $this->db->prepare('SELECT t.*, u.name as customer_name, c.address FROM tickets t JOIN customers c ON t.customer_id = c.id LEFT JOIN users u ON c.user_id = u.id WHERE t.id = :id AND t.technician_id = :tech LIMIT 1');
        $stmt->execute([':id'=>$id, ':tech'=>$techId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function updateStatusAndNotes($id, $status, $notes) {
        $sql = "UPDATE tickets SET status = :status, description = CONCAT(IFNULL(description,''), '\n[TECH NOTES] ', :notes), updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':status'=>$status, ':notes'=>$notes, ':id'=>$id]);
    }
}
