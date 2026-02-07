<?php
namespace App\Services;

use App\Models\Database;

class ReportService {
    private $pdo;
    public function __construct(Database $db) { $this->pdo = $db->pdo(); }

    public function areaDistribution(): array {
        try {
            $stmt = $this->pdo->query('SELECT a.name as area, COUNT(*) as connections FROM customers c LEFT JOIN areas a ON c.area_id = a.id GROUP BY a.id');
            $labels = [];
            $data = [];
            while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) { $labels[] = $r['area'] ?? 'Unknown'; $data[] = (int)$r['connections']; }
            return ['labels'=>$labels,'data'=>$data];
        } catch (\Exception $e) { return ['labels'=>[],'data'=>[]]; }
    }

    public function packageSalesByDate($from=null, $to=null): array {
        $sql = 'SELECT p.name, COUNT(*) AS sales FROM customers c JOIN packages p ON c.package_id = p.id';
        $params = [];
        if ($from && $to) {
            $sql .= ' WHERE c.created_at BETWEEN :from AND :to';
            $params = [':from'=>$from, ':to'=>$to];
        }
        $sql .= ' GROUP BY p.id ORDER BY sales DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $labels = []; $data = [];
        while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) { $labels[] = $r['name']; $data[] = (int)$r['sales']; }
        return ['labels'=>$labels,'data'=>$data];
    }

    public function revenueSummary($from=null,$to=null): array {
        $sql = 'SELECT DATE(p.paid_at) as d, COALESCE(SUM(p.amount),0) as total FROM payments p';
        $params = [];
        if ($from && $to) { $sql .= ' WHERE p.paid_at BETWEEN :from AND :to'; $params = [':from'=>$from, ':to'=>$to]; }
        $sql .= ' GROUP BY d ORDER BY d';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $labels=[]; $data=[];
        while ($r=$stmt->fetch(\PDO::FETCH_ASSOC)) { $labels[] = $r['d']; $data[] = (float)$r['total']; }
        return ['labels'=>$labels,'data'=>$data];
    }

    public function exportPaymentsExcel($from=null,$to=null) {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Payments');
        $sheet->fromArray(['ID','Bill ID','Method','Amount','Paid At'], null, 'A1');
        $sql = 'SELECT id,bill_id,method,amount,paid_at FROM payments';
        $params = [];
        if ($from && $to) { $sql .= ' WHERE paid_at BETWEEN :from AND :to'; $params = [':from'=>$from, ':to'=>$to]; }
        $sql .= ' ORDER BY paid_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = 2;
        while ($r = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $sheet->setCellValue('A'.$row, $r['id']);
            $sheet->setCellValue('B'.$row, $r['bill_id']);
            $sheet->setCellValue('C'.$row, $r['method']);
            $sheet->setCellValue('D'.$row, $r['amount']);
            $sheet->setCellValue('E'.$row, $r['paid_at']);
            $row++;
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="payments_export.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
