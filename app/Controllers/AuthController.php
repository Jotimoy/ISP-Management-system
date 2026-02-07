<?php
namespace App\Controllers;
use App\Models\Database;
use App\Models\User;
use App\Services\SessionManager;

class AuthController {
    private $db;
    private $userModel;
    public function __construct(Database $db) {
        $this->db = $db;
        $this->userModel = new User($db);
    }
    public function login() {
        SessionManager::start();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            SessionManager::regenerate();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            // fetch role name for redirect
            $pdo = $this->db->pdo();
            $role = $pdo->prepare('SELECT name FROM roles WHERE id = :id LIMIT 1');
            $role->execute([':id'=>$user['role_id']]);
            $roleName = $role->fetchColumn();
            switch ($roleName) {
                case 'admin': header('Location: /ISPManagement/public/?r=admin/dashboard'); break;
                case 'manager': header('Location: /ISPManagement/public/?r=manager/dashboard'); break;
                case 'technician': header('Location: /ISPManagement/public/?r=technician/dashboard'); break;
                case 'customer': header('Location: /ISPManagement/public/?r=customer/dashboard'); break;
                default: header('Location: /ISPManagement/public/?r=login'); break;
            }
            // audit log
            $audit = new \App\Services\AuditService($this->db);
            $audit->log($user['id'], 'login', ['role'=>$roleName]);
            return;
        }
        header('Location: /ISPManagement/public/?r=login&error=1');
    }
    public function logout() {
        $uid = $_SESSION['user_id'] ?? null;
        session_destroy();
        if ($uid) {
            $audit = new \App\Services\AuditService($this->db);
            $audit->log($uid, 'logout');
        }
        header('Location: /ISPManagement/public/?r=login');
    }
    public function register() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        if (empty($email) || empty($password) || empty($name)) {
            header('Location: /ISPManagement/public/?r=register&error=1');
            return;
        }
        $pdo = $this->db->pdo();
        // check existing
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email'=>$email]);
        if ($stmt->fetch()) {
            header('Location: /ISPManagement/public/?r=register&error=2');
            return;
        }
        $roleId = $pdo->query("SELECT id FROM roles WHERE name='customer' LIMIT 1")->fetchColumn();
        if (!$roleId) { $roleId = null; }
        $pwdHash = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create(['name'=>$name,'email'=>$email,'phone'=>$_POST['phone'] ?? null,'password_hash'=>$pwdHash,'role_id'=>$roleId]);
        header('Location: /ISPManagement/public/?r=login&registered=1');
    }
}
