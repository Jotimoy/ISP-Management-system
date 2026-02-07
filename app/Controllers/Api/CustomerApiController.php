<?php
namespace App\Controllers\Api;
use App\Models\Database;
use App\Models\Bill;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AuthMiddleware;

class CustomerApiController {
    private $db;
    private $billModel;
    private $ticketModel;
    private $userModel;
    public function __construct(Database $db){
        $this->db = $db;
        $this->billModel = new Bill($db);
        $this->ticketModel = new Ticket($db);
        $this->userModel = new User($db);
    }

    public function overview(){
        // require auth and get payload
        $payload = AuthMiddleware::requireAuth($this->db);
        $uid = $payload['sub'] ?? null;
        if(!$uid){ return; }
        // fetch basic user info
        $user = $this->userModel->find($uid);
        // billing summary
        $bills = $this->billModel->getByUserId($uid);
        // recent tickets (complaints)
        $pdo = $this->db->pdo();
        $stmt = $pdo->prepare('SELECT t.* FROM tickets t JOIN customers c ON t.customer_id = c.id WHERE c.user_id = :uid ORDER BY t.created_at DESC LIMIT 5');
        $stmt->execute([':uid'=>$uid]);
        $tickets = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'user'=>$user,'bills'=>$bills,'tickets'=>$tickets]);
    }

    public function complaints(){
        $payload = AuthMiddleware::requireAuth($this->db);
        $uid = $payload['sub'] ?? null;
        if(!$uid) return;
        $pdo = $this->db->pdo();
        $stmt = $pdo->prepare('SELECT t.* FROM tickets t JOIN customers c ON t.customer_id = c.id WHERE c.user_id = :uid ORDER BY t.created_at DESC');
        $stmt->execute([':uid'=>$uid]);
        $tickets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'tickets'=>$tickets]);
    }
}

?>
