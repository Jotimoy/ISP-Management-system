<?php
require __DIR__ . '/../vendor/autoload.php';
session_start();
$config = require __DIR__ . '/../config/database.php';
use App\Models\Database;
use App\Controllers\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Services\AuthMiddleware;

$db = Database::getInstance($config);

$path = $_GET['r'] ?? 'home';
// simple API routing under ?r=api/...
if (strpos($path,'api/') === 0) {
    require_once __DIR__ . '/../app/Controllers/Api/AuthApiController.php';
    require_once __DIR__ . '/../app/Controllers/Api/CustomerApiController.php';
    require_once __DIR__ . '/../app/Controllers/Api/AdminApiController.php';
    require_once __DIR__ . '/../app/Controllers/Api/ManagerApiController.php';
    $api = new \App\Controllers\Api\AuthApiController($db);
    $cust = new \App\Controllers\Api\CustomerApiController($db);
    $adminApi = new \App\Controllers\Api\AdminApiController($db);
    $managerApi = new \App\Controllers\Api\ManagerApiController($db);
    // CORS: allow local frontend origins and support credentials (cookies)
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $allowedOrigins = ['http://localhost', 'http://127.0.0.1'];
    if (in_array($origin, $allowedOrigins)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
    } else {
        // do not expose wildcard when credentials are used; fallback to no-origin or explicit when empty
        header('Access-Control-Allow-Origin: ' . ($origin ?: 'null'));
    }
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Methods: GET,POST,OPTIONS');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
    switch ($path) {
        case 'api/login': $api->login(); break;
        case 'api/register': $api->register(); break;
        case 'api/me': $api->me(); break;
        case 'api/forgot-password': $api->forgot(); break;
        case 'api/logout': $api->logout(); break;
        case 'api/customer/overview': $cust->overview(); break;
        case 'api/customer/complaints': $cust->complaints(); break;
        case 'api/admin/overview': $adminApi->overview(); break;
        case 'api/admin/staff': $adminApi->staff(); break;
        case 'api/admin/settings': $adminApi->settings(); break;
        case 'api/manager/overview': $managerApi->overview(); break;
        default:
            http_response_code(404); header('Content-Type: application/json'); echo json_encode(['ok'=>false,'error'=>'not_found']);
    }
    exit;
}
if ($path === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController($db))->login();
    exit;
}
if ($path === 'logout') {
    (new AuthController($db))->logout();
    exit;
}
if ($path === 'login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    include __DIR__ . '/../app/Views/auth/login.php';
    exit;
}
if ($path === 'register' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    include __DIR__ . '/../app/Views/auth/register.php';
    exit;
}
if ($path === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController($db))->register();
    exit;
}
if ($path === 'admin/dashboard') {
    // Require admin role for all admin pages
    AuthMiddleware::requireRole($db, [1]);
    (new DashboardController($db))->index();
    exit;
}
if ($path === 'admin/audit') {
    require_once __DIR__ . '/../app/Controllers/Admin/AuditController.php';
    $ac = new \App\Controllers\Admin\AuditController($db);
    $ac->index(); exit;
}
if ($path === 'admin/audit_export') {
    require_once __DIR__ . '/../app/Controllers/Admin/AuditController.php';
    $ac = new \App\Controllers\Admin\AuditController($db);
    $ac->export(); exit;
}
if (strpos($path,'admin/packages') === 0) {
    require_once __DIR__ . '/../app/Controllers/Admin/PackageController.php';
    $pc = new \App\Controllers\Admin\PackageController($db);
    if ($path === 'admin/packages') { $pc->index(); exit; }
    if ($path === 'admin/packages/create') { $pc->createForm(); exit; }
    if ($path === 'admin/packages/create_post' && $_SERVER['REQUEST_METHOD']==='POST') { $pc->create(); exit; }
    if ($path === 'admin/packages/edit') { $pc->editForm(); exit; }
    if ($path === 'admin/packages/update' && $_SERVER['REQUEST_METHOD']==='POST') { $pc->update(); exit; }
    if ($path === 'admin/packages/delete') { $pc->delete(); exit; }
}
if ($path === 'admin/permissions') {
    require_once __DIR__ . '/../app/Controllers/Admin/PermissionController.php';
    $pc = new \App\Controllers\Admin\PermissionController($db);
    $pc->index(); exit;
}
if ($path === 'admin/permissions_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../app/Controllers/Admin/PermissionController.php';
    $pc = new \App\Controllers\Admin\PermissionController($db);
    $pc->update(); exit;
}
if ($path === 'admin/permissions_fetch' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    // returns JSON array of permission ids assigned to role
    $role_id = intval($_GET['role_id'] ?? 0);
    $pdo = $db->pdo();
    $stmt = $pdo->prepare('SELECT permission_id FROM role_permissions WHERE role_id = :rid');
    $stmt->execute([':rid'=>$role_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
    header('Content-Type: application/json');
    echo json_encode(array_map('intval',$rows));
    exit;
}
if (strpos($path,'admin/users') === 0) {
    require_once __DIR__ . '/../app/Controllers/Admin/UserController.php';
    $uc = new \App\Controllers\Admin\UserController($db);
    if ($path === 'admin/users') { $uc->index(); exit; }
    if ($path === 'admin/users/create') { $uc->createForm(); exit; }
    if ($path === 'admin/users/create_post' && $_SERVER['REQUEST_METHOD']==='POST') { $uc->create(); exit; }
    if ($path === 'admin/users/edit') { $uc->editForm(); exit; }
    if ($path === 'admin/users/update' && $_SERVER['REQUEST_METHOD']==='POST') { $uc->update(); exit; }
    if ($path === 'admin/users/delete') { $uc->delete(); exit; }
}
if (strpos($path,'technician/') === 0) {
    require_once __DIR__ . '/../app/Controllers/TechnicianController.php';
    $tc = new \App\Controllers\TechnicianController($db);
    if ($path === 'technician/dashboard') { $tc->dashboard(); exit; }
    if ($path === 'technician/view') { $tc->view(); exit; }
    if ($path === 'technician/update' && $_SERVER['REQUEST_METHOD']==='POST') { $tc->update(); exit; }
}
if (strpos($path,'manager/') === 0) {
    // Require manager or admin role for manager pages
    AuthMiddleware::requireRole($db, [1,2]);
    require_once __DIR__ . '/../app/Controllers/ManagerController.php';
    $mc = new \App\Controllers\ManagerController($db);
    if ($path === 'manager/dashboard') { $mc->dashboard(); exit; }
    if ($path === 'manager/export_payments') { $mc->exportPayments(); exit; }
}
if (strpos($path,'customer/') === 0) {
    // customer routes
    require_once __DIR__ . '/../app/Controllers/CustomerController.php';
    $c = new \App\Controllers\CustomerController($db);
    if ($path === 'customer/dashboard') { $c->dashboard(); exit; }
    if ($path === 'customer/profile') { $c->profile(); exit; }
    if ($path === 'customer/bills') { $c->bills(); exit; }
    if ($path === 'customer/invoice') { $c->invoice(); exit; }
    if ($path === 'customer/pay') { $c->payForm(); exit; }
    if ($path === 'customer/pay_process' && $_SERVER['REQUEST_METHOD']==='POST') { $c->payProcess(); exit; }
}

// Default redirect to admin dashboard (for now)
header('Location: /ISPManagement/public/?r=admin/dashboard');
exit;
