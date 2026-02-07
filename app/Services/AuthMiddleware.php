<?php
namespace App\Services;

class AuthMiddleware {
    public static function getTokenFromCookie(){
        return $_COOKIE['FIBER_AT_HOME_TOKEN'] ?? null;
    }

    public static function requireAuth($db){
        $token = self::getTokenFromCookie();
        if (!$token) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Not authenticated']);
            exit;
        }
        try {
            $payload = \App\Services\JWTService::validateToken($token);
            return $payload;
        } catch (Exception $e) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => 'Invalid token', 'details' => $e->getMessage()]);
            exit;
        }
        $GLOBALS['auth_user_id'] = $payload['sub'] ?? null;
        $GLOBALS['auth_role_id'] = $payload['role_id'] ?? null;
        return $payload;
    }

    public static function requireLogin() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION['user_id'])) {
            header('Location: /ISPManagement/public/?r=login');
            exit;
        }
    }

    public static function requireRole($db, $allowedRoles = [])
    {
        $payload = self::requireAuth($db);
        $roleId = intval($payload['role_id'] ?? 0);
        if (!in_array($roleId, $allowedRoles)) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['ok' => false, 'error' => 'Forbidden']);
            exit;
        }
        return $payload;
    }
}

?>
