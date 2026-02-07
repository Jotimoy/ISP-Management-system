<?php
namespace Tests;

use App\Models\Database;
use App\Models\Package;
use App\Models\User;

class TestSuite {
    protected $db;
    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function run() {
        echo "Running lightweight test suite...\n";
        $this->testPackageModel();
        $this->testUserModel();
        echo "All tests passed.\n";
    }

    protected function assert($cond, $message = 'Assertion failed') {
        if (!$cond) throw new \Exception($message);
    }

    public function testPackageModel() {
        echo "- testPackageModel... ";
        $pdo = $this->db->pdo();
        $pdo->beginTransaction();
        try {
            $model = new Package($this->db);
            $name = 'tstpkg_'.time();
            $data = ['name'=>$name,'speed_mbps'=>42,'price'=>9.99,'image_url'=>null,'billing_cycle'=>'monthly'];
            $ok = $model->create($data);
            $this->assert($ok, 'Package create returned false');
            $id = $pdo->lastInsertId();
            $this->assert($id > 0, 'No insert id for package');
            $found = $model->find($id);
            $this->assert($found && $found['name'] === $name, 'Created package not found or name mismatch');
            $pdo->rollBack();
            echo "OK\n";
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function testUserModel() {
        echo "- testUserModel... ";
        $pdo = $this->db->pdo();
        $pdo->beginTransaction();
        try {
            $model = new User($this->db);
            $email = 'tstuser'.time().'@example.test';
            $pwd = password_hash('pwd1234', PASSWORD_DEFAULT);
            $data = ['name'=>'Test User','email'=>$email,'password_hash'=>$pwd,'role_id'=>null];
            $ok = $model->create($data);
            $this->assert($ok, 'User create returned false');
            $id = $pdo->lastInsertId();
            $this->assert($id > 0, 'No insert id for user');
            $found = $model->find($id);
            $this->assert($found && $found['email'] === $email, 'Created user not found or email mismatch');
            $pdo->rollBack();
            echo "OK\n";
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
