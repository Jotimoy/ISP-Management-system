<?php
namespace App\Controllers\Api;
use App\Models\Database;
use App\Models\User;
use App\Services\JWTService;
use App\Services\AuthMiddleware;

class AuthApiController {
    private $db;
    private $userModel;
    public function __construct(Database $db){
        $this->db = $db;
        $this->userModel = new User($db);
        JWTService::init();
    }

    public function login(){
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $identifier = $data['email'] ?? $data['identifier'] ?? '';
        $password = $data['password'] ?? '';
        // allow phone or email login
        $pdo = $this->db->pdo();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :ident OR phone = :ident LIMIT 1');
        $stmt->execute([':ident'=>$identifier]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if($user && password_verify($password, $user['password_hash'])){
            $payload = ['sub'=>$user['id'], 'role_id'=>$user['role_id']];
            $token = JWTService::issueToken($payload, 3600*24);
            // set HttpOnly cookie
            setcookie('FIBER_AT_HOME_TOKEN', $token, [ 'httponly'=>true, 'samesite'=>'Lax', 'path'=>'/', 'secure'=>false ]);
            header('Content-Type: application/json');
            echo json_encode(['ok'=>true,'user'=>['id'=>$user['id'],'name'=>$user['name'],'role_id'=>$user['role_id']]]);
            return;
        }
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>false,'error'=>'invalid_credentials']);
    }

    public function register(){
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        if(empty($email) || empty($password) || empty($name)){
            http_response_code(422);
            echo json_encode(['ok'=>false,'error'=>'missing_fields']);
            return;
        }
        $pdo = $this->db->pdo();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email'=>$email]);
        if($stmt->fetch()){ http_response_code(409); echo json_encode(['ok'=>false,'error'=>'exists']); return; }
        $roleId = $pdo->query("SELECT id FROM roles WHERE name='customer' LIMIT 1")->fetchColumn();
        $pwdHash = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create(['name'=>$name,'email'=>$email,'phone'=>$data['phone'] ?? null,'password_hash'=>$pwdHash,'role_id'=>$roleId]);
        // auto-login after register
        $user = $this->userModel->findByEmail($email);
        $token = JWTService::issueToken(['sub'=>$user['id'],'role_id'=>$user['role_id']],3600*24);
        setcookie('FIBER_AT_HOME_TOKEN', $token, [ 'httponly'=>true, 'samesite'=>'Lax', 'path'=>'/', 'secure'=>false ]);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'user'=>['id'=>$user['id'],'name'=>$user['name'],'role_id'=>$user['role_id']]]);
    }

    public function forgot(){
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $identifier = $data['identifier'] ?? '';
        // do not leak existence — just pretend to send
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'message'=>'If an account exists, reset instructions have been sent']);
    }

    public function me(){
        $payload = AuthMiddleware::requireAuth($this->db);
        $uid = $payload['sub'] ?? null;
        if(!$uid){ http_response_code(401); header('Content-Type: application/json'); echo json_encode(['ok'=>false,'error'=>'unauthorized']); return; }
        $user = $this->userModel->find($uid);
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true,'user'=>[
            'id'=>$user['id'],'name'=>$user['name'],'role_id'=>$user['role_id'],
            'role_name'=>$user['role_name'] ?? null,
            'email'=>$user['email'] ?? null,
            'phone'=>$user['phone'] ?? null
        ]]);
    }

    public function logout(){
        // clear cookie
        setcookie('FIBER_AT_HOME_TOKEN', '', time()-3600, '/');
        header('Content-Type: application/json');
        echo json_encode(['ok'=>true]);
    }
}

?>
