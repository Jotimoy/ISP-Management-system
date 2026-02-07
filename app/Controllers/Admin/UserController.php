<?php
namespace App\Controllers\Admin;

use App\Models\Database;
use App\Models\User;

class UserController {
    private $db;
    private $model;
    public function __construct(Database $db) { $this->db = $db; $this->model = new User($db); }

    public function index() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $filters = ['q'=>$_GET['q'] ?? null, 'role_id'=>$_GET['role_id'] ?? null];
        $users = $this->model->all($filters);
        $roles = $this->db->pdo()->query('SELECT * FROM roles ORDER BY id')->fetchAll(\PDO::FETCH_ASSOC);
        include __DIR__ . '/../../Views/admin/users/index.php';
    }

    public function createForm() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $roles = $this->db->pdo()->query('SELECT * FROM roles')->fetchAll(\PDO::FETCH_ASSOC);
        include __DIR__ . '/../../Views/admin/users/create.php';
    }

    public function create() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $pwd = password_hash($_POST['password'] ?? 'password', PASSWORD_DEFAULT);
        $data = ['name'=>$_POST['name'],'email'=>$_POST['email'],'password_hash'=>$pwd,'role_id'=>$_POST['role_id'] ?? null];
        $this->model->create($data);
        header('Location: /ISPManagement/public/?r=admin/users'); exit;
    }

    public function editForm() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_GET['id'] ?? null;
        $user = $this->model->find($id);
        $roles = $this->db->pdo()->query('SELECT * FROM roles')->fetchAll(\PDO::FETCH_ASSOC);
        include __DIR__ . '/../../Views/admin/users/edit.php';
    }

    public function update() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_POST['id'] ?? null;
        $data = ['name'=>$_POST['name'],'email'=>$_POST['email'],'role_id'=>$_POST['role_id'] ?? null];
        if (!empty($_POST['password'])) { $data['password_hash'] = password_hash($_POST['password'], PASSWORD_DEFAULT); }
        $this->model->update($id, $data);
        header('Location: /ISPManagement/public/?r=admin/users'); exit;
    }

    public function delete() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_GET['id'] ?? null;
        if ($id) $this->model->delete($id);
        header('Location: /ISPManagement/public/?r=admin/users'); exit;
    }
}
