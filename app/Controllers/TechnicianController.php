<?php
namespace App\Controllers;

use App\Models\Database;
use App\Models\Ticket;

class TechnicianController {
    private $db;
    private $ticketModel;
    public function __construct(Database $db) {
        $this->db = $db;
        $this->ticketModel = new Ticket($db);
    }

    public function dashboard() {
        \App\Services\Auth::requireRole($this->db, 'technician');
        $user = \App\Services\Auth::currentUser($this->db);
        $tickets = $this->ticketModel->findAssignedTo($user['id']);
        include __DIR__ . '/../Views/technician/tickets.php';
    }

    public function view() {
        \App\Services\Auth::requireRole($this->db, 'technician');
        $user = \App\Services\Auth::currentUser($this->db);
        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: /ISPManagement/public/?r=technician/dashboard'); exit; }
        $ticket = $this->ticketModel->findByIdAndTech($id, $user['id']);
        if (!$ticket) { header('Location: /ISPManagement/public/?r=technician/dashboard'); exit; }
        include __DIR__ . '/../Views/technician/ticket_detail.php';
    }

    public function update() {
        \App\Services\Auth::requireRole($this->db, 'technician');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /ISPManagement/public/?r=technician/dashboard'); exit; }
        $user = \App\Services\Auth::currentUser($this->db);
        $id = $_POST['id'] ?? null;
        $status = $_POST['status'] ?? 'working';
        $notes = $_POST['notes'] ?? '';
        $ticket = $this->ticketModel->findByIdAndTech($id, $user['id']);
        if (!$ticket) { header('Location: /ISPManagement/public/?r=technician/dashboard'); exit; }
        $this->ticketModel->updateStatusAndNotes($id, $status, $notes);
        header('Location: /ISPManagement/public/?r=technician/view&id=' . $id);
        exit;
    }
}
