<?php
namespace App\Controllers;

use App\Models\Database;
use App\Models\Bill;

class CustomerController {
    private $db;
    private $billModel;
    public function __construct(Database $db) {
        $this->db = $db;
        $this->billModel = new Bill($db);
    }

    public function dashboard() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $user = \App\Services\Auth::currentUser($this->db);
        $bills = $this->billModel->getByUserId($user['id']);
        include __DIR__ . '/../Views/customer/dashboard.php';
    }

    public function profile() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $user = \App\Services\Auth::currentUser($this->db);
        include __DIR__ . '/../Views/customer/profile.php';
    }

    public function bills() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $user = \App\Services\Auth::currentUser($this->db);
        $bills = $this->billModel->getByUserId($user['id']);
        include __DIR__ . '/../Views/customer/bills.php';
    }

    public function invoice() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $id = $_GET['id'] ?? null;
        $user = \App\Services\Auth::currentUser($this->db);
        if (!$id) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        $bill = $this->billModel->findByIdAndUser($id, $user['id']);
        if (!$bill) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        $invoiceService = new \App\Services\InvoiceService($this->db);
        $invoiceService->renderInvoicePdf($bill);
    }

    public function payForm() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $id = $_GET['id'] ?? null;
        $user = \App\Services\Auth::currentUser($this->db);
        if (!$id) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        $bill = $this->billModel->findByIdAndUser($id, $user['id']);
        if (!$bill) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        include __DIR__ . '/../Views/customer/pay.php';
    }

    public function payProcess() {
        \App\Services\Auth::requireRole($this->db, 'customer');
        $id = $_POST['bill_id'] ?? null;
        $method = $_POST['method'] ?? 'manual';
        $user = \App\Services\Auth::currentUser($this->db);
        if (!$id) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        $bill = $this->billModel->findByIdAndUser($id, $user['id']);
        if (!$bill) { header('Location: /ISPManagement/public/?r=customer/bills'); exit; }
        $paymentModel = new \App\Models\Payment($this->db);
        $amount = $bill['amount'];
        $ok = $paymentModel->create(['bill_id'=>$bill['id'],'method'=>$method,'amount'=>$amount,'paid_at'=>date('Y-m-d H:i:s')]);
        if ($ok) {
            $pdo = $this->db->pdo();
            $u = $pdo->prepare('UPDATE bills SET status = :status WHERE id = :id');
            $u->execute([':status'=>'paid', ':id'=>$bill['id']]);
        }
        header('Location: /ISPManagement/public/?r=customer/bills');
        exit;
    }
}
