<?php
namespace App\Controllers;

use App\Models\Database;
use App\Services\ReportService;

class ManagerController {
    private $db;
    private $reportService;
    public function __construct(Database $db) { $this->db = $db; $this->reportService = new ReportService($db); }

    public function dashboard() {
        \App\Services\Auth::requireRole($this->db, 'manager');
        $areaDist = $this->reportService->areaDistribution();
        $packageSales = $this->reportService->packageSalesByDate(null,null);
        $revenue = $this->reportService->revenueSummary(null,null);
        include __DIR__ . '/../Views/manager/dashboard.php';
    }

    public function exportPayments() {
        \App\Services\Auth::requireRole($this->db, 'manager');
        $from = $_GET['from'] ?? null; $to = $_GET['to'] ?? null;
        $this->reportService->exportPaymentsExcel($from,$to);
    }
}
