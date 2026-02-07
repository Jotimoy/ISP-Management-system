<?php
namespace App\Controllers\Admin;

use App\Models\Database;
use App\Models\Package;

class PackageController {
    private $db;
    private $model;
    public function __construct(Database $db) {
        $this->db = $db;
        $this->model = new Package($db);
    }

    public function index() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $filters = ['q'=>$_GET['q'] ?? null, 'min_price'=>$_GET['min_price'] ?? null, 'max_price'=>$_GET['max_price'] ?? null];
        $packages = $this->model->all($filters);
        include __DIR__ . '/../../Views/admin/packages/index.php';
    }

    public function createForm() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        include __DIR__ . '/../../Views/admin/packages/create.php';
    }

    public function create() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $data = [
            'name'=>$_POST['name'] ?? '',
            'speed_mbps'=>$_POST['speed_mbps'] ?? 0,
            'price'=>$_POST['price'] ?? 0,
            'image_url'=>$_POST['image_url'] ?? null,
            'billing_cycle'=>$_POST['billing_cycle'] ?? 'monthly'
        ];
        $this->model->create($data);
        header('Location: /ISPManagement/public/?r=admin/packages');
        exit;
    }

    public function editForm() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_GET['id'] ?? null;
        $package = $this->model->find($id);
        include __DIR__ . '/../../Views/admin/packages/edit.php';
    }

    public function update() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_POST['id'] ?? null;
        $data = [
            'name'=>$_POST['name']??'',
            'speed_mbps'=>$_POST['speed_mbps']??0,
            'price'=>$_POST['price']??0,
            'image_url'=>$_POST['image_url'] ?? null,
            'billing_cycle'=>$_POST['billing_cycle']??'monthly'
        ];
        $this->model->update($id, $data);
        header('Location: /ISPManagement/public/?r=admin/packages');
        exit;
    }

    public function delete() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $id = $_GET['id'] ?? null;
        if ($id) $this->model->delete($id);
        header('Location: /ISPManagement/public/?r=admin/packages'); exit;
    }

}
