<?php
namespace App\Controllers\Admin;
use App\Models\Database;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Auth;
use App\Services\SessionManager;

class PermissionController {
    protected $db;
    public function __construct(Database $db) { $this->db = $db; }

    public function index() {
        Auth::requireRole($this->db, 'admin');
        $pdo = $this->db->pdo();
        $stmt = $pdo->query('SELECT * FROM roles ORDER BY id');
        $roles = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $permModel = new Permission($this->db);
        $permissions = $permModel->all();
        include __DIR__ . '/../../Views/admin/permissions/index.php';
    }

    public function update() {
        Auth::requireRole($this->db, 'admin');
        $role_id = intval($_POST['role_id'] ?? 0);
        $selected = $_POST['permissions'] ?? [];
        $permModel = new Permission($this->db);
        // all permission ids
        $all = array_map(function($p){return (int)$p['id'];}, $permModel->all());
        // assign selected
        foreach ($all as $pid) {
            if (in_array($pid, $selected)) {
                $permModel->assign($role_id, $pid);
            } else {
                $permModel->revoke($role_id, $pid);
            }
        }
        header('Location: /ISPManagement/public/?r=admin/permissions');
        exit;
    }
}
