<?php
namespace App\Models;

class Bill {
    private $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }

    public function getByUserId($userId) {
        $sql = 'SELECT b.* FROM bills b JOIN customers c ON b.customer_id = c.id WHERE c.user_id = :uid ORDER BY b.year DESC, b.month DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid'=>$userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByIdAndUser($id, $userId) {
        $sql = 'SELECT b.*, c.user_id FROM bills b JOIN customers c ON b.customer_id = c.id WHERE b.id = :id AND c.user_id = :uid LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id'=>$id, ':uid'=>$userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
