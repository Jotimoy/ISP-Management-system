<?php
namespace App\Services;

use Dompdf\Dompdf;
use App\Models\Database;

class InvoiceService {
    private $db;
    public function __construct(Database $db) { $this->db = $db->pdo(); }

    public function renderInvoicePdf(array $bill) {
        // fetch customer/user details
        $stmt = $this->db->prepare('SELECT c.*, u.name as customer_name, u.email as customer_email FROM customers c LEFT JOIN users u ON c.user_id = u.id WHERE c.id = :cid LIMIT 1');
        $stmt->execute([':cid'=>$bill['customer_id']]);
        $customer = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];

        // prepare data for template
        $data = ['bill'=>$bill, 'customer'=>$customer];

        // render HTML via template
        ob_start();
        include __DIR__ . '/../Views/customer/invoice_template.php';
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $filename = 'invoice-' . ($bill['id'] ?? time()) . '.pdf';
        // stream to browser
        $dompdf->stream($filename, ['Attachment' => 1]);
        exit;
    }
}
