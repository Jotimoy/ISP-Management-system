<?php
namespace App\Models;
class User {
    private $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }
    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    public function create($data) {
        // include phone when available
        $stmt = $this->db->prepare('INSERT INTO users (name,email,phone,password_hash,role_id,created_at) VALUES (:name,:email,:phone,:password_hash,:role_id,NOW())');
        return $stmt->execute([
            ':name'=>$data['name'],
            ':email'=>$data['email'],
            ':phone'=>$data['phone'] ?? null,
            ':password_hash'=>$data['password_hash'],
            ':role_id'=>$data['role_id']
        ]);
    }
    public function all($filters = []) {
        $sql = 'SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE 1=1';
        $params = [];
        if (!empty($filters['q'])) {
            $sql .= ' AND (u.name LIKE :q OR u.email LIKE :q)';
            $params[':q'] = '%'.$filters['q'].'%';
        }
        if (!empty($filters['role_id'])) {
            $sql .= ' AND u.role_id = :rid';
            $params[':rid'] = (int)$filters['role_id'];
        }
        $sql .= ' ORDER BY u.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare('SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $sql = 'UPDATE users SET name = :name, email = :email, role_id = :role_id';
        $params = [':name'=>$data['name'], ':email'=>$data['email'], ':role_id'=>$data['role_id'], ':id'=>$id];
        if (!empty($data['password_hash'])) {
            $sql .= ', password_hash = :password_hash';
            $params[':password_hash'] = $data['password_hash'];
        }
        $sql .= ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id'=>$id]);
    }
}
