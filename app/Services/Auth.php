<?php
namespace App\Services;

use App\Models\Database;

class Auth {
    public static function currentUser(Database $db) {
        SessionManager::start();
        if (empty($_SESSION['user_id'])) return null;
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
        $stmt->execute([':id'=>$_SESSION['user_id']]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function requireRole(Database $db, string $roleName) {
        SessionManager::start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /ISPManagement/public/?r=login');
            exit;
        }
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT r.name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
        $stmt->execute([':id'=>$_SESSION['user_id']]);
        $name = $stmt->fetchColumn();
        if ($name !== $roleName) {
            // role mismatch -> redirect to role-specific dashboard if known
            switch ($name) {
                case 'customer': header('Location: /ISPManagement/public/?r=customer/dashboard'); break;
                case 'technician': header('Location: /ISPManagement/public/?r=technician/dashboard'); break;
                case 'manager': header('Location: /ISPManagement/public/?r=manager/dashboard'); break;
                default: header('Location: /ISPManagement/public/?r=login'); break;
            }
            exit;
        }
    }
    public static function requirePermission(Database $db, string $permissionName) {
        SessionManager::start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /ISPManagement/public/?r=login');
            exit;
        }
        $pdo = $db->pdo();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM role_permissions rp JOIN permissions p ON rp.permission_id = p.id JOIN users u ON u.role_id = rp.role_id WHERE u.id = :uid AND p.name = :perm');
        $stmt->execute([':uid'=>$_SESSION['user_id'], ':perm'=>$permissionName]);
        if ($stmt->fetchColumn() == 0) {
            // unauthorized
            header('HTTP/1.1 403 Forbidden');
            echo '403 Forbidden - insufficient permissions';
            exit;
        }
    }
}
