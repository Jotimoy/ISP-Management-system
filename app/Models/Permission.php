<?php
namespace App\Models;
use App\Models\Database;

class Permission {
    protected $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }

    public function all() {
        $stmt = $this->db->query('SELECT * FROM permissions ORDER BY name ASC');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function allForRole(int $role_id) {
        $stmt = $this->db->prepare('SELECT p.* FROM permissions p LEFT JOIN role_permissions rp ON p.id = rp.permission_id AND rp.role_id = :rid ORDER BY p.name');
        $stmt->execute([':rid'=>$role_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function rolePermissionExists(int $role_id, int $permission_id) {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM role_permissions WHERE role_id = :rid AND permission_id = :pid');
        $stmt->execute([':rid'=>$role_id,':pid'=>$permission_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function assign(int $role_id, int $permission_id) {
        if ($this->rolePermissionExists($role_id,$permission_id)) return;
        $stmt = $this->db->prepare('INSERT INTO role_permissions (role_id,permission_id) VALUES (:rid,:pid)');
        $stmt->execute([':rid'=>$role_id,':pid'=>$permission_id]);
    }

    public function revoke(int $role_id, int $permission_id) {
        $stmt = $this->db->prepare('DELETE FROM role_permissions WHERE role_id = :rid AND permission_id = :pid');
        $stmt->execute([':rid'=>$role_id,':pid'=>$permission_id]);
    }
}
