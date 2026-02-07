<?php
namespace App\Models;

class Package {
    private $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }

    public function all($filters = []) {
        $sql = 'SELECT * FROM packages WHERE 1=1';
        $params = [];
        if (!empty($filters['q'])) {
            $sql .= ' AND name LIKE :q';
            $params[':q'] = '%'.$filters['q'].'%';
        }
        if (!empty($filters['min_price'])) {
            $sql .= ' AND price >= :min';
            $params[':min'] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= ' AND price <= :max';
            $params[':max'] = $filters['max_price'];
        }
        $sql .= ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare('SELECT * FROM packages WHERE id = :id LIMIT 1');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare('INSERT INTO packages (name,speed_mbps,price,image_url,billing_cycle) VALUES (:name,:speed,:price,:image,:cycle)');
        return $stmt->execute([
            ':name'=>$data['name'], ':speed'=>$data['speed_mbps'], ':price'=>$data['price'], ':image'=>$data['image_url'] ?? null, ':cycle'=>$data['billing_cycle']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare('UPDATE packages SET name=:name,speed_mbps=:speed,price=:price,image_url=:image,billing_cycle=:cycle WHERE id = :id');
        return $stmt->execute([
            ':name'=>$data['name'], ':speed'=>$data['speed_mbps'], ':price'=>$data['price'], ':image'=>$data['image_url'] ?? null, ':cycle'=>$data['billing_cycle'], ':id'=>$id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM packages WHERE id = :id');
        return $stmt->execute([':id'=>$id]);
    }
}
