<?php
namespace App\Controllers\Admin;
use App\Models\Database;
use App\Services\AuthMiddleware;
class DashboardController {
    private $db;
    public function __construct(Database $db) { $this->db = $db; }
    public function index() {
        \App\Services\Auth::requireRole($this->db, 'admin');
        $kpi = new \App\Services\KpiService($this->db);
        $totalCustomers = $kpi->getTotalCustomers();
        $activeConnections = $kpi->getActiveConnections();
        $packageSales = $kpi->getPackageSales();
        $paidUnpaid = $kpi->getPaidUnpaidCounts();
        $monthlyRevenue = $kpi->getMonthlyRevenue(6);
        include __DIR__ . '/../../Views/admin/dashboard.php';
    }
}
